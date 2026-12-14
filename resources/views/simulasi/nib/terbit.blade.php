@extends('layouts.simulasi-oss')

@section('title', 'Penerbitan Nomor Induk Berusaha (NIB) - Berhasil')

@push('styles')
<style>
    .terbit-wrapper {
        max-width: 900px;
        margin: 30px auto 60px;
        padding: 0 20px;
    }
    .success-alert-card {
        background: #ECFDF5;
        border: 2px solid #10B981;
        border-radius: 14px;
        padding: 24px 28px;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1);
    }
    .action-button-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    /* Tampilan Surat NIB Resmi */
    .nib-document {
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border-radius: 8px;
        padding: 48px 56px;
        font-family: 'Times New Roman', Times, serif;
        color: #000000;
        line-height: 1.5;
        position: relative;
    }
    .garuda-header {
        text-align: center;
        margin-bottom: 24px;
    }
    .garuda-icon {
        width: 72px;
        height: 72px;
        margin-bottom: 12px;
    }
    .doc-title-main {
        font-size: 16px;
        font-weight: bold;
        letter-spacing: 1px;
        margin: 0 0 4px;
        text-transform: uppercase;
    }
    .doc-title-sub {
        font-size: 15px;
        font-weight: bold;
        margin: 0 0 6px;
        text-transform: uppercase;
    }
    .doc-nib-number {
        font-size: 16px;
        font-weight: bold;
        letter-spacing: 2px;
        margin: 0 0 16px;
    }
    .doc-intro {
        font-size: 13px;
        text-align: justify;
        margin-bottom: 20px;
        line-height: 1.6;
    }
    .doc-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        margin-bottom: 20px;
    }
    .doc-table td {
        padding: 6px 4px;
        vertical-align: top;
    }
    .doc-table td.col-label {
        width: 220px;
        font-weight: 600;
    }
    .doc-table td.col-sep {
        width: 16px;
    }
    .doc-kbli-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        margin: 16px 0;
    }
    .doc-kbli-table th, .doc-kbli-table td {
        border: 1px solid #000;
        padding: 8px 10px;
        text-align: left;
    }
    .doc-kbli-table th {
        background: #F1F5F9;
        font-weight: bold;
    }
    .doc-footer {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-top: 36px;
        padding-top: 20px;
        border-top: 1px solid #E2E8F0;
    }
    .doc-qr {
        width: 100px;
        height: 100px;
        background: #FFF;
        border: 2px solid #000;
        display: grid;
        place-items: center;
        padding: 6px;
    }

    @media print {
        body { background: #FFFFFF !important; }
        .sim-banner-oss, .oss-topbar, .success-alert-card, .action-button-group {
            display: none !important;
        }
        .terbit-wrapper { margin: 0; padding: 0; max-width: 100%; }
        .nib-document { border: none; box-shadow: none; padding: 20px; }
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
            <div class="oss-brand-sub">Penerbitan Perizinan Berusaha Selesai</div>
        </div>
    </div>
    <div class="oss-nav-links">
        <a href="{{ route('simulasi.nib.dashboard') }}">Ke Beranda OSS</a>
    </div>
</header>

<div class="terbit-wrapper">
    <!-- Success Banner -->
    <div class="success-alert-card">
        <div>
            <div style="font-size:11px; font-weight:800; color:#059669; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">
                🎉 Simulasi Berhasil
            </div>
            <h2 style="font-size:20px; font-weight:800; color:#065F46; margin:0 0 6px;">
                Nomor Induk Berusaha (NIB) Berhasil Diterbitkan!
            </h2>
            <p style="margin:0; font-size:13px; color:#047857; line-height:1.5;">
                Nomor NIB telah aktif dan berlaku sebagai identitas tunggal izin usaha. Simpan nomor NIB ini untuk digunakan pada pendaftaran akun dan sertifikasi di <strong>SiHalal BPJPH</strong>.
            </p>
        </div>
        <button type="button" onclick="window.print()" class="oss-btn oss-btn-primary" style="white-space:nowrap; padding:12px 20px;">
            🖨️ Cetak / Simpan PDF
        </button>
    </div>

    <!-- Action Buttons -->
    <div class="action-button-group">
        <button type="button" onclick="window.print()" class="oss-btn oss-btn-outline">
            🖨️ Cetak NIB Resmi
        </button>
        <button type="button" onclick="tampilkanToast('Dokumen SPPL &amp; Pernyataan Mandiri telah disatukan pada berkas perizinan.')" class="oss-btn oss-btn-secondary">
            📄 Cetak Pernyataan Mandiri (SPPL &amp; K3L)
        </button>
        <a href="{{ route('simulasi.sihalal.onboarding.nib') }}" id="btnLanjutSiHalal" class="oss-btn oss-btn-success" style="margin-left:auto; font-size:14px; padding:12px 24px;">
            🚀 Lanjutkan ke Simulasi SiHalal (Bawa NIB Ini) &rarr;
        </a>
    </div>

    <!-- Dokumen NIB Cetak (Sesuai Halaman 18 & 19 Modul) -->
    <div class="nib-document" id="areaCetakNIB">
        <div class="garuda-header">
            <svg class="garuda-icon" viewBox="0 0 24 24" fill="#B45309">
                <path d="M12 2L15 8L21 9L16.5 14L18 20L12 17L6 20L7.5 14L3 9L9 8L12 2Z"></path>
            </svg>
            <div class="doc-title-main">PEMERINTAH REPUBLIK INDONESIA</div>
            <div class="doc-title-sub">PERIZINAN BERUSAHA BERBASIS RISIKO</div>
            <div class="doc-nib-number">NOMOR INDUK BERUSAHA: <span id="doc_nib">1407240023257</span></div>
        </div>

        <p class="doc-intro">
            Berdasarkan Undang-Undang Nomor 6 Tahun 2023 tentang Penetapan Peraturan Pemerintah Pengganti Undang-Undang Nomor 2 Tahun 2022 tentang Cipta Kerja menjadi Undang-Undang, Pemerintah Republik Indonesia menerbitkan Nomor Induk Berusaha (NIB) kepada:
        </p>

        <table class="doc-table">
            <tr>
                <td class="col-label">1. Nama Pelaku Usaha</td>
                <td class="col-sep">:</td>
                <td id="doc_nama">WIDA ARYANTI</td>
            </tr>
            <tr>
                <td class="col-label">2. Nomor Induk Kependudukan (NIK)</td>
                <td class="col-sep">:</td>
                <td id="doc_nik">3204123456780002</td>
            </tr>
            <tr>
                <td class="col-label">3. Alamat Pelaku Usaha</td>
                <td class="col-sep">:</td>
                <td id="doc_alamat">Kp. Jambudipa RT 02 / RW 05, Kel. Ganjarsari, Kec. Cikalongwetan, Kab. Bandung Barat, Jawa Barat</td>
            </tr>
            <tr>
                <td class="col-label">4. Nama Usaha / Merk</td>
                <td class="col-sep">:</td>
                <td id="doc_nama_usaha">Keripik Singkong KREZZ Barokah</td>
            </tr>
            <tr>
                <td class="col-label">5. Status Penanaman Modal</td>
                <td class="col-sep">:</td>
                <td>PMDN (Penanaman Modal Dalam Negeri)</td>
            </tr>
            <tr>
                <td class="col-label">6. Skala Usaha</td>
                <td class="col-sep">:</td>
                <td>Usaha Mikro dan Kecil (UMK)</td>
            </tr>
        </table>

        <div style="font-size:13px; font-weight:bold; margin-top:14px;">
            DAFTAR KEGIATAN USAHA (KBLI 2020):
        </div>
        <table class="doc-kbli-table">
            <thead>
                <tr>
                    <th style="width:40px; text-align:center;">No</th>
                    <th style="width:90px;">Kode KBLI</th>
                    <th>Judul KBLI / Ruang Lingkup Usaha</th>
                    <th style="width:130px;">Tingkat Risiko</th>
                    <th style="width:140px;">Status Perizinan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align:center;">1</td>
                    <td style="font-weight:bold;" id="doc_kbli_code">10799</td>
                    <td>
                        <strong id="doc_kbli_title">Industri Produk Makanan Lainnya</strong><br>
                        <span style="font-size:11px; color:#333;" id="doc_kbli_uraian">Pembuatan aneka keripik singkong, keripik talas, dan peyek gurih kemasan.</span>
                    </td>
                    <td>
                        <span style="background:#ECFDF5; color:#065F46; padding:2px 8px; border-radius:4px; font-weight:bold;">
                            RENDAH
                        </span>
                    </td>
                    <td style="font-weight:bold; color:#065F46;">
                        Telah Terbit &amp; Berlaku Efektif
                    </td>
                </tr>
            </tbody>
        </table>

        <p class="doc-intro" style="font-size:12px; margin-top:14px;">
            NIB ini berlaku di seluruh wilayah Republik Indonesia selama menjalankan kegiatan usaha dan berlaku sebagai legalitas tunggal: Tanda Daftar Perusahaan (TDP), Angka Pengenal Importir (API), serta hak akses kepabeanan. Pelaku usaha wajib memenuhi standar usaha dan menjaga komitmen jaminan produk halal.
        </p>

        <div class="doc-footer">
            <div>
                <div class="doc-qr">
                    <!-- QR Code SVG Simulation -->
                    <svg viewBox="0 0 100 100" style="width:85px; height:85px;">
                        <rect x="0" y="0" width="100" height="100" fill="#FFF"/>
                        <path d="M10,10 h30 v30 h-30 z M15,15 v20 h20 v-20 z M20,20 h10 v10 h-10 z" fill="#000"/>
                        <path d="M60,10 h30 v30 h-30 z M65,15 v20 h20 v-20 z M70,20 h10 v10 h-10 z" fill="#000"/>
                        <path d="M10,60 h30 v30 h-30 z M15,65 v20 h20 v-20 z M20,70 h10 v10 h-10 z" fill="#000"/>
                        <circle cx="50" cy="50" r="8" fill="#B45309"/>
                        <rect x="45" y="10" width="8" height="25" fill="#000"/>
                        <rect x="10" y="45" width="25" height="8" fill="#000"/>
                        <rect x="45" y="65" width="20" height="8" fill="#000"/>
                        <rect x="65" y="45" width="25" height="15" fill="#000"/>
                        <rect x="70" y="70" width="20" height="20" fill="#000"/>
                    </svg>
                </div>
                <div style="font-size:10px; color:#555; margin-top:4px;">Pindai QR untuk verifikasi keabsahan</div>
            </div>
            <div style="text-align:right; font-size:12px;">
                <div>Diterbitkan di Jakarta,</div>
                <div>Pada tanggal: <strong id="doc_tgl">25 November 2026</strong></div>
                <div style="margin-top:8px; font-weight:bold;">
                    MENTERI INVESTASI / KEPALA BKPM
                </div>
                <div style="height:48px;"></div>
                <div style="font-size:11px; color:#555; font-style:italic;">
                    Dokumen ini sah diterbitkan secara elektronik oleh Lembaga OSS
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const d = getSimNIB();
        const nib = d.nib || ('14072400' + Math.floor(10000 + Math.random() * 90000));
        
        document.getElementById('doc_nib').textContent = nib;
        if (d.nama) document.getElementById('doc_nama').textContent = d.nama.toUpperCase();
        if (d.nik) document.getElementById('doc_nik').textContent = d.nik;
        if (d.nama_usaha) document.getElementById('doc_nama_usaha').textContent = d.nama_usaha;
        if (d.alamat_usaha) document.getElementById('doc_alamat').textContent = d.alamat_usaha + ', ' + (d.kabupaten || '') + ', ' + (d.provinsi || '');
        if (d.kbli) document.getElementById('doc_kbli_code').textContent = d.kbli;
        if (d.uraian_kbli) document.getElementById('doc_kbli_uraian').textContent = d.uraian_kbli;
        if (d.tanggal_terbit) document.getElementById('doc_tgl').textContent = d.tanggal_terbit;

        // Hubungkan NIB ini ke Simulasi SiHalal agar saat peserta lanjut, NIB otomatis terisi
        try {
            sessionStorage.setItem('sim_sihalal_nib', nib);
            if (d.nama_usaha) sessionStorage.setItem('sim_sihalal_nama', d.nama_usaha);
        } catch (e) {}

        const btnLanjut = document.getElementById('btnLanjutSiHalal');
        if (btnLanjut) {
            btnLanjut.addEventListener('click', () => {
                tampilkanToast('Nomor NIB ' + nib + ' telah diteruskan ke Simulasi SiHalal!');
            });
        }

        if (window.initOssTour) {
            window.initOssTour('nib_terbit', [
                {
                    element: '.success-alert-card',
                    popover: {
                        title: 'NIB Berhasil Diterbitkan!',
                        description: 'Selamat! Pada tahap ini Nomor Induk Berusaha (NIB) sudah terbit dan berlaku efektif dalam simulasi.',
                        side: 'bottom'
                    }
                },
                {
                    element: '#areaCetakNIB',
                    popover: {
                        title: 'Pratinjau Dokumen Resmi NIB',
                        description: 'Periksa kembali Nomor NIB, data pelaku usaha, dan kode KBLI yang tercantum pada dokumen.',
                        side: 'top'
                    }
                },
                {
                    element: '#btnLanjutSiHalal',
                    popover: {
                        title: 'Lanjut ke Simulasi SiHalal',
                        description: 'Nomor NIB ini otomatis tersimpan dan siap dipakai pada tahap simulasi pendaftaran sertifikasi halal (SiHalal).',
                        side: 'bottom'
                    }
                }
            ]);
        }
    });
</script>
@endpush
