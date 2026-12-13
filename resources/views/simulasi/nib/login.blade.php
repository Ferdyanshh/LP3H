@extends('layouts.simulasi-oss')

@section('title', 'Masuk Sistem OSS - Hak Akses Perizinan Berusaha')

@push('styles')
<style>
    .login-wrap {
        display: grid;
        grid-template-columns: minmax(360px, 1fr) minmax(0, 1.2fr);
        gap: 32px;
        padding: 30px;
        min-height: calc(100vh - 120px);
        align-items: center;
        max-width: 1100px;
        margin: 0 auto;
    }
    .login-card {
        background: #FFFFFF;
        border: 1px solid var(--oss-border);
        border-radius: 16px;
        padding: 36px 32px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }
    .login-banner-side {
        background: linear-gradient(135deg, var(--oss-navy) 0%, var(--oss-blue) 100%);
        color: #FFFFFF;
        border-radius: 16px;
        padding: 44px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 10px 30px rgba(0, 43, 73, 0.25);
    }
    .captcha-box {
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1.5px solid var(--oss-border);
        border-radius: 8px;
        padding: 10px 14px;
        background: #F8FAFC;
        margin-bottom: 16px;
    }
    .captcha-text {
        font-family: 'Cinzel', serif;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: 5px;
        color: #1E3A8A;
        background: #DBEAFE;
        padding: 6px 14px;
        border-radius: 6px;
        user-select: none;
    }
    .notification-success {
        background: #DCFCE7;
        border-left: 4px solid var(--oss-green);
        color: #14532D;
        padding: 12px 16px;
        border-radius: 6px;
        font-size: 13px;
        margin-bottom: 20px;
    }
    @media (max-width: 860px) {
        .login-wrap {
            grid-template-columns: 1fr;
            padding: 20px 16px;
        }
        .login-banner-side {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<header class="oss-topbar">
    <div class="oss-logo-group">
        <div class="oss-logo-img">
            <svg style="width:36px;height:36px;fill:#C29B38;" viewBox="0 0 24 24">
                <path d="M12 2L15 8L21 9L16.5 14L18 20L12 17L6 20L7.5 14L3 9L9 8L12 2Z"></path>
            </svg>
        </div>
        <div class="oss-brand-text">
            <div class="oss-brand-title">OSS &bull; KEMENTERIAN INVESTASI / BKPM</div>
            <div class="oss-brand-sub">Sistem Perizinan Berusaha Terintegrasi Secara Elektronik</div>
        </div>
    </div>
    <div class="oss-nav-links">
        <a href="{{ route('simulasi.nib.daftar') }}" class="oss-btn oss-btn-outline oss-btn-sm">Daftar Akun Baru</a>
    </div>
</header>

<div class="login-wrap">
    <div class="login-card">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px;">
            <div>
                <h1 style="font-size:24px; font-weight:800; color:var(--oss-navy); margin:0 0 6px;">Masuk Hak Akses OSS</h1>
                <p style="font-size:13px; color:var(--oss-muted); margin:0;">Silakan masukkan username dan kata sandi hak akses Anda.</p>
            </div>
            <button type="button" class="oss-btn oss-btn-secondary oss-btn-sm" id="btnAutoLogin">
                ⚡ Isi Cepat
            </button>
        </div>

        @if(request('aktivasi') === 'berhasil')
            <div class="notification-success">
                ✅ <strong>Akun berhasil diaktifkan!</strong> Silakan login menggunakan username dan kata sandi Anda.
            </div>
        @endif

        <form id="formLoginOSS" onsubmit="handleLogin(event)">
            <div class="form-group">
                <label class="form-label" for="loginUser">Nama Pengguna (Username / NIK / Email) <span class="req">*</span></label>
                <input type="text" id="loginUser" class="form-control" placeholder="Contoh: 3204123456780002" required>
            </div>

            <div class="form-group">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                    <label class="form-label" for="loginPass" style="margin:0;">Kata Sandi <span class="req">*</span></label>
                    <a href="#" style="font-size:12px; color:var(--oss-blue); font-weight:600;" data-segera>Lupa Kata Sandi?</a>
                </div>
                <input type="password" id="loginPass" class="form-control" placeholder="Masukkan kata sandi akun OSS" value="password123" required>
            </div>

            <div class="form-group">
                <label class="form-label">Kode Verifikasi (Captcha) <span class="req">*</span></label>
                <div class="captcha-box">
                    <span class="captcha-text" id="captchaDisplay">Batu Bara</span>
                    <button type="button" onclick="refreshCaptcha()" style="background:none; border:none; cursor:pointer; color:var(--oss-blue); font-size:13px; font-weight:700;">
                        🔄 Ganti
                    </button>
                </div>
                <input type="text" id="inpCaptcha" class="form-control" placeholder="Ketik tulisan captcha di atas" required>
            </div>

            <button type="submit" class="oss-btn oss-btn-primary oss-btn-block" style="padding:14px; font-size:15px; margin-top:24px;">
                Masuk ke Sistem OSS &rarr;
            </button>
        </form>

        <div style="text-align:center; margin-top:24px; font-size:13px; color:var(--oss-muted);">
            Belum mempunyai Hak Akses? <a href="{{ route('simulasi.nib.daftar') }}" style="color:var(--oss-blue); font-weight:700;">Daftar di sini</a>
        </div>
    </div>

    <div class="login-banner-side">
        <div style="display:inline-block; background:rgba(255,255,255,0.15); padding:6px 14px; border-radius:999px; font-size:11px; font-weight:800; letter-spacing:1px; text-transform:uppercase; margin-bottom:18px;">
            Pelatihan Pendamping PPH
        </div>
        <h2 style="font-size:30px; font-weight:800; line-height:1.25; margin:0 0 16px;">
            Perizinan Berusaha Tunggal untuk UMK
        </h2>
        <p style="font-size:14px; line-height:1.7; opacity:0.9; margin:0 0 24px;">
            Online Single Submission (OSS) adalah sistem perizinan berusaha terintegrasi secara elektronik yang dikelola oleh Lembaga OSS Kementerian Investasi/BKPM.
        </p>
        <div style="background:rgba(0,0,0,0.18); border-radius:12px; padding:20px; font-size:13px; line-height:1.6;">
            <strong>Ketentuan Sertifikasi Halal:</strong>
            <ul style="margin:8px 0 0; padding-left:18px;">
                <li>NIB dengan risiko rendah berlaku sebagai identitas legalitas perizinan tunggal.</li>
                <li>NIB memuat KBLI produk pangan yang akan didaftarkan ke SiHalal BPJPH.</li>
                <li>Satu akun SiHalal dihubungkan dengan 1 NIB pelaku usaha.</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const captchaList = ['Batu Bara', 'Merdeka', 'Sejahtera', 'Garuda', 'Pangan', 'Berkah'];
    let curCapIdx = 0;

    function refreshCaptcha() {
        curCapIdx = (curCapIdx + 1) % captchaList.length;
        document.getElementById('captchaDisplay').textContent = captchaList[curCapIdx];
        document.getElementById('inpCaptcha').value = '';
    }

    document.getElementById('btnAutoLogin').addEventListener('click', () => {
        const d = getSimNIB();
        document.getElementById('loginUser').value = d.nik || '3204123456780002';
        document.getElementById('loginPass').value = 'password123';
        document.getElementById('inpCaptcha').value = document.getElementById('captchaDisplay').textContent;
        tampilkanToast('Form login berhasil diisi otomatis!');
    });

    document.addEventListener('DOMContentLoaded', () => {
        const d = getSimNIB();
        if (d.nik) {
            document.getElementById('loginUser').value = d.nik;
        }
        document.getElementById('inpCaptcha').value = document.getElementById('captchaDisplay').textContent;
    });

    function handleLogin(e) {
        e.preventDefault();
        const user = document.getElementById('loginUser').value.trim();
        const cap = document.getElementById('inpCaptcha').value.trim();
        const expectedCap = document.getElementById('captchaDisplay').textContent.trim();

        if (cap.toLowerCase() !== expectedCap.toLowerCase()) {
            alert('Kode captcha tidak sesuai. Silakan ketik kembali: ' + expectedCap);
            return;
        }

        const d = getSimNIB();
        saveSimNIB({
            username: user,
            nama: d.nama || 'Wida Aryanti',
            nik: d.nik || user,
            login_at: new Date().toLocaleTimeString('id-ID')
        });

        window.location.href = "{{ route('simulasi.nib.dashboard') }}";
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (window.initOssTour) {
            window.initOssTour('nib_login', [
                {
                    element: '#loginUser',
                    popover: {
                        title: '1. Username / NIK',
                        description: 'Masukkan NIK atau username yang sudah Anda daftarkan pada tahap sebelumnya.',
                        side: 'bottom'
                    }
                },
                {
                    element: '.captcha-box',
                    popover: {
                        title: '2. Isi Kode Captcha',
                        description: 'Ketik ulang kode Captcha yang tampil di kotak sebelah kiri untuk verifikasi keamanan.',
                        side: 'bottom'
                    }
                },
                {
                    element: '#btnAutoLogin',
                    popover: {
                        title: 'Tips Cepat Simulasi',
                        description: 'Klik tombol ini bila ingin mengisi username, kata sandi, dan captcha secara otomatis.',
                        side: 'top'
                    }
                }
            ]);
        }
    });
</script>
@endpush
