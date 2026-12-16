<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\KeuanganTagihan;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $isParticipant = $user->role === User::ROLE_PESERTA;
        $canManageTraining = $user->canManageTraining();
        $canManageFinance = $user->canManageFinance();
        $testResult = $isParticipant ? $user->testResult : null;
        $skorMaks = collect(config('soal.soal'))->sum('poin');

        $jadwalList = $isParticipant || $canManageTraining
            ? Jadwal::orderBy('tanggal')->orderBy('waktu')->limit(5)->get()
            : collect();

        $tugasList = $canManageTraining
            ? Tugas::latest('tanggal_submit')->limit(5)->get()
            : ($isParticipant ? $user->tugas()->latest('tanggal_submit')->limit(5)->get() : collect());

        $trainingSummary = $canManageTraining ? [
            'peserta' => User::where('role', User::ROLE_PESERTA)->count(),
            'tugas_menunggu' => Tugas::where('status', Tugas::STATUS_MENUNGGU)->count(),
            'jadwal' => Jadwal::count(),
        ] : null;

        $financeSummary = $canManageFinance ? [
            'tagihan' => KeuanganTagihan::count(),
            'pengajuan' => KeuanganTagihan::where('status_sihalal', 'Pengajuan')->count(),
            'terbayar' => KeuanganTagihan::where('status_sihalal', 'Terbayar')->count(),
            'total' => (float) KeuanganTagihan::sum('total_tagihan'),
        ] : null;

        $systemSummary = $user->isSuperAdmin() ? [
            'pengguna' => User::count(),
            'admin' => User::whereIn('role', [User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN_PELATIHAN, User::ROLE_ADMIN_KEUANGAN])->count(),
        ] : null;

        return view('dashboard', [
            'user' => $user,
            'jadwalList' => $jadwalList,
            'tugasList' => $tugasList,
            'testResult' => $testResult,
            'skorMaks' => $skorMaks,
            'trainingSummary' => $trainingSummary,
            'financeSummary' => $financeSummary,
            'systemSummary' => $systemSummary,
        ]);
    }
}
