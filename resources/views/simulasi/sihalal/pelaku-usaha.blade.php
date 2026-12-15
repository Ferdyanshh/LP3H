@extends('layouts.simulasi')

@section('title', 'Detail Pelaku Usaha')

@push('styles')
    @include('simulasi.partials.workspace-style')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<style>
    .business-page { max-width: 1390px; }
    .business-heading { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-bottom: 22px; }
    .business-heading h1 { margin: 0; padding-left: 12px; border-left: 4px solid var(--u700); color: #25263d; font-size: 23px; }
    .business-actions { display: flex; gap: 9px; flex-wrap: wrap; }
    .outline-button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 9px 17px; border: 1px solid var(--u700); border-radius: 8px; background: #fff; color: var(--u700); font-size: 13px; font-weight: 700; cursor: pointer; }
    .outline-button:hover { background: var(--u50); }
    .outline-button.primary { background: var(--u700); color: #fff; }
    .outline-button.danger { border-color: #b91c1c; color: #b91c1c; }
    .business-grid { display: grid; grid-template-columns: minmax(0, 1.7fr) minmax(300px, .7fr); gap: 22px; align-items: start; }
    .business-main, .business-side { display: grid; gap: 22px; }
    .detail-card { overflow: hidden; border: 1px solid #e9e8ee; border-radius: 13px; background: #fff; box-shadow: 0 4px 16px rgba(61,22,81,.07); }
    .detail-card-head { min-height: 57px; padding: 17px 19px; display: flex; align-items: center; justify-content: space-between; gap: 12px; border-bottom: 1px solid #ededf1; }
    .detail-card-head h2 { margin: 0; color: #292b43; font-size: 18px; }
    .detail-card-head h2 small { margin-left: 6px; padding: 3px 8px; border: 1px solid #d2a9d7; border-radius: 99px; color: var(--u700); font-size: 11px; vertical-align: middle; }
    .detail-card-body { padding: 18px 20px; }
    .profile-details { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px 36px; }
    .profile-detail.full { grid-column: 1 / -1; }
    .detail-label { display: block; margin-bottom: 4px; color: #66708a; font-size: 12px; }
    .detail-value { display: block; color: #1e3b68; font-size: 15px; line-height: 1.45; }
    .detail-divider { grid-column: 1 / -1; height: 1px; background: #ececf0; }
    .edit-field { display: none; width: 100%; min-height: 39px; padding: 8px 10px; border: 1px solid #c8bfd0; border-radius: 7px; color: #283c61; font: inherit; font-size: 13px; }
    textarea.edit-field { min-height: 72px; resize: vertical; }
    .edit-field:focus { outline: 2px solid rgba(122,47,148,.18); border-color: var(--u700); }
    .edit-mode .view-value { display: none; }
    .edit-mode .edit-field { display: block; }
    .edit-mode .edit-row { display: table-row; }
    .edit-row { display: none; }
    .edit-footer { display: none; margin-top: 20px; padding-top: 16px; justify-content: flex-end; gap: 9px; border-top: 1px solid #ececf0; }
    .edit-mode .edit-footer { display: flex; }
    .side-list { max-height: 410px; overflow-y: auto; border: 1px solid #eeeef2; border-radius: 11px; }
    .side-item { padding: 15px 16px; border-bottom: 1px solid #eeeef2; }
    .side-item:last-child { border-bottom: 0; }
    .side-item strong { display: block; margin-bottom: 5px; color: #66708a; font-size: 14px; }
    .side-item span { display: block; color: #70788c; font-size: 12px; line-height: 1.5; }
    .side-item b { display: block; margin-top: 4px; color: #6c7080; font-size: 13px; font-weight: 500; }
    .side-footer { padding-top: 14px; }
    .wide-button { width: 100%; }
    .map-box { height: 285px; position: relative; overflow: hidden; border-radius: 11px; background: #dce9ec; }
    .leaflet-container { z-index: 1; font: inherit; }
    .coordinates { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; margin-top: 16px; }
    .data-table-wrap { overflow-x: auto; border: 1px solid #ededf1; border-radius: 11px; }
    .data-table { width: 100%; min-width: 650px; border-collapse: collapse; color: #70788c; font-size: 13px; }
    .data-table th { padding: 13px 17px; background: #f5f5f7; color: #4b5163; text-align: left; font-size: 11px; font-weight: 700; text-transform: uppercase; white-space: nowrap; }
    .data-table td { padding: 14px 17px; border-top: 1px solid #ededf1; vertical-align: top; }
    .data-table td:first-child { width: 50px; }
    .data-table .strong { color: #5e236d; font-weight: 700; }
    .upload-button { padding: 8px 12px; border: 1px solid var(--u700); border-radius: 7px; background: #fff; color: var(--u700); font-size: 12px; font-weight: 700; cursor: pointer; white-space: nowrap; }
    .upload-button:hover { background: var(--u50); }
    .toast { display: none; margin-bottom: 18px; padding: 12px 15px; border: 1px solid #bbf7d0; border-radius: 9px; background: #f0fdf4; color: #166534; font-size: 13px; }
    .toast.show { display: block; }
    .oss-modal[hidden] { display: none; }
    .oss-modal { position: fixed; inset: 0; z-index: 120; display: grid; place-items: center; padding: 20px; background: rgba(31, 30, 46, .55); }
    .oss-dialog { width: min(885px, 100%); max-height: calc(100vh - 40px); overflow-y: auto; border-radius: 13px; background: #fff; box-shadow: 0 20px 60px rgba(33, 22, 50, .3); }
    .oss-dialog-head { padding: 18px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #ededf1; }
    .oss-dialog-head h2 { margin: 0; color: #292b43; font-size: 20px; }
    .oss-close { border: 0; background: transparent; color: #505468; font-size: 24px; cursor: pointer; }
    .oss-dialog-body { padding: 18px 20px; }
    .oss-summary { display: grid; grid-template-columns: 1fr 1fr; gap: 17px 36px; }
    .oss-summary .full { grid-column: 1 / -1; }
    .oss-summary-label { display: block; margin-bottom: 4px; color: #66708a; font-size: 12px; }
    .oss-summary-value { display: block; color: #626a7e; font-size: 14px; line-height: 1.45; }
    .oss-divider { height: 1px; margin: 18px 0; background: #ececf0; }
    .oss-kbli-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
    .oss-kbli-head h3 { margin: 0; color: #34374d; font-size: 15px; }
    .oss-dialog-foot { padding: 14px 20px; display: flex; justify-content: flex-end; gap: 9px; border-top: 1px solid #ededf1; }
    .kbli-entry-modal[hidden] { display: none; }
    .kbli-entry-modal { position: fixed; inset: 0; z-index: 130; display: grid; place-items: center; padding: 20px; background: rgba(31, 30, 46, .6); }
    .kbli-entry-dialog { width: min(720px, 100%); max-height: calc(100vh - 40px); overflow-y: auto; border-radius: 13px; background: #fff; box-shadow: 0 20px 60px rgba(33, 22, 50, .3); }
    .kbli-entry-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .kbli-entry-fields label { display: grid; gap: 6px; color: #626a7e; font-size: 12px; }
    .kbli-entry-fields input, .kbli-entry-fields select, .kbli-entry-fields textarea { width: 100%; min-height: 42px; padding: 10px 12px; border: 1px solid #d9d9e2; border-radius: 8px; background: #fff; color: #34374d; font: inherit; }
    .kbli-entry-fields textarea { min-height: 76px; resize: vertical; }
    .kbli-entry-fields .full { grid-column: 1 / -1; }
    @media (max-width: 650px) { .oss-summary { grid-template-columns: 1fr; }.oss-summary .full { grid-column: auto; }.kbli-entry-fields { grid-template-columns: 1fr; }.kbli-entry-fields .full { grid-column: auto; } }
    @media (max-width: 1000px) { .business-grid { grid-template-columns: 1fr; } .business-side { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 700px) { .business-heading { align-items: flex-start; flex-direction: column; } .profile-details, .coordinates, .business-side { grid-template-columns: 1fr; } .profile-detail.full { grid-column: auto; } }
</style>
@endpush

@section('body')
<div class="workspace-layout">
    @include('simulasi.partials.workspace-sidebar')
    <main class="workspace-main">
        @include('simulasi.partials.workspace-topbar')
        <div class="workspace-page business-page" id="businessPage">
            <div class="business-heading">
                <h1>Detail Pelaku Usaha</h1>
                <div class="business-actions">
                    <a href="{{ route('simulasi.sihalal.pelaku-usaha-edit') }}" class="outline-button" id="editButton">✎ <span>Ubah</span></a>
                    <button type="button" class="outline-button" id="ossButton">⟳ <span>Update Data OSS</span></button>
                </div>
            </div>
            <div class="toast" id="savedNotice">Perubahan profil berhasil disimpan di browser.</div>
            <div class="business-grid">
                <div class="business-main">
                    <section class="detail-card" id="businessProfileCard"><div class="detail-card-head"><h2>Profil</h2><span>⌃</span></div><div class="detail-card-body"><div class="profile-details">
                        <div class="profile-detail full"><span class="detail-label">Nama Pelaku Usaha</span><span class="detail-value view-value" data-view="nama_perusahaan">-</span><input class="edit-field" data-field="nama_perusahaan" type="text" maxlength="120"></div>
                        <div class="profile-detail full"><span class="detail-label">Alamat</span><span class="detail-value view-value" data-view="alamat">-</span><textarea class="edit-field" data-field="alamat" maxlength="300"></textarea></div>
                        <div class="profile-detail"><span class="detail-label">Kota/Kab</span><span class="detail-value view-value" data-view="pabrik_kota">-</span><input class="edit-field" data-field="pabrik_kota" type="text" maxlength="80"></div>
                        <div class="profile-detail"><span class="detail-label">Provinsi</span><span class="detail-value view-value" data-view="pabrik_provinsi">-</span><input class="edit-field" data-field="pabrik_provinsi" type="text" maxlength="80"></div>
                        <div class="profile-detail"><span class="detail-label">Kodepos</span><span class="detail-value view-value" data-view="kodepos">-</span><input class="edit-field" data-field="kodepos" type="text" inputmode="numeric" maxlength="6"></div>
                        <div class="profile-detail"><span class="detail-label">Negara</span><span class="detail-value view-value" data-view="negara">Indonesia</span><input class="edit-field" data-field="negara" type="text" maxlength="60"></div>
                        <div class="profile-detail"><span class="detail-label">Telepon</span><span class="detail-value view-value" data-view="penanggung_jawab_telepon">-</span><input class="edit-field" data-field="penanggung_jawab_telepon" type="tel" inputmode="numeric" maxlength="15"></div>
                        <div class="profile-detail"><span class="detail-label">Email</span><span class="detail-value view-value" data-view="penanggung_jawab_email">-</span><input class="edit-field" data-field="penanggung_jawab_email" type="email" maxlength="120"></div>
                        <div class="detail-divider"></div>
                        <div class="profile-detail"><span class="detail-label">Jenis Badan Usaha</span><span class="detail-value view-value" data-view="jenis_badan_usaha">Lainnya</span><input class="edit-field" data-field="jenis_badan_usaha" type="text" maxlength="80"></div>
                        <div class="profile-detail"><span class="detail-label">Tingkat Usaha</span><span class="detail-value view-value" data-view="kategori">-</span><input class="edit-field" data-field="kategori" type="text" maxlength="40"></div>
                        <div class="profile-detail"><span class="detail-label">Skala Usaha</span><span class="detail-value view-value" data-view="skala">-</span><input class="edit-field" data-field="skala" type="text" maxlength="80"></div>
                        <div class="profile-detail"><span class="detail-label">Modal Dasar</span><span class="detail-value view-value" data-view="modal_dasar">Rp 0</span><input class="edit-field" data-field="modal_dasar" type="number" min="0" step="1"></div>
                        <div class="profile-detail"><span class="detail-label">Asal Usaha</span><span class="detail-value view-value" data-view="asal_usaha">Dalam Negeri</span><input class="edit-field" data-field="asal_usaha" type="text" maxlength="60"></div>
                    </div></div></section>
                    <section class="detail-card" id="businessLocationCard"><div class="detail-card-head"><h2>Koordinat Lokasi Usaha</h2><span>⌃</span></div><div class="detail-card-body"><div class="map-box" id="businessMap"></div><div class="coordinates"><div><span class="detail-label">Latitude</span><span class="detail-value view-value" data-view="latitude">-</span><input class="edit-field" data-field="latitude" type="text" inputmode="decimal"></div><div><span class="detail-label">Longitude</span><span class="detail-value view-value" data-view="longitude">-</span><input class="edit-field" data-field="longitude" type="text" inputmode="decimal"></div></div></div></section>
                    <section class="detail-card" id="responsiblePersonCard"><div class="detail-card-head"><h2>Penanggung Jawab</h2><span>⌃</span></div><div class="detail-card-body"><div class="profile-details"><div class="profile-detail full"><span class="detail-label">Nama</span><span class="detail-value view-value" data-view="penanggung_jawab_nama">-</span><input class="edit-field" data-field="penanggung_jawab_nama" type="text"></div><div class="profile-detail"><span class="detail-label">Nomor Kontak</span><span class="detail-value view-value" data-view="penanggung_jawab_telepon">-</span><input class="edit-field" data-field="penanggung_jawab_telepon" type="tel"></div><div class="profile-detail"><span class="detail-label">Email</span><span class="detail-value view-value" data-view="penanggung_jawab_email">-</span><input class="edit-field" data-field="penanggung_jawab_email" type="email"></div></div></div></section>
                    <section class="detail-card" id="businessLegalCard"><div class="detail-card-head"><h2>Aspek Legal</h2><span>⌃</span></div><div class="detail-card-body"><div class="data-table-wrap"><table class="data-table"><thead><tr><th>No</th><th>Jenis</th><th>No. Dokumen</th><th>Tanggal</th><th>Instansi Penerbit</th><th>Aksi</th></tr></thead><tbody><tr><td>1</td><td>NIB</td><td class="strong" data-text="nib">-</td><td>12/09/2025</td><td>BPKM</td><td><button type="button" class="upload-button" data-upload="NIB">⇧ Unggah File</button></td></tr><tr><td>2</td><td>NPWP</td><td data-text="npwp">-</td><td>01/01/2001</td><td>DITJEN PAJAK</td><td><button type="button" class="upload-button" data-upload="NPWP">⇧ Unggah File</button></td></tr></tbody></table></div></div></section>
                    <section class="detail-card" id="factoryCard"><div class="detail-card-head"><h2>Pabrik</h2><span>⌃</span></div><div class="detail-card-body"><div class="data-table-wrap"><table class="data-table"><thead><tr><th>No</th><th>Nama</th><th>Alamat</th><th>Kecamatan</th><th>Desa/Kelurahan</th></tr></thead><tbody><tr><td>1</td><td data-text="pabrik_nama">-</td><td data-text="pabrik_alamat">-</td><td data-text="pabrik_kecamatan">-</td><td data-text="pabrik_desa">-</td></tr><tr class="edit-row"><td></td><td colspan="4"><div class="profile-details"><input class="edit-field" data-field="pabrik_nama" placeholder="Nama pabrik"><input class="edit-field" data-field="pabrik_alamat" placeholder="Alamat pabrik"><input class="edit-field" data-field="pabrik_kecamatan" placeholder="Kecamatan"><input class="edit-field" data-field="pabrik_desa" placeholder="Desa/Kelurahan"></div></td></tr></tbody></table></div></div></section>
                    <section class="detail-card" id="outletCard"><div class="detail-card-head"><h2>Outlet</h2><span>⌃</span></div><div class="detail-card-body"><div class="data-table-wrap"><table class="data-table"><thead><tr><th>No</th><th>Nama</th><th>Alamat</th><th>Kecamatan</th><th>Desa/Kelurahan</th></tr></thead><tbody><tr><td>1</td><td data-text="outlet_nama">-</td><td data-text="outlet_alamat">-</td><td data-text="outlet_kecamatan">-</td><td data-text="outlet_desa">-</td></tr><tr class="edit-row"><td></td><td colspan="4"><div class="profile-details"><input class="edit-field" data-field="outlet_nama" placeholder="Nama outlet"><input class="edit-field" data-field="outlet_alamat" placeholder="Alamat outlet"><input class="edit-field" data-field="outlet_kecamatan" placeholder="Kecamatan"><input class="edit-field" data-field="outlet_desa" placeholder="Desa/Kelurahan"></div></td></tr></tbody></table></div></div></section>
                    <section class="detail-card" id="halalSupervisorCard"><div class="detail-card-head"><h2>Penyelia halal</h2><span>⌃</span></div><div class="detail-card-body"><div class="data-table-wrap"><table class="data-table"><thead><tr><th>No</th><th>Nama</th><th>No KTP</th><th>No Kontak</th><th>No/Tgl Sertif Penyelia Halal</th><th>No/Tanggal SK</th></tr></thead><tbody><tr><td>1</td><td data-text="penyelia_nama">-</td><td data-text="penyelia_ktp">-</td><td data-text="penyelia_telepon">-</td><td data-text="penyelia_sertifikat">-</td><td data-text="penyelia_sk">-</td></tr><tr class="edit-row"><td></td><td colspan="5"><div class="profile-details"><input class="edit-field" data-field="penyelia_nama" placeholder="Nama penyelia halal"><input class="edit-field" data-field="penyelia_ktp" placeholder="Nomor KTP"><input class="edit-field" data-field="penyelia_telepon" placeholder="Nomor kontak"><input class="edit-field" data-field="penyelia_sertifikat" placeholder="Nomor/tanggal sertifikat"><input class="edit-field" data-field="penyelia_sk" placeholder="Nomor/tanggal SK"></div></td></tr></tbody></table></div></div></section>
                </div>
                <div class="business-side">
                    <section class="detail-card" id="businessPermitsCard"><div class="detail-card-head"><h2>Perizinan <small>7</small></h2><span>⌃</span></div><div class="detail-card-body"><div class="side-list"><div class="side-item"><strong>Sertifikat Standar</strong><span>Kementerian Perindustrian</span><b>12092500546720001 · 12/09/2025</b></div><div class="side-item"><strong>Persetujuan PKPLH</strong><span>Kementerian Lingkungan Hidup dan Kehutanan</span><b>12092501132040134 · 12/09/2025</b></div><div class="side-item"><strong>SPPL</strong><span>Kementerian Lingkungan Hidup dan Kehutanan</span><b>12/09/2025</b></div><div class="side-item"><strong>WLKP</strong><span>Kementerian Ketenagakerjaan</span></div></div><div class="side-footer"><button type="button" class="outline-button wide-button">Lihat Data&nbsp; →</button></div></div></section>
                    <section class="detail-card" id="businessKbliCard"><div class="detail-card-head"><h2>KBLI <small>1</small></h2><span>⌃</span></div><div class="detail-card-body"><div class="side-item" style="border:1px solid #eeeef2;border-radius:11px"><strong class="strong" data-text="kbli">-</strong><span data-text="kbli_nama">-</span><b data-text="kbli_alamat">-</b></div><div class="side-footer"><button type="button" class="outline-button wide-button">Lihat Data&nbsp; →</button></div></div></section>
                </div>
            </div>
        </div>
        <div class="oss-modal" id="ossModal" hidden>
            <div class="oss-dialog" role="dialog" aria-modal="true" aria-labelledby="ossTitle">
                <div class="oss-dialog-head"><h2 id="ossTitle">Data Nomor Induk Berusaha</h2><button type="button" class="oss-close" id="closeOssModal" aria-label="Tutup">×</button></div>
                <div class="oss-dialog-body">
                    <div class="oss-summary">
                        <div><span class="oss-summary-label">Nomor Induk Berusaha</span><span class="oss-summary-value" data-oss="nib">-</span></div>
                        <div><span class="oss-summary-label">Nama Perusahaan</span><span class="oss-summary-value" data-oss="nama_perusahaan">-</span></div>
                        <div class="full"><span class="oss-summary-label">Alamat</span><span class="oss-summary-value" data-oss="alamat">-</span></div>
                        <div><span class="oss-summary-label">NPWP</span><span class="oss-summary-value" data-oss="npwp">-</span></div>
                        <div><span class="oss-summary-label">Status NIB</span><span class="oss-summary-value" data-oss="status">-</span></div>
                        <div><span class="oss-summary-label">Kategori Pelaku Usaha</span><span class="oss-summary-value" data-oss="kategori">-</span></div>
                        <div><span class="oss-summary-label">Modal Dasar</span><span class="oss-summary-value" data-oss="modal_dasar">-</span></div>
                    </div>
                    <div class="oss-divider"></div>
                    <div class="oss-kbli-head"><h3>Daftar Usaha / Kegiatan</h3><button type="button" class="outline-button" id="addKbli">＋ Tambah KBLI</button></div>
                    <div class="data-table-wrap"><table class="data-table"><thead><tr><th>No</th><th>KBLI</th><th>Nama Usaha</th><th>Alamat</th><th>Modal Usaha</th></tr></thead><tbody id="ossKbliRows"><tr><td>1</td><td>-</td><td>-</td><td>-</td><td>Rp 0</td></tr></tbody></table></div>
                </div>
                <div class="oss-dialog-foot"><button type="button" class="outline-button" id="backOssModal">Kembali</button><button type="button" class="outline-button primary" id="submitOssModal">Kirim</button></div>
            </div>
        </div>
        <div class="kbli-entry-modal" id="kbliEntryModal" hidden>
            <div class="kbli-entry-dialog" role="dialog" aria-modal="true" aria-labelledby="kbliEntryTitle">
                <div class="oss-dialog-head"><h2 id="kbliEntryTitle">Masukkan Data KBLI</h2><button type="button" class="oss-close" id="closeKbliEntry" aria-label="Tutup">×</button></div>
                <form id="kbliEntryForm">
                    <div class="oss-dialog-body">
                        <div class="kbli-entry-fields">
                            <label class="full">Pilih KBLI
                                <select id="kbliEntryCode" required><option value="">Pilih KBLI makanan</option>@foreach (config('sihalal.kbli_makanan') as $kbli)<option value="{{ $kbli['kode'] }}">{{ $kbli['kode'] }} — {{ $kbli['nama'] }}</option>@endforeach</select>
                            </label>
                            <label class="full">Uraian Usaha<textarea id="kbliEntryDescription" readonly placeholder="Uraian KBLI akan tampil setelah dipilih"></textarea></label>
                            <label class="full">Alamat Usaha<input id="kbliEntryAddress" type="text" required placeholder="Masukkan alamat kegiatan usaha"></label>
                            <label>Provinsi<select id="kbliEntryProvince" required><option value="">Pilih Provinsi</option><option>Jawa Barat</option><option>DKI Jakarta</option><option>Jawa Tengah</option><option>Jawa Timur</option><option>Banten</option><option>Sumatera Barat</option></select></label>
                            <label>Kab/Kota<select id="kbliEntryCity" required disabled><option value="">Pilih Provinsi dahulu</option></select></label>
                            <label>Kode Pos<input id="kbliEntryPostal" type="text" inputmode="numeric" maxlength="5" placeholder="Contoh: 40111"></label>
                        </div>
                        <p class="oss-summary-label" id="kbliEntryNote" style="margin:12px 0 0">Data KBLI ini disimpan sebagai data simulasi pada browser.</p>
                    </div>
                    <div class="oss-dialog-foot"><button type="button" class="outline-button" id="cancelKbliEntry">Batal</button><button type="submit" class="outline-button primary">Simpan</button></div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    (function () {
        function readJson(key) { try { return JSON.parse(sessionStorage.getItem(key) || 'null'); } catch (error) { return null; } }
        function displayValue(value, fallback) { return value === null || value === undefined || String(value).trim() === '' ? (fallback || '-') : String(value); }
        function formatMoney(value) { return 'Rp ' + Number(value || 0).toLocaleString('id-ID'); }
        var profile = readJson('sim_sihalal_profil') || {};
        var nib = readJson('sim_sihalal_nib') || {};
        var kbliFoodCatalog = @json(config('sihalal.kbli_makanan'));
        var activity = nib.kegiatan && nib.kegiatan[0] ? nib.kegiatan[0] : {};
        var data = Object.assign({ nama_perusahaan: nib.nama_perusahaan || 'WARUNG MAKAN BU SARI (CONTOH)', nib: nib.nib || '1001000000001', npwp: nib.npwp || '-', alamat: nib.alamat || 'Jl. Contoh Raya No. 1, Kota Bandung, Jawa Barat', kategori: nib.kategori || 'UMK', skala: nib.skala || 'Usaha Mikro', modal_dasar: nib.modal_dasar || 0, negara: 'Indonesia', jenis_badan_usaha: 'Lainnya', asal_usaha: 'Dalam Negeri', kbli: activity.kbli || '56101', kbli_nama: activity.nama || 'Restoran dan Rumah Makan', kbli_alamat: activity.alamat || '-', pabrik_nama: 'rumah produksi', pabrik_alamat: nib.alamat || 'Jl. Contoh Raya No. 1', outlet_nama: 'rumah produksi', outlet_alamat: nib.alamat || 'Jl. Contoh Raya No. 1', penyelia_nama: '', penyelia_ktp: '', penyelia_telepon: '', penyelia_sertifikat: '', penyelia_sk: '' }, profile);
        nib = Object.assign({ nib: data.nib, nama_perusahaan: data.nama_perusahaan, alamat: data.alamat, npwp: data.npwp, kategori: data.kategori, skala: data.skala, modal_dasar: data.modal_dasar, kegiatan: data.kegiatan || [{ kbli: data.kbli, nama: data.kbli_nama, alamat: data.kbli_alamat, modal: data.modal_dasar }] }, nib);
        nib.kegiatan = Array.isArray(nib.kegiatan) && nib.kegiatan.length ? nib.kegiatan : [{ kbli: data.kbli, nama: data.kbli_nama, alamat: data.kbli_alamat, modal: data.modal_dasar }];

        function render() {
            document.querySelectorAll('[data-view]').forEach(function (element) { var value = data[element.dataset.view]; element.textContent = element.dataset.view === 'modal_dasar' ? formatMoney(value) : displayValue(value); });
            document.querySelectorAll('[data-text]').forEach(function (element) { element.textContent = displayValue(data[element.dataset.text]); });
        }

        function initializeMap() {
            if (!window.L) return;
            var latitude = Number(data.latitude) || -6.596356;
            var longitude = Number(data.longitude) || 106.797319;
            var map = window.L.map('businessMap', { scrollWheelZoom: false }).setView([latitude, longitude], data.latitude && data.longitude ? 14 : 8);
            window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors', maxZoom: 19 }).addTo(map);
            window.L.marker([latitude, longitude]).addTo(map);
        }

        function closeOssModal() { document.getElementById('ossModal').hidden = true; }
        function renderOssModal() {
            document.querySelectorAll('[data-oss]').forEach(function (element) { var value = nib[element.dataset.oss]; element.textContent = element.dataset.oss === 'modal_dasar' ? formatMoney(value) : displayValue(value); });
            var rows = document.getElementById('ossKbliRows');
            rows.replaceChildren();
            var activities = nib.kegiatan || [];
            (activities.length ? activities : [{}]).forEach(function (item, index) {
                var row = document.createElement('tr');
                [index + 1, item.kbli || '-', item.nama || '-', item.alamat || '-', formatMoney(item.modal || 0)].forEach(function (value) { var cell = document.createElement('td'); cell.textContent = value; row.appendChild(cell); });
                rows.appendChild(row);
            });
        }

        function closeKbliEntry() {
            document.getElementById('kbliEntryModal').hidden = true;
            document.getElementById('kbliEntryForm').reset();
            document.getElementById('kbliEntryCity').replaceChildren(new Option('Pilih Provinsi dahulu', ''));
            document.getElementById('kbliEntryCity').disabled = true;
            document.getElementById('kbliEntryDescription').value = '';
        }

        function setKbliDescription() {
            var selected = kbliFoodCatalog.find(function (item) { return item.kode === document.getElementById('kbliEntryCode').value; });
            document.getElementById('kbliEntryDescription').value = selected ? selected.uraian : '';
        }

        function setKbliCities(province) {
            var cities = {
                'Jawa Barat': ['Kota Bandung', 'Kabupaten Bandung', 'Kota Bogor', 'Kabupaten Bogor', 'Kota Bekasi', 'Kabupaten Bekasi'],
                'DKI Jakarta': ['Kota Administrasi Jakarta Selatan', 'Kota Administrasi Jakarta Timur', 'Kota Administrasi Jakarta Barat'],
                'Jawa Tengah': ['Kota Semarang', 'Kabupaten Semarang', 'Kota Surakarta'],
                'Jawa Timur': ['Kota Surabaya', 'Kabupaten Malang', 'Kota Malang'],
                Banten: ['Kota Tangerang', 'Kabupaten Tangerang', 'Kota Serang'],
                'Sumatera Barat': ['Kota Padang', 'Kabupaten Agam']
            }[province] || [];
            var select = document.getElementById('kbliEntryCity');
            select.replaceChildren(new Option(cities.length ? 'Pilih Kab/Kota' : 'Tidak ada pilihan wilayah contoh', ''));
            cities.forEach(function (city) { select.add(new Option(city, city)); });
            select.disabled = cities.length === 0;
        }

        render();
        initializeMap();
        window.configureSihalalTour('business-profile', [
            { popover: { title: 'Panduan profil usaha', description: 'Kenali data usaha yang akan dipakai dalam latihan pengajuan. Periksa bagian-bagian berikut dan lengkapi data yang relevan melalui tombol Ubah.' } },
            { element: '#businessProfileCard', popover: { title: 'Profil usaha', description: 'Periksa nama usaha, alamat, kontak, kategori, skala, dan modal usaha. Perubahan dilakukan melalui tombol Ubah.' } },
            { element: '#businessLegalCard', popover: { title: 'Dokumen legal', description: 'Periksa data NIB dan NPWP. Tombol Unggah File pada halaman simulasi hanya contoh alur unggah.' } },
            { element: '#factoryCard', popover: { title: 'Data pabrik', description: 'Periksa nama dan alamat tempat produksi. Isi sesuai lokasi kegiatan usaha yang akan digunakan dalam pengajuan.' } },
            { element: '#outletCard', popover: { title: 'Data outlet', description: 'Jika usaha memiliki outlet, periksa lokasi outlet yang dicatat untuk pengajuan.' } },
            { element: '#businessLocationCard', popover: { title: 'Lokasi usaha', description: 'Tinjau titik lokasi pada peta dan koordinatnya. Lokasi membantu menggambarkan tempat kegiatan usaha.' } },
            { element: '#responsiblePersonCard', popover: { title: 'Penanggung jawab', description: 'Periksa nama, nomor kontak, dan email penanggung jawab usaha.' } },
            { element: '#halalSupervisorCard', popover: { title: 'Penyelia halal', description: 'Tinjau data penyelia halal yang dicatat untuk usaha.' } },
            { element: '#businessPermitsCard', popover: { title: 'Perizinan', description: 'Bagian ini merangkum perizinan pendukung yang tersimpan pada data contoh.' } },
            { element: '#businessKbliCard', popover: { title: 'KBLI kegiatan usaha', description: 'Pastikan KBLI sesuai dengan kegiatan usaha makanan. Satu usaha dapat memiliki lebih dari satu KBLI bila menjalankan beberapa kegiatan.' } },
            { element: '#editButton', popover: { title: 'Ubah data', description: 'Gunakan tombol Ubah untuk melengkapi atau memperbaiki data profil, lokasi, pabrik, outlet, dan penanggung jawab.' } },
            { element: '#ossButton', popover: { title: 'Update Data OSS', description: 'Buka data OSS, tambahkan KBLI jika diperlukan, lalu klik Kirim. KBLI ini akan menjadi dasar pilihan kegiatan dan produk di pengajuan Self Declare.' } },
            { popover: { title: 'Lanjut ke pengajuan', description: 'Setelah profil dan KBLI sesuai, buka Pengajuan Self Declare. Jika jenis produk yang dicari belum muncul, periksa kembali KBLI dan lakukan Update Data OSS.' } }
        ], true);
        document.getElementById('ossButton').addEventListener('click', function () {
            nib = readJson('sim_sihalal_nib') || {};
            renderOssModal();
            document.getElementById('ossModal').hidden = false;
            window.configureSihalalTour('business-oss-update', [
                { element: '.oss-summary', popover: { title: 'Data NIB dan usaha', description: 'Periksa NIB, nama perusahaan, alamat, NPWP, status, kategori, dan modal dasar yang ditampilkan.' } },
                { element: '#ossKbliRows', popover: { title: 'Daftar KBLI tersimpan', description: 'Cek kode KBLI dan lokasi kegiatan yang akan digunakan pada pengajuan.' } },
                { element: '#addKbli', popover: { title: 'Tambahkan KBLI bila perlu', description: 'Jika kegiatan usaha belum ada, klik Tambah KBLI dan pilih kode yang paling sesuai dengan kegiatan sebenarnya.' } },
                { element: '#submitOssModal', popover: { title: 'Kirim pembaruan', description: 'Klik Kirim untuk menyimpan pembaruan data OSS simulasi. Setelah itu, pilihan KBLI dapat digunakan dalam pengajuan.' } }
            ], true);
        });
        document.getElementById('closeOssModal').addEventListener('click', closeOssModal);
        document.getElementById('backOssModal').addEventListener('click', closeOssModal);
        document.getElementById('submitOssModal').addEventListener('click', function () { data = Object.assign({}, data, nib); data.kegiatan = nib.kegiatan || []; if (data.kegiatan[0]) { data.kbli = data.kegiatan[0].kbli; data.kbli_nama = data.kegiatan[0].nama; data.kbli_alamat = data.kegiatan[0].alamat; } sessionStorage.setItem('sim_sihalal_nib', JSON.stringify(nib)); sessionStorage.setItem('sim_sihalal_profil', JSON.stringify(data)); render(); closeOssModal(); var notice = document.getElementById('savedNotice'); notice.textContent = 'Data OSS berhasil diperbarui. Selanjutnya buka Pengajuan Self Declare untuk membuat pengajuan.'; notice.classList.add('show'); window.configureSihalalTour('business-oss-next-step', [{ popover: { title: 'Data OSS diperbarui', description: 'KBLI yang dipilih sekarang tersimpan di profil simulasi. Lanjutkan ke halaman Pengajuan Self Declare untuk membuat pengajuan.' } }, { element: 'a[href="{{ route('simulasi.sihalal.self-declare') }}"]', popover: { title: 'Buka Pengajuan Self Declare', description: 'Mulai pengajuan setelah data usaha dan KBLI sudah sesuai.' } }], true); });
        document.getElementById('addKbli').addEventListener('click', function () {
            document.getElementById('kbliEntryModal').hidden = false;
            window.configureSihalalTour('business-add-kbli', [
                { element: '#kbliEntryCode', popover: { title: 'Pilih kegiatan usaha', description: 'Pilih KBLI yang menggambarkan kegiatan usaha. Satu usaha dapat memiliki lebih dari satu KBLI jika memang menjalankan beberapa kegiatan.' } },
                { element: '#kbliEntryAddress', popover: { title: 'Isi lokasi kegiatan', description: 'Masukkan alamat lokasi kegiatan dan lengkapi wilayah serta kode pos.' } },
                { element: '#kbliEntryForm button[type="submit"]', popover: { title: 'Simpan KBLI', description: 'Simpan kegiatan ke daftar, lalu kembali ke jendela Update Data OSS dan klik Kirim.' } }
            ], true);
        });
        document.getElementById('closeKbliEntry').addEventListener('click', closeKbliEntry);
        document.getElementById('cancelKbliEntry').addEventListener('click', closeKbliEntry);
        document.getElementById('kbliEntryCode').addEventListener('change', setKbliDescription);
        document.getElementById('kbliEntryProvince').addEventListener('change', function () { setKbliCities(this.value); });
        document.getElementById('kbliEntryForm').addEventListener('submit', function (event) {
            event.preventDefault();
            var selected = kbliFoodCatalog.find(function (item) { return item.kode === document.getElementById('kbliEntryCode').value; });
            var province = document.getElementById('kbliEntryProvince').value;
            var city = document.getElementById('kbliEntryCity').value;
            if (!selected || !city) return;
            nib.kegiatan = Array.isArray(nib.kegiatan) ? nib.kegiatan : [];
            if (nib.kegiatan.some(function (item) { return item.kbli === selected.kode && item.alamat === document.getElementById('kbliEntryAddress').value.trim(); })) {
                document.getElementById('kbliEntryNote').textContent = 'KBLI dan alamat kegiatan ini sudah ada pada daftar.';
                return;
            }
            var address = document.getElementById('kbliEntryAddress').value.trim();
            nib.kegiatan.push({ kbli: selected.kode, nama: selected.nama, uraian: selected.uraian, jenis_produk: selected.jenis_produk, alamat: address + ', ' + city + ', ' + province, kota: city, provinsi: province, kode_pos: document.getElementById('kbliEntryPostal').value.trim(), modal: Number(nib.modal_dasar) || 0 });
            data.kegiatan = nib.kegiatan;
            sessionStorage.setItem('sim_sihalal_nib', JSON.stringify(nib));
            sessionStorage.setItem('sim_sihalal_profil', JSON.stringify(data));
            render();
            renderOssModal();
            closeKbliEntry();
            var notice = document.getElementById('savedNotice');
            notice.textContent = 'KBLI berhasil ditambahkan ke daftar kegiatan simulasi.';
            notice.classList.add('show');
            window.configureSihalalTour('business-oss-update', [
                { element: '#ossModal', popover: { title: 'KBLI sudah ditambahkan', description: 'KBLI baru sudah masuk daftar. Periksa kembali kegiatan usaha dan lanjutkan dengan mengirim pembaruan data OSS.' } },
                { element: '#submitOssModal', popover: { title: 'Kirim pembaruan OSS', description: 'Klik Kirim agar KBLI yang baru ditambahkan tersimpan sebagai data OSS simulasi.' } }
            ], false);
        });
        document.querySelectorAll('[data-upload]').forEach(function (button) { button.addEventListener('click', function () { window.alert('Unggah ' + button.dataset.upload + ' tersedia pada simulasi ini.'); }); });
    })();
</script>
@endpush
