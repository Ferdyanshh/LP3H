<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KeuanganTagihan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $query = KeuanganTagihan::query();

        // Filter Tahun
        $tahunSelected = $request->query('tahun', 'all');
        if ($tahunSelected !== 'all' && is_numeric($tahunSelected)) {
            $query->where('tahun', $tahunSelected);
        }

        // Filter Status SiHalal
        if ($request->filled('status_sihalal')) {
            $query->where('status_sihalal', $request->query('status_sihalal'));
        }

        // Filter Status Fee Pendamping
        if ($request->filled('status_fee')) {
            $query->where('status_fee_pendamping', $request->query('status_fee'));
        }

        // Filter Pendamping
        if ($request->filled('pendamping')) {
            $query->where('nama_pendamping', $request->query('pendamping'));
        }

        // Search Keyword
        if ($request->filled('q')) {
            $q = $request->query('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('nomor_invoice', 'like', "%{$q}%")
                    ->orWhere('nama_pu', 'like', "%{$q}%")
                    ->orWhere('nama_pendamping', 'like', "%{$q}%");
            });
        }

        // Ringkasan KPI (berdasarkan filter tahun yang dipilih jika bukan 'all', atau global)
        $kpiQuery = KeuanganTagihan::query();
        if ($tahunSelected !== 'all' && is_numeric($tahunSelected)) {
            $kpiQuery->where('tahun', $tahunSelected);
        }

        $totalTagihanRp = (float) (clone $kpiQuery)->sum('total_tagihan');
        $totalTagihanSh = (int) (clone $kpiQuery)->sum('jumlah_sh');

        $totalCairRp = (float) (clone $kpiQuery)->where('status_sihalal', 'Terbayar')->sum('total_tagihan');
        $totalCairSh = (int) (clone $kpiQuery)->where('status_sihalal', 'Terbayar')->sum('jumlah_sh');

        $kasMasukLp3hRp = (float) (clone $kpiQuery)->where('status_sihalal', 'Terbayar')->sum('jumlah_masuk_lp3h');

        $feePendampingPendingRp = (float) (clone $kpiQuery)
            ->where('status_sihalal', 'Terbayar')
            ->where('status_fee_pendamping', 'Belum Ditransfer')
            ->sum('nominal_fee_pendamping');

        $feePendampingPendingCount = (int) (clone $kpiQuery)
            ->where('status_sihalal', 'Terbayar')
            ->where('status_fee_pendamping', 'Belum Ditransfer')
            ->count();

        // Data list
        $tagihans = $query->orderBy('tanggal_invoice', 'desc')->orderBy('id', 'desc')->paginate(20)->withQueryString();

        $daftarTahun = KeuanganTagihan::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        $daftarPendamping = KeuanganTagihan::select('nama_pendamping')->distinct()->orderBy('nama_pendamping')->pluck('nama_pendamping');

        // Rekapitulasi hak fee per pendamping
        $rekapPendamping = (clone $kpiQuery)
            ->selectRaw('nama_pendamping, COUNT(id) as total_invoice, SUM(jumlah_sh) as total_sh, SUM(total_tagihan) as total_tagihan_rp, SUM(CASE WHEN status_sihalal = "Terbayar" THEN total_tagihan ELSE 0 END) as total_cair_rp, SUM(CASE WHEN status_sihalal = "Terbayar" THEN nominal_fee_pendamping ELSE 0 END) as hak_fee_rp, SUM(CASE WHEN status_sihalal = "Terbayar" AND status_fee_pendamping = "Sudah Ditransfer" THEN nominal_fee_pendamping ELSE 0 END) as fee_ditransfer_rp, SUM(CASE WHEN status_sihalal = "Terbayar" AND status_fee_pendamping = "Belum Ditransfer" THEN nominal_fee_pendamping ELSE 0 END) as fee_tertunda_rp')
            ->groupBy('nama_pendamping')
            ->orderBy('nama_pendamping')
            ->get();

        return view('admin.keuangan.index', compact(
            'tagihans',
            'tahunSelected',
            'totalTagihanRp',
            'totalTagihanSh',
            'totalCairRp',
            'totalCairSh',
            'kasMasukLp3hRp',
            'feePendampingPendingRp',
            'feePendampingPendingCount',
            'daftarTahun',
            'daftarPendamping',
            'rekapPendamping'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_invoice' => [
                'required',
                'string',
                'max:100',
                Rule::unique('keuangan_tagihan', 'nomor_invoice')->where('nama_pu', $request->input('nama_pu')),
            ],
            'tanggal_invoice' => 'required|date',
            'nama_pu' => 'required|string|max:255',
            'nama_pendamping' => 'required|string|max:255',
            'jumlah_sh' => 'required|integer|min:1',
            'total_tagihan' => 'nullable|numeric|min:0',
            'status_sihalal' => 'required|in:Pengajuan,Terbayar',
            'status_coe' => 'required|in:Pengajuan,Terbayar',
            'tanggal_masuk_lp3h' => 'nullable|date',
            'jumlah_masuk_lp3h' => 'nullable|numeric|min:0',
            'status_fee_pendamping' => 'required|in:Belum Ditransfer,Sudah Ditransfer',
            'tanggal_transfer_pendamping' => 'nullable|date',
            'nominal_fee_pendamping' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $jumlahSh = (int) $validated['jumlah_sh'];
        $validated['total_tagihan'] = $validated['total_tagihan'] ?? KeuanganTagihan::estimasiTotalTagihan($jumlahSh);
        $validated['jumlah_masuk_lp3h'] = $validated['jumlah_masuk_lp3h'] ?? KeuanganTagihan::estimasiNetLembaga($jumlahSh);
        $validated['nominal_fee_pendamping'] = $validated['nominal_fee_pendamping'] ?? KeuanganTagihan::estimasiFeePendamping($jumlahSh);
        $validated['tahun'] = Carbon::parse($validated['tanggal_invoice'])->year;

        KeuanganTagihan::create($validated);

        return redirect()->back()->with('success', 'Data tagihan berhasil ditambahkan.');
    }

    public function update(Request $request, KeuanganTagihan $tagihan)
    {
        $validated = $request->validate([
            'nomor_invoice' => [
                'required',
                'string',
                'max:100',
                Rule::unique('keuangan_tagihan', 'nomor_invoice')
                    ->where('nama_pu', $request->input('nama_pu'))
                    ->ignore($tagihan->id),
            ],
            'tanggal_invoice' => 'required|date',
            'nama_pu' => 'required|string|max:255',
            'nama_pendamping' => 'required|string|max:255',
            'jumlah_sh' => 'required|integer|min:1',
            'total_tagihan' => 'required|numeric|min:0',
            'status_sihalal' => 'required|in:Pengajuan,Terbayar',
            'status_coe' => 'required|in:Pengajuan,Terbayar',
            'tanggal_masuk_lp3h' => 'nullable|date',
            'jumlah_masuk_lp3h' => 'required|numeric|min:0',
            'status_fee_pendamping' => 'required|in:Belum Ditransfer,Sudah Ditransfer',
            'tanggal_transfer_pendamping' => 'nullable|date',
            'nominal_fee_pendamping' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $validated['tahun'] = Carbon::parse($validated['tanggal_invoice'])->year;
        $tagihan->update($validated);

        return redirect()->back()->with('success', "Tagihan Invoice #{$tagihan->nomor_invoice} berhasil diperbarui.");
    }

    public function destroy(KeuanganTagihan $tagihan)
    {
        $nomor = $tagihan->nomor_invoice;
        $tagihan->delete();

        return redirect()->back()->with('success', "Tagihan Invoice #{$nomor} berhasil dihapus.");
    }

    /**
     * Quick status update untuk status pencairan dari BPJPH
     */
    public function updateStatus(Request $request, KeuanganTagihan $tagihan)
    {
        $statusBaru = $request->input('status_sihalal');
        if (! in_array($statusBaru, ['Pengajuan', 'Terbayar'])) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $tagihan->status_sihalal = $statusBaru;
        $tagihan->status_coe = $statusBaru;

        if ($statusBaru === 'Terbayar' && ! $tagihan->tanggal_masuk_lp3h) {
            $tagihan->tanggal_masuk_lp3h = now();
        }

        $tagihan->save();

        return redirect()->back()->with('success', "Status Invoice #{$tagihan->nomor_invoice} diubah menjadi {$statusBaru}.");
    }

    /**
     * Quick status update untuk fee pendamping
     */
    public function updateFeeStatus(Request $request, KeuanganTagihan $tagihan)
    {
        $statusBaru = $request->input('status_fee_pendamping');
        if (! in_array($statusBaru, ['Belum Ditransfer', 'Sudah Ditransfer'])) {
            return redirect()->back()->with('error', 'Status fee tidak valid.');
        }

        $tagihan->status_fee_pendamping = $statusBaru;
        if ($statusBaru === 'Sudah Ditransfer' && ! $tagihan->tanggal_transfer_pendamping) {
            $tagihan->tanggal_transfer_pendamping = now();
        }

        $tagihan->save();

        return redirect()->back()->with('success', "Status Fee Pendamping untuk Invoice #{$tagihan->nomor_invoice} diubah menjadi {$statusBaru}.");
    }

    /**
     * Tindakan massal (Bulk Action): Update status banyak tagihan sekaligus
     */
    public function bulkUpdate(Request $request)
    {
        $ids = $request->input('ids', []);
        $action = $request->input('action');

        if (empty($ids) || ! is_array($ids)) {
            return redirect()->back()->with('error', 'Silakan pilih minimal 1 tagihan.');
        }

        if ($action === 'set_terbayar') {
            KeuanganTagihan::whereIn('id', $ids)->update([
                'status_sihalal' => 'Terbayar',
                'status_coe' => 'Terbayar',
                'tanggal_masuk_lp3h' => now(),
            ]);

            return redirect()->back()->with('success', count($ids).' tagihan berhasil ditandai Terbayar.');
        }

        if ($action === 'set_pengajuan') {
            KeuanganTagihan::whereIn('id', $ids)->update([
                'status_sihalal' => 'Pengajuan',
                'status_coe' => 'Pengajuan',
            ]);

            return redirect()->back()->with('success', count($ids).' tagihan dikembalikan ke status Pengajuan.');
        }

        if ($action === 'set_fee_ditransfer') {
            KeuanganTagihan::whereIn('id', $ids)->update([
                'status_fee_pendamping' => 'Sudah Ditransfer',
                'tanggal_transfer_pendamping' => now(),
            ]);

            return redirect()->back()->with('success', 'Fee pendamping untuk '.count($ids).' tagihan ditandai Sudah Ditransfer.');
        }

        if ($action === 'hapus') {
            KeuanganTagihan::whereIn('id', $ids)->delete();

            return redirect()->back()->with('success', count($ids).' tagihan berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Aksi massal tidak valid.');
    }

    /**
     * Unduh contoh template CSV untuk import
     */
    public function template(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Template_Import_Tagihan_LP3H.csv"',
        ];

        return response()->stream(function () {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, [
                'Nomor Invoice',
                'Tanggal Invoice',
                'Nama PU',
                'Nama Pendamping',
                'Total Tagihan',
                'Status Pembayaran di Sihalal',
                'Status Pembayaran di Email CoE',
                'Tanggal masuk ke rekening LP3H',
                'Jumlah masuk ke rekening LP3H',
                'Jumlah SH',
            ]);
            fputcsv($file, [
                '20260112699',
                '09/01/2026',
                'Muh Abdul Latif',
                'Laila Putri Faradilah S.T',
                '525000',
                'Terbayar',
                'Terbayar',
                '30/01/2026',
                '66217',
                '3',
            ]);
            fclose($file);
        }, 200, $headers);
    }

    /**
     * Smart Import dari file CSV / Excel Export SiHalal / Google Sheets
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();
        $importedCount = 0;
        $updatedCount = 0;

        // Buka file CSV atau teks
        if (($handle = fopen($path, 'r')) !== false) {
            // Deteksi delimiter (koma atau titik koma atau tab)
            $firstLine = fgets($handle);
            rewind($handle);
            $delimiter = ',';
            if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
                $delimiter = ';';
            } elseif (substr_count($firstLine, "\t") > substr_count($firstLine, ',')) {
                $delimiter = "\t";
            }

            $headers = null;
            while (($row = fgetcsv($handle, 5000, $delimiter)) !== false) {
                // Lewati baris kosong
                if (empty(array_filter($row))) {
                    continue;
                }

                if (! $headers) {
                    // Cari baris header
                    $normalized = array_map(function ($h) {
                        return strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', $h)));
                    }, $row);

                    if (in_array('nomorinvoice', $normalized) || in_array('invoice', $normalized) || in_array('namapu', $normalized)) {
                        $headers = $normalized;
                    }

                    continue;
                }

                $data = array_combine(array_slice($headers, 0, count($row)), array_slice($row, 0, count($headers)));
                if (! $data) {
                    continue;
                }

                // Ambil nilai dengan fleksibilitas nama kolom
                $nomorInvoice = $this->extractField($data, ['nomorinvoice', 'invoice', 'notagihan', 'nomortagihan']);
                $namaPu = $this->extractField($data, ['namapu', 'pu', 'pelakuusaha', 'namapelakuusaha']);
                $namaPendamping = $this->extractField($data, ['namapendamping', 'pendamping', 'pph']);
                $tanggalInvoiceRaw = $this->extractField($data, ['tanggalinvoice', 'tanggal', 'tgl']);
                $totalTagihanRaw = $this->extractField($data, ['totaltagihan', 'total', 'tagihan']);
                $statusSihalalRaw = $this->extractField($data, ['statuspembayarandisihalal', 'statussihalal', 'status']);
                $statusCoeRaw = $this->extractField($data, ['statuspembayarandiemailcoe', 'statuscoe']);
                $tglMasukRaw = $this->extractField($data, ['tanggalmasukkerekeninglp3h', 'tanggalmasuklp3h', 'tanggalcair']);
                $jumlahMasukRaw = $this->extractField($data, ['jumlahmasukkerekeninglp3h', 'jumlahmasuklp3h', 'feelembaga']);
                $jumlahShRaw = $this->extractField($data, ['jumlahsh', 'sh', 'jumlahsertifikat']);

                if (! $nomorInvoice || ! $namaPu) {
                    continue;
                }

                $tanggalInvoice = $this->parseDate($tanggalInvoiceRaw) ?? now();
                $jumlahSh = (int) ($jumlahShRaw ?: 1);
                $totalTagihan = $this->parseNumber($totalTagihanRaw) ?: KeuanganTagihan::estimasiTotalTagihan($jumlahSh);
                $statusSihalal = (stripos($statusSihalalRaw, 'terbayar') !== false) ? 'Terbayar' : 'Pengajuan';
                $statusCoe = (stripos($statusCoeRaw, 'terbayar') !== false) ? 'Terbayar' : $statusSihalal;
                $tglMasukLp3h = $this->parseDate($tglMasukRaw);
                $jumlahMasukLp3h = $this->parseNumber($jumlahMasukRaw) ?: KeuanganTagihan::estimasiNetLembaga($jumlahSh);

                $existing = KeuanganTagihan::where('nomor_invoice', $nomorInvoice)
                    ->where('nama_pu', $namaPu)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'tanggal_invoice' => $tanggalInvoice,
                        'nama_pendamping' => $namaPendamping ?: $existing->nama_pendamping,
                        'total_tagihan' => $totalTagihan,
                        'status_sihalal' => $statusSihalal,
                        'status_coe' => $statusCoe,
                        'tanggal_masuk_lp3h' => $tglMasukLp3h ?: $existing->tanggal_masuk_lp3h,
                        'jumlah_masuk_lp3h' => $jumlahMasukLp3h,
                        'jumlah_sh' => $jumlahSh,
                        'tahun' => $tanggalInvoice->year,
                    ]);
                    $updatedCount++;
                } else {
                    KeuanganTagihan::create([
                        'nomor_invoice' => $nomorInvoice,
                        'tanggal_invoice' => $tanggalInvoice,
                        'nama_pu' => $namaPu,
                        'nama_pendamping' => $namaPendamping ?: 'Pendamping LP3H',
                        'total_tagihan' => $totalTagihan,
                        'status_sihalal' => $statusSihalal,
                        'status_coe' => $statusCoe,
                        'tanggal_masuk_lp3h' => $tglMasukLp3h,
                        'jumlah_masuk_lp3h' => $jumlahMasukLp3h,
                        'jumlah_sh' => $jumlahSh,
                        'tahun' => $tanggalInvoice->year,
                        'status_fee_pendamping' => 'Belum Ditransfer',
                        'nominal_fee_pendamping' => KeuanganTagihan::estimasiFeePendamping($jumlahSh),
                    ]);
                    $importedCount++;
                }
            }
            fclose($handle);
        }

        return redirect()->route('keuangan.index')->with('success', "Proses import selesai. Berhasil menambahkan {$importedCount} data baru dan memperbarui {$updatedCount} data yang ada.");
    }

    /**
     * Analisis mutasi rekening bank dan cocokkan dengan tagihan 'Pengajuan'
     */
    public function rekonsiliasi(Request $request)
    {
        $lines = [];

        if ($request->hasFile('file_mutasi')) {
            $file = $request->file('file_mutasi');
            $content = file_get_contents($file->getRealPath());
            $lines = preg_split('/\r\n|\r|\n/', $content);
        } elseif ($request->filled('teks_mutasi')) {
            $lines = preg_split('/\r\n|\r|\n/', $request->input('teks_mutasi'));
        } else {
            return redirect()->back()->with('error', 'Silakan pilih file mutasi bank atau tempel teks mutasi.');
        }

        $pendingTagihan = KeuanganTagihan::where('status_sihalal', 'Pengajuan')->get();
        $matches = [];
        $unmatched = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) {
                continue;
            }

            $delimiter = ',';
            if (substr_count($line, ';') > substr_count($line, ',')) {
                $delimiter = ';';
            } elseif (substr_count($line, "\t") > substr_count($line, ',')) {
                $delimiter = "\t";
            }

            $cols = str_getcsv($line, $delimiter);
            if (count($cols) < 2) {
                continue;
            }

            $firstColLower = strtolower($cols[0]);
            if (strpos($firstColLower, 'tanggal') !== false || strpos($firstColLower, 'date') !== false) {
                continue;
            }

            $tgl = null;
            $nominal = null;
            $desc = '';

            foreach ($cols as $col) {
                $trimmed = trim($col);
                if (! $tgl && ($parsedTgl = $this->parseDate($trimmed))) {
                    $tgl = $parsedTgl;

                    continue;
                }
                if ($nominal === null && preg_match('/^[0-9.,]+$/', $trimmed)) {
                    $parsedNum = $this->parseNumber($trimmed);
                    if ($parsedNum > 0) {
                        $nominal = $parsedNum;

                        continue;
                    }
                }
                if (strlen($trimmed) > 3) {
                    $desc .= ' '.$trimmed;
                }
            }

            if (! $nominal) {
                continue;
            }
            $desc = trim($desc);

            $matchedTagihan = null;

            // Prioritas 1: Cocokkan nomor invoice di dalam berita/keterangan transfer
            foreach ($pendingTagihan as $idx => $tagihan) {
                if (! empty($tagihan->nomor_invoice) && stripos($desc, $tagihan->nomor_invoice) !== false) {
                    $matchedTagihan = $tagihan;
                    $pendingTagihan->forget($idx);
                    break;
                }
            }

            // Prioritas 2: Cocokkan nominal pas kas masuk LP3H (~Rp 22.073 per SH) atau total tagihan
            if (! $matchedTagihan) {
                foreach ($pendingTagihan as $idx => $tagihan) {
                    if (abs($tagihan->jumlah_masuk_lp3h - $nominal) < 5 || abs($tagihan->total_tagihan - $nominal) < 5) {
                        $matchedTagihan = $tagihan;
                        $pendingTagihan->forget($idx);
                        break;
                    }
                }
            }

            if ($matchedTagihan) {
                $matches[] = [
                    'tagihan_id' => $matchedTagihan->id,
                    'nomor_invoice' => $matchedTagihan->nomor_invoice,
                    'nama_pu' => $matchedTagihan->nama_pu,
                    'nama_pendamping' => $matchedTagihan->nama_pendamping,
                    'jumlah_sh' => $matchedTagihan->jumlah_sh,
                    'nominal_mutasi' => $nominal,
                    'tanggal_mutasi' => $tgl ? $tgl->format('Y-m-d') : date('Y-m-d'),
                    'keterangan_bank' => $desc,
                ];
            } else {
                $unmatched[] = [
                    'nominal_mutasi' => $nominal,
                    'tanggal_mutasi' => $tgl ? $tgl->format('Y-m-d') : date('Y-m-d'),
                    'keterangan_bank' => $desc,
                ];
            }
        }

        if (empty($matches) && empty($unmatched)) {
            return redirect()->back()->with('error', 'Tidak ada data transaksi kredit yang dapat diproses dari mutasi bank.');
        }

        return redirect()->route('keuangan.index')->with([
            'reconcile_matches' => $matches,
            'reconcile_unmatched' => $unmatched,
        ]);
    }

    /**
     * Terapkan hasil rekonsiliasi yang disetujui admin
     */
    public function terapkanRekonsiliasi(Request $request)
    {
        $items = $request->input('matches', []);
        $appliedCount = 0;

        foreach ($items as $item) {
            if (isset($item['tagihan_id']) && isset($item['selected'])) {
                $tagihan = KeuanganTagihan::find($item['tagihan_id']);
                if ($tagihan) {
                    $tagihan->update([
                        'status_sihalal' => 'Terbayar',
                        'status_coe' => 'Terbayar',
                        'tanggal_masuk_lp3h' => $item['tanggal_mutasi'] ?? now(),
                        'jumlah_masuk_lp3h' => $item['nominal_mutasi'] ?? $tagihan->jumlah_masuk_lp3h,
                    ]);
                    $appliedCount++;
                }
            }
        }

        return redirect()->route('keuangan.index')->with('success', "Rekonsiliasi berhasil diterapkan! Sebanyak {$appliedCount} tagihan otomatis diubah menjadi Terbayar.");
    }

    /**
     * Export data ke CSV
     */
    public function export(Request $request): StreamedResponse
    {
        $query = KeuanganTagihan::query();

        if ($request->filled('tahun') && $request->query('tahun') !== 'all') {
            $query->where('tahun', $request->query('tahun'));
        }
        if ($request->filled('status_sihalal')) {
            $query->where('status_sihalal', $request->query('status_sihalal'));
        }

        $tagihans = $query->orderBy('tanggal_invoice', 'asc')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Laporan_Keuangan_LP3H_'.date('Ymd_His').'.csv"',
        ];

        return response()->stream(function () use ($tagihans) {
            $file = fopen('php://output', 'w');
            // Tulis BOM UTF-8 agar Excel membuka dengan rapi
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Nomor Invoice',
                'Tanggal Invoice',
                'Nama PU',
                'Nama Pendamping',
                'Total Tagihan (Rp)',
                'Status SiHalal',
                'Status Email CoE',
                'Tanggal Masuk Rekening LP3H',
                'Jumlah Masuk Rekening LP3H (Rp)',
                'Jumlah SH',
                'Status Fee Pendamping',
                'Nominal Fee Pendamping (Rp)',
                'Tanggal Transfer Pendamping',
                'Keterangan',
            ]);

            foreach ($tagihans as $t) {
                fputcsv($file, [
                    $t->nomor_invoice,
                    $t->tanggal_invoice ? $t->tanggal_invoice->format('Y-m-d') : '',
                    $t->nama_pu,
                    $t->nama_pendamping,
                    $t->total_tagihan,
                    $t->status_sihalal,
                    $t->status_coe,
                    $t->tanggal_masuk_lp3h ? $t->tanggal_masuk_lp3h->format('Y-m-d') : '',
                    $t->jumlah_masuk_lp3h,
                    $t->jumlah_sh,
                    $t->status_fee_pendamping,
                    $t->nominal_fee_pendamping,
                    $t->tanggal_transfer_pendamping ? $t->tanggal_transfer_pendamping->format('Y-m-d') : '',
                    $t->keterangan,
                ]);
            }
            fclose($file);
        }, 200, $headers);
    }

    private function extractField(array $data, array $possibleKeys): ?string
    {
        foreach ($possibleKeys as $key) {
            if (isset($data[$key]) && trim($data[$key]) !== '') {
                return trim($data[$key]);
            }
        }

        return null;
    }

    private function parseNumber(?string $val): ?float
    {
        if (! $val) {
            return null;
        }
        $clean = preg_replace('/[^0-9.]/', '', str_replace(',', '.', $val));

        return is_numeric($clean) ? (float) $clean : null;
    }

    private function parseDate(?string $val): ?Carbon
    {
        if (! $val) {
            return null;
        }
        try {
            return Carbon::parse($val);
        } catch (\Exception $e) {
            try {
                return Carbon::createFromFormat('d/m/Y', $val);
            } catch (\Exception $e2) {
                return null;
            }
        }
    }
}
