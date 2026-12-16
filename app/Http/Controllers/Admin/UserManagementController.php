<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PasswordResetOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = $request->integer('per_page', 10);
        if (! in_array($perPage, [10, 20], true)) {
            $perPage = 10;
        }

        $users = User::query()
            ->when($request->filled('q'), function ($query) use ($request): void {
                $search = $request->string('q')->trim()->toString();
                $query->where(function ($userQuery) use ($search): void {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_telp', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.pengguna.index', [
            'users' => $users,
            'perPage' => $perPage,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        if ($request->user()->is($user) && $data['role'] !== $user->role) {
            return back()->withErrors(['role' => 'Role akun yang sedang digunakan tidak dapat diubah dari halaman ini.']);
        }

        if ($user->isSuperAdmin() && $data['role'] !== User::ROLE_SUPER_ADMIN
            && User::where('role', User::ROLE_SUPER_ADMIN)->count() <= 1) {
            return back()->withErrors(['role' => 'Sistem harus memiliki minimal satu Super Admin.']);
        }

        if (! $user->isSuperAdmin() && $data['role'] === User::ROLE_SUPER_ADMIN
            && User::where('role', User::ROLE_SUPER_ADMIN)->exists()) {
            return back()->withErrors(['role' => 'Sistem hanya memiliki satu akun Super Admin.']);
        }

        $emailChanged = $data['email'] !== $user->email;
        if ($emailChanged) {
            $data['email_verified_at'] = null;
        }

        $user->forceFill($data)->save();

        if ($emailChanged) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable $exception) {
                Log::error('Email verification delivery failed.', ['user_id' => $user->id]);
            }
        }

        return back()->with('success', $emailChanged
            ? 'Data akun diperbarui. Email verifikasi telah dikirim ke alamat baru.'
            : 'Data akun berhasil diperbarui.');
    }

    public function sendPasswordResetLink(User $user, PasswordResetOtpService $passwordResetOtp): RedirectResponse
    {
        $sent = $passwordResetOtp->send($user);

        return back()->with(
            $sent ? 'success' : 'warning',
            $sent
                ? "Kode OTP reset password dikirim ke {$user->email}."
                : 'Kode belum dikirim. Pastikan konfigurasi email benar dan jeda kirim ulang sudah lewat.'
        );
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->withErrors(['user' => 'Akun yang sedang digunakan tidak dapat dihapus.']);
        }

        if ($user->isSuperAdmin() && User::where('role', User::ROLE_SUPER_ADMIN)->count() <= 1) {
            return back()->withErrors(['user' => 'Super Admin terakhir tidak dapat dihapus.']);
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Akun {$name} berhasil dihapus.");
    }
}
