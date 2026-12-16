<?php

namespace App\Http\Controllers;

use App\Models\TestAttempt;
use App\Models\TestResult;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TesController extends Controller
{
    public function show(Request $request, string $jenis): View|RedirectResponse
    {
        abort_unless(in_array($jenis, ['pre', 'post'], true), 404);

        $user = $request->user();
        $testResult = $user->testResult;

        if ($jenis === 'post' && $testResult?->pre_test_score === null) {
            return redirect()->route('pre_test')->with('error', 'Selesaikan Pre-Test terlebih dahulu sebelum mengerjakan Post-Test.');
        }

        $soal = config('soal.soal');
        $questionOrder = array_keys($soal);
        shuffle($questionOrder);

        $orderedQuestions = [];
        foreach ($questionOrder as $questionId) {
            $orderedQuestions[$questionId] = $soal[$questionId];
        }

        $baseMaxAttempts = (int) config('soal.max_attempts', 3);
        $extraAttemptsField = "{$jenis}_test_extra_attempts";
        $extraAttempts = (int) ($testResult?->{$extraAttemptsField} ?? 0);
        $maxAttempts = $baseMaxAttempts + $extraAttempts;
        $attempts = $user->testAttempts()
            ->where('jenis', $jenis)
            ->latest()
            ->get();
        $attemptCount = $attempts->count();
        $scoreColumn = $jenis === 'pre' ? 'pre_test_score' : 'post_test_score';

        if ($attemptCount < $maxAttempts) {
            $request->session()->put($this->paperSessionKey($user, $jenis), $questionOrder);
        } else {
            $request->session()->forget($this->paperSessionKey($user, $jenis));
        }

        return view('tes.show', [
            'jenis' => $jenis,
            'label' => $jenis === 'pre' ? 'Pre-Test' : 'Post-Test',
            'soal' => $orderedQuestions,
            'skorMaks' => collect($soal)->sum('poin'),
            'maxAttempts' => $maxAttempts,
            'baseMaxAttempts' => $baseMaxAttempts,
            'attemptCount' => $attemptCount,
            'remainingAttempts' => max(0, $maxAttempts - $attemptCount),
            'bestScore' => $testResult?->{$scoreColumn},
            'attempts' => $attempts,
        ]);
    }

    public function submit(Request $request, string $jenis): JsonResponse
    {
        abort_unless(in_array($jenis, ['pre', 'post'], true), 404);

        $user = $request->user();
        $testResult = $user->testResult;

        if ($jenis === 'post' && $testResult?->pre_test_score === null) {
            return response()->json(['message' => 'Selesaikan Pre-Test terlebih dahulu sebelum mengerjakan Post-Test.'], 422);
        }

        $questionOrder = $request->session()->get($this->paperSessionKey($user, $jenis));
        if (! is_array($questionOrder) || $questionOrder === []) {
            return response()->json(['message' => 'Sesi tes tidak ditemukan. Muat ulang halaman untuk memulai percobaan.'], 422);
        }

        $questionBank = config('soal.soal');
        $rules = [];
        foreach ($questionOrder as $questionId) {
            if (! isset($questionBank[$questionId])) {
                return response()->json(['message' => 'Soal tes tidak valid. Muat ulang halaman.'], 422);
            }

            $rules['q'.$questionId] = ['required', Rule::in(array_keys($questionBank[$questionId]['opsi']))];
        }

        $validated = $request->validate($rules);
        $answers = [];
        $score = 0;

        foreach ($questionOrder as $questionId) {
            $answer = $validated['q'.$questionId];
            $answers[(string) $questionId] = $answer;

            if ($answer === $questionBank[$questionId]['kunci']) {
                $score += $questionBank[$questionId]['poin'];
            }
        }

        $maxScore = (int) collect($questionBank)->sum('poin');
        $baseMaxAttempts = (int) config('soal.max_attempts', 3);
        $extraAttemptsField = "{$jenis}_test_extra_attempts";
        $maxAttempts = $baseMaxAttempts + (int) ($testResult?->{$extraAttemptsField} ?? 0);
        $scoreColumn = $jenis === 'pre' ? 'pre_test_score' : 'post_test_score';

        $attempt = DB::transaction(function () use ($user, $jenis, $maxAttempts, $score, $maxScore, $answers, $questionOrder, $scoreColumn): ?TestAttempt {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            $attemptCount = TestAttempt::query()
                ->where('user_id', $user->id)
                ->where('jenis', $jenis)
                ->count();

            if ($attemptCount >= $maxAttempts) {
                return null;
            }

            $attempt = TestAttempt::create([
                'user_id' => $user->id,
                'jenis' => $jenis,
                'attempt_number' => $attemptCount + 1,
                'score' => $score,
                'max_score' => $maxScore,
                'answers' => $answers,
                'question_order' => $questionOrder,
            ]);

            $result = TestResult::firstOrNew(['user_id' => $user->id]);
            if ($result->{$scoreColumn} === null || $score > $result->{$scoreColumn}) {
                $result->{$scoreColumn} = $score;
                $result->save();
            }

            return $attempt;
        });

        if (! $attempt) {
            $request->session()->forget($this->paperSessionKey($user, $jenis));

            return response()->json(['message' => 'Batas percobaan tes sudah tercapai. Nilai terbaik tetap tersimpan.'], 422);
        }

        $request->session()->forget($this->paperSessionKey($user, $jenis));

        return response()->json([
            'status' => 'success',
            'score' => $score,
            'max' => $maxScore,
            'attempt' => $attempt->attempt_number,
            'best' => max($score, (int) ($testResult?->{$scoreColumn} ?? 0)),
            'remaining' => max(0, $maxAttempts - $attempt->attempt_number),
        ]);
    }

    private function paperSessionKey(User $user, string $jenis): string
    {
        return "test_paper.{$user->id}.{$jenis}";
    }
}
