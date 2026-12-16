@extends('layouts.guest')

@section('title', 'Lupa Password - LP3H')

@section('content')
<div class="container mx-auto px-8 py-20">
    <div class="max-w-xl mx-auto bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-3">Lupa password?</h1>
        <p class="text-gray-600 mb-6">Masukkan email akun Anda. Jika terdaftar, kode OTP akan dikirim untuk memverifikasi permintaan reset password.</p>
        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <label for="email" class="block text-sm text-gray-600 mb-2">Email terdaftar</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="w-full px-4 py-3 border-2 border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-600">
            @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            <button type="submit" class="w-full mt-6 px-6 py-3 bg-purple-700 text-white rounded-full hover:bg-purple-800 font-medium">Kirim kode OTP</button>
        </form>
        <p class="mt-5 text-sm text-gray-600">Lupa email atau tidak bisa membukanya? Hubungi Super Admin LP3H untuk verifikasi dan pemulihan akun.</p>
        <a href="{{ route('login') }}" class="inline-block mt-4 text-purple-700 hover:underline">Kembali ke login</a>
    </div>
</div>
@endsection
