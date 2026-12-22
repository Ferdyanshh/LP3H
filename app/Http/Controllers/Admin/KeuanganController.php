<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KeuanganTagihan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KeuanganController extends Controller
{
    public function index(Request $request): View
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

    public function store(Request $request): RedirectResponse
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
            'tanggal_masuk_lp3h' => [Rule::requiredIf($request->input('status_sihalal') === 'Terbayar'), 'nullable', 'date'],
            'jumlah_masuk_lp3h' => [Rule::requiredIf($request->input('status_sihalal') === 'Terbayar'), 'nullable', 'numeric', 'min:0'],
            'status_fee_pendamping' => 'required|in:Belum Ditransfer,Sudah Ditransfer',
            'tanggal_transfer_pendamping' => [Rule::requiredIf($request->input('status_fee_pendamping') === 'Sudah Ditransfer'), 'nullable', 'date'],
            'nominal_fee_pendamping' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $jumlahSh = (int) $validated['jumlah_sh'];
        $validated['total_tagihan'] = $validated['total_tagihan'] ?? KeuanganTagihan::estimasiTotalTagihan($jumlahSh);
        $validated['nominal_fee_pendamping'] = $validated['nominal_fee_pendamping'] ?? KeuanganTagihan::estimasiFeePendamping($jumlahSh);
        $validated['tahun'] = Carbon::parse($validated['tanggal_invoice'])->year;

        if ($validated['status_sihalal'] === 'Pengajuan') {
            $validated['tanggal_masuk_lp3h'] = null;
            $validated['jumlah_masuk_lp3h'] = KeuanganTagihan::estimasiNetLembaga($jumlahSh);
        }
        if ($validated['status_fee_pendamping'] === 'Belum Ditransfer') {
            $validated['tanggal_transfer_pendamping'] = null;
        }

        KeuanganTagihan::create($validated);

        return redirect()->back()->with('success', 'Data tagihan berhasil ditambahkan.');
    }

    public function update(Request $request, KeuanganTagihan $tagihan): RedirectResponse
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
            'tanggal_masuk_lp3h' => [Rule::requiredIf($request->input('status_sihalal') === 'Terbayar'), 'nullable', 'date'],
            'jumlah_masuk_lp3h' => [Rule::requiredIf($request->input('status_sihalal') === 'Terbayar'), 'nullable', 'numeric', 'min:0'],
            'status_fee_pendamping' => 'required|in:Belum Ditransfer,Sudah Ditransfer',
            'tanggal_transfer_pendamping' => [Rule::requiredIf($request->input('status_fee_pendamping') === 'Sudah Ditransfer'), 'nullable', 'date'],
            'nominal_fee_pendamping' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $validated['tahun'] = Carbon::parse($validated['tanggal_invoice'])->year;
        if ($validated['status_sihalal'] === 'Pengajuan') {
            $validated['tanggal_masuk_lp3h'] = null;
            $validated['jumlah_masuk_lp3h'] = KeuanganTagihan::estimasiNetLembaga((int) $validated['jumlah_sh']);
        }
        if ($validated['status_fee_pendamping'] === 'Belum Ditransfer') {
            $validated['tanggal_transfer_pendamping'] = null;
        }
        $tagihan->update($validated);

        return redirect()->back()->with('success', "Tagihan Invoice #{$tagihan->nomor_invoice} berhasil diperbarui.");
    }

    public function destroy(KeuanganTagihan $tagihan): RedirectResponse
    {
        $nomor = $tagihan->nomor_invoice;
        $tagihan->delete();

        return redirect()->back()->with('success', "Tagihan Invoice #{$nomor} berhasil dihapus.");
    }

    /**
     * Quick status update untuk status pencairan dari BPJPH
     */
    public function updateStatus(Request $request, KeuanganTagihan $tagihan): RedirectResponse
    {
        $statusBaru = $request->input('status_sihalal');
        if (! in_array($statusBaru, ['Pengajuan', 'Terbayar'])) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        if ($statusBaru === 'Terbayar' && $tagihan->jumlah_masuk_lp3h === null) {
            return redirect()->back()->with('error', 'Isi jumlah masuk LP3H pada detail tagihan sebelum menandainya Terbayar.');
        }

        $tagihan->status_sihalal = $statusBaru;
        $tagihan->status_coe = $statusBaru;

        if ($statusBaru === 'Terbayar' && ! $tagihan->tanggal_masuk_lp3h) {
            $tagihan->tanggal_masuk_lp3h = now();
        } elseif ($statusBaru === 'Pengajuan') {
            $tagihan->tanggal_masuk_lp3h = null;
            $tagihan->jumlah_masuk_lp3h = null;
        }

        $tagihan->save();

        return redirect()->back()->with('success', "Status Invoice #{$tagihan->nomor_invoice} diubah menjadi {$statusBaru}.");
    }

    /**
     * Quick status update untuk fee pendamping
     */
    public function updateFeeStatus(Request $request, KeuanganTagihan $tagihan): RedirectResponse
    {
        $statusBaru = $request->input('status_fee_pendamping');
        if (! in_array($statusBaru, ['Belum Ditransfer', 'Sudah Ditransfer'])) {
            return redirect()->back()->with('error', 'Status fee tidak valid.');
        }

        $tagihan->status_fee_pendamping = $statusBaru;
        if ($statusBaru === 'Sudah Ditransfer' && ! $tagihan->tanggal_transfer_pendamping) {
            $tagihan->tanggal_transfer_pendamping = now();
        } elseif ($statusBaru === 'Belum Ditransfer') {
            $tagihan->tanggal_transfer_pendamping = null;
        }

        if ($statusBaru === 'Sudah Ditransfer' && $tagihan->nominal_fee_pendamping === null) {
            return redirect()->back()->with('error', 'Isi nominal fee pendamping pada detail tagihan sebelum menandainya Sudah Ditransfer.');
        }

        $tagihan->save();

        return redirect()->back()->with('success', "Status Fee Pendamping untuk Invoice #{$tagihan->nomor_invoice} diubah menjadi {$statusBaru}.");
    }

    /**
     * Tindakan massal (Bulk Action): Update status banyak tagihan sekaligus
     */
    public function bulkUpdate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:500'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:keuangan_tagihan,id'],
            'action' => ['required', Rule::in(['set_terbayar', 'set_pengajuan', 'set_fee_ditransfer', 'hapus'])],
        ]);
        $ids = $data['ids'];
        $action = $data['action'];

        if ($action === 'set_terbayar') {
            $tagihans = KeuanganTagihan::whereIn('id', $ids)->get();
            if ($tagihans->contains(fn (KeuanganTagihan $tagihan): bool => $tagihan->jumlah_masuk_lp3h === null)) {
                return redirect()->back()->with('error', 'Sebagian tagihan belum memiliki jumlah masuk LP3H. Lengkapi datanya sebelum menandai Terbayar.');
            }

            DB::transaction(function () use ($tagihans): void {
                $tagihans->each(function (KeuanganTagihan $tagihan): void {
                    $tagihan->status_sihalal = 'Terbayar';
                    $tagihan->tanggal_masuk_lp3h ??= now();
                    $tagihan->save();
                });
            });

            return redirect()->back()->with('success', count($ids).' tagihan berhasil ditandai Terbayar.');
        }

        if ($action === 'set_pengajuan') {
            DB::transaction(function () use ($ids): void {
                KeuanganTagihan::whereIn('id', $ids)->get()->each(function (KeuanganTagihan $tagihan): void {
                    $tagihan->status_sihalal = 'Pengajuan';
                    $tagihan->tanggal_masuk_lp3h = null;
                    $tagihan->jumlah_masuk_lp3h = null;
                    $tagihan->save();
                });
            });

            return redirect()->back()->with('success', count($ids).' tagihan dikembalikan ke status Pengajuan.');
        }

        if ($action === 'set_fee_ditransfer') {
            $tagihans = KeuanganTagihan::whereIn('id', $ids)->get();
            if ($tagihans->contains(fn (KeuanganTagihan $tagihan): bool => $tagihan->nominal_fee_pendamping === null)) {
                return redirect()->back()->with('error', 'Sebagian tagihan belum memiliki nominal fee. Lengkapi datanya sebelum menandai Sudah Ditransfer.');
            }

            DB::transaction(function () use ($tagihans): void {
                $tagihans->each(function (KeuanganTagihan $tagihan): void {
                    $tagihan->status_fee_pendamping = 'Sudah Ditransfer';
                    $tagihan->tanggal_transfer_pendamping ??= now();
                    $tagihan->save();
                });
            });

            return redirect()->back()->with('success', 'Fee pendamping untuk '.count($ids).' tagihan ditandai Sudah Ditransfer.');
        }

        if ($action === 'hapus') {
            DB::transaction(function () use ($ids): void {
                KeuanganTagihan::whereIn('id', $ids)->delete();
            });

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
    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $file = $validated['file'];
        $path = $file->getRealPath();
        $importedCount = 0;
        $updatedCount = 0;
        $rowNumber = 0;
        $errors = [];

        $handle = fopen($path, 'r');
        if ($handle === false) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        $firstLine = (string) fgets($handle);
        rewind($handle);
        $delimiter = ',';
        if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
            $delimiter = ';';
        } elseif (substr_count($firstLine, "\t") > substr_count($firstLine, ',')) {
            $delimiter = "\t";
        }

        $headers = null;
        $recordsToPersist = [];
        try {
            while (($row = fgetcsv($handle, 5000, $delimiter)) !== false) {
                $rowNumber++;
                if (empty(array_filter($row, fn ($value): bool => trim((string) $value) !== ''))) {
                    continue;
                }

                if ($headers === null) {
                    $normalized = array_map(fn ($header): string => strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', (string) $header))), $row);
                    if (in_array('nomorinvoice', $normalized, true) || in_array('invoice', $normalized, true) || in_array('namapu', $normalized, true)) {
                        $headers = $normalized;
                    }

                    continue;
                }

                if (count($headers) !== count($row)) {
                    $errors[] = "Baris {$rowNumber}: jumlah kolom tidak sesuai header.";

                    continue;
                }

                $data = array_combine($headers, $row);

                $nomorInvoice = $this->extractField($data, ['nomorinvoice', 'invoice', 'notagihan', 'nomortagihan']);
                $namaPu = $this->extractField($data, ['namapu', 'pu', 'pelakuusaha', 'namapelakuusaha']);
                $namaPendamping = $this->extractField($data, ['namapendamping', 'pendamping', 'pph']);
                $tanggalInvoice = $this->parseDate($this->extractField($data, ['tanggalinvoice', 'tanggal', 'tgl']));
                $totalTagihan = $this->parseNumber($this->extractField($data, ['totaltagihan', 'total', 'tagihan']));
                $statusSihalalRaw = $this->extractField($data, ['statuspembayarandisihalal', 'statussihalal', 'status']);
                $statusCoeRaw = $this->extractField($data, ['statuspembayarandiemailcoe', 'statuscoe']);
                $tglMasukRaw = $this->extractField($data, ['tanggalmasukkerekeninglp3h', 'tanggalmasuklp3h', 'tanggalcair']);
                $jumlahMasukRaw = $this->extractField($data, ['jumlahmasukkerekeninglp3h', 'jumlahmasuklp3h', 'feelembaga']);
                $jumlahShRaw = $this->extractField($data, ['jumlahsh', 'sh', 'jumlahsertifikat']);
                $jumlahShParsed = $this->parseNumber($jumlahShRaw);
                $jumlahSh = $jumlahShParsed !== null && floor($jumlahShParsed) === $jumlahShParsed ? (int) $jumlahShParsed : null;
                $statusSihalal = $this->parsePaymentStatus($statusSihalalRaw);
                $statusCoe = $this->parsePaymentStatus($statusCoeRaw);
                $tglMasukLp3h = $tglMasukRaw === null ? null : $this->parseDate($tglMasukRaw);
                $jumlahMasukLp3h = $jumlahMasukRaw === null ? null : $this->parseNumber($jumlahMasukRaw);

                $rowErrors = [];
                if (! $nomorInvoice) {
                    $rowErrors[] = 'nomor invoice kosong';
                }
                if (! $namaPu) {
                    $rowErrors[] = 'nama pelaku usaha kosong';
                }
                if (! $tanggalInvoice) {
                    $rowErrors[] = 'tanggal invoice kosong atau formatnya tidak dikenali';
                }
                if ($totalTagihan === null) {
                    $rowErrors[] = 'total tagihan kosong atau format nominalnya tidak dikenali';
                }
                if ($jumlahSh === null || $jumlahSh < 1) {
                    $rowErrors[] = 'jumlah SH harus berupa bilangan bulat minimal 1';
                }
                if ($statusSihalal === null) {
                    $rowErrors[] = 'status SiHalal tidak dikenali';
                }
                if ($statusCoeRaw !== null && $statusCoe === null) {
                    $rowErrors[] = 'status CoE tidak dikenali';
                }
                if ($tglMasukRaw !== null && ! $tglMasukLp3h) {
                    $rowErrors[] = 'tanggal masuk LP3H tidak dikenali';
                }
                if ($jumlahMasukRaw !== null && $jumlahMasukLp3h === null) {
                    $rowErrors[] = 'jumlah masuk LP3H tidak dikenali';
                }
                if ($statusSihalal === 'Terbayar' && (! $tglMasukLp3h || $jumlahMasukLp3h === null)) {
                    $rowErrors[] = 'status Terbayar memerlukan tanggal dan jumlah masuk LP3H';
                }

                if ($rowErrors !== []) {
                    $errors[] = "Baris {$rowNumber}: ".implode('; ', array_unique($rowErrors)).'.';

                    continue;
                }

                $recordsToPersist[] = [
                    'nomor_invoice' => $nomorInvoice,
                    'nama_pu' => $namaPu,
                    'nama_pendamping' => $namaPendamping,
                    'tanggal_invoice' => $tanggalInvoice,
                    'total_tagihan' => $totalTagihan,
                    'status_sihalal' => $statusSihalal,
                    'status_coe' => $statusCoe,
                    'status_coe_provided' => $statusCoeRaw !== null,
                    'tgl_masuk_lp3h' => $tglMasukLp3h,
                    'jumlah_masuk_lp3h' => $jumlahMasukLp3h,
                    'jumlah_sh' => $jumlahSh,
                ];
            }
        } finally {
            fclose($handle);
        }

        if ($recordsToPersist !== []) {
            DB::transaction(function () use ($recordsToPersist, &$importedCount, &$updatedCount): void {
                foreach ($recordsToPersist as $record) {
                    $existing = KeuanganTagihan::query()
                        ->where('nomor_invoice', $record['nomor_invoice'])
                        ->where('nama_pu', $record['nama_pu'])
                        ->first();
                    $resolvedStatusCoe = $record['status_coe_provided']
                        ? $record['status_coe']
                        : ($existing?->status_coe ?? 'Pengajuan');

                    $attributes = [
                        'tanggal_invoice' => $record['tanggal_invoice'],
                        'nama_pendamping' => $record['nama_pendamping'] ?: ($existing?->nama_pendamping ?? 'Pendamping LP3H'),
                        'total_tagihan' => $record['total_tagihan'],
                        'status_sihalal' => $record['status_sihalal'],
                        'status_coe' => $resolvedStatusCoe,
                        'tanggal_masuk_lp3h' => $record['status_sihalal'] === 'Terbayar' ? $record['tgl_masuk_lp3h'] : null,
                        'jumlah_masuk_lp3h' => $record['status_sihalal'] === 'Terbayar'
                            ? $record['jumlah_masuk_lp3h']
                            : KeuanganTagihan::estimasiNetLembaga($record['jumlah_sh']),
                        'jumlah_sh' => $record['jumlah_sh'],
                        'tahun' => $record['tanggal_invoice']->year,
                    ];

                    if ($existing) {
                        $existing->update($attributes);
                        $updatedCount++;
                    } else {
                        KeuanganTagihan::create([
                            ...$attributes,
                            'nomor_invoice' => $record['nomor_invoice'],
                            'nama_pu' => $record['nama_pu'],
                            'status_fee_pendamping' => 'Belum Ditransfer',
                            'nominal_fee_pendamping' => KeuanganTagihan::estimasiFeePendamping($record['jumlah_sh']),
                        ]);
                        $importedCount++;
                    }
                }
            });
        }

        if ($headers === null) {
            $errors[] = 'Header CSV tidak ditemukan. Gunakan template CSV LP3H atau file ekspor SiHalal yang didukung.';
        }

        $response = redirect()->route('keuangan.index')->with('success', "Import selesai: {$importedCount} data baru dan {$updatedCount} data diperbarui.");
        if ($errors !== []) {
            $response->with('warning', count($errors).' baris dilewati. Periksa rincian kesalahan di bawah ini.')
                ->with('import_errors', array_slice($errors, 0, 20))
                ->with('import_error_count', count($errors));
        }

        return $response;
    }

    /**
     * Analisis mutasi rekening bank dan cocokkan dengan tagihan 'Pengajuan'
     */
    public function rekonsiliasi(Request $request): RedirectResponse
    {
        $request->validate([
            'file_mutasi' => ['nullable', 'file', 'mimes:csv,txt', 'max:10240'],
            'teks_mutasi' => ['required_without:file_mutasi', 'nullable', 'string', 'max:2000000'],
        ]);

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

            // Nomor invoice membantu identifikasi, tetapi nominal wajib cocok juga.
            foreach ($pendingTagihan as $idx => $tagihan) {
                $nominalSesuai = abs($tagihan->jumlah_masuk_lp3h - $nominal) < 5
                    || abs($tagihan->total_tagihan - $nominal) < 5;
                if (! empty($tagihan->nomor_invoice)
                    && stripos($desc, $tagihan->nomor_invoice) !== false
                    && $nominalSesuai) {
                    $matchedTagihan = $tagihan;
                    $pendingTagihan->forget($idx);
                    break;
                }
            }

            // Prioritas 2: Cocokkan nominal pas kas masuk LP3H (~Rp 22.073 per SH) atau total tagihan
            if (! $matchedTagihan) {
                $candidates = $pendingTagihan->filter(function (KeuanganTagihan $tagihan) use ($nominal): bool {
                    return abs($tagihan->jumlah_masuk_lp3h - $nominal) < 5
                        || abs($tagihan->total_tagihan - $nominal) < 5;
                });

                if ($candidates->count() === 1) {
                    $matchedTagihan = $candidates->first();
                    $pendingTagihan = $pendingTagihan->reject(fn (KeuanganTagihan $tagihan): bool => $tagihan->is($matchedTagihan));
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

        $previewToken = Str::random(64);
        DB::table('finance_reconciliation_previews')->where('expires_at', '<', now()->subDay())->delete();
        DB::table('finance_reconciliation_previews')->insert([
            'user_id' => $request->user()->id,
            'token_hash' => hash('sha256', $previewToken),
            'matches' => json_encode($matches, JSON_THROW_ON_ERROR),
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('keuangan.index')->with([
            'reconcile_matches' => $matches,
            'reconcile_unmatched' => $unmatched,
            'reconcile_preview_token' => $previewToken,
        ]);
    }

    /**
     * Terapkan hasil rekonsiliasi yang disetujui admin
     */
    public function terapkanRekonsiliasi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'preview_token' => ['required', 'string', 'size:64'],
            'selected' => ['nullable', 'array', 'max:500'],
            'selected.*' => ['required', 'integer', 'min:0', 'max:499'],
        ]);

        $appliedCount = DB::transaction(function () use ($request, $validated): int {
            $preview = DB::table('finance_reconciliation_previews')
                ->where('user_id', $request->user()->id)
                ->where('token_hash', hash('sha256', $validated['preview_token']))
                ->whereNull('used_at')
                ->lockForUpdate()
                ->first();

            if (! $preview || now()->greaterThanOrEqualTo(Carbon::parse($preview->expires_at))) {
                abort(422, 'Pratinjau rekonsiliasi tidak valid atau sudah kedaluwarsa.');
            }

            $matches = json_decode($preview->matches, true, 512, JSON_THROW_ON_ERROR);
            $selected = collect($validated['selected'] ?? [])->map(fn ($index) => (int) $index)->unique();
            $applied = 0;

            foreach ($selected as $index) {
                if (! isset($matches[$index])) {
                    abort(422, 'Pilihan rekonsiliasi tidak valid.');
                }

                $item = $matches[$index];
                $tagihan = KeuanganTagihan::query()
                    ->whereKey($item['tagihan_id'])
                    ->where('status_sihalal', 'Pengajuan')
                    ->lockForUpdate()
                    ->first();

                if (! $tagihan) {
                    abort(422, 'Salah satu tagihan telah berubah. Muat ulang dan analisis mutasi kembali.');
                }

                $tagihan->update([
                    'status_sihalal' => 'Terbayar',
                    'status_coe' => 'Terbayar',
                    'tanggal_masuk_lp3h' => $item['tanggal_mutasi'],
                    'jumlah_masuk_lp3h' => $item['nominal_mutasi'],
                ]);
                $applied++;
            }

            DB::table('finance_reconciliation_previews')->where('id', $preview->id)->update([
                'used_at' => now(),
                'updated_at' => now(),
            ]);

            return $applied;
        });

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
                fputcsv($file, array_map(fn ($value) => $this->safeSpreadsheetCell($value), [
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
                ]));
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
        if ($val === null || trim($val) === '') {
            return null;
        }

        $clean = preg_replace('/^(?:Rp|IDR)/i', '', trim($val));
        $clean = str_replace(["\u{FEFF}", ' ', "\t"], '', (string) $clean);
        if ($clean === '' || preg_match('/^\d+(?:[.,]\d+)*$/', $clean) !== 1) {
            return null;
        }

        $lastComma = strrpos($clean, ',');
        $lastDot = strrpos($clean, '.');
        if ($lastComma !== false && $lastDot !== false) {
            $decimalSeparator = $lastComma > $lastDot ? ',' : '.';
            $decimalLength = strlen($clean) - max($lastComma, $lastDot) - 1;
            if ($decimalLength > 0 && $decimalLength <= 2) {
                $thousandsSeparator = $decimalSeparator === ',' ? '.' : ',';
                $clean = str_replace($thousandsSeparator, '', $clean);
                $clean = str_replace($decimalSeparator, '.', $clean);
            } elseif ($decimalLength === 3) {
                $clean = str_replace([',', '.'], '', $clean);
            } else {
                return null;
            }
        } elseif ($lastComma !== false || $lastDot !== false) {
            $separator = $lastComma !== false ? ',' : '.';
            $parts = explode($separator, $clean);
            $lastPartLength = strlen((string) end($parts));
            $isThousandsGrouping = count($parts) > 1
                && strlen((string) reset($parts)) <= 3
                && strlen((string) reset($parts)) > 0
                && count(array_filter(array_slice($parts, 1), fn (string $part): bool => strlen($part) === 3)) === count($parts) - 1;

            if ($isThousandsGrouping || $lastPartLength === 3) {
                $clean = str_replace($separator, '', $clean);
            } elseif ($lastPartLength > 0 && $lastPartLength <= 2) {
                $clean = str_replace($separator, '.', $clean);
            } else {
                return null;
            }
        }

        return is_numeric($clean) ? (float) $clean : null;
    }

    private function parseDate(?string $val): ?Carbon
    {
        if ($val === null || trim($val) === '') {
            return null;
        }

        $value = trim($val);
        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'd.m.Y', 'Y-m-d H:i:s', 'Y-m-d\\TH:i:s'] as $format) {
            $date = \DateTimeImmutable::createFromFormat('!'.$format, $value);
            $errors = \DateTimeImmutable::getLastErrors();
            if ($date !== false && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))) {
                return Carbon::instance($date);
            }
        }

        return null;
    }

    private function parsePaymentStatus(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return 'Pengajuan';
        }

        $normalized = mb_strtolower(trim($value));
        if (str_contains($normalized, 'terbayar') || str_contains($normalized, 'lunas')) {
            return 'Terbayar';
        }
        if (str_contains($normalized, 'pengajuan') || str_contains($normalized, 'belum')) {
            return 'Pengajuan';
        }

        return null;
    }

    private function safeSpreadsheetCell(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        return preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1 ? "'".$value : $value;
    }
}
