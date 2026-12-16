<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class UserProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'alamat' => ['nullable', 'string', 'max:255'],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'pendidikan_terakhir' => ['nullable', 'string', 'max:100'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=2000,max_height=2000'],
            'remove_profile_photo' => ['nullable', 'boolean'],
        ]);

        $uploadedPhoto = $data['profile_photo'] ?? null;
        $removeProfilePhoto = (bool) ($data['remove_profile_photo'] ?? false);
        unset($data['profile_photo'], $data['remove_profile_photo']);

        $oldPhotoPath = $user->profile_photo_path;
        $newPhotoPath = null;

        if ($uploadedPhoto !== null) {
            $newPhotoPath = $uploadedPhoto->store('profile-photos', 'public');

            if (! $newPhotoPath) {
                return back()->withErrors(['profile_photo' => 'Foto profil gagal disimpan. Silakan coba lagi.'])->withInput();
            }

            $data['profile_photo_path'] = $newPhotoPath;
        } elseif ($removeProfilePhoto) {
            $data['profile_photo_path'] = null;
        }

        if ($data['email'] !== $user->email) {
            $data['email_verified_at'] = null;
        }

        $user->forceFill($data)->save();

        if (($newPhotoPath !== null || $removeProfilePhoto) && is_string($oldPhotoPath) && str_starts_with($oldPhotoPath, 'profile-photos/')) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        if (array_key_exists('email_verified_at', $data)) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable $exception) {
                Log::error('Email verification delivery failed.', ['user_id' => $user->id]);
            }
        }

        return back()->with('success', array_key_exists('email_verified_at', $data)
            ? 'Profil diperbarui. Verifikasi alamat email baru sebelum menggunakan sistem.'
            : 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', PasswordRule::min(12), 'confirmed'],
        ]);

        $request->user()->forceFill(['password' => Hash::make($data['password'])])->save();

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
