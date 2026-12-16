<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class EmailVerificationController extends Controller
{
    public function notice(): View
    {
        return view('auth.verify-email');
    }

    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()->route('dashboard')->with('success', 'Email berhasil diverifikasi.');
    }

    public function skipLocalDemo(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            app()->environment('local')
                && $user instanceof User
                && str_ends_with(strtolower($user->email), '@lp3h.test'),
            404
        );

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        return redirect()->route('dashboard')->with('success', 'Verifikasi dilewati untuk akun demo lokal.');
    }

    public function resend(Request $request): RedirectResponse
    {
        try {
            $request->user()->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            Log::error('Email verification delivery failed.', ['user_id' => $request->user()->id]);

            return back()->with('danger', 'Email verifikasi belum dapat dikirim. Hubungi administrator atau coba lagi nanti.');
        }

        return back()->with('status', 'Email verifikasi telah dikirim. Periksa inbox dan folder spam.');
    }
}
