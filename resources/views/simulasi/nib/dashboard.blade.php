@extends('layouts.simulasi-oss')

@section('title', 'Beranda Sistem OSS - Hak Akses Pelaku Usaha')

@push('styles')
<style>
    .oss-subnav {
        background: var(--oss-navy);
        color: #FFFFFF;
        padding: 0 24px;
        display: flex;
        align-items: center;
        gap: 8px;
        position: relative;
    }
    .oss-menu-item {
        padding: 14px 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #E2E8F0;
        transition: background 0.15s;
        border-bottom: 3px solid transparent;
        position: relative;
    }
    .oss-menu-item:hover, .oss-menu-item.active {
        background: rgba(255,255,255,0.1);
        color: #FFFFFF;
        border-bottom-color: var(--oss-amber);
    }
    .oss-dropdown-menu {
        position: absolute;
        top: 100%;
        left: 0;
        background: #FFFFFF;
        color: var(--oss-text);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        border: 1px solid var(--oss-border);
        border-radius: 8px;
        width: 230px;
        display: none;
        z-index: 100;
        overflow: hidden;
    }
    .oss-dropdown-menu.show {
        display: block;
    }
    .oss-dropdown-item {
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--oss-slate);
        border-bottom: 1px solid #F1F5F9;
        text-decoration: none;
    }
    .oss-dropdown-item:hover {
        background: #F0F9FF;
        color: var(--oss-blue);
    }
    .oss-dropdown-item.highlight {
        background: #FEF3C7;
        color: #92400E;
        font-weight: 800;
        border-left: 4px solid var(--oss-amber);
    }

    .dash-container {
        max-width: 1180px;
        margin: 28px auto;
        padding: 0 24px;
    }
    .welcome-banner {
        background: #FFFFFF;
        border: 1px solid var(--oss-border);
        border-radius: 14px;
        padding: 24px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .action-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .service-card {
        background: #FFFFFF;
        border: 1.5px solid var(--oss-border);
        border-radius: 12px;
        padding: 24px;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .service-card:hover {
        border-color: var(--oss-blue);
        box-shadow: 0 8px 20px rgba(0, 86, 145, 0.08);
        transform: translateY(-2px);
    }
    .service-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 14px;
    }
    .service-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        font-size: 22px;
    }
    .service-title {
        font-size: 17px;
        font-weight: 800;
        color: var(--oss-navy);
        margin: 0;
    }
    .service-desc {
        font-size: 13px;
        color: var(--oss-muted);
        line-height: 1.6;
        margin: 0 0 20px;
    }

    .tutor-guide-box {
        background: #FEF3C7;
        border: 2px dashed #D97706;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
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
            <div class="oss-brand-sub">Hak Akses Perizinan Berusaha Terintegrasi Secara Elektronik</div>
        </div>
    </div>
    <div style="display:flex; align-items:center; gap:16px;">
        <div style="text-align:right;">
            <div style="font-size:13px; font-weight:800; color:var(--oss-navy);" id="userDisplayNama">Wida Aryanti</div>
            <div style="font-size:11px; color:var(--oss-muted);">Pelaku Usaha (Perseorangan UMK)</div>
        </div>
        <div style="width:38px; height:38px; border-radius:50%; background:#E0F2FE; color:var(--oss-blue); display:grid; place-items:center; font-weight:800;">
            PU
        </div>
    </div>
</header>

<nav class="oss-subnav">
    <div class="oss-menu-item active">BERANDA</div>
    <div class="oss-menu-item" id="menuPerizinan" onclick="toggleDropdown()">
        PERIZINAN BERUSAHA
        <svg style="width:14px;height:14px;fill:currentColor;" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
        
        <div class="oss-dropdown-menu" id="dropdownPerizinan">
            <a href="{{ route('simulasi.nib.formulir') }}" class="oss-dropdown-item highlight">
                <span>➕</span> Permohonan Baru
            </a>
            <a href="#" class="oss-dropdown-item" data-segera>
                <span>🔄</span> Perubahan
            </a>
            <a href="#" class="oss-dropdown-item" data-segera>
                <span>📈</span> Pengembangan
            </a>
            <a href="#" class="oss-dropdown-item" data-segera>
                <span>📋</span> Pemenuhan Persyaratan
            </a>
        </div>
    </div>
    <div class="oss-menu-item" data-segera>PELAPORAN LKPM</div>
    <div class="oss-menu-item" data-segera>FASILITAS</div>
    <div class="oss-menu-item" data-segera>PROFIL USAHA</div>
</nav>

<div class="dash-container">
    <div class="tutor-guide-box">
        <div style="display:flex; gap:14px; align-items:center;">
            <span style="font-size:32px;">🎯</span>
            <div>
                <strong style="color:#92400E; font-size:15px; display:block;">Panduan Langkah Simulasi (Halaman 7 Modul Telkom):</strong>
                <span style="color:#78350F; font-size:13px;">Untuk memulai pembuatan NIB baru, klik menu <strong>PERIZINAN BERUSAHA</strong> di navigasi atas lalu pilih <strong>Permohonan Baru</strong>, atau klik tombol di bawah ini:</span>
            </div>
        </div>
        <a href="{{ route('simulasi.nib.formulir') }}" class="oss-btn oss-btn-primary" style="white-space:nowrap; padding:12px 22px;">
            Mulai Permohonan Baru &rarr;
        </a>
    </div>

    <div class="welcome-banner">
        <div>
            <h1 style="font-size:22px; font-weight:800; color:var(--oss-navy); margin:0 0 6px;">Selamat Datang di Portal OSS</h1>
            <p style="font-size:13px; color:var(--oss-muted); margin:0;">
                Kelola perizinan berusaha dan dapatkan Nomor Induk Berusaha (NIB) dengan mudah dan cepat.
            </p>
        </div>
        <div style="background:#F0FDF4; border:1px solid #BBF7D0; padding:8px 16px; border-radius:8px; font-size:12px; font-weight:700; color:#15803D;">
            Status Akun: Aktif &bull; Skala UMK
        </div>
    </div>

    <div class="action-cards-grid">
        <div class="service-card">
            <div>
                <div class="service-card-header">
                    <div class="service-icon" style="background:#EFF6FF; color:var(--oss-blue);">
                        📜
                    </div>
                    <div>
                        <h3 class="service-title">Nomor Induk Berusaha (NIB)</h3>
                        <small style="color:var(--oss-muted);">Identitas Legalitas Tunggal Pelaku Usaha</small>
                    </div>
                </div>
                <p class="service-desc">
                    Nomor Induk Berusaha (NIB) adalah bukti registrasi/pendaftaran pelaku usaha untuk melakukan kegiatan usaha dan berlaku sebagai perizinan tunggal (TDP, API, dan Hak Akses Kepabeanan).
                </p>
            </div>
            <a href="{{ route('simulasi.nib.formulir') }}" class="oss-btn oss-btn-primary oss-btn-block">
                Buat Permohonan NIB Baru
            </a>
        </div>

        <div class="service-card">
            <div>
                <div class="service-card-header">
                    <div class="service-icon" style="background:#FEF3C7; color:#D97706;">
                        🛡️
                    </div>
                    <div>
                        <h3 class="service-title">Sertifikat Standar / Izin</h3>
                        <small style="color:var(--oss-muted);">Usaha Menengah &amp; Risiko Tinggi</small>
                    </div>
                </div>
                <p class="service-desc">
                    Bagi kegiatan usaha dengan tingkat risiko menengah atau tinggi yang memerlukan verifikasi standar dan izin teknis dari instansi terkait.
                </p>
            </div>
            <button type="button" class="oss-btn oss-btn-secondary oss-btn-block" data-segera>
                Lihat Persyaratan Izin
            </button>
        </div>

        <div class="service-card">
            <div>
                <div class="service-card-header">
                    <div class="service-icon" style="background:#ECFDF5; color:#059669;">
                        📊
                    </div>
                    <div>
                        <h3 class="service-title">Pelaporan LKPM</h3>
                        <small style="color:var(--oss-muted);">Laporan Kegiatan Penanaman Modal</small>
                    </div>
                </div>
                <p class="service-desc">
                    Kewajiban penyampaian laporan berkala perkembangan realisasi investasi dan kendala operasional yang dihadapi pelaku usaha.
                </p>
            </div>
            <button type="button" class="oss-btn oss-btn-secondary oss-btn-block" data-segera>
                Lapor LKPM Online
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleDropdown() {
        document.getElementById('dropdownPerizinan').classList.toggle('show');
    }

    window.addEventListener('click', (e) => {
        if (!e.target.closest('#menuPerizinan')) {
            document.getElementById('dropdownPerizinan')?.classList.remove('show');
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        const d = getSimNIB();
        if (d.nama) {
            document.getElementById('userDisplayNama').textContent = d.nama;
        }

        if (window.initOssTour) {
            window.initOssTour('nib_dashboard', [
                {
                    element: '#menuPerizinan',
                    popover: {
                        title: 'Menu Perizinan Berusaha',
                        description: 'Di portal OSS asli, untuk membuat NIB baru klik menu <b>PERIZINAN BERUSAHA</b> lalu pilih <b>Permohonan Baru</b>.',
                        side: 'bottom'
                    }
                },
                {
                    element: '.tutor-guide-box a',
                    popover: {
                        title: 'Mulai Pengajuan NIB',
                        description: 'Anda juga dapat langsung menekan tombol <b>Mulai Permohonan Baru</b> ini untuk membuka formulir 5 langkah pembuatan NIB.',
                        side: 'bottom'
                    }
                }
            ]);
        }
    });
</script>
@endpush
