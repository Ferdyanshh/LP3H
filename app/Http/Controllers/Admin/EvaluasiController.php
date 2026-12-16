<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EvaluasiController extends Controller
{
    public function __invoke(): View
    {
        $peserta = User::where('role', User::ROLE_PESERTA)
            ->with('testResult')
            ->withCount([
                'testAttempts as pre_attempt_count' => fn (Builder $query): Builder => $query->where('jenis', 'pre'),
                'testAttempts as post_attempt_count' => fn (Builder $query): Builder => $query->where('jenis', 'post'),
            ])
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.evaluasi', [
            'peserta' => $peserta,
            'kkm' => config('soal.kkm'),
            'baseMaxAttempts' => (int) config('soal.max_attempts', 3),
            'maxTotalAttempts' => (int) config('soal.max_total_attempts', 10),
        ]);
    }

    public function grantExtraAttempt(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === User::ROLE_PESERTA, 404);

        $validated = $request->validate([
            'jenis' => ['required', Rule::in(['pre', 'post'])],
            'jumlah' => ['required', 'integer', 'min:1', 'max:7'],
        ]);

        $jenis = $validated['jenis'];
        $field = "{$jenis}_test_extra_attempts";
        $baseMaxAttempts = (int) config('soal.max_attempts', 3);
        $maxTotalAttempts = (int) config('soal.max_total_attempts', 10);
        $jumlah = (int) $validated['jumlah'];

        $granted = DB::transaction(function () use ($user, $field, $baseMaxAttempts, $maxTotalAttempts, $jumlah): bool {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $testResult = $user->testResult()->firstOrCreate(['user_id' => $user->id]);
            $currentTotal = $baseMaxAttempts + (int) $testResult->{$field};

            if ($currentTotal + $jumlah > $maxTotalAttempts) {
                return false;
            }

            $testResult->{$field} = (int) $testResult->{$field} + $jumlah;
            $testResult->save();

            return true;
        });

        if (! $granted) {
            return back()->with('error', "Batas percobaan total adalah {$maxTotalAttempts}. Jumlah tambahan yang diminta melewati batas tersebut.");
        }

        return back()->with('success', "{$jumlah} percobaan tambahan untuk ".($jenis === 'pre' ? 'Pre-Test' : 'Post-Test')." diberikan kepada {$user->name}.");
    }
}
