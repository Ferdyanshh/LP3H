<div>
    <!-- Do what you can, with what you have, where you are. - Theodore Roosevelt -->
</div>
@extends('layouts.app')

@section('title', 'Profil Saya - LP3H')

@section('content')
<main class="container mx-auto px-6 py-12 max-w-4xl">
    <div class="mb-8">
        <a href="{{ route('dashboard') }}" class="text-purple-700 hover:underline">← Kembali ke dashboard</a>
        <h1 class="mt-4 text-3xl font-bold text-gray-900">Profil Saya</h1>
        <p class="mt-2 text-gray-600">Role akun: <span class="font-semibold">{{ $user->roleLabel() }}</span></p>
    </div>

    <section class="bg-white rounded-xl shadow p-8 mb-8">
        <h2 class="text-xl font-semibold mb-6">Informasi akun</h2>
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf @method('PUT')
            <div class="grid gap-5 md:grid-cols-2">
                @foreach ([
                    'name' => ['Nama lengkap', $user->name],
                    'email' => ['Email', $user->email],
                    'no_telp' => ['Nomor telepon', $user->no_telp],
                    'alamat' => ['Alamat', $user->alamat],
                    'pendidikan_terakhir' => ['Pendidikan terakhir', $user->pendidikan_terakhir],
                    'pekerjaan' => ['Pekerjaan', $user->pekerjaan],
                ] as $field => [$label, $value])
                    <div>
                        <label for="{{ $field }}" class="block text-sm text-gray-600 mb-2">{{ $label }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $value) }}" @required($field === 'name' || $field === 'email')
                               @if ($field === 'email') type="email" autocomplete="email" @else type="text" @endif
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                        @error($field) <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>
            <p class="mt-5 text-sm text-gray-500">Jika email diubah, pemberitahuan akun selanjutnya dikirim ke email baru.</p>
            <button class="mt-6 px-6 py-3 bg-purple-700 text-white rounded-lg hover:bg-purple-800">Simpan profil</button>
        </form>
    </section>

    <section class="bg-white rounded-xl shadow p-8">
        <h2 class="text-xl font-semibold mb-2">Ganti password</h2>
        <p class="text-gray-600 mb-6">Masukkan password saat ini untuk mengonfirmasi perubahan.</p>
        <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label for="current_password" class="block text-sm text-gray-600 mb-2">Password saat ini</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                @error('current_password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="password" class="block text-sm text-gray-600 mb-2">Password baru</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm text-gray-600 mb-2">Ulangi password baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                </div>
            </div>
            <button class="px-6 py-3 bg-purple-700 text-white rounded-lg hover:bg-purple-800">Perbarui password</button>
        </form>
    </section>
</main>
@endsection
