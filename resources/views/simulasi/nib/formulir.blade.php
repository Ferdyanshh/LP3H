@extends('layouts.simulasi-oss')

@section('title', 'Formulir Permohonan NIB Baru - OSS RBA')

@push('styles')
<style>
    .form-wizard-container {
        max-width: 1000px;
        margin: 30px auto;
        padding: 0 20px;
    }
    .wizard-nav {
        display: flex;
        background: #FFFFFF;
        border: 1px solid var(--oss-border);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .wizard-tab {
        flex: 1;
        padding: 14px 10px;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
        color: var(--oss-muted);
        border-bottom: 3px solid transparent;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s;
    }
    .wizard-tab:hover {
        background: #F8FAFC;
    }
    .wizard-tab.active {
        color: var(--oss-blue);
        border-bottom-color: var(--oss-blue);
        background: #F0F9FF;
    }
    .wizard-tab.done {
        color: var(--oss-green);
    }
    .tab-num {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #E2E8F0;
        color: var(--oss-slate);
        display: grid;
        place-items: center;
        font-size: 12px;
    }
    .wizard-tab.active .tab-num {
        background: var(--oss-blue);
        color: #FFFFFF;
    }
    .wizard-tab.done .tab-num {
        background: var(--oss-green);
        color: #FFFFFF;
    }

    .form-step-content {
        display: none;
    }
    .form-step-content.active {
        display: block;
    }

    .section-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--oss-navy);
        border-bottom: 1.5px solid var(--oss-border);
        padding-bottom: 10px;
        margin: 0 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .risk-result-box {
        background: #ECFDF5;
        border: 1.5px solid #6EE7B7;
        border-radius: 10px;
        padding: 18px 22px;
        margin-top: 20px;
        display: none;
    }
    .risk-result-box.show {
        display: block;
    }
    .risk-badge {
        display: inline-block;
        background: #10B981;
        color: #FFFFFF;
        font-weight: 800;
        font-size: 12px;
        padding: 4px 12px;
        border-radius: 999px;
        text-transform: uppercase;
    }

    .checklist-box {
        background: #F8FAFC;
        border: 1px solid var(--oss-border);
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 14px;
    }
    .checklist-box label {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        cursor: pointer;
        font-size: 13px;
        line-height: 1.5;
        font-weight: 600;
        color: var(--oss-text);
    }
    .checklist-box input[type="checkbox"] {
        margin-top: 3px;
        width: 18px;
        height: 18px;
        accent-color: var(--oss-blue);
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
            <div class="oss-brand-sub">Formulir Permohonan Perizinan Berusaha Baru (NIB)</div>
        </div>
    </div>
    <div style="display:flex; gap:10px;">
        <button type="button" class="oss-btn oss-btn-secondary oss-btn-sm" id="btnIsiSemua">
            ⚡ Isi Cepat Semua Form
        </button>
        <a href="{{ route('simulasi.nib.dashboard') }}" class="oss-btn oss-btn-outline oss-btn-sm">
            Kembali ke Beranda
        </a>
    </div>
</header>

<div class="form-wizard-container">
    <!-- Stepper Navigation -->
    <div class="wizard-nav">
        <div class="wizard-tab active" id="tabNav1" onclick="jumpToStep(1)">
            <span class="tab-num">1</span>
            <span>Data Pemohon</span>
        </div>
        <div class="wizard-tab" id="tabNav2" onclick="jumpToStep(2)">
            <span class="tab-num">2</span>
            <span>Data Usaha &amp; Lokasi</span>
        </div>
        <div class="wizard-tab" id="tabNav3" onclick="jumpToStep(3)">
            <span class="tab-num">3</span>
            <span>Pilih KBLI</span>
        </div>
        <div class="wizard-tab" id="tabNav4" onclick="jumpToStep(4)">
            <span class="tab-num">4</span>
            <span>Investasi &amp; Risiko</span>
        </div>
        <div class="wizard-tab" id="tabNav5" onclick="jumpToStep(5)">
            <span class="tab-num">5</span>
            <span>Pernyataan Mandiri</span>
        </div>
    </div>

    <form id="formWizardNIB" onsubmit="handleFinishNIB(event)">
        <!-- STEP 1: DATA PEMOHON -->
        <div class="form-step-content active" id="step1">
            <div class="oss-card">
                <div class="section-title">
                    <span>Langkah 1: Data Identitas Pelaku Usaha (Pemohon)</span>
                    <span style="font-size:12px; color:var(--oss-muted); font-weight:500;">Sesuai Halaman 8 Modul</span>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Nomor Induk Kependudukan (NIK) <span class="req">*</span></label>
                        <input type="text" id="f_nik" class="form-control" value="3204123456780002" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap Pemilik Usaha <span class="req">*</span></label>
                        <input type="text" id="f_nama" class="form-control" value="Wida Aryanti" required>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin <span class="req">*</span></label>
                        <select id="f_jk" class="form-control" required>
                            <option value="Perempuan" selected>Perempuan</option>
                            <option value="Laki-laki">Laki-laki</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tempat / Tanggal Lahir <span class="req">*</span></label>
                        <input type="text" id="f_ttl" class="form-control" value="Bandung, 14 Juli 1990" required>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP) Pribadi</label>
                        <input type="text" id="f_npwp" class="form-control" value="72.762.248.2-432.000" placeholder="00.000.000.0-000.000">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Telepon / Ponsel <span class="req">*</span></label>
                        <input type="tel" id="f_hp" class="form-control" value="081234567890" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Sesuai KTP <span class="req">*</span></label>
                    <textarea id="f_alamat_ktp" class="form-control" rows="2" required>Kp. Jambudipa RT 02 / RW 05, Kel. Ganjarsari, Kec. Cikalongwetan, Kab. Bandung Barat, Jawa Barat</textarea>
                </div>

                <div style="display:flex; justify-content:flex-end; margin-top:24px;">
                    <button type="button" class="oss-btn oss-btn-primary" onclick="nextStep(2)">
                        Lanjut: Data Usaha &amp; Lokasi &rarr;
                    </button>
                </div>
            </div>
        </div>

        <!-- STEP 2: DATA USAHA & LOKASI -->
        <div class="form-step-content" id="step2">
            <div class="oss-card">
                <div class="section-title">
                    <span>Langkah 2: Data Usaha &amp; Titik Lokasi Kegiatan</span>
                    <span style="font-size:12px; color:var(--oss-muted); font-weight:500;">Sesuai Halaman 10 &amp; 11 Modul</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Usaha / Merk Dagang <span class="req">*</span></label>
                    <input type="text" id="f_nama_usaha" class="form-control" value="Keripik Singkong KREZZ Barokah" placeholder="Contoh: Kedai Makanan Sejahtera" required>
                    <div class="form-hint">Nama ini akan tercantum pada izin NIB dan pendaftaran SiHalal.</div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Sudah Punya Izin Sebelumnya?</label>
                        <select id="f_ada_izin" class="form-control">
                            <option value="Belum" selected>Belum Ada</option>
                            <option value="Sudah">Sudah Ada</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lokasi Kegiatan Usaha</label>
                        <select id="f_lokasi_jenis" class="form-control">
                            <option value="Daratan" selected>Daratan</option>
                            <option value="Hutan">Kawasan Hutan</option>
                            <option value="Laut">Wilayah Laut</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Luas Lahan Usaha (m&sup2;)</label>
                        <input type="number" id="f_luas" class="form-control" value="45">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Lokasi Usaha <span class="req">*</span></label>
                    <input type="text" id="f_alamat_usaha" class="form-control" value="Jl. Raya Kencana No. 12, Cikalongwetan" required>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Provinsi <span class="req">*</span></label>
                        <input type="text" id="f_provinsi" class="form-control" value="Jawa Barat" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kabupaten / Kota <span class="req">*</span></label>
                        <input type="text" id="f_kab" class="form-control" value="Kab. Bandung Barat" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kode Pos <span class="req">*</span></label>
                        <input type="text" id="f_kodepos" class="form-control" value="40556" required>
                    </div>
                </div>

                <div class="form-group" style="background:#F0F9FF; border:1px solid #BAE6FD; border-radius:8px; padding:16px;">
                    <div style="font-size:13px; font-weight:800; color:var(--oss-blue); margin-bottom:10px;">
                        📍 Penentuan Koordinat Lokasi Usaha (Tipe Peta: Point)
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                        <div>
                            <label class="form-label" style="font-size:12px;">Latitude</label>
                            <input type="text" id="f_lat" class="form-control" value="-6.792132" style="background:#FFF;">
                        </div>
                        <div>
                            <label class="form-label" style="font-size:12px;">Longitude</label>
                            <input type="text" id="f_long" class="form-control" value="107.458922" style="background:#FFF;">
                        </div>
                    </div>
                    <small style="color:var(--oss-muted); display:block; margin-top:6px;">
                        Tipe 'Point' digunakan untuk kegiatan usaha UMKM perseorangan.
                    </small>
                </div>

                <div style="display:flex; justify-content:space-between; margin-top:24px;">
                    <button type="button" class="oss-btn oss-btn-secondary" onclick="prevStep(1)">
                        &larr; Kembali
                    </button>
                    <button type="button" class="oss-btn oss-btn-primary" onclick="nextStep(3)">
                        Lanjut: Pilih KBLI 2020 &rarr;
                    </button>
                </div>
            </div>
        </div>

        <!-- STEP 3: PILIH KBLI -->
        <div class="form-step-content" id="step3">
            <div class="oss-card">
                <div class="section-title">
                    <span>Langkah 3: Pemilihan KBLI 2020 &amp; Data Produk</span>
                    <span style="font-size:12px; color:var(--oss-muted); font-weight:500;">Sesuai Halaman 9 &amp; 13 Modul</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Jenis Kegiatan Usaha</label>
                    <select id="f_jenis_kegiatan" class="form-control">
                        <option value="Utama" selected>Kegiatan Usaha Utama</option>
                        <option value="Pendukung">Kegiatan Usaha Pendukung</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Pilih Kode KBLI (Klasifikasi Baku Lapangan Usaha Indonesia) <span class="req">*</span></label>
                    <select id="f_kbli" class="form-control" onchange="updateKBLIDesc()" required>
                        <option value="10799" selected>10799 - Industri Produk Makanan Lainnya (Keripik, Peyek, dll.)</option>
                        <option value="10710">10710 - Industri Roti dan Kue (Bakery &amp; Pastry)</option>
                        <option value="10792">10792 - Industri Kerupuk, Keripik, Peyek dan Sejenisnya</option>
                        <option value="56101">56101 - Restoran / Rumah Makan</option>
                        <option value="10801">10801 - Industri Pakan Ternak / Olahan</option>
                    </select>
                    <div class="form-hint" id="kbliInfoText">KBLI 10799 memenuhi syarat sertifikasi halal jalur Self-Declare.</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Uraian Bidang Usaha</label>
                    <input type="text" id="f_kbli_uraian" class="form-control" value="Pembuatan dan pengolahan aneka keripik singkong, talas, dan peyek gurih kemasan">
                </div>

                <div class="form-group">
                    <label class="form-label">Ruang Lingkup Kegiatan Usaha</label>
                    <input type="text" id="f_ruang_lingkup" class="form-control" value="Seluruh Wilayah Republik Indonesia">
                </div>

                <div style="background:#F8FAFC; border:1px solid var(--oss-border); border-radius:10px; padding:18px; margin-top:20px;">
                    <div style="font-size:13px; font-weight:800; color:var(--oss-slate); margin-bottom:12px;">
                        📦 Tambah Data Produk / Kapasitas Produksi Usaha (Halaman 13)
                    </div>
                    <div style="display:grid; grid-template-columns:2fr 1fr 1fr; gap:14px;">
                        <div>
                            <label class="form-label" style="font-size:12px;">Jenis / Nama Produk</label>
                            <input type="text" id="f_produk_nama" class="form-control" value="Keripik Singkong Balado &amp; Original" style="background:#FFF;">
                        </div>
                        <div>
                            <label class="form-label" style="font-size:12px;">Kapasitas / Tahun</label>
                            <input type="number" id="f_produk_kapasitas" class="form-control" value="12000" style="background:#FFF;">
                        </div>
                        <div>
                            <label class="form-label" style="font-size:12px;">Satuan Kapasitas</label>
                            <select id="f_produk_satuan" class="form-control" style="background:#FFF;">
                                <option value="Bungkus" selected>Bungkus / Kemasan</option>
                                <option value="Kilogram">Kilogram (Kg)</option>
                                <option value="Porsi">Porsi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div style="display:flex; justify-content:space-between; margin-top:24px;">
                    <button type="button" class="oss-btn oss-btn-secondary" onclick="prevStep(2)">
                        &larr; Kembali
                    </button>
                    <button type="button" class="oss-btn oss-btn-primary" onclick="nextStep(4)">
                        Lanjut: Investasi &amp; Validasi Risiko &rarr;
                    </button>
                </div>
            </div>
        </div>

        <!-- STEP 4: INVESTASI & VALIDASI RISIKO -->
        <div class="form-step-content" id="step4">
            <div class="oss-card">
                <div class="section-title">
                    <span>Langkah 4: Modal Usaha &amp; Validasi Tingkat Risiko</span>
                    <span style="font-size:12px; color:var(--oss-muted); font-weight:500;">Sesuai Halaman 12 Modul</span>
                </div>

                <div class="info-callout" style="background:#F0FDF4; border-color:#22C55E; color:#14532D;">
                    <div>
                        <strong>Ketentuan UMK:</strong> Modal usaha untuk usaha mikro tidak melebihi Rp 1.000.000.000 (satu miliar rupiah), di luar tanah dan bangunan tempat usaha.
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Mesin &amp; Peralatan Produksi (Rp)</label>
                        <input type="number" id="f_modal_mesin" class="form-control" value="5000000" oninput="hitungTotalModal()">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Modal Kerja Operasional (Rp)</label>
                        <input type="number" id="f_modal_kerja" class="form-control" value="10000000" oninput="hitungTotalModal()">
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Investasi Lain-lain (Rp)</label>
                        <input type="number" id="f_modal_lain" class="form-control" value="0" oninput="hitungTotalModal()">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Total Modal Usaha (Rp)</label>
                        <input type="text" id="f_total_modal_display" class="form-control" value="Rp 15.000.000" readonly style="background:#F1F5F9; font-weight:800; color:var(--oss-navy);">
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Tenaga Kerja Indonesia (Orang)</label>
                        <input type="number" id="f_tenaga_kerja" class="form-control" value="2">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Perkiraan Mulai Produksi</label>
                        <input type="text" id="f_tgl_operasi" class="form-control" value="Sudah Beroperasi">
                    </div>
                </div>

                <div style="margin:20px 0; text-align:center;">
                    <button type="button" class="oss-btn oss-btn-primary" onclick="validasiRisiko()" style="padding:12px 28px;">
                        🔍 Klik untuk Validasi Risiko Usaha
                    </button>
                </div>

                <div class="risk-result-box" id="riskResultBox">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                        <span class="risk-badge">Validasi Berhasil: Risiko Rendah</span>
                        <span style="font-size:12px; font-weight:700; color:#047857;">PP No. 5 Tahun 2021</span>
                    </div>
                    <h4 style="margin:0 0 6px; font-size:16px; color:#065F46; font-weight:800;">
                        Skala Usaha: Mikro (UMK) &bull; Tingkat Risiko: RENDAH
                    </h4>
                    <p style="margin:0; font-size:13px; color:#047857; line-height:1.5;">
                        Usaha Anda tergolong <strong>Risiko Rendah</strong>. Untuk kegiatan usaha berisiko rendah, <strong>Nomor Induk Berusaha (NIB) berlaku sebagai legalitas tunggal</strong> perizinan berusaha, izin edar, dan standar operasional yang langsung berlaku efektif tanpa memerlukan verifikasi audit lapangan tambahan!
                    </p>
                </div>

                <div style="display:flex; justify-content:space-between; margin-top:24px;">
                    <button type="button" class="oss-btn oss-btn-secondary" onclick="prevStep(3)">
                        &larr; Kembali
                    </button>
                    <button type="button" class="oss-btn oss-btn-primary" onclick="nextStep(5)">
                        Lanjut: Pernyataan Mandiri &rarr;
                    </button>
                </div>
            </div>
        </div>

        <!-- STEP 5: PERNYATAAN MANDIRI -->
        <div class="form-step-content" id="step5">
            <div class="oss-card">
                <div class="section-title">
                    <span>Langkah 5: Pernyataan Mandiri &amp; Penerbitan NIB</span>
                    <span style="font-size:12px; color:var(--oss-muted); font-weight:500;">Sesuai Halaman 14–17 Modul</span>
                </div>

                <div class="checklist-box">
                    <label>
                        <input type="checkbox" id="chk_kkpr" checked required>
                        <div>
                            <strong>Persetujuan Kesesuaian Kegiatan Pemanfaatan Ruang (PKKPR)</strong>
                            <div style="font-size:12px; color:var(--oss-muted); font-weight:400; margin-top:2px;">
                                Lokasi usaha telah sesuai dengan tata ruang wilayah dan diterbitkan secara otomatis oleh sistem OSS bagi skala UMK.
                            </div>
                        </div>
                    </label>
                </div>

                <div class="checklist-box">
                    <label>
                        <input type="checkbox" id="chk_sppl" checked required>
                        <div>
                            <strong>Surat Pernyataan Kesanggupan Pengelolaan dan Pemantauan Lingkungan Hidup (SPPL)</strong>
                            <div style="font-size:12px; color:var(--oss-muted); font-weight:400; margin-top:2px;">
                                Bersedia menjaga kebersihan lingkungan, mengelola limbah domestik, dan mematuhi ketentuan perlindungan lingkungan hidup.
                            </div>
                        </div>
                    </label>
                </div>

                <div class="checklist-box">
                    <label>
                        <input type="checkbox" id="chk_k3l" checked required>
                        <div>
                            <strong>Pernyataan Mandiri K3L (Kesehatan, Keselamatan Kerja, dan Lingkungan)</strong>
                            <div style="font-size:12px; color:var(--oss-muted); font-weight:400; margin-top:2px;">
                                Bersedia menerapkan prinsip sanitasi higienis, keselamatan bagi pekerja, dan menjaga standar kualitas produk.
                            </div>
                        </div>
                    </label>
                </div>

                <div class="checklist-box">
                    <label>
                        <input type="checkbox" id="chk_halal" checked required>
                        <div>
                            <strong>Pernyataan Kesediaan Memenuhi Standar Halal (Bina UMK)</strong>
                            <div style="font-size:12px; color:var(--oss-muted); font-weight:400; margin-top:2px;">
                                Berkomitmen menggunakan bahan-bahan halal dan segera mengurus Sertifikasi Halal melalui BPJPH/LP3H.
                            </div>
                        </div>
                    </label>
                </div>

                <div style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:10px; padding:18px; margin:24px 0;">
                    <label style="display:flex; gap:12px; align-items:center; cursor:pointer;">
                        <input type="checkbox" id="chk_final" checked required style="width:20px; height:20px; accent-color:var(--oss-blue);">
                        <span style="font-size:13px; font-weight:800; color:var(--oss-navy);">
                            Dengan ini saya menyatakan bahwa seluruh data yang diisi adalah benar dan dapat dipertanggungjawabkan sesuai peraturan perundang-undangan.
                        </span>
                    </label>
                </div>

                <div style="display:flex; justify-content:space-between; margin-top:24px;">
                    <button type="button" class="oss-btn oss-btn-secondary" onclick="prevStep(4)">
                        &larr; Kembali
                    </button>
                    <button type="submit" class="oss-btn oss-btn-success" style="padding:14px 32px; font-size:15px;">
                        🚀 Terbitkan Nomor Induk Berusaha (NIB) &rarr;
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let currentStep = 1;

    function jumpToStep(step) {
        if (step > currentStep + 1) {
            tampilkanToast('Selesaikan langkah berurutan terlebih dahulu.');
            return;
        }
        showStep(step);
    }

    function showStep(step) {
        currentStep = step;
        for (let i = 1; i <= 5; i++) {
            const el = document.getElementById('step' + i);
            const tab = document.getElementById('tabNav' + i);
            if (el) el.classList.toggle('active', i === step);
            if (tab) {
                tab.classList.toggle('active', i === step);
                tab.classList.toggle('done', i < step);
            }
        }
        window.scrollTo({ top: 120, behavior: 'smooth' });
    }

    function nextStep(step) {
        showStep(step);
    }

    function prevStep(step) {
        showStep(step);
    }

    function updateKBLIDesc() {
        const val = document.getElementById('f_kbli').value;
        const txt = document.getElementById('kbliInfoText');
        if (val === '10799') {
            txt.textContent = 'KBLI 10799 memenuhi syarat sertifikasi halal jalur Self-Declare (Produk makanan ringan/keripik).';
        } else if (val === '56101') {
            txt.textContent = 'KBLI 56101 untuk usaha penyedia makanan siap saji / kedai makan.';
        } else {
            txt.textContent = 'KBLI ' + val + ' sesuai untuk pengajuan sertifikasi produk olahan makanan/minuman.';
        }
    }

    function hitungTotalModal() {
        const mesin = parseFloat(document.getElementById('f_modal_mesin').value) || 0;
        const kerja = parseFloat(document.getElementById('f_modal_kerja').value) || 0;
        const lain = parseFloat(document.getElementById('f_modal_lain').value) || 0;
        const total = mesin + kerja + lain;
        document.getElementById('f_total_modal_display').value = 'Rp ' + total.toLocaleString('id-ID');
    }

    function validasiRisiko() {
        const box = document.getElementById('riskResultBox');
        box.classList.add('show');
        tampilkanToast('Validasi Berhasil: Skala UMK dengan Tingkat Risiko Rendah.');
    }

    document.getElementById('btnIsiSemua').addEventListener('click', () => {
        document.getElementById('f_nik').value = '3204123456780002';
        document.getElementById('f_nama').value = 'Wida Aryanti';
        document.getElementById('f_nama_usaha').value = 'Keripik Singkong KREZZ Barokah';
        document.getElementById('f_alamat_usaha').value = 'Jl. Raya Kencana No. 12, Cikalongwetan';
        document.getElementById('f_provinsi').value = 'Jawa Barat';
        document.getElementById('f_kab').value = 'Kab. Bandung Barat';
        document.getElementById('f_kbli').value = '10799';
        document.getElementById('f_modal_mesin').value = 5000000;
        document.getElementById('f_modal_kerja').value = 10000000;
        hitungTotalModal();
        validasiRisiko();
        tampilkanToast('Seluruh kolom formulir NIB berhasil diisi data contoh!');
    });

    document.addEventListener('DOMContentLoaded', () => {
        const d = getSimNIB();
        if (d.nik) document.getElementById('f_nik').value = d.nik;
        if (d.nama) document.getElementById('f_nama').value = d.nama;
        if (d.hp) document.getElementById('f_hp').value = d.hp;
        hitungTotalModal();
    });

    function handleFinishNIB(e) {
        e.preventDefault();

        // Generate NIB nomor simulasi 13 digit
        const randomNib = '1407' + Math.floor(100000000 + Math.random() * 900000000);

        saveSimNIB({
            nik: document.getElementById('f_nik').value.trim(),
            nama: document.getElementById('f_nama').value.trim(),
            nama_usaha: document.getElementById('f_nama_usaha').value.trim(),
            alamat_usaha: document.getElementById('f_alamat_usaha').value.trim(),
            provinsi: document.getElementById('f_provinsi').value.trim(),
            kabupaten: document.getElementById('f_kab').value.trim(),
            kbli: document.getElementById('f_kbli').value,
            uraian_kbli: document.getElementById('f_kbli_uraian').value.trim(),
            produk: document.getElementById('f_produk_nama').value.trim(),
            kapasitas: document.getElementById('f_produk_kapasitas').value,
            satuan_kapasitas: document.getElementById('f_produk_satuan').value,
            total_modal: document.getElementById('f_total_modal_display').value,
            nib: randomNib,
            tanggal_terbit: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }),
            status_nib: 'TERBIT &amp; BERLAKU EFEKTIF'
        });

        window.location.href = "{{ route('simulasi.nib.terbit') }}";
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (window.initOssTour) {
            window.initOssTour('nib_formulir', [
                {
                    element: '.wizard-nav',
                    popover: {
                        title: '5 Tahap Formulir NIB',
                        description: 'Pengajuan NIB terdiri dari 5 langkah: Data Pelaku Usaha, Data Usaha, KBLI & Produk, Modal & Risiko, serta Pernyataan Mandiri.',
                        side: 'bottom'
                    }
                },
                {
                    element: '#f_nik',
                    popover: {
                        title: 'Lengkapi Data per Langkah',
                        description: 'Isi kolom bertanda bintang merah (*), lalu klik <b>Simpan &amp; Lanjutkan</b> di bagian bawah formulir untuk pindah ke langkah berikutnya.',
                        side: 'bottom'
                    }
                },
                {
                    element: '#btnIsiSemua',
                    popover: {
                        title: 'Isi Otomatis Semua Langkah',
                        description: 'Klik tombol ini jika ingin mengisi contoh data di semua langkah sekaligus untuk melihat hasil akhir NIB.',
                        side: 'bottom'
                    }
                }
            ]);
        }
    });
</script>
@endpush
