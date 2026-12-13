@extends('layouts.simulasi-oss')

@section('title', 'Aktivasi Hak Akses Akun OSS')

@push('styles')
<style>
    .inbox-container {
        max-width: 800px;
        margin: 40px auto;
        padding: 0 20px;
    }
    .email-client {
        background: #FFFFFF;
        border: 1px solid var(--oss-border);
        border-radius: 14px;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    .email-header-bar {
        background: #F1F5F9;
        border-bottom: 1px solid var(--oss-border);
        padding: 12px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .email-window-dots {
        display: flex;
        gap: 6px;
    }
    .email-window-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }
    .email-meta {
        padding: 20px 28px;
        border-bottom: 1px solid var(--oss-border);
        background: #FAFAFA;
    }
    .email-subject {
        font-size: 20px;
        font-weight: 800;
        color: var(--oss-navy);
        margin: 0 0 12px;
    }
    .email-sender-row {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .email-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: var(--oss-blue);
        color: #FFFFFF;
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: 16px;
    }
    .email-body {
        padding: 32px 36px;
        font-size: 14px;
        line-height: 1.7;
        color: var(--oss-text);
    }
    .credential-box {
        background: #F8FAFC;
        border: 1.5px dashed #CBD5E1;
        border-radius: 10px;
        padding: 16px 20px;
        margin: 20px 0;
    }
    .credential-row {
        display: flex;
        margin-bottom: 8px;
    }
    .credential-row:last-child {
        margin-bottom: 0;
    }
    .credential-label {
        width: 140px;
        font-weight: 700;
        color: var(--oss-muted);
    }
    .credential-val {
        font-weight: 800;
        color: var(--oss-navy);
        font-family: monospace;
        font-size: 15px;
    }
    .activation-action-card {
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        margin: 28px 0;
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
            <div class="oss-brand-sub">Simulasi Pemberitahuan Email Aktivasi</div>
        </div>
    </div>
    <div class="oss-nav-links">
        <a href="{{ route('simulasi.nib.daftar') }}">Kembali ke Form</a>
    </div>
</header>

<div class="inbox-container">
    <div style="margin-bottom:16px; display:flex; justify-content:space-between; align-items:center;">
        <span style="font-size:12px; font-weight:700; color:var(--oss-muted); text-transform:uppercase; letter-spacing:1px;">
            Simulasi Kotak Masuk Email Pemohon
        </span>
        <span style="font-size:12px; background:#DCFCE7; color:#15803D; font-weight:800; padding:3px 10px; border-radius:999px;">
            1 Pesan Baru
        </span>
    </div>

    <div class="email-client">
        <div class="email-header-bar">
            <div class="email-window-dots">
                <div class="email-window-dot" style="background:#EF4444;"></div>
                <div class="email-window-dot" style="background:#F59E0B;"></div>
                <div class="email-window-dot" style="background:#10B981;"></div>
            </div>
            <div style="font-size:12px; color:var(--oss-muted); font-weight:600;">
                Mailbox &bull; Inbox / Surat Masuk
            </div>
            <div></div>
        </div>

        <div class="email-meta">
            <h1 class="email-subject">Aktivasi Akun Online Single Submission (OSS)</h1>
            <div class="email-sender-row">
                <div class="email-avatar">OSS</div>
                <div>
                    <div style="font-weight:800; color:var(--oss-navy);">Lembaga OSS - Kementerian Investasi / BKPM</div>
                    <div style="font-size:12px; color:var(--oss-muted);">Kepada: <span id="mailTo" style="font-weight:600; color:var(--oss-text);">wida.aryanti@contoh.test</span></div>
                </div>
            </div>
        </div>

        <div class="email-body">
            <p>Yth. <strong><span id="mailNama">Wida Aryanti</span></strong>,</p>
            <p>Terima kasih telah melakukan pendaftaran hak akses pada sistem <strong>Online Single Submission (OSS) Perizinan Berusaha Berbasis Risiko</strong>.</p>
            
            <p>Berikut informasi hak akses yang telah Anda daftarkan:</p>
            <div class="credential-box">
                <div class="credential-row">
                    <div class="credential-label">Username / NIK:</div>
                    <div class="credential-val" id="mailUsername">3204123456780002</div>
                </div>
                <div class="credential-row">
                    <div class="credential-label">Email Terdaftar:</div>
                    <div class="credential-val" id="mailEmail">wida.aryanti@contoh.test</div>
                </div>
                <div class="credential-row">
                    <div class="credential-label">Skala Usaha:</div>
                    <div class="credential-val" id="mailSkala">Usaha Mikro dan Kecil (UMK)</div>
                </div>
            </div>

            <div class="activation-action-card">
                <h3 style="margin:0 0 8px; color:var(--oss-navy); font-size:17px; font-weight:800;">Aktivasi Akun Anda Sekarang</h3>
                <p style="margin:0 0 18px; font-size:13px; color:var(--oss-muted);">
                    Silakan klik tombol di bawah untuk mengaktifkan hak akses Anda dan melanjutkan proses pembuatan Nomor Induk Berusaha (NIB).
                </p>
                <a href="{{ route('simulasi.nib.login', ['aktivasi' => 'berhasil']) }}" class="oss-btn oss-btn-primary" style="padding:14px 32px; font-size:15px;">
                    Aktifkan Akun &amp; Lanjut ke Login OSS &rarr;
                </a>
            </div>

            <p style="font-size:12px; color:var(--oss-muted); line-height:1.5;">
                <em>Perhatian: Jika Anda tidak melanjutkan proses pengajuan Perizinan Berusaha dalam jangka waktu 30 (tiga puluh) hari, sistem akan membatalkan hak akses Anda secara otomatis.</em>
            </p>

            <div style="margin-top:28px; padding-top:16px; border-top:1px solid var(--oss-border); font-size:13px; color:var(--oss-muted);">
                Salam hormat,<br>
                <strong>Lembaga OSS &ndash; Kementerian Investasi / BKPM Republik Indonesia</strong>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const d = getSimNIB();
        if (d.nama) document.getElementById('mailNama').textContent = d.nama;
        if (d.email) {
            document.getElementById('mailTo').textContent = d.email;
            document.getElementById('mailEmail').textContent = d.email;
        }
        if (d.nik) document.getElementById('mailUsername').textContent = d.nik;
        if (d.skala) document.getElementById('mailSkala').textContent = d.skala === 'UMK' ? 'Usaha Mikro dan Kecil (UMK)' : 'Non UMK';

        if (window.initOssTour) {
            window.initOssTour('nib_aktivasi', [
                {
                    element: '.email-client',
                    popover: {
                        title: 'Simulasi Kotak Masuk Email',
                        description: 'Setelah mendaftar, sistem OSS mengirimkan email aktivasi berisi username/NIK dan tautan aktivasi hak akses.',
                        side: 'top'
                    }
                },
                {
                    element: '.credential-box',
                    popover: {
                        title: 'Informasi Hak Akses',
                        description: 'Simpan Username/NIK dan email terdaftar ini untuk masuk ke portal OSS.',
                        side: 'bottom'
                    }
                },
                {
                    element: '.activation-action-card a',
                    popover: {
                        title: 'Aktifkan Akun',
                        description: 'Klik tombol ini untuk mengaktifkan akun dan melanjutkan ke halaman Login OSS.',
                        side: 'top'
                    }
                }
            ]);
        }
    });
</script>
@endpush
