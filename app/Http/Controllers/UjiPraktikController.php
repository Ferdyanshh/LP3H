<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UjiPraktikController extends Controller
{
    private const FILE_FIELDS = [
        'dokumenNIB' => ['column' => 'dokumen_nib', 'rules' => ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120']],
        'dokumenSJPH' => ['column' => 'dokumen_sjph', 'rules' => ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120']],
        'screenshotOSS' => ['column' => 'screenshot_oss', 'rules' => ['required', 'image', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:5120']],
        'screenshotSiHalal' => ['column' => 'screenshot_sihalal', 'rules' => ['required', 'image', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:5120']],
        'laporanTugas' => ['column' => 'laporan_tugas', 'rules' => ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120']],
    ];

    public function create(): View
    {
        return view('uji_praktik.input-tugas');
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'namaPendamping' => ['required', 'string', 'max:255'],
            'emailPendamping' => ['required', 'email', 'max:255'],
            'nomorHP' => ['nullable', 'string', 'max:15'],
            'namaPerusahaan' => ['nullable', 'string', 'max:255'],
            'bidangUsaha' => ['nullable', 'string', 'max:255'],
            'jenisTugas' => ['nullable', 'string', 'max:255'],
            'deskripsiTugas' => ['nullable', 'string'],
            'kendala' => ['nullable', 'string'],
            'catatanTambahan' => ['nullable', 'string'],
        ];
        foreach (self::FILE_FIELDS as $field => $file) {
            $rules[$field] = $file['rules'];
        }

        $data = $request->validate($rules);

        $tugas = [
            'nama_pendamping' => $data['namaPendamping'],
            'email_pendamping' => $data['emailPendamping'],
            'nomor_hp' => $data['nomorHP'] ?? null,
            'nama_perusahaan' => $data['namaPerusahaan'] ?? null,
            'bidang_usaha' => $data['bidangUsaha'] ?? null,
            'jenis_tugas' => $data['jenisTugas'] ?? null,
            'deskripsi_tugas' => $data['deskripsiTugas'] ?? null,
            'kendala' => $data['kendala'] ?? null,
            'catatan_tambahan' => $data['catatanTambahan'] ?? null,
            'status' => Tugas::STATUS_MENUNGGU,
            'user_id' => $request->user()->id,
        ];

        foreach (self::FILE_FIELDS as $field => $file) {
            if ($request->hasFile($field)) {
                $tugas[$file['column']] = $request->file($field)->store('tugas', 'local');
            }
        }

        Tugas::create($tugas);

        return redirect()
            ->route('input_tugas')
            ->with('success', 'Tugas berhasil dikirim dan sedang menunggu verifikasi.');
    }

    public function download(Request $request, Tugas $tugas, string $field): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user->canManageTraining() || $tugas->user_id === $user->id, 403);

        $allowedColumns = array_column(self::FILE_FIELDS, 'column');
        abort_unless(in_array($field, $allowedColumns, true), 404);

        $path = $tugas->{$field};
        abort_unless(is_string($path) && str_starts_with($path, 'tugas/'), 404);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, basename($path));
    }
}
