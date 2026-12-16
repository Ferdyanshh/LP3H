@extends('layouts.guest')

@section('title', 'Atur Password Baru - LP3H')

@section('content')
<div class="container mx-auto px-8 py-20">
    <div class="max-w-xl mx-auto bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-3">Atur password baru</h1>
        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="mb-5">
                <label for="email" class="block text-sm text-gray-600 mb-2">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-md">
                @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="mb-5">
                <label for="password" class="block text-sm text-gray-600 mb-2">Password baru</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-md">
                @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="mb-5">
                <label for="password_confirmation" class="block text-sm text-gray-600 mb-2">Ulangi password baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-md">
            </div>
            <button type="submit" class="w-full px-6 py-3 bg-purple-700 text-white rounded-full hover:bg-purple-800 font-medium">Simpan password baru</button>
        </form>
    </div>
</div>
@endsection
