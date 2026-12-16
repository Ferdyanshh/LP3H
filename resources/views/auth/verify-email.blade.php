@extends('layouts.app')

@section('title', 'Verifikasi Email - LP3H')

@section('content')
<main class="mx-auto flex min-h-[65vh] max-w-2xl items-center px-4 py-12 sm:px-6">
    <section class="w-full rounded-2xl border border-gray-200 bg-white p-6 shadow-lg sm:p-9">
        <p class="mb-2 text-sm font-semibold uppercase tracking-wide text-purple-700">Keamanan akun</p>
        <h1 class="mb-3 text-2xl font-bold text-gray-900">Verifikasi alamat email</h1>
        @if (app()->environment('local') && str_ends_with(strtolower(auth()->user()->email), '@lp3h.test'))
            <p class="mb-6 leading-relaxed text-gray-600">
                Akun demo lokal <strong class="text-gray-900">{{ auth()->user()->email }}</strong> tidak dapat menerima email.
                Lanjutkan tanpa verifikasi untuk mencoba fitur aplikasi.
            </p>
        @else
            <p class="mb-6 leading-relaxed text-gray-600">
                Buka tautan verifikasi yang dikirim ke <strong class="text-gray-900">{{ auth()->user()->email }}</strong>
                untuk mengaktifkan akses ke sistem pelatihan.
            </p>
        @endif

        @if (session('status'))
            <div class="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif

        @if (app()->environment('local') && str_ends_with(strtolower(auth()->user()->email), '@lp3h.test'))
            <form method="POST" action="{{ route('verification.skip-local-demo') }}">
                @csrf
                <button type="submit" class="rounded-lg bg-purple-700 px-5 py-3 font-semibold text-white hover:bg-purple-800">
                    Lanjutkan tanpa verifikasi (akun demo lokal)
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('verification.send') }}" class="flex flex-col gap-3 sm:flex-row">
                @csrf
                <button type="submit" class="rounded-lg bg-purple-700 px-5 py-3 font-semibold text-white hover:bg-purple-800">
                    Kirim ulang email verifikasi
                </button>
            </form>
        @endif
        <form method="POST" action="{{ route('logout_user') }}" class="mt-3">
            @csrf
            <button type="submit" class="rounded-lg border border-gray-300 px-5 py-3 font-semibold text-gray-700 hover:bg-gray-50">
                Keluar
            </button>
        </form>
    </section>
</main>
@endsection
