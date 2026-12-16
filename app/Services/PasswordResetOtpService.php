<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\PasswordResetOtpNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Throwable;

class PasswordResetOtpService
{
    public function send(User $user): bool
    {
        if (app()->environment('production') && config('mail.default') === 'log') {
            Log::critical('Password reset OTP was blocked because the production mailer is configured to log.', ['user_id' => $user->id]);

            return false;
        }

        $code = (string) random_int(100000, 999999);
        $tokenHash = hash_hmac('sha256', $code, (string) config('app.key'));
        $now = now();

        $sent = DB::transaction(function () use ($user, $tokenHash, $now): bool {
            DB::table('password_reset_otps')->insertOrIgnore([
                'email' => $user->email,
                'token_hash' => 'pending',
                'attempts' => 0,
                'expires_at' => $now,
                'last_sent_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $otp = DB::table('password_reset_otps')
                ->where('email', $user->email)
                ->lockForUpdate()
                ->first();

            if ($otp->last_sent_at && now()->lt(Carbon::parse($otp->last_sent_at)->addSeconds(60))) {
                return false;
            }

            DB::table('password_reset_otps')->where('id', $otp->id)->update([
                'token_hash' => $tokenHash,
                'attempts' => 0,
                'expires_at' => now()->addMinutes(10),
                'last_sent_at' => now(),
                'updated_at' => now(),
            ]);

            return true;
        });

        if (! $sent) {
            return false;
        }

        try {
            Notification::route('mail', $user->email)->notify(new PasswordResetOtpNotification($code));
        } catch (Throwable $exception) {
            DB::table('password_reset_otps')
                ->where('email', $user->email)
                ->where('token_hash', $tokenHash)
                ->delete();

            Log::error('Password reset OTP delivery failed.', ['user_id' => $user->id]);

            return false;
        }

        return true;
    }

    public function reset(string $email, string $code, string $password): ?User
    {
        $normalizedEmail = mb_strtolower(trim($email));

        return DB::transaction(function () use ($normalizedEmail, $code, $password): ?User {
            $otp = DB::table('password_reset_otps')
                ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
                ->lockForUpdate()
                ->first();

            if (! $otp || $otp->attempts >= 5 || now()->greaterThanOrEqualTo(Carbon::parse($otp->expires_at))) {
                return null;
            }

            $candidateHash = hash_hmac('sha256', $code, (string) config('app.key'));
            if (! hash_equals($otp->token_hash, $candidateHash)) {
                DB::table('password_reset_otps')->where('id', $otp->id)->increment('attempts');

                return null;
            }

            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
                ->lockForUpdate()
                ->first();

            if (! $user) {
                DB::table('password_reset_otps')->where('id', $otp->id)->delete();

                return null;
            }

            $user->forceFill([
                'password' => $password,
                'remember_token' => Str::random(60),
            ])->save();

            DB::table('password_reset_otps')->where('id', $otp->id)->delete();

            return $user;
        });
    }
}
