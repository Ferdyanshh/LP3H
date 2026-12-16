@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mx-auto px-8 py-20">

    <div class="bg-white rounded-xl shadow-2xl p-10 mb-10">
        <div class="flex items-center gap-8">
            <div class="w-24 h-24 bg-purple-600 text-white rounded-full flex items-center justify-center text-3xl font-semibold">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h1 class="text-4xl font-extrabold text-gray-900 mb-3">Selamat Datang, {{ $user->name }}!</h1>
                <p class="text-xl text-gray-700">Kami senang Anda bergabung dengan kami. Semoga pelatihan ini bermanfaat untuk Anda.</p>
            </div>
        </div>
    </div>

    @if ($systemSummary)
        <section class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10" aria-label="Ringkasan sistem">
            <article class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-600">
                <p class="text-sm text-gray-500">Total pengguna</p>
                <p class="mt-2 text-3xl font-bold text-gray-900">{{ $systemSummary['pengguna'] }}</p>
            </article>
            <article class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-indigo-600">
                <p class="text-sm text-gray-500">Akun admin</p>
                <p class="mt-2 text-3xl font-bold text-gray-900">{{ $systemSummary['admin'] }}</p>
            </article>
        </section>
        <a href="{{ route('admin.pengguna.index') }}" class="inline-flex mb-10 px-5 py-3 rounded-lg bg-purple-700 text-white hover:bg-purple-800">Kelola pengguna dan role</a>
    @endif

    @if ($trainingSummary)
        <section class="mb-10">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Ringkasan pelatihan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <article class="bg-white rounded-xl shadow-lg p-6"><p class="text-sm text-gray-500">Peserta</p><p class="mt-2 text-3xl font-bold">{{ $trainingSummary['peserta'] }}</p></article>
                <article class="bg-white rounded-xl shadow-lg p-6"><p class="text-sm text-gray-500">Tugas menunggu penilaian</p><p class="mt-2 text-3xl font-bold">{{ $trainingSummary['tugas_menunggu'] }}</p></article>
                <article class="bg-white rounded-xl shadow-lg p-6"><p class="text-sm text-gray-500">Jadwal</p><p class="mt-2 text-3xl font-bold">{{ $trainingSummary['jadwal'] }}</p></article>
            </div>
            <div class="flex flex-wrap gap-3 mt-5">
                <a href="{{ route('evaluasi') }}" class="px-4 py-2 rounded-lg bg-purple-700 text-white">Lihat evaluasi</a>
                <a href="{{ route('penilaian') }}" class="px-4 py-2 rounded-lg bg-purple-700 text-white">Nilai tugas</a>
                <a href="{{ route('jadwal') }}" class="px-4 py-2 rounded-lg border border-purple-700 text-purple-700">Kelola jadwal</a>
            </div>
        </section>
    @endif

    @if ($financeSummary)
        <section class="mb-10">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Ringkasan keuangan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <article class="bg-white rounded-xl shadow-lg p-6"><p class="text-sm text-gray-500">Jumlah tagihan</p><p class="mt-2 text-3xl font-bold">{{ $financeSummary['tagihan'] }}</p></article>
                <article class="bg-white rounded-xl shadow-lg p-6"><p class="text-sm text-gray-500">Pengajuan</p><p class="mt-2 text-3xl font-bold">{{ $financeSummary['pengajuan'] }}</p></article>
                <article class="bg-white rounded-xl shadow-lg p-6"><p class="text-sm text-gray-500">Terbayar</p><p class="mt-2 text-3xl font-bold">{{ $financeSummary['terbayar'] }}</p></article>
                <article class="bg-white rounded-xl shadow-lg p-6"><p class="text-sm text-gray-500">Total nilai tagihan</p><p class="mt-2 text-2xl font-bold">Rp {{ number_format($financeSummary['total'], 0, ',', '.') }}</p></article>
            </div>
            <a href="{{ route('keuangan.index') }}" class="inline-flex mt-5 px-5 py-3 rounded-lg bg-purple-700 text-white hover:bg-purple-800">Buka manajemen keuangan</a>
        </section>
    @endif

    @unless ($user->isAdmin())
        <section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10" aria-label="Hasil tes peserta">
            @foreach ([
                ['label' => 'Pre-Test', 'score' => $testResult?->pre_test_score, 'route' => 'pre_test'],
                ['label' => 'Post-Test', 'score' => $testResult?->post_test_score, 'route' => 'post_test'],
            ] as $test)
                <article class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-600">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">{{ $test['label'] }}</h2>
                            <p class="mt-2 text-gray-600">
                                @if ($test['score'] !== null)
                                    Skor: <span class="font-bold text-purple-700">{{ $test['score'] }} / {{ $skorMaks }}</span>
                                @else
                                    Belum dikerjakan
                                @endif
                            </p>
                        </div>
                        <a href="{{ route($test['route']) }}" class="shrink-0 px-4 py-2 rounded-lg bg-purple-700 text-white hover:bg-purple-800 transition">
                            {{ $test['score'] !== null ? 'Ulangi Tes' : 'Mulai Tes' }}
                        </a>
                    </div>
                </article>
            @endforeach
        </section>
    @endunless

    @if ($user->role === \App\Models\User::ROLE_PESERTA || $user->canManageTraining())
    <h2 id="jadwal-pelatihan" class="text-2xl font-semibold text-gray-800 mb-4">Jadwal Pelatihan</h2>
    <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
        <table class="min-w-full table-auto">
            <thead class="bg-purple-700 text-white">
                <tr>
                    <th class="border p-4 text-left">Tanggal</th>
                    <th class="border p-4 text-left">Waktu</th>
                    <th class="border p-4 text-left">Kegiatan</th>
                    <th class="border p-4 text-left">PIC/Narasumber</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jadwalList as $jadwal)
                    <tr class="border-b">
                        <td class="border p-4">{{ $jadwal->tanggal->format('Y-m-d') }}</td>
                        <td class="border p-4">{{ $jadwal->waktu }}</td>
                        <td class="border p-4">{{ $jadwal->kegiatan }}</td>
                        <td class="border p-4">{{ $jadwal->pic_narasumber }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="border p-4 text-center text-gray-500">Belum ada jadwal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif

    @if ($user->role === \App\Models\User::ROLE_PESERTA || $user->canManageTraining())
    <section class="mt-20">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">
            {{ $user->isAdmin() ? 'Daftar Semua Tugas' : 'Daftar Tugas Anda' }}
        </h2>

        @if ($tugasList->isNotEmpty())
            <div class="overflow-x-auto bg-white rounded-xl shadow-lg p-6">
                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b border-gray-300">
                            <th class="p-3 text-left font-semibold text-gray-700">Jenis Tugas</th>
                            <th class="p-3 text-left font-semibold text-gray-700">Status</th>
                            <th class="p-3 text-left font-semibold text-gray-700">Tanggal Submit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tugasList as $tugas)
                            @php
                                $warna = match ($tugas->status) {
                                    'menunggu' => 'text-yellow-600',
                                    'approved' => 'text-green-600',
                                    'rejected' => 'text-red-600',
                                    default => 'text-gray-600',
                                };
                            @endphp
                            <tr class="border-b border-gray-300 hover:bg-gray-50">
                                <td class="p-3">{{ $tugas->jenis_tugas }}</td>
                                <td class="p-3 uppercase font-semibold {{ $warna }}">{{ $tugas->status }}</td>
                                <td class="p-3">{{ $tugas->tanggal_submit?->format('d M Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-600 italic">Anda belum memiliki data tugas.</p>
        @endif
    </section>
    @endif
</div>
@endsection
