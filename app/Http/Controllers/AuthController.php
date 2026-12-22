<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PasswordResetOtpService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showLinkRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetOtp(Request $request, PasswordResetOtpService $passwordResetOtp): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'string'],
        ]);
        $email = mb_strtolower(trim($data['email']));
        $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user) {
            $passwordResetOtp->send($user);
        }

        $request->session()->put('password_reset.email', $email);
        $request->session()->regenerate();

        return redirect()->route('password.otp.form')->with('status', 'Jika email terdaftar, kode OTP akan dikirim. Periksa inbox dan folder spam.');
    }

    public function showOtpForm(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('password_reset.email')) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-password-otp', ['email' => $request->session()->get('password_reset.email')]);
    }

    public function resendResetOtp(Request $request, PasswordResetOtpService $passwordResetOtp): RedirectResponse
    {
        $email = $request->session()->get('password_reset.email');
        if (is_string($email)) {
            $user = User::query()->whereRaw('LOWER(email) = ?', [mb_strtolower($email)])->first();
            if ($user) {
                $passwordResetOtp->send($user);
            }
        }

        return back()->with('status', 'Jika email terdaftar dan jeda kirim ulang sudah lewat, kode OTP baru akan dikirim.');
    }

    public function resetPasswordWithOtp(Request $request, PasswordResetOtpService $passwordResetOtp): RedirectResponse
    {
        $email = $request->session()->get('password_reset.email');
        if (! is_string($email)) {
            return redirect()->route('password.request');
        }

        $data = $request->validate([
            'code' => 'required|digits:6',
            'password' => 'required|string|min:12|confirmed',
        ]);

        $user = $passwordResetOtp->reset($email, $data['code'], $data['password']);

        if (! $user) {
            return back()->withErrors(['code' => 'Kode OTP tidak valid, kedaluwarsa, atau sudah melewati batas percobaan.'])->withInput($request->except(['password', 'password_confirmation']));
        }

        $request->session()->forget('password_reset.email');
        event(new PasswordReset($user));

        return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan masuk dengan password baru.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $request->user()->forceFill(['last_login_at' => now()])->save();

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput($request->only('email'))
            ->with('danger', 'Email atau password salah.');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_telp' => ['required', 'string', 'max:20'],
            'pendidikan_terakhir' => ['required', 'string', 'max:100'],
            'pekerjaan' => ['required', 'string', 'max:100'],
            'ktp' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $ktpPath = $request->file('ktp')->store('ktp', 'local');

        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'alamat' => $data['alamat'],
            'no_telp' => $data['no_telp'],
            'pendidikan_terakhir' => $data['pendidikan_terakhir'],
            'pekerjaan' => $data['pekerjaan'],
            'ktp_path' => $ktpPath,
        ]);
        $user->role = 'peserta';
        $user->save();

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $exception) {
            Log::error('Email verification delivery failed.', ['user_id' => $user->id]);
        }

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil. Setelah masuk, verifikasi email untuk membuka sistem pelatihan.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }
}
