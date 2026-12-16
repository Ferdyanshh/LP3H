@extends('layouts.app')

@section('title', 'Manajemen Keuangan & Tagihan BPJPH - LP3H')

@section('content')
<div class="container mx-auto px-4 sm:px-8 py-10">
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-gray-900 text-3xl md:text-4xl font-bold mb-2">Manajemen Keuangan & Tagihan</h1>
            <p class="text-gray-600 text-sm">
                Monitoring pencairan tagihan insentif BPJPH, penerimaan kas lembaga LP3H, dan penyaluran fee pendamping PPH.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            {{-- Tombol Cek Mutasi / Rekonsiliasi Bank --}}
            <button type="button" onclick="openModal('modalRekonsiliasi')" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition" style="background-color: #2563eb; color: #ffffff;">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Rekonsiliasi Mutasi Bank
            </button>

            {{-- Tombol Export CSV --}}
            <a href="{{ route('keuangan.export', request()->query()) }}" class="inline-flex items-center gap-2 bg-gray-700 hover:bg-gray-800 text-white px-4 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export CSV
            </a>

            {{-- Dropdown Tambah Tagihan (Input Manual & Import CSV) --}}
            <div class="relative">
                <button type="button" id="btnDropdownTambah" onclick="toggleTambahDropdown(event)"
                        class="inline-flex items-center gap-2 bg-purple-700 hover:bg-purple-800 text-white px-4 py-2.5 rounded-lg text-sm font-bold shadow-sm transition focus:outline-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Tambah Tagihan</span>
                    <svg class="w-4 h-4 ml-1 transition-transform" id="arrowDropdownTambah" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div id="dropdownTambahMenu" class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50 hidden">
                    <button type="button" onclick="closeTambahDropdown(); openModal('modalCreate');" class="w-full text-left px-4 py-3 hover:bg-purple-50 flex items-start gap-3 transition">
                        <div class="p-2 bg-purple-100 text-purple-700 rounded-lg mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-gray-900">Input Manual</div>
                            <div class="text-[11px] text-gray-500">Isi data tagihan baru secara manual 1 per 1</div>
                        </div>
                    </button>

                    <div class="border-t border-gray-100 my-1"></div>

                    <button type="button" onclick="closeTambahDropdown(); openModal('modalImport');" class="w-full text-left px-4 py-3 hover:bg-green-50 flex items-start gap-3 transition">
                        <div class="p-2 bg-green-100 text-green-700 rounded-lg mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-gray-900">Import CSV</div>
                            <div class="text-[11px] text-gray-500">Tarik & lepas file unduhan spreadsheet SiHalal</div>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if (session('import_error_count'))
        <section class="mb-8 rounded-xl border bg-amber-50 p-5 text-sm text-amber-900" style="border-color: #fcd34d" role="status">
            <h2 class="font-bold">{{ session('import_error_count') }} baris tidak diimpor</h2>
            <p class="mt-1">Perbaiki data pada baris berikut lalu unggah ulang file. Maksimal 20 rincian pertama ditampilkan.</p>
            <ul class="mt-3 list-inside list-disc space-y-1">
                @foreach (session('import_errors', []) as $importError)
                    <li>{{ $importError }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- KPI Overview Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        {{-- Card 1: Total Tagihan Diajukan --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Total Tagihan Diajukan</span>
                <span class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-gray-900 mb-1">
                Rp {{ number_format($totalTagihanRp, 0, ',', '.') }}
            </div>
            <p class="text-xs text-gray-500">
                Total <span class="font-bold text-gray-700">{{ $totalTagihanSh }}</span> Sertifikat Halal (PU)
            </p>
        </div>

        {{-- Card 2: Total Tagihan Cair (BPJPH) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Tagihan Cair BPJPH</span>
                <span class="p-2 bg-green-50 text-green-600 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-green-600 mb-1">
                Rp {{ number_format($totalCairRp, 0, ',', '.') }}
            </div>
            <p class="text-xs text-gray-500">
                <span class="font-bold text-green-700">{{ $totalCairSh }}</span> SH telah berstatus Terbayar
            </p>
        </div>

        {{-- Card 3: Kas Masuk Rekening LP3H --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Kas Masuk LP3H (Net)</span>
                <span class="p-2 bg-purple-50 text-purple-600 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-purple-700 mb-1">
                Rp {{ number_format($kasMasukLp3hRp, 0, ',', '.') }}
            </div>
            <p class="text-xs text-gray-500">
                Fee Lembaga bersih (~Rp 22.073 / SH)
            </p>
        </div>

        {{-- Card 4: Fee Pendamping Belum Ditransfer --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Fee Pendamping Tertunda</span>
                <span class="p-2 bg-amber-50 text-amber-600 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-amber-600 mb-1">
                Rp {{ number_format($feePendampingPendingRp, 0, ',', '.') }}
            </div>
            <p class="text-xs text-gray-500">
                <span class="font-bold text-amber-700">{{ $feePendampingPendingCount }}</span> tagihan cair siap disalurkan
            </p>
        </div>
    </div>

    {{-- Banner Hasil Rekonsiliasi Otomatis (Jika Muncul dari Sesi) --}}
    @if (session('reconcile_matches') || session('reconcile_unmatched'))
        <div class="bg-white rounded-2xl shadow-lg border-2 border-blue-500 p-6 mb-8">
            <div class="flex items-center justify-between pb-3 border-b mb-4">
                <div>
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <span class="p-1.5 bg-blue-100 text-blue-700 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </span>
                        Hasil Analisis Mutasi Bank (Rekonsiliasi Otomatis)
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Sistem mendeteksi transaksi kredit masuk dan mencocokkannya dengan tagihan BPJPH yang masih berstatus <strong>Pengajuan</strong>.
                    </p>
                </div>
                <a href="{{ route('keuangan.index') }}" class="text-xs text-gray-400 hover:text-gray-600 font-bold">&times; Tutup Hasil</a>
            </div>

            @if (!empty(session('reconcile_matches')))
                <form method="POST" action="{{ route('keuangan.rekonsiliasi.terapkan') }}">
                    @csrf
                    <input type="hidden" name="preview_token" value="{{ session('reconcile_preview_token') }}">
                    <div class="overflow-x-auto mb-4">
                        <table class="w-full text-left text-xs text-gray-700">
                            <thead class="bg-blue-50 text-blue-900 font-bold uppercase text-[11px]">
                                <tr>
                                    <th class="px-3 py-2.5 text-center">Pilih</th>
                                    <th class="px-3 py-2.5">Tanggal Mutasi</th>
                                    <th class="px-3 py-2.5">Keterangan Bank</th>
                                    <th class="px-3 py-2.5 text-right">Nominal Masuk</th>
                                    <th class="px-3 py-2.5">Tagihan Cocok (BPJPH)</th>
                                    <th class="px-3 py-2.5">Nama PU & Pendamping</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach (session('reconcile_matches') as $idx => $m)
                                    <tr class="hover:bg-blue-50/50">
                                        <td class="px-3 py-3 text-center">
                                            <input type="checkbox" name="selected[]" value="{{ $idx }}" checked class="w-4 h-4 text-blue-600 rounded">
                                        </td>
                                        <td class="px-3 py-3 font-semibold text-gray-900">
                                            {{ date('d/m/Y', strtotime($m['tanggal_mutasi'])) }}
                                        </td>
                                        <td class="px-3 py-3 text-gray-600 text-[11px] font-mono">
                                            {{ $m['keterangan_bank'] }}
                                        </td>
                                        <td class="px-3 py-3 text-right font-bold text-green-600">
                                            Rp {{ number_format($m['nominal_mutasi'], 0, ',', '.') }}
                                        </td>
                                        <td class="px-3 py-3">
                                            <span class="font-bold text-gray-900 font-mono">{{ $m['nomor_invoice'] }}</span>
                                            <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] bg-purple-100 text-purple-800 font-bold">{{ $m['jumlah_sh'] }} SH</span>
                                        </td>
                                        <td class="px-3 py-3">
                                            <div class="font-semibold text-gray-800">{{ $m['nama_pu'] }}</div>
                                            <div class="text-[10px] text-gray-500">{{ $m['nama_pendamping'] }}</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t">
                        <span class="text-xs text-gray-600">
                            <strong>{{ count(session('reconcile_matches')) }} tagihan cocok</strong> ditemukan dan siap diubah statusnya menjadi <strong class="text-green-600">Terbayar</strong>.
                        </span>
                        <div class="flex gap-2">
                            <a href="{{ route('keuangan.index') }}" class="px-4 py-2 border rounded-lg text-xs font-semibold text-gray-600 hover:bg-gray-50">Batal</a>
                            <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold shadow transition" style="background-color: #2563eb; color: #ffffff;">
                                Terapkan Rekonsiliasi (Otomatis Tandai Terbayar)
                            </button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    @endif

    {{-- Navigasi Tab Utama (Daftar Tagihan vs Rekap Hak Fee Pendamping) --}}
    <div class="flex items-center gap-2 border-b border-gray-200 mb-6">
        <button type="button" onclick="switchView('viewTagihan')" id="tabBtnTagihan"
                class="py-3 px-5 text-sm font-bold border-b-2 border-purple-700 text-purple-700 transition">
            Daftar Tagihan & Invoicing BPJPH
        </button>
        <button type="button" onclick="switchView('viewPendamping')" id="tabBtnPendamping"
                class="py-3 px-5 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition">
            Rekapitulasi Hak Fee Pendamping
        </button>
    </div>

    {{-- VIEW 1: DAFTAR TAGIHAN & INVOICING --}}
    <div id="viewTagihan" class="space-y-6">
        {{-- Tabs Tahun & Toolbar Filter --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            {{-- Tab Pemilihan Tahun --}}
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-gray-200">
                <div class="flex items-center gap-2 overflow-x-auto">
                    <span class="text-xs font-bold text-gray-500 uppercase mr-1">Tahun:</span>
                    <a href="{{ route('keuangan.index', array_merge(request()->query(), ['tahun' => 'all'])) }}"
                       class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $tahunSelected === 'all' ? 'bg-purple-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Semua Tahun
                    </a>
                    @foreach ($daftarTahun as $th)
                        <a href="{{ route('keuangan.index', array_merge(request()->query(), ['tahun' => $th])) }}"
                           class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ (string)$tahunSelected === (string)$th ? 'bg-purple-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Tahun {{ $th }}
                        </a>
                    @endforeach
                </div>

                <div class="text-xs text-gray-500">
                    Menampilkan <span class="font-bold text-gray-800">{{ $tagihans->total() }}</span> data tagihan
                </div>
            </div>

            {{-- Form Filter Detail --}}
            <form method="GET" action="{{ route('keuangan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-4">
                <input type="hidden" name="tahun" value="{{ $tahunSelected }}">

                {{-- Pencarian --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Cari Tagihan / PU / Pendamping</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik nomor invoice atau nama..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none">
                </div>

                {{-- Status SiHalal --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status Pencairan BPJPH</label>
                    <select name="status_sihalal" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-purple-600 outline-none">
                        <option value="">Semua Status</option>
                        <option value="Pengajuan" {{ request('status_sihalal') === 'Pengajuan' ? 'selected' : '' }}>Pengajuan</option>
                        <option value="Terbayar" {{ request('status_sihalal') === 'Terbayar' ? 'selected' : '' }}>Terbayar</option>
                    </select>
                </div>

                {{-- Status Fee Pendamping --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status Fee Pendamping</label>
                    <select name="status_fee" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-purple-600 outline-none">
                        <option value="">Semua Status Fee</option>
                        <option value="Belum Ditransfer" {{ request('status_fee') === 'Belum Ditransfer' ? 'selected' : '' }}>Belum Ditransfer</option>
                        <option value="Sudah Ditransfer" {{ request('status_fee') === 'Sudah Ditransfer' ? 'selected' : '' }}>Sudah Ditransfer</option>
                    </select>
                </div>

                {{-- Tombol Filter --}}
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 bg-purple-700 hover:bg-purple-800 text-white py-2 rounded-lg text-xs font-semibold transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('keuangan.index') }}" class="px-3 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-xs font-semibold transition" title="Reset Filter">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Bulk Action Form & Tabel Tagihan --}}
        <form id="formBulk" method="POST" action="{{ route('keuangan.bulk_update') }}">
            @csrf

            {{-- Floating Toolbar Tindakan Massal (Muncul saat ada item yang dicentang) --}}
            <div id="bulkToolbar" class="bg-purple-900 text-white px-4 py-3 rounded-xl shadow-md mb-4 flex flex-wrap items-center justify-between gap-3 hidden transition-all">
                <div class="flex items-center gap-2 text-xs">
                    <span class="font-bold text-amber-300" id="selectedCount">0</span>
                    <span>tagihan dipilih.</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" name="action" value="set_terbayar" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition" style="background-color: #059669; color: #ffffff;">
                        Tandai Terbayar BPJPH
                    </button>
                    <button type="submit" name="action" value="set_fee_ditransfer" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition" style="background-color: #2563eb; color: #ffffff;">
                        Tandai Fee Ditransfer
                    </button>
                    <button type="submit" name="action" value="set_pengajuan" class="bg-gray-700 hover:bg-gray-800 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                        Kembalikan ke Pengajuan
                    </button>
                    <button type="submit" name="action" value="hapus" onclick="return confirm('Hapus semua tagihan yang dipilih?')" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                        Hapus Terpilih
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-700">
                        <thead class="bg-purple-700 text-white text-[11px] uppercase tracking-wider">
                            <tr>
                                <th class="px-3 py-3 text-center">
                                    <input type="checkbox" id="selectAllCheckbox" onclick="toggleSelectAll(this)" class="w-3.5 h-3.5 rounded text-purple-600 focus:ring-0">
                                </th>
                                <th class="px-3 py-3 text-center">No</th>
                                <th class="px-3 py-3">No. Invoice & Tanggal</th>
                                <th class="px-3 py-3">Nama Pelaku Usaha (PU)</th>
                                <th class="px-3 py-3">Pendamping (PPH)</th>
                                <th class="px-3 py-3 text-center">SH</th>
                                <th class="px-3 py-3 text-right">Total Tagihan</th>
                                <th class="px-3 py-3 text-center">Status BPJPH / SiHalal</th>
                                <th class="px-3 py-3">Pencairan Kas LP3H</th>
                                <th class="px-3 py-3">Fee Pendamping</th>
                                <th class="px-3 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($tagihans as $index => $t)
                                <tr class="hover:bg-purple-50/50 transition">
                                    <td class="px-3 py-3 text-center">
                                        <input type="checkbox" name="ids[]" value="{{ $t->id }}" onchange="updateSelectedCount()" class="item-checkbox w-3.5 h-3.5 rounded text-purple-600 focus:ring-0">
                                    </td>
                                    <td class="px-3 py-3 text-center font-medium text-gray-500">
                                        {{ $tagihans->firstItem() + $index }}
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="font-bold text-gray-900 font-mono text-xs">{{ $t->nomor_invoice }}</span>
                                        <div class="text-[11px] text-gray-500">
                                            {{ $t->tanggal_invoice ? $t->tanggal_invoice->format('d/m/Y') : '-' }}
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 font-semibold text-gray-800">
                                        {{ $t->nama_pu }}
                                    </td>
                                    <td class="px-3 py-3 text-gray-600">
                                        {{ $t->nama_pendamping }}
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800">
                                            {{ $t->jumlah_sh }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-right font-bold text-gray-900">
                                        Rp {{ number_format($t->total_tagihan, 0, ',', '.') }}
                                    </td>
                                    {{-- Status BPJPH --}}
                                    <td class="px-3 py-3 text-center">
                                        <button type="button" onclick="singleToggleStatus({{ $t->id }}, '{{ $t->status_sihalal === 'Terbayar' ? 'Pengajuan' : 'Terbayar' }}')"
                                                title="Klik untuk mengubah status"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold transition shadow-xs cursor-pointer {{ $t->status_sihalal === 'Terbayar' ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-amber-100 text-amber-800 hover:bg-amber-200' }}">
                                            @if ($t->status_sihalal === 'Terbayar')
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Terbayar
                                            @else
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span> Pengajuan
                                            @endif
                                        </button>
                                        <div class="text-[10px] text-gray-400 mt-0.5">Email CoE: {{ $t->status_coe }}</div>
                                    </td>
                                    {{-- Kas Masuk LP3H --}}
                                    <td class="px-3 py-3">
                                        @if ($t->status_sihalal === 'Terbayar')
                                            <div class="font-bold text-purple-700">Rp {{ number_format($t->jumlah_masuk_lp3h, 0, ',', '.') }}</div>
                                            <div class="text-[10px] text-gray-500">
                                                Tgl: {{ $t->tanggal_masuk_lp3h ? $t->tanggal_masuk_lp3h->format('d/m/Y') : '-' }}
                                            </div>
                                        @else
                                            <span class="text-gray-400 italic">Menunggu cair</span>
                                        @endif
                                    </td>
                                    {{-- Fee Pendamping --}}
                                    <td class="px-3 py-3">
                                        <div class="font-semibold text-gray-800">Rp {{ number_format($t->nominal_fee_pendamping, 0, ',', '.') }}</div>
                                        <button type="button" onclick="singleToggleFee({{ $t->id }}, '{{ $t->status_fee_pendamping === 'Sudah Ditransfer' ? 'Belum Ditransfer' : 'Sudah Ditransfer' }}')"
                                                class="text-[10px] font-semibold underline transition {{ $t->status_fee_pendamping === 'Sudah Ditransfer' ? 'text-green-600 hover:text-green-700' : 'text-amber-600 hover:text-amber-700' }}">
                                            {{ $t->status_fee_pendamping }}
                                        </button>
                                    </td>
                                    {{-- Aksi --}}
                                    <td class="px-3 py-3 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button" onclick="openEditModal({{ json_encode($t) }})" class="p-1 text-blue-600 hover:bg-blue-50 rounded" title="Edit Tagihan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </button>
                                            <button type="button" onclick="singleDelete({{ $t->id }}, '{{ $t->nomor_invoice }}')" class="p-1 text-red-600 hover:bg-red-50 rounded" title="Hapus Tagihan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="px-6 py-10 text-center text-gray-500">
                                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 14l6-6m-6 0l6 6m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <p class="font-semibold">Belum ada data tagihan keuangan yang sesuai filter.</p>
                                        <p class="text-xs text-gray-400 mt-1">Gunakan tombol "Import CSV" untuk mengunggah data tagihan atau "Tambah Tagihan" untuk input baru.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($tagihans->hasPages())
                    <div class="px-5 py-4 border-t border-gray-200">
                        {{ $tagihans->links() }}
                    </div>
                @endif
            </div>
        </form>
    </div>

    {{-- VIEW 2: REKAPITULASI HAK FEE PENDAMPING --}}
    <div id="viewPendamping" class="hidden space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-base font-bold text-gray-900 mb-1">Rekapitulasi Penyaluran Fee per Pendamping PPH</h3>
            <p class="text-xs text-gray-500 mb-4">
                Memudahkan admin LP3H memastikan berapa hak insentif masing-masing pendamping yang sudah cair dari BPJPH dan siap disalurkan/ditransfer.
            </p>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-700">
                    <thead class="bg-purple-700 text-white text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3">Nama Pendamping (PPH)</th>
                            <th class="px-4 py-3 text-center">Total Tagihan</th>
                            <th class="px-4 py-3 text-center">Total SH</th>
                            <th class="px-4 py-3 text-right">Total Cair BPJPH</th>
                            <th class="px-4 py-3 text-right">Total Hak Fee</th>
                            <th class="px-4 py-3 text-right">Sudah Ditransfer</th>
                            <th class="px-4 py-3 text-right text-amber-300">Fee Tertunda</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($rekapPendamping as $rp)
                            <tr class="hover:bg-purple-50/50 transition">
                                <td class="px-4 py-3 font-bold text-gray-900">
                                    {{ $rp->nama_pendamping }}
                                </td>
                                <td class="px-4 py-3 text-center font-medium">
                                    {{ $rp->total_invoice }} invoice
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                        {{ $rp->total_sh }} SH
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-green-600">
                                    Rp {{ number_format($rp->total_cair_rp, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-gray-900">
                                    Rp {{ number_format($rp->hak_fee_rp, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right text-green-600 font-semibold">
                                    Rp {{ number_format($rp->fee_ditransfer_rp, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-amber-600">
                                    @if ($rp->fee_tertunda_rp > 0)
                                        Rp {{ number_format($rp->fee_tertunda_rp, 0, ',', '.') }}
                                    @else
                                        <span class="text-green-600 font-normal">Lunas</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada data pendamping.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- FORM TERSEMBUNYI UNTUK SINGLE TOGGLE STATUS --}}
<form id="formSingleStatus" method="POST" action="" class="hidden">
    @csrf
    @method('PATCH')
    <input type="hidden" id="singleStatusVal" name="status_sihalal" value="">
</form>

<form id="formSingleFee" method="POST" action="" class="hidden">
    @csrf
    @method('PATCH')
    <input type="hidden" id="singleFeeVal" name="status_fee_pendamping" value="">
</form>

<form id="formSingleDelete" method="POST" action="" class="hidden">
    @csrf
    @method('DELETE')
</form>

{{-- MODAL TAMBAH TAGIHAN --}}
<div id="modalCreate" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b pb-3">
            <h3 class="text-base font-bold text-gray-900">Tambah Tagihan BPJPH Manual</h3>
            <button type="button" onclick="closeModal('modalCreate')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="{{ route('keuangan.store') }}" class="space-y-3.5 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nomor Invoice *</label>
                    <input type="text" name="nomor_invoice" placeholder="contoh: 20260112699" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Tanggal Invoice *</label>
                    <input type="date" name="tanggal_invoice" value="{{ date('Y-m-d') }}" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Pelaku Usaha (PU) *</label>
                <input type="text" name="nama_pu" placeholder="Nama Pelaku Usaha yang didampingi" required
                       class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Pendamping (PPH) *</label>
                <input type="text" name="nama_pendamping" placeholder="Nama Pendamping Proses Produk Halal" required
                       class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Jumlah SH *</label>
                    <input type="number" id="inputJumlahSh" name="jumlah_sh" value="1" min="1" required
                           oninput="autoHitungNominal(this.value)"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Total Tagihan (Rp)</label>
                    <input type="number" id="inputTotalTagihan" name="total_tagihan" value="175000"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Status di SiHalal *</label>
                    <select name="status_sihalal" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                        <option value="Pengajuan">Pengajuan</option>
                        <option value="Terbayar">Terbayar</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Status di Email CoE *</label>
                    <select name="status_coe" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                        <option value="Pengajuan">Pengajuan</option>
                        <option value="Terbayar">Terbayar</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Tanggal Masuk Rekening LP3H</label>
                    <input type="date" name="tanggal_masuk_lp3h"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Kas Masuk LP3H (Net Rp)</label>
                    <input type="number" id="inputJumlahLp3h" name="jumlah_masuk_lp3h" value="22073"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Status Fee Pendamping *</label>
                    <select name="status_fee_pendamping" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                        <option value="Belum Ditransfer">Belum Ditransfer</option>
                        <option value="Sudah Ditransfer">Sudah Ditransfer</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nominal Fee Pendamping (Rp)</label>
                    <input type="number" id="inputFeePendamping" name="nominal_fee_pendamping" value="150000"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
            </div>

            <div class="pt-3 flex gap-2">
                <button type="button" onclick="closeModal('modalCreate')" class="flex-1 py-2.5 border border-gray-300 rounded-lg font-semibold hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-purple-700 hover:bg-purple-800 text-white rounded-lg font-semibold shadow-sm">Simpan Tagihan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT TAGIHAN --}}
<div id="modalEdit" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b pb-3">
            <h3 class="text-base font-bold text-gray-900">Edit Data Tagihan</h3>
            <button type="button" onclick="closeModal('modalEdit')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="formEdit" method="POST" action="" class="space-y-3.5 text-xs">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nomor Invoice *</label>
                    <input type="text" id="editNomorInvoice" name="nomor_invoice" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Tanggal Invoice *</label>
                    <input type="date" id="editTanggalInvoice" name="tanggal_invoice" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Pelaku Usaha (PU) *</label>
                <input type="text" id="editNamaPu" name="nama_pu" required
                       class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Pendamping (PPH) *</label>
                <input type="text" id="editNamaPendamping" name="nama_pendamping" required
                       class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Jumlah SH *</label>
                    <input type="number" id="editJumlahSh" name="jumlah_sh" min="1" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Total Tagihan (Rp) *</label>
                    <input type="number" id="editTotalTagihan" name="total_tagihan" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Status di SiHalal *</label>
                    <select id="editStatusSihalal" name="status_sihalal" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                        <option value="Pengajuan">Pengajuan</option>
                        <option value="Terbayar">Terbayar</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Status di Email CoE *</label>
                    <select id="editStatusCoe" name="status_coe" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                        <option value="Pengajuan">Pengajuan</option>
                        <option value="Terbayar">Terbayar</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Tanggal Masuk Rekening LP3H</label>
                    <input type="date" id="editTanggalMasukLp3h" name="tanggal_masuk_lp3h"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Kas Masuk LP3H (Net Rp) *</label>
                    <input type="number" id="editJumlahMasukLp3h" name="jumlah_masuk_lp3h" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Status Fee Pendamping *</label>
                    <select id="editStatusFee" name="status_fee_pendamping" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                        <option value="Belum Ditransfer">Belum Ditransfer</option>
                        <option value="Sudah Ditransfer">Sudah Ditransfer</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nominal Fee Pendamping (Rp) *</label>
                    <input type="number" id="editNominalFee" name="nominal_fee_pendamping" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>
            </div>

            <div class="pt-3 flex gap-2">
                <button type="button" onclick="closeModal('modalEdit')" class="flex-1 py-2.5 border border-gray-300 rounded-lg font-semibold hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-purple-700 hover:bg-purple-800 text-white rounded-lg font-semibold shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL IMPORT EXCEL / CSV --}}
<div id="modalImport" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
        <div class="flex items-center justify-between border-b pb-3">
            <h3 class="text-base font-bold text-gray-900">Import Data Tagihan (CSV)</h3>
            <button type="button" onclick="closeModal('modalImport')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3.5 text-xs text-blue-900 space-y-2">
            <p class="font-bold flex items-center gap-1.5">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Format Kompatibel Otomatis:
            </p>
            <p>
                Sistem secara otomatis mendeteksi kolom dari hasil unduhan <strong>Export XLS SiHalal</strong> maupun Google Sheets <strong>"cek rekening LP3H 1"</strong> milik admin.
            </p>
            <p>Nominal seperti <strong>525.000</strong> dan tanggal <strong>09/01/2026</strong> dibaca dengan format Indonesia. Baris yang datanya tidak valid dilewati dan alasannya ditampilkan setelah import.</p>
            <div class="pt-1 flex items-center justify-between border-t border-blue-200/80">
                <span class="text-[11px] text-gray-600">Butuh format contoh?</span>
                <a href="{{ route('keuangan.template') }}" class="inline-flex items-center gap-1 text-purple-700 hover:text-purple-900 font-bold underline text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Unduh Contoh Template CSV
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('keuangan.import') }}" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-gray-700 mb-1.5">Pilih / Tarik File (.CSV / .TXT)</label>
                
                {{-- Interactive Drag & Drop Area --}}
                <div id="dropzoneContainer"
                     class="border-2 border-dashed border-gray-300 hover:border-purple-600 rounded-xl p-6 text-center cursor-pointer bg-gray-50 hover:bg-purple-50 transition duration-200"
                     onclick="document.getElementById('fileInputImport').click()">
                    
                    <input type="file" id="fileInputImport" name="file" accept=".csv, .txt" required class="hidden" onchange="handleFileSelect(this)">

                    <div id="dropzonePrompt" class="space-y-2">
                        <div class="w-12 h-12 bg-purple-100 text-purple-700 rounded-full flex items-center justify-center mx-auto">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                        </div>
                        <p class="font-bold text-gray-800 text-sm">
                            Tarik & Lepaskan file CSV ke sini
                        </p>
                        <p class="text-xs text-gray-500">
                            atau <span class="text-purple-700 font-bold underline">klik untuk mencari file</span> dari komputer
                        </p>
                        <p class="text-[11px] text-gray-400">Format yang didukung: .csv, .txt (Maks 10 MB)</p>
                    </div>

                    {{-- Selected File Display --}}
                    <div id="dropzoneSelected" class="hidden items-center justify-between p-3 bg-white border border-purple-200 rounded-lg text-left">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-green-100 text-green-700 rounded">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div>
                                <div id="selectedFileName" class="font-bold text-gray-900 text-xs">nama_file.csv</div>
                                <div id="selectedFileSize" class="text-[10px] text-gray-500">12 KB</div>
                            </div>
                        </div>
                        <button type="button" onclick="event.stopPropagation(); resetDropzone();" class="text-red-500 hover:text-red-700 text-xs font-semibold px-2 py-1">
                            Ganti File
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-2 flex gap-2">
                <button type="button" onclick="closeModal('modalImport')" class="flex-1 py-2.5 border border-gray-300 rounded-lg font-semibold hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold shadow-sm transition" style="background-color: #059669; color: #ffffff;">Mulai Import Data</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL REKONSILIASI MUTASI BANK --}}
<div id="modalRekonsiliasi" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b pb-3">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Rekonsiliasi Mutasi Bank Otomatis
            </h3>
            <button type="button" onclick="closeModal('modalRekonsiliasi')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-xs text-blue-900 space-y-1">
            <p class="font-bold">Cara Kerja Otomatisasi:</p>
            <p>Unggah file CSV/TXT atau tempel teks mutasi. Sistem mencocokkan transaksi masuk dengan tagihan berstatus <strong>Pengajuan</strong>. Nomor invoice harus disertai nominal yang sesuai; pencocokan nominal otomatis hanya dilakukan bila hasilnya unik.</p>
        </div>

        <form method="POST" action="{{ route('keuangan.rekonsiliasi') }}" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-gray-700 mb-1.5">Unggah / Tarik File Mutasi Bank (.CSV / .TXT)</label>
                
                {{-- Interactive Drag & Drop Area for Rekonsiliasi --}}
                <div id="dropzoneContainerRekonsiliasi"
                     class="border-2 border-dashed border-gray-300 hover:border-blue-600 rounded-xl p-5 text-center cursor-pointer bg-gray-50 hover:bg-blue-50 transition duration-200"
                     onclick="document.getElementById('fileInputRekonsiliasi').click()">
                    
                    <input type="file" id="fileInputRekonsiliasi" name="file_mutasi" accept=".csv, .txt" class="hidden" onchange="handleFileSelectRekonsiliasi(this)">

                    <div id="dropzonePromptRekonsiliasi" class="space-y-1.5">
                        <div class="w-10 h-10 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mx-auto">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                        </div>
                        <p class="font-bold text-gray-800 text-xs">
                            Tarik & Lepaskan file mutasi bank ke sini
                        </p>
                        <p class="text-[11px] text-gray-500">
                            atau <span class="text-blue-700 font-bold underline">klik untuk mencari file</span> dari komputer
                        </p>
                        <p class="text-[10px] text-gray-400">Format yang didukung: .csv, .txt</p>
                    </div>

                    {{-- Selected File Display --}}
                    <div id="dropzoneSelectedRekonsiliasi" class="hidden items-center justify-between p-3 bg-white border border-blue-200 rounded-lg text-left">
                        <div class="flex items-center gap-2.5">
                            <div class="p-2 bg-blue-100 text-blue-700 rounded">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div>
                                <div id="selectedFileNameRekonsiliasi" class="font-bold text-gray-900 text-xs">nama_file.csv</div>
                                <div id="selectedFileSizeRekonsiliasi" class="text-[10px] text-gray-500">12 KB</div>
                            </div>
                        </div>
                        <button type="button" onclick="event.stopPropagation(); resetDropzoneRekonsiliasi();" class="text-red-500 hover:text-red-700 text-xs font-semibold px-2 py-1">
                            Ganti File
                        </button>
                    </div>
                </div>
            </div>

            <div class="text-center text-gray-400 text-xs font-semibold">--- ATAU TEMPEL TEKS MUTASI ---</div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Tempel Baris Teks Mutasi Bank</label>
                <textarea name="teks_mutasi" rows="3" placeholder="Contoh:&#10;15/05/2026, CR, 22073, TRSF CR BPJPH 20260518698&#10;20/05/2026, CR, 44144, TRSF CR BPJPH SEHATI 20260518705"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs font-mono focus:ring-2 focus:ring-blue-600 outline-none"></textarea>
            </div>

            <div class="pt-2 flex gap-2">
                <button type="button" onclick="closeModal('modalRekonsiliasi')" class="flex-1 py-2.5 border border-gray-300 rounded-lg font-semibold hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm transition" style="background-color: #2563eb; color: #ffffff;">Analisis & Cocokkan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function switchView(viewId) {
        const viewTagihan = document.getElementById('viewTagihan');
        const viewPendamping = document.getElementById('viewPendamping');
        const tabBtnTagihan = document.getElementById('tabBtnTagihan');
        const tabBtnPendamping = document.getElementById('tabBtnPendamping');

        if (viewId === 'viewTagihan') {
            viewTagihan.classList.remove('hidden');
            viewPendamping.classList.add('hidden');
            tabBtnTagihan.className = "py-3 px-5 text-sm font-bold border-b-2 border-purple-700 text-purple-700 transition";
            tabBtnPendamping.className = "py-3 px-5 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition";
        } else {
            viewTagihan.classList.add('hidden');
            viewPendamping.classList.remove('hidden');
            tabBtnTagihan.className = "py-3 px-5 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition";
            tabBtnPendamping.className = "py-3 px-5 text-sm font-bold border-b-2 border-purple-700 text-purple-700 transition";
        }
    }

    function autoHitungNominal(sh) {
        const val = parseInt(sh, 10) || 1;
        document.getElementById('inputTotalTagihan').value = val * 175000;
        document.getElementById('inputJumlahLp3h').value = Math.round(val * 22073);
        document.getElementById('inputFeePendamping').value = val * 150000;
    }

    function openEditModal(tagihan) {
        document.getElementById('formEdit').action = "/keuangan/" + tagihan.id;
        document.getElementById('editNomorInvoice').value = tagihan.nomor_invoice;
        document.getElementById('editTanggalInvoice').value = tagihan.tanggal_invoice ? tagihan.tanggal_invoice.substring(0, 10) : '';
        document.getElementById('editNamaPu').value = tagihan.nama_pu;
        document.getElementById('editNamaPendamping').value = tagihan.nama_pendamping;
        document.getElementById('editJumlahSh').value = tagihan.jumlah_sh;
        document.getElementById('editTotalTagihan').value = tagihan.total_tagihan;
        document.getElementById('editStatusSihalal').value = tagihan.status_sihalal;
        document.getElementById('editStatusCoe').value = tagihan.status_coe;
        document.getElementById('editTanggalMasukLp3h').value = tagihan.tanggal_masuk_lp3h ? tagihan.tanggal_masuk_lp3h.substring(0, 10) : '';
        document.getElementById('editJumlahMasukLp3h').value = tagihan.jumlah_masuk_lp3h;
        document.getElementById('editStatusFee').value = tagihan.status_fee_pendamping;
        document.getElementById('editNominalFee').value = tagihan.nominal_fee_pendamping;

        openModal('modalEdit');
    }

    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.item-checkbox');
        checkboxes.forEach(cb => cb.checked = master.checked);
        updateSelectedCount();
    }

    function updateSelectedCount() {
        const selected = document.querySelectorAll('.item-checkbox:checked');
        const toolbar = document.getElementById('bulkToolbar');
        const countText = document.getElementById('selectedCount');

        countText.innerText = selected.length;
        if (selected.length > 0) {
            toolbar.classList.remove('hidden');
        } else {
            toolbar.classList.add('hidden');
        }
    }

    function singleToggleStatus(id, newStatus) {
        const form = document.getElementById('formSingleStatus');
        form.action = "/keuangan/" + id + "/status";
        document.getElementById('singleStatusVal').value = newStatus;
        form.submit();
    }

    function singleToggleFee(id, newStatus) {
        const form = document.getElementById('formSingleFee');
        form.action = "/keuangan/" + id + "/fee-status";
        document.getElementById('singleFeeVal').value = newStatus;
        form.submit();
    }

    function singleDelete(id, nomor) {
        if (confirm("Hapus tagihan invoice " + nomor + "?")) {
            const form = document.getElementById('formSingleDelete');
            form.action = "/keuangan/" + id;
            form.submit();
        }
    }

    /* DROPDOWN TAMBAH TAGIHAN */
    function toggleTambahDropdown(event) {
        event.stopPropagation();
        const menu = document.getElementById('dropdownTambahMenu');
        const arrow = document.getElementById('arrowDropdownTambah');
        if (menu) menu.classList.toggle('hidden');
        if (arrow) arrow.classList.toggle('rotate-180');
    }

    function closeTambahDropdown() {
        const menu = document.getElementById('dropdownTambahMenu');
        const arrow = document.getElementById('arrowDropdownTambah');
        if (menu) menu.classList.add('hidden');
        if (arrow) arrow.classList.remove('rotate-180');
    }

    document.addEventListener('click', function(e) {
        const btn = document.getElementById('btnDropdownTambah');
        const menu = document.getElementById('dropdownTambahMenu');
        if (btn && menu && !btn.contains(e.target) && !menu.contains(e.target)) {
            closeTambahDropdown();
        }
    });

    /* DRAG & DROP DROPZONE IMPORT */
    document.addEventListener('DOMContentLoaded', function() {
        const dropzone = document.getElementById('dropzoneContainer');
        const fileInput = document.getElementById('fileInputImport');

        if (dropzone && fileInput) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('border-purple-600', 'bg-purple-100');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove('border-purple-600', 'bg-purple-100');
                }, false);
            });

            dropzone.addEventListener('drop', function(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files && files.length > 0) {
                    fileInput.files = files;
                    handleFileSelect(fileInput);
                }
            }, false);
        }
    });

    function handleFileSelect(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            document.getElementById('dropzonePrompt').classList.add('hidden');
            const selectedBox = document.getElementById('dropzoneSelected');
            selectedBox.classList.remove('hidden');
            selectedBox.classList.add('flex');
            document.getElementById('selectedFileName').innerText = file.name;
            document.getElementById('selectedFileSize').innerText = (file.size / 1024).toFixed(1) + ' KB';
        }
    }

    function resetDropzone() {
        const fileInput = document.getElementById('fileInputImport');
        if (fileInput) fileInput.value = '';
        document.getElementById('dropzonePrompt').classList.remove('hidden');
        const selectedBox = document.getElementById('dropzoneSelected');
        selectedBox.classList.add('hidden');
        selectedBox.classList.remove('flex');
    }

    /* DRAG & DROP DROPZONE REKONSILIASI */
    document.addEventListener('DOMContentLoaded', function() {
        const dropzoneRekon = document.getElementById('dropzoneContainerRekonsiliasi');
        const fileInputRekon = document.getElementById('fileInputRekonsiliasi');

        if (dropzoneRekon && fileInputRekon) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzoneRekon.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzoneRekon.classList.add('border-blue-600', 'bg-blue-100');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropzoneRekon.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzoneRekon.classList.remove('border-blue-600', 'bg-blue-100');
                }, false);
            });

            dropzoneRekon.addEventListener('drop', function(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files && files.length > 0) {
                    fileInputRekon.files = files;
                    handleFileSelectRekonsiliasi(fileInputRekon);
                }
            }, false);
        }
    });

    function handleFileSelectRekonsiliasi(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            document.getElementById('dropzonePromptRekonsiliasi').classList.add('hidden');
            const selectedBox = document.getElementById('dropzoneSelectedRekonsiliasi');
            selectedBox.classList.remove('hidden');
            selectedBox.classList.add('flex');
            document.getElementById('selectedFileNameRekonsiliasi').innerText = file.name;
            document.getElementById('selectedFileSizeRekonsiliasi').innerText = (file.size / 1024).toFixed(1) + ' KB';
        }
    }

    function resetDropzoneRekonsiliasi() {
        const fileInput = document.getElementById('fileInputRekonsiliasi');
        if (fileInput) fileInput.value = '';
        document.getElementById('dropzonePromptRekonsiliasi').classList.remove('hidden');
        const selectedBox = document.getElementById('dropzoneSelectedRekonsiliasi');
        selectedBox.classList.add('hidden');
        selectedBox.classList.remove('flex');
    }
</script>
@endsection
