@extends('layouts.app')

@section('title', 'Kelola Pengguna - LP3H')

@section('content')
@push('styles')
<style>
    .users-table { min-width: 780px; }
    #editUserDialog::backdrop { background: rgba(17, 24, 39, 0.55); }
</style>
@endpush

<main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-medium text-purple-700 transition hover:text-purple-900">
        <span aria-hidden="true">←</span> Kembali ke dashboard
    </a>

    <header class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-purple-700">Administrasi sistem</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-gray-900">Kelola pengguna</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-gray-600">Atur informasi akun dan hak akses. Verifikasi identitas sebelum membantu pemulihan akun.</p>
        </div>
        <div class="inline-flex w-fit items-center gap-2 rounded-full border border-purple-100 bg-white px-4 py-2 text-sm font-semibold text-purple-800 shadow-sm">
            <span class="h-2 w-2 rounded-full bg-purple-600"></span>
            Super Admin
        </div>
    </header>

    <section class="mt-8 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5" aria-label="Pencarian pengguna">
        <form id="userSearchForm" method="GET" action="{{ route('admin.pengguna.index') }}" class="flex flex-col gap-3 lg:flex-row">
            <label for="userSearch" class="sr-only">Cari nama, email, atau nomor telepon</label>
            <div class="relative min-w-0 flex-1">
                <svg aria-hidden="true" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 transform -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 4.5 4.5"></path>
                </svg>
                <input id="userSearch" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau nomor telepon"
                       class="w-full rounded-xl border border-gray-300 bg-gray-50 py-3 pl-12 pr-4 text-sm text-gray-900 outline-none transition placeholder-gray-400 focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100">
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <label for="perPage" class="sr-only">Jumlah pengguna per halaman</label>
                <select id="perPage" name="per_page" class="rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-700 outline-none focus:border-purple-500 focus:ring-4 focus:ring-purple-100">
                    <option value="10" @selected($perPage === 10)>10 per halaman</option>
                    <option value="20" @selected($perPage === 20)>20 per halaman</option>
                </select>
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-purple-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-200">
                    Cari pengguna
                </button>
            </div>
        </form>
    </section>

    <section class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-labelledby="user-table-title">
        <div class="flex flex-col gap-1 border-b border-gray-200 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 id="user-table-title" class="text-lg font-bold text-gray-900">Daftar pengguna</h2>
                <p class="mt-1 text-sm text-gray-500">Akun peserta dan pengelola LP3H</p>
            </div>
            <p class="text-sm text-gray-600">
                Menampilkan <span class="font-semibold text-gray-900">{{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}</span>
                dari <span class="font-semibold text-gray-900">{{ $users->total() }}</span> pengguna
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="users-table w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Pengguna</th>
                        <th scope="col" class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Hak akses</th>
                        <th scope="col" class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Terakhir login</th>
                        <th scope="col" class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $user)
                        @php
                            $roleClasses = match ($user->role) {
                                \App\Models\User::ROLE_SUPER_ADMIN => 'bg-purple-100 text-purple-800 ring-purple-200',
                                \App\Models\User::ROLE_ADMIN_PELATIHAN => 'bg-blue-50 text-blue-800 ring-blue-200',
                                \App\Models\User::ROLE_ADMIN_KEUANGAN => 'bg-green-50 text-green-800 ring-green-200',
                                default => 'bg-gray-100 text-gray-700 ring-gray-200',
                            };
                        @endphp
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-4">
                                <div class="flex min-w-0 items-center gap-3">
                                    @if ($user->profile_photo_path)
                                        <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="" class="h-11 w-11 shrink-0 rounded-full border border-gray-200 object-cover">
                                    @else
                                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-purple-100 text-sm font-bold text-purple-800" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                    @endif
                                    <span class="min-w-0">
                                        <span class="block truncate font-semibold text-gray-900">{{ $user->name }}</span>
                                        <span class="mt-1 block truncate text-sm text-gray-500">{{ $user->email }}</span>
                                        @if ($user->no_telp)
                                            <span class="mt-0.5 block text-xs text-gray-400">{{ $user->no_telp }}</span>
                                        @endif
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $roleClasses }}">{{ $user->roleLabel() }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($user->last_login_at)
                                    <span class="block text-sm font-medium text-gray-800">{{ $user->last_login_at->format('d M Y') }}</span>
                                    <span class="mt-0.5 block text-xs text-gray-500">{{ $user->last_login_at->format('H:i') }}</span>
                                @else
                                    <span class="text-sm text-gray-400">Belum tercatat</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <button type="button" data-edit-user data-name="{{ $user->name }}" data-email="{{ $user->email }}" data-phone="{{ $user->no_telp }}" data-role="{{ $user->role }}" data-update-url="{{ route('admin.pengguna.update', $user) }}" data-reset-url="{{ route('admin.pengguna.password-reset', $user) }}"
                                            class="rounded-lg border border-purple-200 bg-white px-3.5 py-2 text-sm font-semibold text-purple-800 transition hover:border-purple-400 hover:bg-purple-50 focus:outline-none focus:ring-4 focus:ring-purple-100">Update</button>
                                    <form action="{{ route('admin.pengguna.destroy', $user) }}" method="POST" data-confirm-delete data-user-name="{{ $user->name }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" @disabled(auth()->user()->is($user)) class="rounded-lg border border-red-200 bg-white px-3.5 py-2 text-sm font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-50 focus:outline-none focus:ring-4 focus:ring-red-100 disabled:cursor-not-allowed disabled:opacity-40">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <p class="font-semibold text-gray-800">Pengguna tidak ditemukan</p>
                                <p class="mt-1 text-sm text-gray-500">Coba kata kunci lain atau hapus pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="flex flex-col gap-3 border-t border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-sm text-gray-500">Halaman {{ $users->currentPage() }} dari {{ $users->lastPage() }}</p>
                <div>{{ $users->links() }}</div>
            </div>
        @endif
    </section>
</main>

<dialog id="editUserDialog" class="m-auto w-11/12 max-w-3xl overflow-hidden rounded-2xl border border-gray-200 bg-white p-0 text-gray-900 shadow-2xl" style="max-height: 90vh;">
    <header class="flex items-start justify-between border-b border-gray-200 px-6 py-5 sm:px-7">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-purple-700">Pengaturan akun</p>
            <h2 class="mt-1 text-xl font-bold text-gray-900">Perbarui pengguna</h2>
            <p class="mt-1 text-sm text-gray-500">Perubahan role langsung mengubah hak akses akun.</p>
        </div>
        <button type="button" data-close-dialog aria-label="Tutup" class="grid h-9 w-9 place-items-center rounded-lg text-xl text-gray-500 transition hover:bg-gray-100 hover:text-gray-900">&times;</button>
    </header>

    <div class="space-y-6 overflow-y-auto px-6 py-6 sm:px-7" style="max-height: 65vh;">
        <form id="editUserForm" method="POST" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="editName" class="mb-2 block text-sm font-semibold text-gray-700">Nama pengguna</label>
                    <input id="editName" name="name" required maxlength="255" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100">
                </div>
                <div>
                    <label for="editPhone" class="mb-2 block text-sm font-semibold text-gray-700">Nomor telepon</label>
                    <input id="editPhone" name="no_telp" maxlength="20" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100">
                </div>
                <div>
                    <label for="editEmail" class="mb-2 block text-sm font-semibold text-gray-700">Email akun</label>
                    <input id="editEmail" name="email" type="email" required maxlength="255" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100">
                </div>
                <div>
                    <label for="editRole" class="mb-2 block text-sm font-semibold text-gray-700">Role</label>
                    <select id="editRole" name="role" required class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100">
                        @foreach (\App\Models\User::ROLES as $role => $label)
                            <option value="{{ $role }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>

        <section class="rounded-xl border border-yellow-200 bg-yellow-50 p-4 sm:flex sm:items-center sm:justify-between sm:gap-5">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Keamanan akun</h3>
                <p class="mt-1 text-sm leading-5 text-gray-600">Verifikasi identitas sebelum mengganti email. Password baru dibuat user melalui tautan reset.</p>
            </div>
            <form id="resetPasswordForm" method="POST" class="mt-4 shrink-0 sm:mt-0">
                @csrf
                <button class="w-full rounded-lg border border-purple-300 bg-white px-4 py-2.5 text-sm font-semibold text-purple-800 transition hover:bg-purple-50 sm:w-auto">Kirim kode OTP reset</button>
            </form>
        </section>
    </div>

    <footer class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 sm:flex-row sm:justify-end sm:px-7">
        <button type="button" data-close-dialog class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">Batal</button>
        <button type="submit" form="editUserForm" class="rounded-lg bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-200">Simpan perubahan</button>
    </footer>
</dialog>

@push('scripts')
<script>
    (function () {
        const dialog = document.getElementById('editUserDialog');
        const editForm = document.getElementById('editUserForm');
        const resetForm = document.getElementById('resetPasswordForm');
        const perPage = document.getElementById('perPage');
        const searchForm = document.getElementById('userSearchForm');

        document.querySelectorAll('[data-edit-user]').forEach((button) => {
            button.addEventListener('click', () => {
                editForm.action = button.dataset.updateUrl;
                resetForm.action = button.dataset.resetUrl;
                document.getElementById('editName').value = button.dataset.name;
                document.getElementById('editEmail').value = button.dataset.email;
                document.getElementById('editPhone').value = button.dataset.phone;
                document.getElementById('editRole').value = button.dataset.role;
                dialog.showModal();
            });
        });

        document.querySelectorAll('[data-close-dialog]').forEach((button) => {
            button.addEventListener('click', () => dialog.close());
        });

        document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!window.confirm(`Hapus akun ${form.dataset.userName}? Tindakan ini tidak dapat dibatalkan.`)) {
                    event.preventDefault();
                }
            });
        });

        perPage.addEventListener('change', () => searchForm.requestSubmit());

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });
    })();
</script>
@endpush
@endsection
