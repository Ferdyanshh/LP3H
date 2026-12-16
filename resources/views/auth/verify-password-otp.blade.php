@extends('layouts.guest')

@section('title', 'Verifikasi OTP - LP3H')

@section('content')
<div class="container mx-auto px-4 py-16 sm:px-8 sm:py-20">
    <div class="mx-auto max-w-xl rounded-2xl bg-white p-6 shadow-lg sm:p-8">
        <p class="text-sm font-semibold uppercase tracking-wider text-purple-700">Pemulihan akun</p>
        <h1 class="mb-3 mt-2 text-3xl font-bold text-gray-900">Verifikasi kode OTP</h1>
        <p class="mb-6 text-gray-600">Masukkan kode 6 digit yang dikirim ke email akun, lalu buat password baru. Kode berlaku 10 menit dan hanya dapat dicoba 5 kali.</p>

        @if (session('status'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('status') }}</div>
        @endif

        <form action="{{ route('password.otp.reset') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="code" class="mb-2 block text-sm font-semibold text-gray-700">Kode OTP</label>
                <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" minlength="6" maxlength="6" required autofocus value="{{ old('code') }}" class="w-full rounded-lg border-2 border-gray-300 px-4 py-3 text-center text-2xl tracking-widest focus:border-purple-600 focus:outline-none" aria-describedby="codeHelp">
                <p id="codeHelp" class="mt-2 text-xs text-gray-500">Jangan bagikan kode ini kepada siapa pun.</p>
                @error('code') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-gray-700">Password baru</label>
                <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required class="w-full rounded-lg border-2 border-gray-300 px-4 py-3 focus:border-purple-600 focus:outline-none">
                <p class="mt-2 text-xs text-gray-500">Gunakan minimal 12 karakter.</p>
                @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-gray-700">Ulangi password baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required class="w-full rounded-lg border-2 border-gray-300 px-4 py-3 focus:border-purple-600 focus:outline-none">
            </div>
            <button type="submit" class="w-full rounded-full bg-purple-700 px-6 py-3 font-semibold text-white transition hover:bg-purple-800">Verifikasi dan ubah password</button>
        </form>

        <form action="{{ route('password.otp.resend') }}" method="POST" class="mt-5">
            @csrf
            <button type="submit" class="w-full rounded-full border border-purple-300 px-6 py-3 font-semibold text-purple-700 transition hover:bg-purple-50">Kirim ulang kode</button>
        </form>

        <a href="{{ route('login') }}" class="mt-5 inline-block text-sm text-purple-700 hover:underline">Kembali ke login</a>
    </div>
</div>
@endsection
