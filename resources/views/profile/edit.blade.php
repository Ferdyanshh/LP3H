@extends('layouts.app')

@section('title', 'Profil Saya - LP3H')

@section('content')
<main class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
    <div class="mb-8">
        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-purple-700 hover:text-purple-900">← Kembali ke dashboard</a>
        <h1 class="mt-4 text-3xl font-bold tracking-tight text-gray-900">Profil Saya</h1>
        <p class="mt-2 text-gray-600">Role akun: <span class="font-semibold">{{ $user->roleLabel() }}</span></p>
    </div>

    <section class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h2 class="text-xl font-semibold text-gray-900">Informasi akun</h2>
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6">
            @csrf
            @method('PUT')

            <div class="mb-7 flex flex-col gap-5 rounded-xl bg-gray-50 p-4 sm:flex-row sm:items-center">
                @if ($user->profile_photo_path)
                    <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="Foto profil {{ $user->name }}" class="h-20 w-20 shrink-0 rounded-full border border-gray-200 object-cover">
                @else
                    <span class="grid h-20 w-20 shrink-0 place-items-center rounded-full bg-purple-100 text-2xl font-bold text-purple-800" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                @endif
                <div class="min-w-0 flex-1">
                    <label for="profile_photo" class="block text-sm font-semibold text-gray-800">Foto profil</label>
                    <input id="profile_photo" name="profile_photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           class="mt-2 block w-full text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-purple-100 file:px-4 file:py-2 file:font-semibold file:text-purple-800 hover:file:bg-purple-200">
                    <p class="mt-2 text-xs text-gray-500">JPG, PNG, atau WebP; maksimal 2 MB dan 2000 × 2000 piksel.</p>
                    @error('profile_photo') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    @if ($user->profile_photo_path)
                        <label class="mt-3 inline-flex items-center gap-2 text-sm text-gray-600">
                            <input type="checkbox" name="remove_profile_photo" value="1" @checked(old('remove_profile_photo')) class="rounded border-gray-300 text-purple-700 focus:ring-purple-500">
                            Hapus foto profil saat disimpan
                        </label>
                    @endif
                </div>
            </div>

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
                        <label for="{{ $field }}" class="mb-2 block text-sm font-medium text-gray-600">{{ $label }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $value) }}" @required($field === 'name' || $field === 'email')
                               @if ($field === 'email') type="email" autocomplete="email" @else type="text" @endif
                               class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition focus:border-purple-600 focus:ring-4 focus:ring-purple-100">
                        @error($field) <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>

            <p class="mt-5 text-sm text-gray-500">Jika email diubah, verifikasi ulang diperlukan sebelum memakai sistem.</p>
            <button type="submit" class="mt-6 rounded-lg bg-purple-700 px-6 py-3 font-semibold text-white transition hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-200">Simpan profil</button>
        </form>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h2 class="text-xl font-semibold text-gray-900">Ganti password</h2>
        <p class="mb-6 mt-2 text-gray-600">Masukkan password saat ini untuk mengonfirmasi perubahan.</p>
        <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="current_password" class="mb-2 block text-sm font-medium text-gray-600">Password saat ini</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password" required class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('current_password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-gray-600">Password baru</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required class="w-full rounded-lg border border-gray-300 px-4 py-3">
                    @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium text-gray-600">Ulangi password baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required class="w-full rounded-lg border border-gray-300 px-4 py-3">
                </div>
            </div>
            <button type="submit" class="rounded-lg bg-purple-700 px-6 py-3 font-semibold text-white transition hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-200">Perbarui password</button>
        </form>
    </section>
</main>
@endsection
