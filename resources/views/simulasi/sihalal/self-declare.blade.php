@extends('layouts.simulasi')

@section('title', 'Pengajuan Self Declare')

@push('styles')
    @include('simulasi.partials.workspace-style')
<style>
    .wizard { overflow: hidden; }
    .wizard-progress { display: grid; grid-template-columns: repeat(7, minmax(110px, 1fr)); overflow-x: auto; border-bottom: 1px solid var(--garis); background: #fbf9fc; }
    .wizard-step-button { min-width: 110px; padding: 14px 10px; border: 0; border-bottom: 3px solid transparent; background: transparent; color: var(--abu); font: inherit; font-size: 11px; font-weight: 700; cursor: pointer; }
    .wizard-step-button span { width: 25px; height: 25px; margin: 0 auto 6px; display: grid; place-items: center; border-radius: 50%; background: #ebe7ee; color: #6b6575; }
    .wizard-step-button.active { border-bottom-color: var(--u700); color: var(--u700); }
    .wizard-step-button.active span, .wizard-step-button.done span { background: var(--u700); color: #fff; }
    .wizard-panel { display: none; padding: 24px; }
    .wizard-panel.active { display: block; }
    .wizard-panel h2 { margin: 0 0 6px; font-size: 20px; }
    .wizard-intro { margin: 0 0 22px; color: var(--abu); font-size: 13px; line-height: 1.6; }
    .wizard-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .wizard-grid.three { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .wizard-field label, .wizard-label { display: block; margin-bottom: 7px; color: #44384d; font-size: 12px; font-weight: 700; }
    .wizard-field .input { min-height: 44px; }
    .wizard-field textarea.input { min-height: 94px; resize: vertical; }
    .wizard-field small { display: block; margin-top: 5px; color: var(--abu); font-size: 11px; }
    .question-list { display: grid; gap: 13px; }
    .question { padding: 15px; border: 1px solid var(--garis); border-radius: 11px; background: #fcfbfd; }
    .question strong { display: block; margin-bottom: 10px; font-size: 13px; }
    .question .choice-row { gap: 0; flex-shrink: 0; border: 1px solid #dfe0e7; border-radius: 8px; overflow: hidden; background:#fff; }.question .choice-row label { min-width: 62px; justify-content:center; padding: 9px 10px; border-left:1px solid #dfe0e7; }.question .choice-row label:first-child { border-left:0; }.question .choice-row input { accent-color: var(--u700); }
    .choice-row { display: flex; gap: 18px; flex-wrap: wrap; }
    .choice-row label { display: inline-flex; align-items: center; gap: 7px; color: #51475a; font-size: 13px; cursor: pointer; }
    .document-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-top: 20px; }
    .document-card { padding: 15px; display: flex; align-items: center; justify-content: space-between; gap: 12px; border: 1px solid var(--garis); border-radius: 11px; background: #fcfbfd; }
    .document-card b { display: block; margin-bottom: 4px; font-size: 13px; }
    .document-card small { color: var(--abu); font-size: 11px; }
    .inline-form { margin-bottom: 18px; padding: 17px; border: 1px solid var(--u200); border-radius: 12px; background: var(--u50); }
    .form-actions { display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 16px; }
    .wizard-actions { padding: 16px 24px; display: flex; align-items: center; justify-content: space-between; gap: 12px; border-top: 1px solid var(--garis); background: #fcfbfd; }
    .step-error { display: none; margin: 0 24px 18px; padding: 11px 13px; border-radius: 9px; background: #fff1f2; color: #991b1b; font-size: 12px; }
    .step-error.show { display: block; }
    .material-picks { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; max-height: 170px; padding: 10px; overflow-y: auto; border: 1px solid var(--garis); border-radius: 10px; background: #fff; }
    .material-picks label { display: flex; align-items: center; gap: 7px; font-size: 12px; }
    .review-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 20px; }
    .review-card { padding: 15px; border: 1px solid var(--garis); border-radius: 11px; background: #fcfbfd; }
    .review-card span { display: block; color: var(--abu); font-size: 11px; }
    .review-card strong { display: block; margin-top: 4px; font-size: 22px; }
    .review-checklist { display: grid; gap: 9px; }
    .review-item { padding: 11px 13px; display: flex; align-items: center; justify-content: space-between; gap: 14px; border: 1px solid var(--garis); border-radius: 9px; font-size: 13px; }
    .review-item span:last-child { font-weight: 700; }
    .review-item.ready span:last-child { color: #15803d; }
    .review-item.missing span:last-child { color: #b91c1c; }
    .declaration-box { padding: 18px; border: 1px solid var(--u200); border-radius: 12px; background: var(--u50); color: #4c4055; font-size: 13px; line-height: 1.7; }
    .declaration-choice { margin-top: 15px; display: flex; align-items: flex-start; gap: 9px; font-weight: 600; }
    .submission-menu { position:relative; width:max-content; }.submission-menu summary { list-style:none; cursor:pointer; padding:2px 8px; border-radius:50%; font-size:20px; }.submission-menu summary::-webkit-details-marker { display:none; }.submission-menu[open] summary { background:#efedf1; }.submission-menu div { position:absolute; right:0; z-index:5; display:grid; min-width:130px; padding:5px; border:1px solid var(--garis); border-radius:9px; background:white; box-shadow:0 7px 18px rgba(35,20,45,.14); }.submission-menu button { padding:8px 10px; border:0; border-radius:5px; background:white; color:#44384d; text-align:left; cursor:pointer; }.submission-menu button:hover { background:var(--u50); }.submission-pagination { display:flex; justify-content:flex-end; align-items:center; gap:12px; padding:16px 8px 0; color:var(--abu); font-size:12px; }.submission-pagination label { display:flex; align-items:center; gap:8px; }.submission-pagination select { padding:7px 10px; border:1px solid var(--garis); border-radius:6px; background:#fff; }.submission-pagination button { border:0; padding:6px; background:transparent; color:var(--abu); font-size:18px; cursor:pointer; }.submission-pagination button:disabled { opacity:.4; cursor:default; }
    .detail-breadcrumb { display:flex; align-items:center; gap:12px; margin:4px 0 18px; color:var(--abu); font-size:12px; }.detail-breadcrumb button { border:0; padding:0; color:inherit; background:transparent; cursor:pointer; }.detail-heading h1 { display:flex; align-items:center; gap:9px; }.detail-heading p { margin:4px 0 0; color:var(--abu); font-size:12px; }.detail-delete { color:#ef4444!important; border-color:#fecaca!important; }
    .application-detail-grid { display:grid; grid-template-columns:minmax(0,2.15fr) minmax(235px,.9fr); gap:16px; align-items:start; }.application-detail-main, .application-detail-sidebar { display:grid; gap:16px; }.application-detail-sidebar { gap:12px; }.application-detail-grid .workspace-card { margin:0; padding:18px; }.application-detail-grid .workspace-card-head { margin:-18px -18px 16px; padding:15px 18px; }.application-detail-grid small { color:var(--abu); }.application-detail-grid p { margin:5px 0 0; }.detail-data-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px 20px; }.detail-data-grid small,.sidebar-data span { display:block; color:var(--abu); font-size:11px; }.detail-data-grid p { font-size:13px; }.application-detail-main .workspace-card h3 { margin:15px 0 10px; font-size:13px; }.application-detail-main .workspace-card hr { margin:18px 0; border:0; border-top:1px solid var(--garis); }.detail-kbli { display:flex; align-items:end; gap:8px; width:min(100%,440px); margin-top:16px; }.detail-kbli label { flex:1; display:grid; gap:5px; color:var(--abu); font-size:11px; }.detail-kbli select { height:40px; padding:8px; border:1px solid var(--garis); border-radius:7px; background:white; }.sidebar-data { display:grid; gap:0; margin-top:12px; }.sidebar-data>div { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:8px 0; border-bottom:1px solid #f0edf2; font-size:11px; }.sidebar-data>div:last-child { border-bottom:0; }.sidebar-data b { text-align:right; font-weight:600; }.download-list { display:grid; margin-top:10px; }.download-item { display:flex; align-items:center; justify-content:space-between; gap:8px; padding:8px 0; border-bottom:1px solid #f0edf2; font-size:11px; }.download-item small { display:block; }.download-item button { white-space:nowrap; }.detail-timeline { display:flex; gap:11px; margin-top:12px; font-size:11px; }.detail-timeline i { width:12px; height:12px; flex:0 0 12px; border:3px solid #e9d5f0; border-radius:50%; background:var(--u700); }.detail-timeline small { display:block; margin-top:4px; }
    .application-editor { padding:24px; }.editor-title { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; }.editor-title h1 { margin:4px 0 0; font-size:22px; }.editor-back { border:0; padding:0; background:transparent; color:var(--abu); cursor:pointer; }.editor-layout { display:grid; grid-template-columns:minmax(0,1fr) 230px; gap:18px; align-items:start; }.editor-main { min-width:0; }.editor-tabs { display:flex; gap:10px; overflow-x:auto; border-bottom:1px solid var(--garis); margin-bottom:16px; counter-reset:editor-tab; }.editor-tab { flex:0 0 auto; padding:12px 14px; border:0; border-bottom:2px solid transparent; background:transparent; color:var(--abu); font:inherit; font-size:12px; cursor:pointer; }.editor-tab:disabled { opacity:.45; cursor:not-allowed; }.editor-tab::before { counter-increment:editor-tab; content:counter(editor-tab); display:inline-grid; place-items:center; width:18px; height:18px; margin-right:7px; border:1px solid currentColor; border-radius:50%; font-size:10px; }.editor-tab.active { border-color:var(--u700); color:var(--u700); font-weight:700; }.editor-panel { display:none; }.editor-panel.active { display:grid; gap:14px; }.editor-panel .workspace-card { padding:18px; }.editor-data-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; }.editor-data-grid div { display:grid; gap:4px; }.editor-data-grid strong { font-size:13px; font-weight:500; }.editor-form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px 18px; align-items:start; }.editor-form-grid label,.application-editor .wizard-grid label { display:grid; grid-template-rows:auto 44px; align-content:start; gap:6px; min-width:0; color:#5d6274; font-size:12px; line-height:1.4; }.editor-form-grid .input { display:block; width:100%; min-width:0; height:44px; min-height:44px; margin:0; padding:9px 13px; border-radius:7px; font-size:13px; line-height:1.3; }.editor-document-actions { display:flex; gap:8px; }.editor-sidebar { display:grid; gap:12px; align-content:start; }.editor-sidebar .workspace-card { padding:16px; }.editor-sidebar h3 { margin:0 0 12px; font-size:14px; }.editor-sidebar p { margin:0; color:var(--abu); font-size:12px; line-height:1.55; overflow-wrap:anywhere; }.editor-tracking-row { display:flex; gap:10px; align-items:flex-start; font-size:12px; }.editor-tracking-dot { flex:0 0 12px; width:12px; height:12px; margin-top:3px; border:3px solid #e9d5f0; border-radius:50%; background:var(--u700); }.editor-tracking-row small { display:block; margin-top:4px; color:var(--abu); }.editor-code-field { display:grid; gap:7px; max-width:380px; color:#5d6274; font-size:12px; }.editor-help { color:var(--abu); font-size:12px; }.editor-panel .workspace-alert { margin:14px 0; }.editor-modal-dialog { width:min(680px,100%); }.editor-modal-field { display:grid; gap:6px; margin-bottom:13px; color:#52576b; font-size:12px; }.editor-modal-field input,.editor-modal-field select,.editor-modal-field textarea { min-height:42px; padding:9px 12px; border:1px solid #dfe0e7; border-radius:7px; font:inherit; }.editor-modal-field textarea { min-height:85px; }
    .editor-invalid { border-color:#dc2626 !important; box-shadow:0 0 0 1px #dc2626; }
    .submitted-card { padding: 55px 24px; text-align: center; }
    .submitted-card .workspace-empty-icon { background: var(--ok-bg); color: var(--ok); }
    .submission-card { overflow: hidden; border-radius: 14px; background: #fff; box-shadow: 0 4px 16px rgba(61,22,81,.07); }
    .submission-head { padding: 15px 20px; background: linear-gradient(110deg, #762788, #54205e); color: #fff; font-weight: 700; }
    .submission-body { padding: 20px; }.submission-search { margin-bottom: 16px; }.submission-search input { width: 360px; max-width: 100%; min-height: 42px; padding: 9px 13px 9px 39px; border: 1px solid #dfe0e7; border-radius: 7px; font: inherit; }
    .submission-table-wrap { overflow-x: auto; border: 1px solid #ededf1; border-radius: 10px; }.submission-table { width: 100%; min-width: 850px; border-collapse: collapse; color: #70788c; font-size: 13px; }.submission-table th { padding: 14px 17px; background: #f5f5f7; color: #4b5163; text-align: left; font-size: 11px; text-transform: uppercase; }.submission-table td { padding: 14px 17px; border-top: 1px solid #ededf1; }.submission-empty-cell { padding: 45px !important; text-align: center; color: #8a8fa0; }
    .submission-actions { display:flex; justify-content:flex-end; gap:10px; margin-bottom:18px; }
    #wizard[hidden] { display:none; }
    .wizard-progress { grid-template-columns: repeat(6, minmax(110px, 1fr)); }
    #wizard { position: relative; display: block; overflow: hidden; padding: 0; background: #fff; }
    #wizard > .workspace-card-head, #wizard > .wizard-progress, #wizard > .wizard-panel, #wizard > .step-error, #wizard > .wizard-actions { width: 100%; margin-left: 0; margin-right: 0; }
    #wizard.questionnaire-mode { position: fixed; inset: 0; z-index: 1100; display: block; overflow-y: auto; padding: 24px; border: 0; border-radius: 0; background: rgba(31,28,51,.56); box-shadow: none; }
    #wizard.questionnaire-mode > .workspace-card-head, #wizard.questionnaire-mode > .wizard-progress, #wizard.questionnaire-mode > .wizard-panel:not([data-panel="0"]) { display: none; }
    #wizard.questionnaire-mode > .wizard-panel[data-panel="0"], #wizard.questionnaire-mode > .wizard-actions, #wizard.questionnaire-mode > .step-error { width: min(680px, 100%); margin-left: auto; margin-right: auto; background: #fff; }
    #wizard.questionnaire-mode > .wizard-panel[data-panel="0"] { margin-top: max(0px, calc((100vh - 820px) / 2)); border-radius: 12px 12px 0 0; }
    #wizard.questionnaire-mode > .step-error { margin-bottom: 0; padding: 10px 24px; }
    #wizard.questionnaire-mode > .wizard-actions { margin-bottom: max(0px, calc((100vh - 820px) / 2)); border-radius: 0 0 12px 12px; }
    #wizard.questionnaire-mode .wizard-actions #previousStep { margin-left: auto; }
    .questionnaire-title { display:flex; align-items:center; justify-content:space-between; gap:12px; }.questionnaire-title button { border:0; background:transparent; color:#5a5d70; font-size:24px; line-height:1; cursor:pointer; }
    .service-modal[hidden] { display:none; }.service-modal { position: fixed; inset: 0; z-index: 1200; display:grid; place-items:center; padding:20px; background:rgba(31,28,51,.56); }.service-dialog { width:min(680px,100%); max-height:calc(100vh - 40px); overflow:auto; border-radius:14px; background:#fff; box-shadow:0 20px 60px rgba(35,20,51,.25); }.service-head { display:flex; justify-content:space-between; padding:20px 24px; border-bottom:1px solid var(--garis); }.service-head h2 { margin:0; font-size:20px; }.service-head p { margin:6px 0 0; color:var(--abu); font-size:13px; }.service-body { padding:22px 24px; }.service-option { padding:20px; border:1px solid #ece8ef; border-radius:12px; box-shadow:0 5px 16px rgba(61,22,81,.08); text-align:center; }.service-option h3 { margin:0 0 8px; font-size:20px; }.service-option p { margin:0 0 18px; color:var(--abu); font-size:13px; }.service-option .btn { width:100%; }.service-field { margin-top:24px; }.service-field label { display:block; margin-bottom:7px; color:#44384d; font-size:12px; font-weight:700; }.service-field select { width:100%; min-height:44px; padding:9px 12px; border:1px solid #dfe0e7; border-radius:7px; font:inherit; }.service-foot { display:flex; justify-content:flex-end; gap:10px; padding:16px 24px; border-top:1px solid var(--garis); }
    .service-head .modal-close { border:0; background:transparent; color:#41465e; font-size:24px; cursor:pointer; }
    .material-search-row { display:grid; grid-template-columns:minmax(0,1fr) auto; gap:8px; }
    .material-search-row input { width:100%; min-width:0; }
    .material-catalog-results { overflow:auto; border:1px solid var(--garis); border-radius:8px; }
    .material-catalog-results table { width:100%; border-collapse:collapse; font-size:12px; }
    .material-catalog-results th,.material-catalog-results td { padding:10px; border-bottom:1px solid var(--garis); text-align:left; white-space:nowrap; }
    .material-catalog-results th { background:#f6f5f8; }
    .material-catalog-results button { border:0; background:transparent; color:var(--u700); font-size:18px; cursor:pointer; }
    .material-lookup-modal { z-index:1300; }
    .material-lookup-modal .service-dialog { width:min(900px,100%); }
    .material-lookup-summary { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 14px; color:var(--abu); font-size:12px; }
    .material-lookup-help { margin-top:12px; padding:12px 14px; border:1px solid #e9c46a; border-radius:9px; background:#fff8e6; color:#5d4a1e; font-size:12px; line-height:1.55; }
    .material-lookup-filters { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px; }
    .material-lookup-table-wrap { margin-top:18px; }
    .product-mapping-notice { padding:10px 14px; border-radius:6px; background:#f4eafa; color:#68287a; font-size:12px; }
    .product-type-hint { display:block; margin:-5px 0 12px; color:var(--u700); font-size:12px; }
    .product-material-choice { display:flex; align-items:center; gap:8px; padding:9px 0; color:#52576b; font-size:13px; }
    .editor-modal-dialog.product-modal-dialog { width:min(820px,100%); }
    .editor-process-entry { display:grid; grid-template-columns:130px minmax(0,1fr) auto; gap:12px; align-items:start; margin:14px 0 34px; }
    .editor-process-entry label,.editor-process-description { color:#5d6274; font-size:13px; }
    .editor-process-input { display:grid; gap:4px; min-width:0; }
    .editor-process-input .input { min-width:0; }
    .editor-process-error { color:#c2413b; font-size:11px; }
    .editor-process-error[hidden] { display:none; }
    .editor-process-description { display:grid; gap:8px; }
    .editor-process-description textarea { width:100%; min-height:130px; resize:vertical; }
    .editor-declaration-data { display:grid; grid-template-columns:minmax(180px,260px) minmax(0,1fr); gap:10px 16px; margin:22px 0; font-size:13px; }
    .editor-declaration-data dt { font-weight:600; }
    .editor-declaration-data dd { margin:0; }
    .editor-declaration-list { padding-left:22px; line-height:1.7; }
    .editor-declaration-signature { display:grid; gap:18px; width:max-content; margin:38px 0 18px; }
    .editor-declaration-actions { display:flex; justify-content:flex-end; gap:8px; }
    .product-action-menu { position:relative; display:inline-flex; }
    .product-action-options { position:absolute; top:100%; right:0; z-index:5; min-width:205px; padding:5px; border:1px solid var(--garis); border-radius:7px; background:#fff; box-shadow:0 6px 18px #24132a24; }
    .product-action-options[hidden] { display:none; }
    .product-action-options button { display:block; width:100%; padding:9px 10px; border:0; border-radius:5px; background:#fff; color:var(--abu); text-align:left; font:inherit; font-size:12px; cursor:pointer; }
    .product-action-options button:hover { background:#f6f2f8; color:var(--u700); }
    @media (max-width:760px) { .material-lookup-filters { grid-template-columns:1fr; } }
    @media (max-width:760px) { .editor-process-entry { grid-template-columns:1fr; }.editor-declaration-data { grid-template-columns:1fr; gap:4px; }.editor-declaration-data dd { margin-bottom:10px; } }
    #downloadEditorTemplate[hidden] { display:none !important; }
    .sim-banner[hidden] { display:none; }
    @media (max-width: 760px) {
        .wizard-grid, .wizard-grid.three, .document-grid, .review-grid { grid-template-columns: 1fr; }
        .application-detail-grid { grid-template-columns:1fr; }
        .editor-layout { grid-template-columns:1fr; }.editor-tracking { position:static; }.editor-data-grid,.editor-form-grid { grid-template-columns:1fr; }.editor-title { align-items:flex-start; }
        .material-picks { grid-template-columns: 1fr; }
        .wizard-panel { padding: 18px; }
        .wizard-actions { padding: 14px 18px; }
    }
</style>
@endpush

@section('body')
<div class="workspace-layout">
    @include('simulasi.partials.workspace-sidebar')

    <main class="workspace-main">
        @include('simulasi.partials.workspace-topbar')

        <div class="workspace-page">
            <div class="workspace-heading" id="selfDeclareHeading">
                <div>
                    <span class="workspace-eyebrow">Sertifikasi Halal</span>
                    <h1>Pengajuan Self Declare</h1>
                    <p>Latihan pengajuan sertifikasi halal mandiri untuk pelaku usaha mikro dan kecil.</p>
                </div>
                <a href="{{ route('simulasi.sihalal.status') }}" class="btn btn-garis">@include('simulasi.partials.ikon', ['nama' => 'list']) Status Permohonan</a>
            </div>

            <div class="workspace-alert" id="simulationNotice">
                Gunakan data contoh. Semua isian tersimpan sementara di browser dan tidak dikirim ke BPJPH atau server LP3H.
            </div>
            <div class="workspace-alert danger" id="roleNotice" hidden>
                Menu pengajuan hanya tersedia untuk tipe pengguna Pelaku Usaha. Akun Fasilitator digunakan untuk proses pendampingan.
            </div>
            <div class="workspace-alert danger" id="businessNotice" hidden></div>

            <section class="submission-card" id="emptyState">
                <div class="submission-head">▣ &nbsp; Daftar Pengajuan</div>
                <div class="submission-body"><div class="submission-actions"><button type="button" class="btn btn-primer" id="startApplication">＋ &nbsp;Buat Pengajuan</button></div><div class="submission-search"><input id="submissionSearch" type="search" placeholder="⌕  Cari Data"></div><div class="submission-table-wrap"><table class="submission-table"><thead><tr><th>No</th><th>Nomor Daftar</th><th>Tanggal</th><th>Nama PU</th><th>Jenis Produk</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="submissionRows"><tr><td colspan="7" class="submission-empty-cell">Belum ada pengajuan.</td></tr></tbody></table></div><div class="submission-pagination"><label>Baris per halaman <select id="pageSize"><option>10</option><option>25</option><option>50</option></select></label><span id="pageSummary">0–0 dari 0</span><button type="button" id="firstPage" aria-label="Halaman pertama">|‹</button><button type="button" id="previousPage" aria-label="Halaman sebelumnya">‹</button><button type="button" id="nextPage" aria-label="Halaman berikutnya">›</button><button type="button" id="lastPage" aria-label="Halaman terakhir">›|</button></div></div>
            </section>

            <section class="workspace-card submitted-card" id="submittedState" hidden>
                <div class="workspace-empty-icon">@include('simulasi.partials.ikon', ['nama' => 'shield'])</div>
                <h2>Pengajuan sudah dikirim</h2>
                <p>Pengajuan contoh sudah masuk ke tahap pemeriksaan Fasilitator.</p>
                <a href="{{ route('simulasi.sihalal.status') }}" class="btn btn-primer">Lihat Status Permohonan</a>
            </section>

            <section class="application-detail-state" id="detailState" hidden>
                <div class="detail-breadcrumb"><button type="button" id="backToSubmissions">‹ Kembali</button><span>Sertifikasi Halal / Pengajuan Self Declare / Detail</span></div>
                <div class="workspace-heading detail-heading" style="margin:0 0 20px">
                    <div><h1>Detail Pengajuan Self Declare <span class="workspace-badge warning" id="detailStatus">Draft PU</span></h1><p id="detailNumber"></p></div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap"><button type="button" class="btn btn-garis detail-delete" id="deleteDraft" aria-label="Hapus pengajuan">🗑</button><button type="button" class="btn btn-garis" id="editApplication">Ubah ✎</button><button type="button" class="btn btn-primer" id="submitDraft">Kirim ➤</button></div>
                </div>
                <div class="application-detail-grid">
                    <div class="application-detail-main">
                        <article class="workspace-card"><div class="workspace-card-head"><h2>Pengajuan Sertifikasi Halal</h2><span class="detail-chevron">⌃</span></div><h3>Data Pengajuan</h3><div class="detail-data-grid"><div><small>No. ID</small><p id="detailNumberValue">-</p></div><div><small>Tanggal</small><p id="detailDate">-</p></div><div><small>No. Surat Permohonan</small><p id="detailRequestNumber">-</p></div><div><small>Tanggal Permohonan</small><p id="detailRequestDate">-</p></div><div><small>Jenis Layanan</small><p id="detailServiceType">-</p></div><div><small>Jenis Produk</small><p id="detailProductType">-</p></div><div><small>Merk Dagang</small><p id="detailBrand">-</p></div><div><small>Area Pemasaran</small><p id="detailMarket">-</p></div><div><small>Pendamping</small><p id="detailMentor">-</p></div><div><small>Lembaga Pendamping</small><p id="detailCompanion">-</p></div></div><div class="detail-kbli"><label for="detailKbli">KBLI</label><select id="detailKbli"><option value="">Pilih KBLI</option>@foreach (config('sihalal.nib_contoh') as $usaha) @foreach ($usaha['kegiatan'] as $kegiatan)<option value="{{ $kegiatan['kbli'] }}">{{ $kegiatan['nama'] }}</option>@endforeach @endforeach</select><button type="button" class="btn btn-garis btn-kecil" id="updateDetailKbli">Update</button></div><hr><h3>Data Perusahaan</h3><div class="detail-data-grid"><div><small>Nama Perusahaan</small><p id="detailBusiness">-</p></div><div style="grid-column:1/-1"><small>Alamat</small><p id="detailAddress">-</p></div><div><small>Kota / Kab</small><p id="detailCity">-</p></div><div><small>Provinsi</small><p id="detailProvince">-</p></div><div><small>Kode Pos</small><p id="detailPostal">-</p></div><div><small>Negara</small><p id="detailCountry">Indonesia</p></div><div><small>Telepon</small><p id="detailPhone">-</p></div><div><small>Email</small><p id="detailEmail">-</p></div></div><hr><h3>Profil Usaha</h3><div class="detail-data-grid"><div><small>Jenis Badan Usaha</small><p id="detailBusinessType">-</p></div><div><small>Skala Usaha</small><p id="detailBusinessScale">-</p></div><div><small>Tingkat Usaha</small><p id="detailScale">-</p></div><div><small>Modal Dasar</small><p id="detailCapital">Rp 0</p></div><div><small>Asal Usaha</small><p id="detailOrigin">-</p></div></div></article>
                        <article class="workspace-card"><div class="workspace-card-head"><h2>Penanggung Jawab</h2><span class="detail-chevron">⌃</span></div><div class="detail-data-grid"><div><small>Nama</small><p id="detailResponsibleName">-</p></div><div><small>Nomor Kontak</small><p id="detailResponsiblePhone">-</p></div><div><small>Email</small><p id="detailResponsibleEmail">-</p></div></div></article>
                        <article class="workspace-card"><div class="workspace-card-head"><h2>Aspek Legal</h2><span class="detail-chevron">⌃</span></div><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Jenis</th><th>No. Dokumen</th><th>Tanggal</th><th>Masa Berlaku</th><th>Instansi Penerbit</th></tr></thead><tbody id="detailLegalRows"></tbody></table></div></article>
                        <article class="workspace-card"><div class="workspace-card-head"><h2>Pabrik</h2><span class="detail-chevron">⌃</span></div><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Nama</th><th>Alamat</th></tr></thead><tbody id="detailFactoryRows"></tbody></table></div></article>
                        <article class="workspace-card"><div class="workspace-card-head"><h2>Outlet</h2><span class="detail-chevron">⌃</span></div><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Nama</th><th>Alamat</th></tr></thead><tbody id="detailOutletRows"></tbody></table></div></article>
                        <article class="workspace-card"><div class="workspace-card-head"><h2>Penyelia Halal</h2><span class="detail-chevron">⌃</span></div><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Nama</th><th>No. KTP</th><th>No. Kontak</th><th>No./Tgl Sertifikat Penyelia Halal</th></tr></thead><tbody id="detailSupervisorRows"></tbody></table></div><div class="form-actions"><button type="button" class="btn btn-garis btn-kecil">Download SK Penyelia ↓</button></div></article>
                        <article class="workspace-card"><div class="workspace-card-head"><h2>Daftar Nama Bahan</h2><span class="detail-chevron">⌃</span></div><div id="detailMaterials">Belum ada bahan.</div></article>
                        <article class="workspace-card"><div class="workspace-card-head"><h2>Daftar Nama Produk</h2><span class="detail-chevron">⌃</span></div><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No.</th><th>Nama Produk</th><th>Klasifikasi Produk</th><th>Foto</th><th>Jumlah Bahan Digunakan</th></tr></thead><tbody id="detailProductRows"></tbody></table></div></article>
                        <article class="workspace-card"><div class="workspace-card-head"><h2>Proses Produksi</h2><span class="detail-chevron">⌃</span></div><div id="detailProcesses">-</div></article>
                    </div>
                    <aside class="application-detail-sidebar"><div class="workspace-card"><h3>Pendaftaran <span class="detail-chevron">⌃</span></h3><div class="sidebar-data"><div><span>Nomor Daftar</span><b>-</b></div><div><span>Tanggal</span><b id="sideRegistrationDate">-</b></div><div><span>Tempat Pendaftaran</span><b id="sideRegistrationPlace">-</b></div><div><span>Jenis Pengajuan</span><b>Baru</b></div><div><span>Status</span><b><span class="workspace-badge warning" id="sideStatus">Draft PU</span></b></div><div><span>Channel Pendaftaran</span><b>Pendaftaran Self Declare</b></div><div><span>Fasilitator</span><b>-</b></div></div></div><div class="workspace-card"><h3>Formulir Unduhan <span class="detail-chevron">⌃</span></h3><small id="detailFormStatus">3 dari 9 dokumen tersedia</small><div class="download-list" id="detailDownloadList"></div></div><div class="workspace-card"><h3>Sidang Fatwa <span class="detail-chevron">⌃</span></h3><div class="sidebar-data"><div><span>Nomor Penetapan</span><b>-</b></div><div><span>Tanggal Penetapan</span><b>-</b></div><div><span>Penetapan</span><b>-</b></div><div><span>Dokumen</span><b>-</b></div></div></div><div class="workspace-card"><h3>Sertifikat Halal <span class="detail-chevron">⌃</span></h3><div class="sidebar-data"><div><span>Nomor Sertifikat</span><b>-</b></div><div><span>Tanggal Sertifikat</span><b>-</b></div></div></div><div class="workspace-card"><h3>Melacak <span class="detail-chevron">⌃</span></h3><div class="detail-timeline"><i></i><div><b id="detailTracking">Draft</b><small id="detailTrackingMeta"></small><small>Draft</small></div></div></div></aside>
                </div>
            </section>

            <div class="service-modal" id="serviceModal" hidden>
                <div class="service-dialog" role="dialog" aria-modal="true" aria-labelledby="serviceModalTitle">
                    <div class="service-head"><div><h2 id="serviceModalTitle">Layanan Sertifikasi Halal</h2><p>Ajukan permohonan Anda untuk mendapatkan sertifikat halal dari BPJPH dengan memilih salah satu layanan dibawah ini:</p></div><button type="button" class="modal-close" id="closeServiceModal">×</button></div>
                    <div class="service-body"><div class="service-option"><h3>Baru</h3><p>Proses sertifikasi halal untuk produk baru yang belum pernah atau belum memiliki sertifikat halal sebelumnya.</p><button type="button" class="btn btn-primer" id="chooseNewService">Daftar</button></div><div class="service-field"><label for="serviceKbli">Pilih KBLI/Usaha/Kegiatan</label><select id="serviceKbli"><option value="">Pilih KBLI/Usaha/Kegiatan</option>@foreach (config('sihalal.nib_contoh') as $usaha) @foreach ($usaha['kegiatan'] as $kegiatan)<option value="{{ $kegiatan['kbli'] }}">{{ $kegiatan['nama'] }}</option>@endforeach @endforeach</select></div></div>
                    <div class="service-foot"><button type="button" class="btn btn-garis" id="cancelServiceModal">Batal</button></div>
                </div>
            </div>

            <section class="application-editor" id="applicationEditor" hidden>
                <div class="editor-title"><div><button type="button" class="editor-back" id="editorBack">‹ Kembali</button><h1>Ubah Pengajuan Self Declare</h1></div><span class="workspace-badge warning" id="editorStatus">Draft PU</span></div>
                <div class="editor-layout"><div class="editor-main">
                    <nav class="editor-tabs" aria-label="Bagian pengajuan"><button type="button" class="editor-tab active" data-editor-tab="business">Pelaku Usaha</button><button type="button" class="editor-tab" data-editor-tab="application">Pengajuan</button><button type="button" class="editor-tab" data-editor-tab="facilities">Pabrik &amp; Outlet</button><button type="button" class="editor-tab" data-editor-tab="materials">Bahan</button><button type="button" class="editor-tab" data-editor-tab="products">Produk</button><button type="button" class="editor-tab" data-editor-tab="process">Proses Produksi Halal</button><button type="button" class="editor-tab" data-editor-tab="declaration">Pernyataan</button></nav>
                    <section class="editor-panel active" data-editor-panel="business"><article class="workspace-card"><div class="workspace-card-head"><h2>Data Pelaku Usaha</h2></div><div class="editor-data-grid" id="editorBusinessSummary"></div></article><article class="workspace-card"><div class="workspace-card-head"><h2>Penanggung Jawab</h2></div><div class="wizard-grid"><label>Nama<input class="input" data-editor-group="responsible" data-editor-field="name"></label><label>Nomor Handphone<input class="input" data-editor-group="responsible" data-editor-field="phone"></label><label>Email<input class="input" data-editor-group="responsible" data-editor-field="email"></label></div><div class="form-actions"><button class="btn btn-primer btn-kecil" type="button" data-save-editor>Simpan Perubahan</button></div></article><article class="workspace-card"><div class="workspace-card-head"><h2>Aspek Legal</h2><button type="button" class="btn btn-garis btn-kecil" data-add-record="legal">＋ Tambah</button></div><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Jenis</th><th>No. Dokumen</th><th>Tanggal</th><th>Masa Berlaku</th><th>Instansi Penerbit</th><th>Aksi</th></tr></thead><tbody id="legalTable"></tbody></table></div></article><article class="workspace-card"><div class="workspace-card-head"><h2>Penyelia Halal</h2><button type="button" class="btn btn-garis btn-kecil" data-add-record="supervisors">＋ Tambah</button></div><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Nama</th><th>No. KTP</th><th>No. Kontak</th><th>No./Tgl Sertifikat Penyelia Halal</th><th>Aksi</th></tr></thead><tbody id="supervisorTable"></tbody></table></div></article></section>
                    <section class="editor-panel" data-editor-panel="application"><article class="workspace-card"><div class="workspace-card-head"><h2>Data Pengajuan</h2><div class="editor-document-actions"><button type="button" class="btn btn-garis btn-kecil" data-document="request">Surat Permohonan</button><button type="button" class="btn btn-garis btn-kecil" data-document="statement">Surat Pernyataan</button></div></div><div class="editor-form-grid">
                        <label>Tanggal<input type="date" class="input" data-editor-group="application" data-editor-field="date"></label><label>Jenis Pengajuan<select class="input" data-editor-group="application" data-editor-field="service"><option>Baru</option></select></label><label>Nomor Surat Permohonan<input class="input" data-editor-group="application" data-editor-field="requestNumber"></label><label>Tanggal Surat Permohonan<input type="date" class="input" data-editor-group="application" data-editor-field="requestDate"></label><label>Jenis Layanan<select class="input" data-editor-group="application" data-editor-field="serviceType"><option value="">Pilih jenis layanan</option><option>Self Declare</option><option>Self Declare (Halalmax)</option><option>Self Declare Mandiri</option></select></label><label>KBLI / Usaha / Kegiatan<select class="input" data-editor-group="application" data-editor-field="kbli" id="applicationKbli"><option value="">Pilih KBLI</option></select></label><label>Jenis Produk<select class="input" data-editor-group="application" data-editor-field="productType" id="applicationProductType"><option value="">Pilih KBLI terlebih dahulu</option></select><button type="button" class="btn btn-garis btn-kecil" id="updateApplicationKbli">Update Data OSS</button></label><label>Nama Usaha / Merek Dagang<input class="input" data-editor-group="application" data-editor-field="brand"></label><label>Area Pemasaran<select class="input" data-editor-group="application" data-editor-field="market"><option value="">Pilih area pemasaran</option><option>Lokal</option><option>Nasional</option><option>Ekspor</option></select></label><label>Lokasi Pendamping<select class="input" data-editor-group="application" data-editor-field="province"><option value="">Pilih Provinsi</option><option>Jawa Barat</option><option>DKI Jakarta</option><option>Jawa Tengah</option><option>Jawa Timur</option></select></label><label>Lembaga Pendamping<select class="input" data-editor-group="application" data-editor-field="companion"><option value="">Pilih lembaga pendamping</option><option>LP3H</option><option>Mandiri</option></select></label><label>Pendamping<input class="input" data-editor-group="application" data-editor-field="mentor"></label>
                    </div><div class="form-actions"><button type="button" class="btn btn-primer btn-kecil" data-save-editor>Simpan Perubahan</button></div><hr><h3>Kode Fasilitasi</h3><div class="workspace-alert" id="facilitationCodeNotice">Simpan data pengajuan terlebih dahulu. Lengkapi dan simpan data di atas sebelum mengisi Kode Fasilitasi.</div><label class="editor-code-field">Kode Daftar / Fasilitasi<select class="input" data-editor-group="application" data-editor-field="facilitationCode" id="facilitationCode" disabled><option value="">Pilih kode fasilitasi</option><option>Lainnya</option><option>Fasilitator</option></select></label><p class="editor-help">Kode unik yang diterbitkan BPJPH dan diberikan kepada fasilitator untuk mendaftarkan sertifikasi halal gratis.</p></article></section>
                    <section class="editor-panel" data-editor-panel="facilities"><article class="workspace-card"><div class="workspace-card-head"><h2>Pabrik</h2><button type="button" class="btn btn-garis btn-kecil" data-add-record="factories">＋ Tambah</button></div><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Nama</th><th>Alamat</th><th>Aksi</th></tr></thead><tbody id="factoryTable"></tbody></table></div></article><article class="workspace-card"><div class="workspace-card-head"><h2>Outlet</h2><button type="button" class="btn btn-garis btn-kecil" data-add-record="outlets">＋ Tambah</button></div><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Nama</th><th>Alamat</th><th>Aksi</th></tr></thead><tbody id="outletTable"></tbody></table></div></article></section>
                    <section class="editor-panel" data-editor-panel="materials"><article class="workspace-card"><div class="workspace-card-head"><h2>Daftar Nama Bahan dan Kemasan</h2><div class="editor-document-actions"><button type="button" class="btn btn-garis btn-kecil" data-add-record="materialUploads">↑ Upload</button><button type="button" class="btn btn-garis btn-kecil" data-add-record="materials">＋ Tambah</button></div></div><div class="declaration-box material-minimum"><b id="materialMinimumTitle">Lengkapi syarat minimal bahan untuk lanjut ke tab Produk</b><p id="materialMinimumMessage">Memeriksa kelengkapan bahan…</p><div class="material-picks"><span id="materialIngredientCount">◯ Bahan<br>0/3 · kurang 3</span><span id="materialPackagingCount">◯ Kemasan<br>0/1 · kurang 1</span><span id="materialCleaningCount">◯ Cleaning Agent<br>0/1 · kurang 1</span></div><small>Jumlah di atas hanya syarat minimal agar bisa mengisi tab Produk. Tetap masukkan semua bahan, kemasan, dan cleaning agent yang benar-benar dipakai dalam proses produksi.</small></div><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Jenis Bahan</th><th>Nama Bahan</th><th>Kelompok</th><th>Merek</th><th>Produsen</th><th>No. Sertifikat Halal</th><th>Tanggal Berlaku</th><th>Verifikasi Pendamping</th><th>Aksi</th></tr></thead><tbody id="editorMaterialTable"></tbody></table></div><h3>Berkas Bahan</h3><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Nama Berkas</th><th>Keterangan</th><th>Aksi</th></tr></thead><tbody id="materialUploadTable"></tbody></table></div></article></section>
                    <section class="editor-panel" data-editor-panel="products"><article class="workspace-card"><div class="workspace-card-head"><h2>Daftar Produk</h2><button type="button" class="btn btn-garis btn-kecil" data-add-record="products">＋ Tambah</button></div><div class="workspace-alert product-mapping-notice">Mapping produk dan bahan yang digunakan harus dilakukan sebelum mengisi bagian Proses Produk Halal.</div><div class="workspace-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Nama Produk</th><th>Merk</th><th>Foto</th><th>Jumlah Bahan Digunakan</th><th>Verifikasi Pendamping</th><th>Aksi</th></tr></thead><tbody id="editorProductTable"></tbody></table></div></article></section>
                    <section class="editor-panel" data-editor-panel="process"><article class="workspace-card"><div class="workspace-card-head"><h2>Proses Produksi Halal</h2><button type="button" class="btn btn-primer btn-kecil" data-save-editor>Simpan Perubahan</button></div><div class="editor-process-entry"><label for="editorProcessName">Ketik Proses</label><div class="editor-process-input"><input class="input" id="editorProcessName" type="text" placeholder="Isi Ketik Proses" aria-describedby="editorProcessError"><small class="editor-process-error" id="editorProcessError" role="alert" hidden>Proses produksi harus diisi</small></div><button type="button" class="btn btn-primer btn-kecil" id="addEditorProcess">Tambah</button></div><label class="editor-process-description" for="editorProcessDescription">Proses Produksi<textarea class="input" id="editorProcessDescription" rows="6" placeholder="Masukkan proses produksi"></textarea></label></article></section>
                    <section class="editor-panel" data-editor-panel="declaration"><article class="workspace-card editor-declaration-card"><h2>Pernyataan Pelaku Usaha</h2><p>Yang bertandatangan di bawah ini sebagai Pelaku Usaha:</p><dl class="editor-declaration-data"><dt>Nama Pemilik Usaha</dt><dd id="declarationOwner">-</dd><dt>Nama Usaha</dt><dd id="declarationBusiness">-</dd><dt>Alamat Usaha</dt><dd id="declarationAddress">-</dd><dt>Alamat Tempat Produksi</dt><dd id="declarationFactoryAddress">-</dd><dt>Telepon</dt><dd id="declarationPhone">-</dd><dt>Email</dt><dd id="declarationEmail">-</dd><dt>Jenis Produksi</dt><dd id="declarationProductType">-</dd></dl><p>Dengan ini menyatakan bahwa:</p><ol class="editor-declaration-list"><li>Menggunakan bahan yang sudah dipastikan kehalalannya;</li><li>Memproduksi dan mengolah produk sesuai dengan persyaratan kehalalan;</li><li>Menghasilkan produk yang dipastikan kehalalannya;</li><li>Memiliki Penyelia Halal sesuai ketentuan peraturan perundang-undangan;</li><li>Menjaga kehalalan produk, mencantumkan Label Halal, dan melaporkan perubahan komposisi bahan maupun proses produksi sesuai ketentuan.</li><li>Bersedia menerima sanksi apabila memberikan informasi yang tidak benar atau tidak memenuhi kewajiban.</li></ol><p>Demikian akad/ikrar pernyataan Pelaku Usaha ini dibuat untuk digunakan sebagaimana mestinya.</p><div class="editor-declaration-signature"><span id="declarationSignature">-</span><span>Pelaku Usaha</span></div><div class="editor-declaration-actions"><button type="button" class="btn btn-garis btn-kecil" id="downloadEditorPledge" hidden>Download Ikrar ↓</button><button type="button" class="btn btn-primer btn-kecil" id="agreeEditorDeclaration">Setuju</button></div></article></section>
                </div><aside class="editor-sidebar"><article class="workspace-card"><h3>Melacak</h3><div class="editor-tracking-row"><i class="editor-tracking-dot"></i><div><span class="workspace-badge">Draft</span><small id="editorTracking"></small><small>Draft</small></div></div></article></aside></div>
            </section>
            <div class="service-modal" id="editorModal" hidden><div class="service-dialog editor-modal-dialog" role="dialog" aria-modal="true"><div class="service-head"><div><h2 id="editorModalTitle">Tambah Data</h2><p id="editorModalDescription"></p><button type="button" class="btn btn-garis btn-kecil" id="downloadEditorTemplate" hidden>Unduh Template</button><button type="button" class="btn btn-garis btn-kecil" id="replayMaterialGuide" hidden>Panduan</button></div><button type="button" class="modal-close" id="closeEditorModal">×</button></div><form id="editorModalForm"><div class="service-body" id="editorModalFields"></div><div class="service-foot"><button type="button" class="btn btn-garis" id="cancelEditorModal">Batal</button><button type="submit" class="btn btn-primer" id="saveEditorModal">Tambah</button></div></form></div></div>

            <div class="service-modal material-lookup-modal" id="materialLookupModal" hidden><div class="service-dialog" role="dialog" aria-modal="true" aria-labelledby="materialLookupTitle"><div class="service-head"><div><h2 id="materialLookupTitle">Cari Bahan</h2><button type="button" class="btn btn-garis btn-kecil" id="replayMaterialLookupGuide">Panduan</button></div><button type="button" class="modal-close" id="closeMaterialLookup">×</button></div><div class="service-body"><p class="material-lookup-context" id="materialLookupContext"></p><div class="material-lookup-filters"><label class="editor-modal-field">Nama Produk / Merek<input type="search" id="lookupName" placeholder="Cari Produk/Merek ..."></label><label class="editor-modal-field">Nama Produsen<input type="search" id="lookupProducer" placeholder="Nama Produsen"></label><label class="editor-modal-field">No Sertifikat<input type="search" id="lookupCertificate" placeholder="No Sertifikat"></label></div><button type="button" class="btn btn-primer btn-kecil" id="searchCertifiedMaterials">Cari Bahan</button><div class="workspace-table-wrap material-lookup-table-wrap"><table class="workspace-table"><thead><tr><th>No</th><th>Nama Bahan</th><th>Produsen</th><th>No. Sertifikat</th><th>Aksi</th></tr></thead><tbody id="certifiedMaterialResults"><tr><td colspan="5" class="workspace-table-empty">Cari bahan bersertifikat untuk melihat hasil.</td></tr></tbody></table></div><div class="material-lookup-help" id="materialLookupHelp" hidden></div></div></div></div>

            <section class="workspace-card wizard" id="wizard" hidden>
                <div class="workspace-card-head">
                    <div>
                        <h2 id="applicationNumber">Pengajuan Baru</h2>
                    </div>
                </div>
                <nav class="wizard-progress" aria-label="Bagian pengajuan">
                    <button type="button" class="wizard-step-button" data-step="1">Pengajuan</button>
                    <button type="button" class="wizard-step-button" data-step="2">Bahan</button>
                    <button type="button" class="wizard-step-button" data-step="3">Produk</button>
                    <button type="button" class="wizard-step-button" data-step="4">Proses</button>
                    <button type="button" class="wizard-step-button" data-step="5">Pernyataan</button>
                    <button type="button" class="wizard-step-button" data-step="6">Pemeriksaan</button>
                </nav>

                <div class="wizard-panel active" data-panel="0">
                    <div class="questionnaire-title"><h2>Kuesioner Self Declare</h2><button type="button" id="closeQuestionnaire" aria-label="Tutup kuisioner">×</button></div><div id="questionProgress" style="margin:10px 0 18px;color:var(--abu);font-size:12px">0 dari 7 terjawab <span style="display:block;height:4px;margin-top:8px;background:#e5e3e7;border-radius:99px"><i id="questionProgressBar" style="display:block;width:0;height:100%;background:var(--u700);border-radius:99px"></i></span></div>
                    <p class="wizard-intro">Jawab semua pertanyaan berikut untuk memastikan usaha Anda memenuhi kriteria Self Declare.</p>
                    <div class="question-list">
                        @php($questions = ['Saya tidak pernah mendapatkan fasilitas sertifikasi halal sebelumnya', 'Aktivitas produksi yang dilakukan merupakan usaha rumahan (bukan usaha pabrikan)', 'Proses produksi menggunakan bahan-bahan halal. (contoh bahan halal: bahan bersertifikat halal atau bahan berasal dari alam)', 'Jika ada proses produksi produk lain yang menggunakan bahan non-halal, dilakukan pada tempat terpisah dan menggunakan alat yang berbeda.', 'Proses produksi tidak menggunakan bahan berbahaya (contoh bahan berbahaya tertuang dalam Peraturan BPOM Nomor 7 Tahun 2018)', 'Proses pengawetan produk sederhana dan tidak menggunakan kombinasi lebih dari 1 metode pengawetan', 'Proses produksi menggunakan peralatan manual/ semi otomatis'])
                        @foreach ($questions as $index => $question)
                            <div class="question"><div style="display:flex;align-items:flex-start;gap:12px"><span class="workspace-badge">{{ $index + 1 }}</span><strong style="margin:0;flex:1">{{ $question }}</strong><div class="choice-row"><label><input type="radio" name="question{{ $index + 1 }}" value="ya"> Ya</label><label><input type="radio" name="question{{ $index + 1 }}" value="tidak"> Tidak</label></div></div></div>
                        @endforeach
                        <select id="businessSelect" hidden><option value="{{ config('sihalal.nib_contoh.0.nib') }}" selected></option></select>
                    </div>
                </div>

                <div class="wizard-panel" data-panel="1">
                    <h2>Data Pengajuan</h2>
                    <p class="wizard-intro">Lengkapi identitas pengajuan dan bentuk dokumen permohonan.</p>
                    <div class="wizard-grid">
                        <div class="wizard-field">
                            <label for="applicationBusiness">Nama Usaha</label>
                            <input type="text" id="applicationBusiness" class="input" readonly>
                        </div>
                        <div class="wizard-field">
                            <label for="applicationNib">NIB</label>
                            <input type="text" id="applicationNib" class="input" readonly>
                        </div>
                        <div class="wizard-field">
                            <label for="facilitationCode">Kode Daftar Fasilitasi</label>
                            <input type="text" id="facilitationCode" class="input" placeholder="Contoh: FAS-SD-2025-001">
                            <small>Masukkan kode latihan, bukan kode fasilitasi asli.</small>
                        </div>
                        <div class="wizard-field">
                            <label for="supervisorName">Nama Penyelia Halal</label>
                            <input type="text" id="supervisorName" class="input" placeholder="Nama contoh penyelia halal">
                        </div>
                        <div class="wizard-field">
                            <label for="productCategory">Kategori Produk</label>
                            <select id="productCategory" class="input">
                                <option value="">Pilih kategori</option>
                                <option>Makanan dan Minuman</option>
                                <option>Jasa Penyediaan Makanan</option>
                                <option>Hasil Sembelihan</option>
                            </select>
                        </div>
                        <div class="wizard-field">
                            <label for="businessAddress">Alamat Fasilitas Produksi</label>
                            <textarea id="businessAddress" class="input" placeholder="Alamat contoh fasilitas produksi"></textarea>
                        </div>
                    </div>
                    <div class="document-grid">
                        <div class="document-card">
                            <div><b>Surat Permohonan</b><small id="requestLetterStatus">Belum dibentuk</small></div>
                            <button type="button" class="btn btn-garis btn-kecil" data-document="request">Buat Surat</button>
                        </div>
                        <div class="document-card">
                            <div><b>Surat Pernyataan</b><small id="statementLetterStatus">Belum dibentuk</small></div>
                            <button type="button" class="btn btn-garis btn-kecil" data-document="statement">Buat Surat</button>
                        </div>
                    </div>
                </div>

                <div class="wizard-panel" data-panel="2">
                    <h2>Daftar Bahan</h2>
                    <p class="wizard-intro">Masukkan bahan baku, cleaning agent, dan kemasan yang digunakan.</p>
                    <form class="inline-form" id="materialForm">
                        <div class="wizard-grid three">
                            <div class="wizard-field">
                                <label for="materialType">Jenis Bahan</label>
                                <select id="materialType" class="input" required>
                                    <option value="">Pilih jenis</option>
                                    <option>Bahan Baku</option>
                                    <option>Cleaning Agent</option>
                                    <option>Kemasan</option>
                                </select>
                            </div>
                            <div class="wizard-field">
                                <label for="materialName">Nama Bahan</label>
                                <input type="text" id="materialName" class="input" placeholder="Contoh: Tepung terigu" required>
                            </div>
                            <div class="wizard-field">
                                <label for="materialBrand">Merek</label>
                                <input type="text" id="materialBrand" class="input" placeholder="Merek contoh" required>
                            </div>
                            <div class="wizard-field">
                                <label for="materialProducer">Produsen</label>
                                <input type="text" id="materialProducer" class="input" placeholder="Produsen contoh" required>
                            </div>
                            <div class="wizard-field">
                                <label for="materialCertificate">Nomor Sertifikat Halal</label>
                                <input type="text" id="materialCertificate" class="input" placeholder="Opsional untuk bahan tertentu">
                            </div>
                        </div>
                        <div class="form-actions"><button type="submit" class="btn btn-primer btn-kecil">Tambah Bahan</button></div>
                    </form>
                    <div class="workspace-table-wrap">
                        <table class="workspace-table">
                            <thead><tr><th>Jenis</th><th>Bahan</th><th>Merek / Produsen</th><th>Sertifikat</th><th>Aksi</th></tr></thead>
                            <tbody id="materialTable"></tbody>
                        </table>
                    </div>
                </div>

                <div class="wizard-panel" data-panel="3">
                    <h2>Daftar Produk</h2>
                    <p class="wizard-intro">Tambahkan produk, foto contoh, dan bahan yang digunakan pada setiap produk.</p>
                    <form class="inline-form" id="productForm">
                        <div class="wizard-grid">
                            <div class="wizard-field">
                                <label for="productClassification">Klasifikasi Produk</label>
                                <select id="productClassification" class="input" required><option value="">Pilih KBLI di bagian Pengajuan terlebih dahulu</option></select>
                            </div>
                            <div class="wizard-field">
                                <label for="productName">Nama Produk</label>
                                <input type="text" id="productName" class="input" placeholder="Contoh: Roti cokelat" required>
                            </div>
                            <div class="wizard-field">
                                <label for="productVariant">Varian / Merek</label>
                                <input type="text" id="productVariant" class="input" placeholder="Varian contoh" required>
                            </div>
                            <div class="wizard-field">
                                <label for="productPhoto">Foto Produk</label>
                                <input type="file" id="productPhoto" class="input" accept="image/png,image/jpeg,image/webp">
                                <small>File tidak diunggah; simulasi hanya membaca nama file.</small>
                            </div>
                            <div class="wizard-field">
                                <span class="wizard-label">Bahan yang Digunakan</span>
                                <div class="material-picks" id="materialPicks"></div>
                            </div>
                        </div>
                        <div class="form-actions"><button type="submit" class="btn btn-primer btn-kecil">Tambah Produk</button></div>
                    </form>
                    <div class="workspace-table-wrap">
                        <table class="workspace-table">
                            <thead><tr><th>Produk</th><th>Klasifikasi Produk</th><th>Foto</th><th>Bahan</th><th>Aksi</th></tr></thead>
                            <tbody id="productTable"></tbody>
                        </table>
                    </div>
                </div>

                <div class="wizard-panel" data-panel="4">
                    <h2>Proses Produksi Halal</h2>
                    <p class="wizard-intro">Tuliskan setiap proses secara singkat, jelas, dan berurutan.</p>
                    <form class="inline-form" id="processForm">
                        <div class="wizard-grid">
                            <div class="wizard-field">
                                <label for="processName">Nama Tahap</label>
                                <input type="text" id="processName" class="input" placeholder="Contoh: Persiapan bahan" required>
                            </div>
                            <div class="wizard-field">
                                <label for="processDescription">Uraian Proses</label>
                                <textarea id="processDescription" class="input" placeholder="Jelaskan proses secara singkat" required></textarea>
                            </div>
                        </div>
                        <div class="form-actions"><button type="submit" class="btn btn-primer btn-kecil">Tambah Proses</button></div>
                    </form>
                    <div class="workspace-table-wrap">
                        <table class="workspace-table">
                            <thead><tr><th>Urutan</th><th>Tahap</th><th>Uraian</th><th>Aksi</th></tr></thead>
                            <tbody id="processTable"></tbody>
                        </table>
                    </div>
                </div>

                <div class="wizard-panel" data-panel="5">
                    <h2>Pernyataan Pelaku Usaha</h2>
                    <p class="wizard-intro">Baca pernyataan berikut, setujui, lalu unduh ikrar contoh.</p>
                    <div class="declaration-box">
                        Saya menyatakan bahwa data latihan yang diisikan pada simulasi ini benar untuk kebutuhan pembelajaran, bahan yang dicantumkan dapat ditelusuri, dan proses produksi dijaga sesuai ketentuan halal.
                        <label class="declaration-choice"><input type="checkbox" id="declarationAgreement"> Saya telah membaca dan menyetujui pernyataan pelaku usaha.</label>
                    </div>
                    <div class="form-actions">
                        <span class="workspace-badge warning" id="pledgeStatus">Ikrar belum diunduh</span>
                        <button type="button" class="btn btn-primer" id="downloadPledge">Unduh Ikrar Contoh</button>
                    </div>
                </div>

                <div class="wizard-panel" data-panel="6">
                    <h2>Periksa dan Kirim</h2>
                    <p class="wizard-intro">Pastikan seluruh bagian lengkap sebelum pengajuan dikirim ke Fasilitator.</p>
                    <div class="review-grid">
                        <div class="review-card"><span>Total Bahan</span><strong id="reviewMaterialCount">0</strong></div>
                        <div class="review-card"><span>Total Produk</span><strong id="reviewProductCount">0</strong></div>
                        <div class="review-card"><span>Tahap Produksi</span><strong id="reviewProcessCount">0</strong></div>
                    </div>
                    <div class="review-checklist" id="reviewChecklist"></div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-primer" id="submitApplication">Kirim Pengajuan</button>
                    </div>
                </div>

                <div class="step-error" id="stepError" role="alert"></div>
                <div class="wizard-actions">
                    <button type="button" class="btn btn-garis" id="previousStep">Batal</button>
                    <button type="button" class="btn btn-primer" id="nextStep">Simpan &amp; Lanjut</button>
                </div>
            </section>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var storageKey = 'sim_sihalal_self_declare';
        var submissionsKey = 'sim_sihalal_submissions';
        var draftsKey = 'sim_sihalal_self_declare_drafts';
        var statusUrl = @json(route('simulasi.sihalal.status'));
        var businesses = @json(config('sihalal.nib_contoh'));
        var kbliFoodCatalog = @json(config('sihalal.kbli_makanan'));
        var productDetailsCatalog = @json(config('sihalal.rincian_produk_makanan'));
        var materialCatalogs = @json(config('sihalal.katalog_bahan'));
         var materialRecommendations = @json(config('sihalal.rekomendasi_bahan'));
        var account = readJson('sim_sihalal') || {};
        var profile = readJson('sim_sihalal_profil') || {};
        var ossNib = readJson('sim_sihalal_nib') || {};
        var activeNib = ossNib.nib || profile.nib || '';
        var storedActivities = ossNib.kegiatan || profile.kegiatan || [];
        if (activeNib && storedActivities.length) {
            var matchingBusiness = businesses.find(function (item) { return item.nib === activeNib; });
            if (matchingBusiness) {
                matchingBusiness.kegiatan = storedActivities;
                matchingBusiness.nama_perusahaan = ossNib.nama_perusahaan || profile.nama_perusahaan || matchingBusiness.nama_perusahaan;
                matchingBusiness.alamat = ossNib.alamat || profile.alamat || matchingBusiness.alamat;
            } else {
                businesses.push(Object.assign({}, businesses[0], ossNib, profile, { nib: activeNib, kegiatan: storedActivities }));
            }
        }
        var businessSelect = document.getElementById('businessSelect');
        if (businessSelect) {
            businessSelect.replaceChildren();
            businesses.forEach(function (business) { businessSelect.add(new Option(business.nama_perusahaan, business.nib)); });
            businessSelect.value = businesses.some(function (business) { return business.nib === activeNib; }) ? activeNib : (businesses[0] ? businesses[0].nib : '');
        }
        var state = normalizeState(readJson(storageKey));
        var currentStep = state ? (state.status === 'questionnaire' ? 0 : Math.max(1, Number(state.step || 1))) : 1;
        var submissions = readJson(submissionsKey) || [];
        var drafts = readJson(draftsKey) || [];
        var currentSubmissionPage = 1;
        var submissionPageSize = 10;

        function readJson(key) {
            try { return JSON.parse(sessionStorage.getItem(key) || 'null'); } catch (error) { return null; }
        }

        function activitiesForBusiness(business) {
            return business && Array.isArray(business.kegiatan) ? business.kegiatan : [];
        }

        function catalogActivity(kbli) {
            return kbliFoodCatalog.find(function (item) { return item.kode === String(kbli || ''); }) || null;
        }

        function activityForBusiness(business, kbli) {
            var activity = activitiesForBusiness(business).find(function (item) { return String(item.kbli) === String(kbli); });
            var catalog = catalogActivity(kbli);
            return activity ? Object.assign({}, catalog || {}, activity) : catalog;
        }

        function fillKbliSelect(select, business, selectedKbli) {
            if (!select) return;
            var activities = activitiesForBusiness(business);
            select.replaceChildren(new Option('Pilih KBLI/Usaha/Kegiatan', ''));
            activities.forEach(function (activity) {
                var option = new Option(activity.kbli + ' — ' + activity.nama, activity.kbli);
                select.add(option);
            });
            select.value = activities.some(function (item) { return String(item.kbli) === String(selectedKbli); }) ? String(selectedKbli) : '';
        }

        function fillProductTypeSelect(select, kbli, selectedType) {
            if (!select) return;
            var activity = activityForBusiness(state && state.business, kbli);
            var productTypes = activity && Array.isArray(activity.jenis_produk) ? activity.jenis_produk : [];
            select.replaceChildren(new Option(productTypes.length ? 'Pilih jenis produk' : 'Jenis produk belum tersedia untuk KBLI ini', ''));
            productTypes.forEach(function (productType) { select.add(new Option(productType, productType)); });
            select.disabled = productTypes.length === 0;
            select.value = productTypes.indexOf(selectedType) !== -1 ? selectedType : '';
        }

        function normalizeState(value) {
            if (!value) return value;
            value.data = value.data || {};
            value.data.responsible = value.data.responsible || { name: profile.penanggung_jawab_nama || '', phone: profile.penanggung_jawab_telepon || '', email: profile.penanggung_jawab_email || '' };
            value.data.application = value.data.application || { date: value.createdAt || new Date().toISOString().slice(0, 10), service: 'Baru', requestNumber: '', requestDate: '', serviceType: 'Self Declare', productType: '', brand: '', market: '', companionType: '', companion: '', mentor: '', province: profile.pabrik_provinsi || '', district: profile.pabrik_kota || '', facilitationCode: value.data.facilitationCode || '' };
            value.legal = value.legal || [];
            value.supervisors = value.supervisors || [];
            value.factories = value.factories || [];
            value.outlets = value.outlets || [];
            value.materials = value.materials || [];
            value.materialUploads = value.materialUploads || [];
            value.products = value.products || [];
            value.processes = value.processes || [];
            return value;
        }

        function createState() {
            var suffix = String(Date.now()).slice(-6);
            var profileBusiness = businesses.find(function (item) { return item.nib === profile.nib; }) || null;
            return {
                number: 'SD-' + new Date().getFullYear() + '-' + suffix,
                createdAt: new Date().toLocaleDateString('id-ID'),
                status: 'questionnaire',
                step: 1,
                questionnaire: { umk: '', material: '', process: '', answers: ['', '', '', '', '', '', ''] },
                business: profileBusiness,
                data: {
                    facilitationCode: '',
                    supervisorName: profile.penyelia_nama || '',
                    productCategory: '',
                    businessAddress: profile.pabrik_alamat || profile.alamat || '',
                    responsible: { name: profile.penanggung_jawab_nama || '', phone: profile.penanggung_jawab_telepon || '', email: profile.penanggung_jawab_email || '' },
                    application: { date: new Date().toISOString().slice(0, 10), service: 'Baru', requestNumber: '', requestDate: '', serviceType: 'Self Declare', productType: '', brand: '', market: '', companionType: '', companion: '', mentor: '', province: profile.pabrik_provinsi || '', district: profile.pabrik_kota || '', facilitationCode: '' }
                },
                documents: { request: false, statement: false },
                materials: [],
                materialUploads: [],
                products: [],
                processes: [],
                legal: [
                    { type: 'NIB', number: profile.nib || '-', date: '', validity: '-', issuer: 'BKPM' },
                    { type: 'NPWP', number: profile.npwp || '-', date: '', validity: '-', issuer: 'DITJEN PAJAK' }
                ],
                supervisors: profile.penyelia_nama ? [{ name: profile.penyelia_nama, ktp: profile.penyelia_ktp || '-', contact: profile.penyelia_telepon || '-', certificate: profile.penyelia_sertifikat || '-', sk: profile.penyelia_sk || '-' }] : [],
                factories: profile.pabrik_nama ? [{ name: profile.pabrik_nama, address: profile.pabrik_alamat || '-', status: profile.pabrik_status || 'Milik Sendiri' }] : [],
                outlets: profile.outlet_nama ? [{ name: profile.outlet_nama, address: profile.outlet_alamat || '-' }] : [],
                declaration: { agreed: false, pledgeDownloaded: false },
                submittedAt: null
            };
        }

        function saveState() {
            state.step = currentStep;
            sessionStorage.setItem(storageKey, JSON.stringify(state));
            var indicator = document.getElementById('savedIndicator');
            if (indicator) {
                indicator.textContent = 'Tersimpan di browser';
                indicator.className = 'workspace-badge success';
            }
            if (state.status !== 'questionnaire') {
                var savedDraftIndex = drafts.findIndex(function (item) { return item.number === state.number; });
                if (savedDraftIndex === -1) drafts.push(state); else drafts[savedDraftIndex] = state;
                sessionStorage.setItem(draftsKey, JSON.stringify(drafts));
                var existing = submissions.find(function (item) { return item.number === state.number; });
                var row = { number: state.number, date: state.createdAt || new Date().toLocaleDateString('id-ID'), business: state.business ? state.business.nama_perusahaan : (profile.nama_usaha || '-'), product: state.data.productCategory || '-', status: state.status === 'submitted' ? 'Diajukan' : 'Draft PU' };
                if (existing) Object.assign(existing, row); else submissions.push(row);
                sessionStorage.setItem(submissionsKey, JSON.stringify(submissions));
                renderSubmissionRows();
            }
        }

        function renderSubmissionRows() { var body = document.getElementById('submissionRows'); if (!body) return; var query = (document.getElementById('submissionSearch') ? document.getElementById('submissionSearch').value : '').toLowerCase(); var rows = submissions.filter(function (item) { return [item.number, item.business, item.product, item.status].join(' ').toLowerCase().indexOf(query) !== -1; }); body.replaceChildren(); if (rows.length === 0) { var empty = document.createElement('tr'); var cell = document.createElement('td'); cell.colSpan = 7; cell.className = 'submission-empty-cell'; cell.textContent = 'Belum ada pengajuan.'; empty.appendChild(cell); body.appendChild(empty); return; } rows.forEach(function (item, index) { var row = document.createElement('tr'); [String(index + 1), item.number || '-', item.date || '-', item.business || '-', item.product || '-'].forEach(function (value) { var cell = document.createElement('td'); cell.textContent = value; row.appendChild(cell); }); var status = document.createElement('td'); var badge = document.createElement('span'); badge.className = 'workspace-badge warning'; badge.textContent = item.status || 'Draft PU'; status.appendChild(badge); row.appendChild(status); var action = document.createElement('td'); action.innerHTML = '<details class="submission-menu"><summary aria-label="Aksi pengajuan">⋮</summary><div><button type="button" data-submission-action="detail" data-number="' + item.number + '">Lihat Detail</button><button type="button" data-submission-action="edit" data-number="' + item.number + '">Ubah</button><button type="button" data-submission-action="delete" data-number="' + item.number + '">Hapus</button></div></details>'; row.appendChild(action); body.appendChild(row); }); }

        function renderSubmissionRows() {
            var body = document.getElementById('submissionRows');
            if (!body) return;
            var query = (document.getElementById('submissionSearch').value || '').toLowerCase();
            var filtered = submissions.filter(function (item) { return [item.number, item.business, item.product, item.status].join(' ').toLowerCase().indexOf(query) !== -1; });
            var pageCount = Math.max(1, Math.ceil(filtered.length / submissionPageSize));
            currentSubmissionPage = Math.min(currentSubmissionPage, pageCount);
            var start = (currentSubmissionPage - 1) * submissionPageSize;
            var pageItems = filtered.slice(start, start + submissionPageSize);
            body.replaceChildren();
            if (!filtered.length) { var empty = document.createElement('tr'); var cell = createCell('Belum ada pengajuan.'); cell.colSpan = 7; cell.className = 'submission-empty-cell'; empty.appendChild(cell); body.appendChild(empty); }
            pageItems.forEach(function (item, index) {
                var row = document.createElement('tr');
                [String(start + index + 1), item.number || '-', item.date || '-', item.business || '-', item.product || '-'].forEach(function (value) { row.appendChild(createCell(value)); });
                var statusCell = document.createElement('td'); var badge = document.createElement('span'); badge.className = 'workspace-badge warning'; badge.textContent = item.status || 'Draft PU'; statusCell.appendChild(badge); row.appendChild(statusCell);
                var actionCell = document.createElement('td'); actionCell.innerHTML = '<details class="submission-menu"><summary aria-label="Aksi pengajuan">⋮</summary><div><button type="button" data-submission-action="detail" data-number="' + item.number + '">Lihat Detail</button><button type="button" data-submission-action="edit" data-number="' + item.number + '">Ubah</button><button type="button" data-submission-action="delete" data-number="' + item.number + '">Hapus</button></div></details>'; row.appendChild(actionCell); body.appendChild(row);
            });
            document.getElementById('pageSummary').textContent = filtered.length ? (start + 1) + '–' + Math.min(start + submissionPageSize, filtered.length) + ' dari ' + filtered.length : '0–0 dari 0';
            document.getElementById('firstPage').disabled = currentSubmissionPage === 1;
            document.getElementById('previousPage').disabled = currentSubmissionPage === 1;
            document.getElementById('nextPage').disabled = currentSubmissionPage === pageCount;
            document.getElementById('lastPage').disabled = currentSubmissionPage === pageCount;
        }

        function renderDetails() {
            if (!state) return;
            document.getElementById('detailNumber').textContent = 'Nomor Pengajuan: ' + state.number;
            document.getElementById('detailStatus').textContent = state.status === 'submitted' ? 'Diajukan' : 'Draft PU';
            document.getElementById('detailTracking').textContent = state.status === 'submitted' ? 'Dalam pemeriksaan' : 'Draft PU';
            document.getElementById('detailNumberValue').textContent = state.number;
            var application = state.data.application || {};
            document.getElementById('detailDate').textContent = application.date || state.createdAt || '-';
            document.getElementById('detailRequestNumber').textContent = application.requestNumber || '-';
            document.getElementById('detailRequestDate').textContent = application.requestDate || '-';
            document.getElementById('detailServiceType').textContent = application.serviceType || 'Self Declare';
            document.getElementById('detailProductType').textContent = application.productType || state.data.productCategory || '-';
            document.getElementById('detailBrand').textContent = application.brand || '-';
            document.getElementById('detailMarket').textContent = application.market || '-';
            document.getElementById('detailMentor').textContent = application.mentor || '-';
            document.getElementById('detailCompanion').textContent = application.companion || '-';
            document.getElementById('detailBusiness').textContent = state.business ? state.business.nama_perusahaan : (profile.nama_usaha || '-');
            document.getElementById('detailAddress').textContent = profile.alamat || (state.business ? state.business.alamat : '-');
            document.getElementById('detailCity').textContent = profile.pabrik_kota || '-';
            document.getElementById('detailProvince').textContent = profile.pabrik_provinsi || '-';
            document.getElementById('detailPostal').textContent = profile.pabrik_kodepos || '-';
            document.getElementById('detailCountry').textContent = profile.negara || 'Indonesia';
            document.getElementById('detailPhone').textContent = profile.penanggung_jawab_telepon || '-';
            document.getElementById('detailEmail').textContent = profile.penanggung_jawab_email || '-';
            document.getElementById('detailBusinessType').textContent = profile.jenis_badan_usaha || '-';
            document.getElementById('detailBusinessScale').textContent = profile.skala || '-';
            document.getElementById('detailScale').textContent = profile.kategori || 'UMK';
            document.getElementById('detailCapital').textContent = 'Rp ' + Number(profile.modal_dasar || 0).toLocaleString('id-ID');
            document.getElementById('detailOrigin').textContent = profile.asal_usaha || 'Dalam Negeri';
            document.getElementById('detailResponsibleName').textContent = state.data.responsible.name || profile.penanggung_jawab_nama || '-';
            document.getElementById('detailResponsiblePhone').textContent = state.data.responsible.phone || profile.penanggung_jawab_telepon || '-';
            document.getElementById('detailResponsibleEmail').textContent = state.data.responsible.email || profile.penanggung_jawab_email || '-';
            renderSummaryTable('detailLegalRows', state.legal || [], ['type', 'number', 'date', 'validity', 'issuer']);
            renderSummaryTable('detailFactoryRows', state.factories || [], ['name', 'address']);
            renderSummaryTable('detailOutletRows', state.outlets || [], ['name', 'address']);
            renderSummaryTable('detailSupervisorRows', state.supervisors || [], ['name', 'ktp', 'contact', 'certificate']);
            var kbli = document.getElementById('detailKbli');
            if (kbli) { fillKbliSelect(kbli, state.business, state.data.kbli || application.kbli || ''); }
            document.getElementById('sideRegistrationDate').textContent = application.date || '-';
            document.getElementById('sideRegistrationPlace').textContent = application.province || profile.pabrik_provinsi || '-';
            document.getElementById('sideStatus').textContent = state.status === 'submitted' ? 'Diajukan' : 'Draft PU';
            document.getElementById('detailFormStatus').textContent = '3 dari 9 dokumen tersedia';
            document.getElementById('detailTrackingMeta').textContent = (application.date || state.createdAt || '-') + ' · ' + (state.data.responsible && state.data.responsible.email ? state.data.responsible.email : (profile.penanggung_jawab_email || ''));
            var downloads = [
                ['Surat Permohonan', true, 'request'], ['Surat Pernyataan', true, 'statement'], ['Ikrar', false], ['Hasil Verbal', false], ['Rekomendasi', false], ['STTD', false], ['Sertifikasi Halal', false], ['Laporan Pendampingan', false], ['SJPH', true, 'sjph']
            ];
            var downloadList = document.getElementById('detailDownloadList');
            downloadList.replaceChildren();
            downloads.forEach(function (documentItem) {
                var row = document.createElement('div'); row.className = 'download-item';
                var label = document.createElement('span'); label.textContent = '▤  ' + documentItem[0];
                var action = document.createElement('button'); action.type = 'button'; action.className = 'btn btn-garis btn-kecil';
                if (documentItem[1]) { action.textContent = '↓ Unduh'; if (documentItem[2] !== 'sjph') action.dataset.document = documentItem[2]; }
                else { action.textContent = 'Belum tersedia'; action.disabled = true; }
                row.append(label, action); downloadList.appendChild(row);
            });
            document.getElementById('detailMaterials').textContent = state.materials.length ? state.materials.map(function (item) { return item.name + ' (' + item.type + ')'; }).join(', ') : 'Belum ada bahan.';
            renderSummaryTable('detailProductRows', state.products || [], ['name', 'classification', 'photo', 'materialCount']);
            document.getElementById('detailProcesses').textContent = state.processes.length ? state.processes.map(function (item, index) { return (index + 1) + '. ' + item.name; }).join(' · ') : '-';
        }

        function renderSummaryTable(id, records, fields) {
            var body = document.getElementById(id);
            body.replaceChildren();
            if (!records.length) { var empty = document.createElement('tr'); var cell = createCell('Belum ada data.'); cell.colSpan = fields.length + 1; cell.className = 'workspace-table-empty'; empty.appendChild(cell); body.appendChild(empty); return; }
            records.forEach(function (record, index) { var row = document.createElement('tr'); row.appendChild(createCell(String(index + 1))); fields.forEach(function (field) { row.appendChild(createCell(record[field] || '-')); }); body.appendChild(row); });
        }

        function showDetails() {
            renderDetails();
            document.getElementById('emptyState').hidden = true;
            document.getElementById('submittedState').hidden = true;
            document.getElementById('wizard').hidden = true;
            document.getElementById('applicationEditor').hidden = true;
            document.getElementById('detailState').hidden = false;
            document.getElementById('selfDeclareHeading').hidden = true;
            document.getElementById('simulationNotice').hidden = false;
            document.querySelector('.sim-banner').hidden = false;
            window.configureSihalalTour('self-declare-draft', [
                { popover: { title: 'Draf pengajuan dibuat', description: 'Pengajuan tersimpan sebagai draf. Buka Ubah untuk melengkapi data usaha, bahan, produk, proses produksi halal, dan pernyataan.' } },
                { element: '#editApplication', popover: { title: 'Lengkapi draf', description: 'Masuk ke editor pengajuan. Panduan berikutnya akan menjelaskan urutan tab dan syarat untuk membukanya.' } }
            ], true);
        }

        function showEditor(step) {
            if (!state) return;
            document.getElementById('detailState').hidden = true;
            document.getElementById('emptyState').hidden = true;
            document.getElementById('selfDeclareHeading').hidden = true;
            document.getElementById('simulationNotice').hidden = false;
            document.querySelector('.sim-banner').hidden = false;
            document.getElementById('wizard').hidden = true;
            document.getElementById('applicationEditor').hidden = false;
            document.getElementById('editorStatus').textContent = state.status === 'submitted' ? 'Diajukan' : 'Draft PU';
            var trackingDate = state.createdAt ? new Date(state.createdAt).toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '-';
            var trackingEmail = (state.data.responsible && state.data.responsible.email) || profile.penanggung_jawab_email || '-';
            if (trackingEmail.indexOf('@') !== -1) { var emailParts = trackingEmail.split('@'); trackingEmail = emailParts[0].slice(0, 2) + '********@' + emailParts[1]; }
            document.getElementById('editorTracking').textContent = trackingDate + ' · ' + trackingEmail;
            renderEditor();
            var tab = typeof step === 'string' ? step : ({ 1: 'business', 2: 'application', 3: 'facilities', 4: 'materials', 5: 'products', 6: 'process' }[step] || 'business');
            setEditorTab(tab);
            configureEditorGuide();
        }

        function setEditorTab(tab) {
            var requirement = editorTabRequirement(tab);
            if (requirement) {
                tampilkanToast(requirement.message);
                tab = requirement.returnTab;
            }
            document.querySelectorAll('[data-editor-panel]').forEach(function (panel) { panel.classList.toggle('active', panel.dataset.editorPanel === tab); });
            document.querySelectorAll('[data-editor-tab]').forEach(function (button) { button.classList.toggle('active', button.dataset.editorTab === tab); });
            saveState();
        }

        function getMaterialMinimumCounts(materials) {
            var records = materials || [];
            return {
                ingredients: records.filter(function (material) { return /bahan/i.test(material.type || '') && !/kemasan|cleaning/i.test(material.type || ''); }).length,
                packaging: records.filter(function (material) { return /kemasan/i.test(material.type || ''); }).length,
                cleaning: records.filter(function (material) { return /cleaning/i.test(material.type || ''); }).length
            };
        }

        function hasMinimumMaterials(materials) {
            var counts = getMaterialMinimumCounts(materials);
            return counts.ingredients >= 3 && counts.packaging >= 1 && counts.cleaning >= 1;
        }

        function editorTabRequirement(tab) {
            if (tab === 'products' && !hasMinimumMaterials(state.materials)) {
                return { message: 'Lengkapi minimal 3 bahan, 1 kemasan, dan 1 cleaning agent sebelum membuka tab Produk.', returnTab: 'materials' };
            }
            if (tab === 'process' && (!(state.products || []).length || state.products.some(function (product) { return !(product.materialIds || []).length; }))) {
                return { message: 'Lengkapi mapping bahan untuk setiap produk sebelum membuka Proses Produksi Halal.', returnTab: 'products' };
            }
            if (tab === 'declaration' && (!(state.processes || []).length || !(state.data.processDescription || '').trim())) {
                return { message: 'Isi dan simpan proses produksi halal sebelum membuka Pernyataan.', returnTab: 'process' };
            }
            return null;
        }

        function updateEditorRequirements() {
            var counts = getMaterialMinimumCounts(state.materials);
            var missingIngredients = Math.max(0, 3 - counts.ingredients);
            var missingPackaging = Math.max(0, 1 - counts.packaging);
            var missingCleaning = Math.max(0, 1 - counts.cleaning);
            var missingTotal = missingIngredients + missingPackaging + missingCleaning;
            var missingItems = [];
            if (missingIngredients) missingItems.push(missingIngredients + ' Bahan');
            if (missingPackaging) missingItems.push(missingPackaging + ' Kemasan');
            if (missingCleaning) missingItems.push(missingCleaning + ' Cleaning Agent');
            document.getElementById('materialMinimumMessage').innerHTML = missingTotal
                ? 'Masih perlu <strong>' + missingItems.join(', ') + '</strong> lagi.'
                : 'Syarat minimum bahan terpenuhi. Tab Produk sudah bisa dibuka.';
            document.getElementById('materialIngredientCount').innerHTML = (missingIngredients ? '◯ ' : '✓ ') + 'Bahan<br>' + Math.min(counts.ingredients, 3) + '/3 · ' + (missingIngredients ? 'kurang ' + missingIngredients : 'terpenuhi');
            document.getElementById('materialPackagingCount').innerHTML = (missingPackaging ? '◯ ' : '✓ ') + 'Kemasan<br>' + Math.min(counts.packaging, 1) + '/1 · ' + (missingPackaging ? 'kurang ' + missingPackaging : 'terpenuhi');
            document.getElementById('materialCleaningCount').innerHTML = (missingCleaning ? '◯ ' : '✓ ') + 'Cleaning Agent<br>' + Math.min(counts.cleaning, 1) + '/1 · ' + (missingCleaning ? 'kurang ' + missingCleaning : 'terpenuhi');
            document.querySelector('[data-editor-tab="products"]').disabled = missingTotal > 0;
            document.querySelector('[data-editor-tab="process"]').disabled = !(state.products || []).length || state.products.some(function (product) { return !(product.materialIds || []).length; });
            document.querySelector('[data-editor-tab="declaration"]').disabled = !(state.processes || []).length || !(state.data.processDescription || '').trim();
            renderEditorDeclaration();
        }

        function renderEditor() {
            state.data.responsible = state.data.responsible || { name: profile.penanggung_jawab_nama || '', phone: profile.penanggung_jawab_telepon || '', email: profile.penanggung_jawab_email || '' };
            state.data.application = state.data.application || {};
            state.declaration = state.declaration || { agreed: false, pledgeDownloaded: false };
            ['legal', 'supervisors', 'factories', 'outlets', 'materials', 'products', 'processes'].forEach(function (key) { state[key] = state[key] || []; });
            state.materials.forEach(function (material, index) { if (!material.id) material.id = 'material-' + index + '-' + Date.now(); });
            state.data.processDescription = state.data.processDescription || state.processes.map(function (process, index) { return (index + 1) + '. ' + process.name + (process.description ? ' — ' + process.description : ''); }).join('\n');
            document.querySelectorAll('[data-editor-group][data-editor-field]').forEach(function (input) { input.value = (state.data[input.dataset.editorGroup] || {})[input.dataset.editorField] || ''; });
            state.data.application.kbli = state.data.application.kbli || state.data.kbli || '';
            fillKbliSelect(document.getElementById('applicationKbli'), state.business, state.data.application.kbli);
            fillProductTypeSelect(document.getElementById('applicationProductType'), state.data.application.kbli, state.data.application.productType || '');
            document.getElementById('editorProcessDescription').value = state.data.processDescription || '';
            var facilitationCode = document.getElementById('facilitationCode');
            facilitationCode.disabled = !state.data.application.saved;
            document.getElementById('facilitationCodeNotice').hidden = !!state.data.application.saved;
            updateDistrictOptions(document.querySelector('[data-editor-group="application"][data-editor-field="district"]'), state.data.application.province, state.data.application.district);
            var profileRows = [
                ['Nama Pelaku Usaha', profile.nama_perusahaan || (state.business && state.business.nama_perusahaan) || '-'], ['Alamat', profile.alamat || (state.business && state.business.alamat) || '-'],
                ['Kota/Kabupaten', profile.pabrik_kota || '-'], ['Provinsi', profile.pabrik_provinsi || '-'], ['Kode Pos', profile.pabrik_kodepos || '-'],
                ['Negara', profile.negara || 'Indonesia'], ['Telepon', profile.penanggung_jawab_telepon || '-'], ['Email', profile.penanggung_jawab_email || '-'],
                ['Jenis Badan Usaha', profile.jenis_badan_usaha || '-'], ['Tingkat Usaha', profile.kategori || 'UMK'], ['Skala Usaha', profile.skala || '-'], ['Modal Dasar', profile.modal_dasar || 'Rp 0']
            ];
            var summary = document.getElementById('editorBusinessSummary');
            summary.replaceChildren();
            profileRows.forEach(function (item) { var cell = document.createElement('div'); var label = document.createElement('small'); label.textContent = item[0]; var value = document.createElement('strong'); value.textContent = item[1]; cell.append(label, value); summary.appendChild(cell); });
            renderEditorTables();
        }

        function renderEditorTables() {
            var configs = [
                ['legal', 'legalTable', ['type', 'number', 'date', 'validity', 'issuer']], ['supervisors', 'supervisorTable', ['name', 'ktp', 'contact', 'certificate', 'sk']],
                ['factories', 'factoryTable', ['name', 'address']], ['outlets', 'outletTable', ['name', 'address']], ['materials', 'editorMaterialTable', ['type', 'name', 'group', 'brand', 'producer', 'certificate', 'validity', 'verification']],
                ['materialUploads', 'materialUploadTable', ['file', 'note']]
            ];
            configs.forEach(function (config) {
                var body = document.getElementById(config[1]);
                body.replaceChildren();
                var records = state[config[0]] || [];
                if (!records.length) { var empty = document.createElement('tr'); var cell = document.createElement('td'); cell.colSpan = config[2].length + 2; cell.className = 'workspace-table-empty'; cell.textContent = 'Belum ada data.'; empty.appendChild(cell); body.appendChild(empty); return; }
                records.forEach(function (record, index) { var row = document.createElement('tr'); row.appendChild(createCell(String(index + 1))); config[2].forEach(function (key) { row.appendChild(createCell(record[key] || '-')); }); var action = document.createElement('td'); var remove = document.createElement('button'); remove.type = 'button'; remove.className = 'workspace-icon-button'; remove.textContent = '×'; remove.setAttribute('aria-label', 'Hapus'); remove.dataset.recordCollection = config[0]; remove.dataset.recordIndex = String(index); action.appendChild(remove); row.appendChild(action); body.appendChild(row); });
            });
            renderEditorProducts();
            updateEditorRequirements();
        }

        function renderEditorDeclaration() {
            if (!state || !state.data) return;
            var responsible = state.data.responsible || {};
            var application = state.data.application || {};
            var business = state.business || {};
            var values = {
                declarationOwner: responsible.name || profile.penanggung_jawab_nama || '-',
                declarationBusiness: application.brand || business.nama_perusahaan || profile.nama_perusahaan || '-',
                declarationAddress: profile.alamat || business.alamat || '-',
                declarationFactoryAddress: (state.factories && state.factories[0] && state.factories[0].address) || profile.pabrik_alamat || '-',
                declarationPhone: responsible.phone || profile.penanggung_jawab_telepon || '-',
                declarationEmail: responsible.email || profile.penanggung_jawab_email || '-',
                declarationProductType: application.productType || state.data.productCategory || '-'
            };
            Object.keys(values).forEach(function (id) { var field = document.getElementById(id); if (field) field.textContent = values[id]; });
            var signature = document.getElementById('declarationSignature');
            if (signature) signature.textContent = values.declarationOwner;
            var agreed = Boolean(state.declaration && state.declaration.agreed);
            var download = document.getElementById('downloadEditorPledge');
            var agree = document.getElementById('agreeEditorDeclaration');
            if (download) download.hidden = !agreed;
            if (agree) agree.disabled = agreed;
        }

        function renderEditorProducts() {
            var body = document.getElementById('editorProductTable');
            closeProductActionMenus();
            body.replaceChildren();
            if (!(state.products || []).length) {
                var empty = document.createElement('tr');
                var cell = createCell('Belum ada produk.');
                cell.colSpan = 7;
                cell.className = 'workspace-table-empty';
                empty.appendChild(cell);
                body.appendChild(empty);
                return;
            }
            state.products.forEach(function (product, index) {
                var row = document.createElement('tr');
                row.appendChild(createCell(String(index + 1)));
                row.appendChild(createCell(product.name || '-'));
                row.appendChild(createCell(product.brand || product.variant || '-'));
                row.appendChild(createCell(product.photo || 'Belum diunggah'));
                row.appendChild(createCell(String((product.materialIds || []).length)));
                row.appendChild(createCell(product.verification || 'Belum'));
                var action = document.createElement('td');
                var menu = document.createElement('div');
                menu.className = 'product-action-menu';
                menu.dataset.productMenuContainer = String(index);
                var toggle = document.createElement('button');
                toggle.type = 'button';
                toggle.className = 'workspace-icon-button';
                toggle.textContent = '⋮';
                toggle.setAttribute('aria-label', 'Aksi produk ' + (product.name || ''));
                toggle.dataset.productMenu = String(index);
                var options = document.createElement('div');
                options.className = 'product-action-options';
                options.hidden = true;
                options.dataset.productOptions = String(index);
                var map = document.createElement('button');
                map.type = 'button';
                map.textContent = 'Input Bahan yang Digunakan';
                map.dataset.mapProduct = String(index);
                var remove = document.createElement('button');
                remove.type = 'button';
                remove.textContent = 'Hapus';
                remove.dataset.recordCollection = 'products';
                remove.dataset.recordIndex = String(index);
                options.append(map, remove);
                menu.append(toggle, options);
                action.appendChild(menu);
                row.appendChild(action);
                body.appendChild(row);
            });
        }

        function closeProductActionMenus() {
            document.querySelectorAll('.product-action-options[data-floating="true"]').forEach(function (options) {
                var container = document.querySelector('[data-product-menu-container="' + options.dataset.productOptions + '"]');
                if (container) container.appendChild(options);
                options.hidden = true;
                options.removeAttribute('data-floating');
                options.style.cssText = '';
            });
        }

        function openProductActionMenu(button, options) {
            var rect = button.getBoundingClientRect();
            document.body.appendChild(options);
            options.hidden = false;
            options.dataset.floating = 'true';
            options.style.position = 'fixed';
            options.style.zIndex = '1500';
            var width = options.offsetWidth;
            var height = options.offsetHeight;
            var left = Math.max(8, Math.min(rect.right - width, window.innerWidth - width - 8));
            var top = rect.bottom + 4;
            if (top + height > window.innerHeight - 8) top = Math.max(8, rect.top - height - 4);
            options.style.left = left + 'px';
            options.style.top = top + 'px';
        }

        function updateDistrictOptions(select, province, selected) {
            if (!select) return;
            var districtsByProvince = { 'Jawa Barat': ['Kabupaten Bogor', 'Kota Bogor', 'Kota Bandung', 'Kabupaten Bandung'], 'DKI Jakarta': ['Jakarta Selatan', 'Jakarta Timur', 'Jakarta Barat'], 'Jawa Tengah': ['Kota Semarang', 'Kabupaten Semarang'], 'Jawa Timur': ['Kota Surabaya', 'Kabupaten Malang'], Banten: ['Kota Tangerang', 'Kabupaten Serang'], 'Sumatera Utara': ['Kota Medan', 'Kabupaten Deli Serdang'] };
            var choices = districtsByProvince[province] || [];
            select.replaceChildren();
            var placeholder = document.createElement('option'); placeholder.value = ''; placeholder.textContent = province ? 'Pilih Kabupaten/Kota' : 'Pilih Provinsi dahulu'; select.appendChild(placeholder);
            choices.forEach(function (district) { var option = document.createElement('option'); option.value = district; option.textContent = district; select.appendChild(option); });
            select.disabled = !province;
            select.value = choices.indexOf(selected) !== -1 ? selected : '';
        }

        var certifiedMaterialCatalog = materialCatalogs.bersertifikat;
        var uncertifiedMaterialCatalog = materialCatalogs.tidak_bersertifikat;
        var foreignMaterialCatalog = materialCatalogs.luar_negeri;

        var editorMaterialLookupType = 'Bahan Bersertifikat';

         function currentMaterialRecommendation() {
             var application = state && state.data && state.data.application ? state.data.application : {};
             var kbli = String((state && state.data && (state.data.kbli || application.kbli)) || '');
             var productType = String(application.productType || '');
             var byProduct = materialRecommendations[kbli] || {};
             var names = byProduct[productType];
             if (!Array.isArray(names)) {
                 names = Object.keys(byProduct).reduce(function (allNames, key) {
                     return allNames.concat(byProduct[key]);
                 }, []);
             }
             return { kbli: kbli, productType: productType, names: Array.from(new Set(names || [])) };
         }

        function configureMaterialTypeGuide(autoStart) {
            window.configureSihalalTour('material-add-type', [
                { element: '#editorModalFields [data-modal-field="materialType"]', popover: { title: 'Pilih tipe bahan', description: 'Pilih sesuai status bahan yang akan dicatat: bersertifikat, tidak bersertifikat, atau registrasi sertifikat halal luar negeri.' } },
                { element: '#replayMaterialGuide', popover: { title: 'Buka ulang guide popup', description: 'Gunakan tombol Panduan di popup Tambah Data Bahan untuk melihat petunjuk ini lagi.' } }
            ], autoStart);
        }

        function configureMaterialEntryGuide(autoStart) {
            window.configureSihalalTour('material-add-details', [
                { element: '#editorModalFields [data-material-search="catalog"]', popover: { title: 'Cari rekomendasi bahan', description: 'Hasil rekomendasi mengikuti KBLI dan jenis produk yang dipilih di data pengajuan. Jika bahan tidak ditemukan setelah pencarian, panduan akan membantu memeriksa tipe bahan dan data OSS.' } },
                { element: '#editorModalFields [data-material-search-action="search"]', popover: { title: 'Cari di katalog', description: 'Klik Cari untuk melihat hasil. Jika bahan tidak ada, guide khusus akan memberi arahan.' } },
                { element: '#editorModalFields [data-modal-field="type"]', popover: { title: 'Tentukan penggunaan bahan', description: 'Setelah memilih bahan dari katalog, pilih apakah bahan digunakan sebagai Bahan, Kemasan, atau Cleaning Agent. Ini berbeda dari tipe sertifikasinya.' } },
                { element: '#replayMaterialGuide', popover: { title: 'Buka ulang guide popup', description: 'Tombol Panduan ini dapat membuka kembali petunjuk form bahan.' } }
            ], autoStart);
        }

        function configureMaterialLookupResultsGuide(autoStart) {
            window.configureSihalalTour('material-search-results', [
                 { element: '#lookupName', popover: { title: 'Cari produk atau merek', description: 'Ketik nama bahan atau mereknya di sini. Hasil pencarian mengikuti KBLI dan jenis produk yang dipilih.' } },
                 { element: '#lookupProducer', popover: { title: 'Persempit dengan nama produsen', description: 'Isi nama produsen atau importir bila ingin mempersempit hasil. Kolom ini bisa dikosongkan.' } },
                 { element: '#lookupCertificate', popover: { title: 'Cari nomor sertifikat', description: 'Gunakan nomor sertifikat bila tersedia. Kolom ini juga opsional.' } },
                 { element: '#searchCertifiedMaterials', popover: { title: 'Jalankan pencarian', description: 'Tekan Cari Bahan setelah mengisi kata kunci dan filter yang diperlukan.' } },
                 { element: '#certifiedMaterialResults', popover: { title: 'Pilih hasil yang sesuai', description: 'Pastikan nama bahan dan produsen atau importir cocok dengan bahan yang benar-benar digunakan.' } },
                { element: '#replayMaterialLookupGuide', popover: { title: 'Buka ulang guide pencarian', description: 'Tombol Panduan di popup Cari Bahan bisa membuka lagi petunjuk untuk hasil yang sedang tampil.' } }
            ], autoStart);
        }

        function configureMaterialsTabGuide(autoStart) {
            window.configureSihalalTour('self-declare-materials', [
                { element: '[data-editor-panel="materials"]', popover: { title: 'Isi data bahan', description: 'Catat bahan yang benar-benar dipakai. Lengkapi juga data kemasan dan cleaning agent untuk membuka tab Produk.' } },
                { element: '[data-add-record="materials"]', popover: { title: 'Tambah bahan', description: 'Pilih tipe sertifikasi, cari bahan, lalu tentukan penggunaannya sebagai bahan, kemasan, atau cleaning agent.' } }
            ], autoStart);
        }

        function configureEditorTabGuide(tab) {
            var guides = {
                business: ['self-declare-business', [
                    { element: '#editorBusinessSummary', popover: { title: 'Periksa data pelaku usaha', description: 'Pastikan ringkasan usaha sesuai dengan profil dan NIB contoh yang dipilih.' } },
                    { element: '#legalTable', popover: { title: 'Lengkapi aspek legal', description: 'Tambahkan dokumen usaha yang relevan untuk latihan.' } },
                    { element: '#supervisorTable', popover: { title: 'Isi data Penyelia Halal', description: 'Masukkan data Penyelia Halal untuk melengkapi pengajuan.' } }
                ]],
                application: ['self-declare-application', [
                    { element: '#applicationKbli', popover: { title: 'Periksa KBLI kegiatan usaha', description: 'Pilih KBLI yang benar-benar menggambarkan kegiatan usaha pada data OSS.' } },
                    { element: '#applicationProductType', popover: { title: 'Pilih jenis produk', description: 'Pilihan produk mengikuti KBLI. Jika kegiatan atau produk tidak cocok, periksa data KBLI usaha.' } },
                    { element: '#updateApplicationKbli', popover: { title: 'Perbarui pilihan dari OSS', description: 'Setelah memilih KBLI yang benar, klik Update Data OSS agar pilihan jenis produk dan rekomendasi bahan mengikuti data terbaru.' } }
                ]],
                facilities: ['self-declare-facilities', [
                    { element: '#factoryTable', popover: { title: 'Isi tempat produksi', description: 'Tambahkan pabrik atau tempat produksi yang benar-benar digunakan.' } },
                    { element: '#outletTable', popover: { title: 'Isi outlet usaha', description: 'Tambahkan outlet bila produk dijual melalui outlet usaha.' } }
                ]],
                process: ['self-declare-process', [
                    { element: '#editorProcessName', popover: { title: 'Masukkan tahap proses', description: 'Ketik satu tahap proses produksi, misalnya persiapan bahan atau penggorengan.' } },
                    { element: '#addEditorProcess', popover: { title: 'Tambahkan tahap', description: 'Klik Tambah untuk memasukkan tahap ke urutan proses produksi.' } },
                    { element: '#editorProcessDescription', popover: { title: 'Uraikan proses produksi', description: 'Jelaskan alur produksi secara berurutan dan sesuai cara usaha benar-benar menghasilkan produk.' } },
                    { element: '[data-editor-panel="process"] [data-save-editor]', popover: { title: 'Simpan proses', description: 'Simpan perubahan sebelum melanjutkan ke bagian Pernyataan.' } }
                ]],
                declaration: ['self-declare-declaration', [
                    { element: '.editor-declaration-card', popover: { title: 'Periksa pernyataan', description: 'Baca data usaha dan seluruh pernyataan dengan teliti sebelum menyetujuinya.' } },
                    { element: '#agreeEditorDeclaration', popover: { title: 'Setujui pernyataan', description: 'Klik Setuju setelah membaca. Tombol Download Ikrar akan muncul untuk mengunduh dokumen latihan.' } }
                ]]
            };
            if (guides[tab]) {
                window.configureSihalalTour(guides[tab][0], guides[tab][1], true);
            }
        }

        function searchCertifiedMaterials() {
            var nameQuery = document.getElementById('lookupName').value.trim().toLowerCase();
            var producerQuery = document.getElementById('lookupProducer').value.trim().toLowerCase();
            var certificateQuery = document.getElementById('lookupCertificate').value.trim().toLowerCase();
            var isUncertified = editorMaterialLookupType === 'Bahan Tidak Bersertifikat';
            var isForeign = editorMaterialLookupType === 'Bahan Registrasi Sertifikat Halal Luar Negeri';
             var catalog = isUncertified ? uncertifiedMaterialCatalog : (isForeign ? foreignMaterialCatalog : certifiedMaterialCatalog);
             var recommendation = currentMaterialRecommendation();
             var recommendedNames = new Set(recommendation.names);
             var context = document.getElementById('materialLookupContext');
             var selectedActivity = catalogActivity(recommendation.kbli);
             context.textContent = recommendation.kbli
                 ? 'Rekomendasi bahan untuk KBLI ' + recommendation.kbli + (selectedActivity ? ' — ' + selectedActivity.nama : '') + (recommendation.productType ? ' · Produk: ' + recommendation.productType : '') + '. Bahan yang benar-benar dipakai tetap mengikuti resep dan proses usaha.'
                 : 'Pilih KBLI di data pengajuan untuk melihat rekomendasi bahan yang sesuai.';
             var visibleCatalog = catalog.filter(function (item) { return recommendedNames.has(item.name); });
             var results = visibleCatalog.filter(function (item) {
                var supplier = item.producer || item.importer || '';
                return (!nameQuery || (item.name + ' ' + (item.brand || '')).toLowerCase().includes(nameQuery))
                    && (!producerQuery || supplier.toLowerCase().includes(producerQuery))
                    && (!certificateQuery || (item.certificate || '').toLowerCase().includes(certificateQuery));
            });
            var noResultHelp = document.getElementById('materialLookupHelp');
            var body = document.getElementById('certifiedMaterialResults');
            var headings = isUncertified ? ['No', 'Nama Bahan', 'Kelompok', 'Aksi'] : ['No', 'Nama Bahan', isForeign ? 'Importir' : 'Produsen', 'No. Sertifikat', 'Aksi'];
            var header = document.querySelector('.material-lookup-table-wrap thead tr');
            header.replaceChildren();
            headings.forEach(function (heading) { var cell = document.createElement('th'); cell.textContent = heading; header.appendChild(cell); });
            body.replaceChildren();
            if (!results.length) {
                var empty = document.createElement('tr');
                var cell = document.createElement('td');
                cell.colSpan = headings.length;
                cell.className = 'workspace-table-empty';
                cell.textContent = 'Bahan tidak ditemukan di katalog simulasi.';
                empty.appendChild(cell);
                body.appendChild(empty);
                 noResultHelp.textContent = 'Bahan belum ditemukan pada rekomendasi KBLI/produk ini. Coba kata kunci yang lebih umum, kosongkan filter produsen/nomor sertifikat, dan pastikan tipe bahan sudah benar. Jika tetap kosong, periksa KBLI dan jenis produk melalui Update Data OSS. Daftar ini katalog contoh simulasi; jangan pilih bahan pengganti yang tidak sesuai resep.';
                noResultHelp.hidden = false;
                updateMaterialLookupCount(0);
                window.configureSihalalTour('material-not-found', [
                    { element: '#certifiedMaterialResults', popover: { title: 'Bahan belum ada di katalog contoh', description: 'Hasil kosong hanya berarti bahan ini tidak tercatat pada katalog simulasi yang sedang dicari.' } },
                     { element: '#materialLookupHelp', popover: { title: 'Periksa pencarian dan tipe bahan', description: 'Coba kata kunci yang lebih umum, kosongkan filter produsen atau nomor sertifikat, lalu pastikan kamu mencari pada tipe bahan yang benar.' } },
                    { element: '#replayMaterialLookupGuide', popover: { title: 'Guide dapat dibuka lagi', description: 'Tombol Panduan di popup ini akan memunculkan kembali arahan bahan yang tidak ditemukan.' } },
                      { element: '#closeMaterialLookup', popover: { title: 'Periksa kembali data OSS', description: 'Jika sudah mencari dengan benar tetapi tetap kosong, tutup popup Cari Bahan dan Tambah Data Bahan. Buka tab Pengajuan, cek apakah KBLI dan jenis produk sesuai usaha, lalu klik Update Data OSS. KBLI atau produk yang kurang sesuai bisa membuat rekomendasi meleset. Jika datanya benar tetapi bahan tetap tidak muncul, berarti contoh bahan itu belum ada di katalog simulasi; jangan pilih pengganti yang berbeda.' } }
                ], true);
                return;
            }
            noResultHelp.hidden = true;
            results.forEach(function (item, index) {
                var row = document.createElement('tr');
                var supplier = item.producer || item.importer || item.group || '-';
                var values = isUncertified ? [String(index + 1), item.name, item.group] : [String(index + 1), item.name, supplier, item.certificate];
                values.forEach(function (value) { row.appendChild(createCell(value || '-')); });
                var action = document.createElement('td'); var choose = document.createElement('button'); choose.type = 'button'; choose.textContent = 'Pilih'; choose.setAttribute('aria-label', 'Pilih bahan ' + item.name); choose.dataset.chooseMaterial = item.name; action.appendChild(choose); row.appendChild(action); body.appendChild(row);
            });
            updateMaterialLookupCount(results.length);
            configureMaterialLookupResultsGuide(true);
        }

        function updateMaterialLookupCount(count) {
            var summary = document.getElementById('materialLookupCount');
            if (summary) summary.textContent = count ? '1-' + count + ' dari ' + count + ' data contoh' : '0 data ditemukan';
        }

        function renderMaterialEditor(selectedType) {
            var fields = document.getElementById('editorModalFields');
            fields.replaceChildren();
            var typeLabel = document.createElement('label');
            typeLabel.className = 'editor-modal-field';
            typeLabel.textContent = 'Tipe Bahan';
            var type = document.createElement('select');
            type.dataset.modalField = 'materialType';
            type.required = true;
            [['', 'Pilih Tipe Bahan'], ['Bahan Bersertifikat', 'Bahan Bersertifikat'], ['Bahan Tidak Bersertifikat', 'Bahan Tidak Bersertifikat'], ['Bahan Registrasi Sertifikat Halal Luar Negeri', 'Bahan Registrasi Sertifikat Halal Luar Negeri']].forEach(function (item) {
                var option = document.createElement('option'); option.value = item[0]; option.textContent = item[1]; type.appendChild(option);
            });
            typeLabel.appendChild(type); fields.appendChild(typeLabel);

            selectedType = selectedType || '';
            type.value = selectedType;
            if (selectedType) {
                var searchLabel = document.createElement('label'); searchLabel.className = 'editor-modal-field'; searchLabel.textContent = selectedType === 'Bahan Bersertifikat' ? 'Bahan Bersertifikat' : (selectedType === 'Bahan Tidak Bersertifikat' ? 'Bahan Tidak Bersertifikat' : 'Bahan Registrasi Sertifikat Halal Luar Negeri');
                var searchRow = document.createElement('div'); searchRow.className = 'material-search-row';
                var search = document.createElement('input'); search.type = 'search'; search.placeholder = selectedType === 'Bahan Tidak Bersertifikat' ? 'Cari nama bahan' : 'Cari Nama Produk / Merek / Nama Produsen / No. Sertifikat'; search.dataset.materialSearch = 'catalog';
                var searchButton = document.createElement('button'); searchButton.type = 'button'; searchButton.className = 'btn btn-garis'; searchButton.textContent = 'Cari'; searchButton.setAttribute('aria-label', 'Cari bahan bersertifikat'); searchButton.dataset.materialSearchAction = 'search';
                searchRow.append(search, searchButton); searchLabel.appendChild(searchRow); fields.appendChild(searchLabel);
            }

            var categoryLabel = document.createElement('label'); categoryLabel.className = 'editor-modal-field'; categoryLabel.textContent = 'Jenis Bahan';
            var category = document.createElement('select'); category.dataset.modalField = 'type'; category.required = true; category.disabled = !selectedType;
            [['', 'Pilih Jenis Bahan'], ['Bahan', 'Bahan'], ['Cleaning Agent', 'Cleaning Agent'], ['Kemasan', 'Kemasan']].forEach(function (item) {
                var option = document.createElement('option'); option.value = item[0]; option.textContent = item[1]; category.appendChild(option);
            });
            categoryLabel.appendChild(category); fields.appendChild(categoryLabel);

            var materialFields = [['Nama Bahan', 'name']];
            if (selectedType === 'Bahan Tidak Bersertifikat') materialFields.push(['Kelompok', 'group']);
            else if (selectedType === 'Bahan Bersertifikat') materialFields.push(['Produsen', 'producer'], ['Nomor Sertifikat Halal', 'certificate']);
            else if (selectedType === 'Bahan Registrasi Sertifikat Halal Luar Negeri') materialFields.push(['Nama Importir', 'importer'], ['Nomor Sertifikat Halal', 'certificate']);
            materialFields.forEach(function (item) {
                var label = document.createElement('label'); label.className = 'editor-modal-field'; label.textContent = item[0];
                var input = document.createElement('input'); input.type = 'text'; input.dataset.modalField = item[1];
                input.readOnly = true; input.required = item[1] === 'name' && Boolean(selectedType); input.placeholder = item[0] + ' otomatis terisi setelah memilih bahan';
                label.appendChild(input); fields.appendChild(label);
            });
            var brand = document.createElement('input'); brand.type = 'hidden'; brand.dataset.modalField = 'brand'; fields.appendChild(brand);
            var group = document.querySelector('#editorModalFields [data-modal-field="group"]');
            if (selectedType !== 'Bahan Tidak Bersertifikat' && group) group.value = '';
            var status = document.createElement('input'); status.type = 'hidden'; status.dataset.modalField = 'status'; status.value = selectedType;
            fields.appendChild(status);
        }

        function updateProductDetailsSelect(classification, selectedDetail) {
            var kbli = String(state.data.kbli || state.data.application.kbli || '');
            var detailsByClassification = productDetailsCatalog[kbli] || {};
            var details = detailsByClassification[classification] || [];
            var select = document.querySelector('#editorModalFields [data-modal-field="detail"]');
            select.replaceChildren(new Option('Pilih Rincian Produk', ''));
            details.forEach(function (detail) { select.add(new Option(detail, detail)); });
            select.disabled = !classification || details.length === 0;
            select.value = details.indexOf(selectedDetail) !== -1 ? selectedDetail : '';
            updateProductTypeHint(classification, select.value);
        }

        function updateProductTypeHint(classification, detail) {
            var hint = document.getElementById('productTypeHint');
            var kbli = String(state.data.kbli || state.data.application.kbli || '');
            var activity = activityForBusiness(state.business, kbli);
            hint.textContent = classification && detail && activity
                ? 'Jenis produk sudah sesuai ' + detail.toLowerCase() + ', KBLI: ' + activity.nama + '.'
                : 'Pilih klasifikasi dan rincian produk sesuai KBLI yang dipilih.';
        }

        function renderProductEditor() {
            var fields = document.getElementById('editorModalFields');
            fields.replaceChildren();
            var kbli = String(state.data.kbli || state.data.application.kbli || '');
            var activity = activityForBusiness(state.business, kbli);
            var classifications = activity && Array.isArray(activity.jenis_produk) ? activity.jenis_produk : [];

            function appendField(labelText, field, type, required) {
                var label = document.createElement('label');
                label.className = 'editor-modal-field';
                label.textContent = labelText;
                var input = document.createElement(type === 'select' ? 'select' : 'input');
                input.dataset.modalField = field;
                if (type !== 'select') {
                    input.type = type;
                    if (type === 'file') input.accept = 'image/*';
                }
                input.required = Boolean(required);
                label.appendChild(input);
                fields.appendChild(label);
                return input;
            }

            var classification = appendField('Klasifikasi Produk', 'classification', 'select', true);
            classification.add(new Option('Pilih Klasifikasi Produk', ''));
            classifications.forEach(function (item) { classification.add(new Option(item, item)); });
            if (!classifications.length) classification.disabled = true;
            appendField('Rincian Produk', 'detail', 'select', true).disabled = true;
            appendField('Nama Produk', 'name', 'text', true);
            var hint = document.createElement('small');
            hint.className = 'product-type-hint';
            hint.id = 'productTypeHint';
            hint.textContent = 'Pilih klasifikasi dan rincian produk sesuai KBLI yang dipilih.';
            fields.appendChild(hint);
            appendField('Merk', 'brand', 'text', false);
            appendField('Unggah Foto Produk', 'photo', 'file', false);
        }

        function openProductMaterialMapping(index) {
            var product = state.products[index];
            if (!product) return;
            product.materialIds = product.materialIds || [];
            editorModalCollection = 'productMapping';
            editorMappingProductIndex = index;
            document.getElementById('editorModalTitle').textContent = 'Input Bahan yang Digunakan';
            document.getElementById('editorModalDescription').textContent = 'Pilih bahan dan kemasan yang digunakan untuk produk ' + product.name + '.';
            document.getElementById('downloadEditorTemplate').hidden = true;
            var fields = document.getElementById('editorModalFields');
            fields.replaceChildren();
            var notice = document.createElement('div');
            notice.className = 'workspace-alert';
            notice.textContent = 'Mapping produk dan bahan harus dilengkapi sebelum mengisi proses produk halal.';
            fields.appendChild(notice);
            if (!state.materials.length) {
                var empty = document.createElement('p');
                empty.textContent = 'Belum ada bahan. Tambahkan bahan terlebih dahulu pada tab Bahan.';
                fields.appendChild(empty);
            }
            state.materials.forEach(function (material) {
                var label = document.createElement('label');
                label.className = 'product-material-choice';
                var checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.dataset.productMaterial = 'true';
                checkbox.value = material.id;
                checkbox.checked = product.materialIds.indexOf(material.id) !== -1;
                label.append(checkbox, document.createTextNode(' ' + material.name + ' (' + material.type + ')'));
                fields.appendChild(label);
            });
            document.getElementById('editorModal').hidden = false;
        }

        function openEditorModal(collection) {
            document.querySelector('#editorModal .service-dialog').classList.toggle('product-modal-dialog', collection === 'products');
            var common = { factories: [['Nama Pabrik', 'name'], ['Status Pabrik', 'status', 'select', ['Milik Sendiri', 'Maklon', 'Lainnya']], ['Alamat Pabrik', 'address'], ['Provinsi', 'province'], ['Kab/Kota', 'district'], ['Kecamatan', 'subdistrict'], ['Desa/Kelurahan', 'village']], outlets: [['Nama Outlet', 'name'], ['Alamat Outlet', 'address'], ['Provinsi', 'province'], ['Kab/Kota', 'district'], ['Kecamatan', 'subdistrict'], ['Desa/Kelurahan', 'village']], legal: [['Jenis Dokumen', 'type', 'select', ['NIB', 'NPWP', 'IUMK', 'IUI', 'SIUP', 'API', 'Lainnya', 'NIB Importir', 'NIK']], ['Nomor Dokumen', 'number'], ['Instansi Penerbit', 'issuer'], ['Tanggal Dokumen', 'date', 'date'], ['Masa Berlaku', 'validity', 'date']], supervisors: [['Nama Penyelia', 'name'], ['No. KTP', 'ktp'], ['No. Kontak', 'contact'], ['Nomor Sertifikat', 'certificate'], ['Tanggal Sertifikat', 'certificateDate', 'date'], ['Nomor SK', 'sk'], ['Tanggal SK', 'skDate', 'date']], materials: [['Jenis Bahan', 'type', 'select', ['Bahan Baku', 'Bahan Tambahan', 'Bahan Penolong', 'Kemasan', 'Cleaning Agent']], ['Nama Bahan', 'name'], ['Merek', 'brand'], ['Produsen', 'producer'], ['Status Bahan', 'status', 'select', ['Bersertifikat Halal', 'Tidak wajib bersertifikat', 'Belum diisi']]], products: [['Nama Produk', 'name'], ['Klasifikasi Produk', 'classification', 'select', (activityForBusiness(state.business, state.data.kbli || state.data.application.kbli) || {}).jenis_produk || []], ['Merek / Varian', 'variant'], ['Foto Produk', 'photo', 'file']], processes: [['Tahap Proses', 'name'], ['Uraian Proses', 'description', 'textarea']] };
            var provinces = ['Jawa Barat', 'DKI Jakarta', 'Jawa Tengah', 'Jawa Timur', 'Banten', 'Sumatera Utara'];
            var districts = ['Kabupaten Bogor', 'Kota Bogor', 'Kota Bandung', 'Kabupaten Bandung', 'Jakarta Selatan'];
            common.factories[3].push('select', provinces); common.factories[4].push('select', districts);
            common.outlets[2].push('select', provinces); common.outlets[3].push('select', districts);
            var titles = { legal: 'Tambah Data Aspek Legal', supervisors: 'Tambah Data Penyelia Halal', factories: 'Tambah Data Pabrik', outlets: 'Tambah Data Outlet', materials: 'Tambah Data Bahan', products: 'Tambah Data Produk', processes: 'Tambah Proses Produksi Halal' };
            common.materialUploads = [['Unggah File Bahan', 'file', 'file'], ['Keterangan', 'note']];
            titles.materialUploads = 'Unggah Bahan';
            document.getElementById('editorModalTitle').textContent = titles[collection];
            document.getElementById('editorModalDescription').textContent = collection === 'materialUploads' ? 'Unggah berkas bahan pendukung usaha.' : 'Lengkapi informasi sesuai dokumen usaha.';
            document.getElementById('downloadEditorTemplate').hidden = collection !== 'materialUploads';
            document.getElementById('replayMaterialGuide').hidden = collection !== 'materials';
            document.getElementById('editorModalFields').replaceChildren();
            editorModalCollection = collection;
            if (collection === 'materials') {
                renderMaterialEditor();
                document.getElementById('editorModal').hidden = false;
                return;
            }
            if (collection === 'products') {
                document.getElementById('editorModalTitle').textContent = 'Tambah Nama Produk';
                document.getElementById('editorModalDescription').textContent = 'Pilih klasifikasi dan rincian produk yang sesuai KBLI.';
                renderProductEditor();
                document.getElementById('editorModal').hidden = false;
                return;
            }
            common[collection].forEach(function (field) {
                var label = document.createElement('label'); label.className = 'editor-modal-field'; label.textContent = field[0];
                var input;
                if (field[2] === 'select') { input = document.createElement('select'); field[3].forEach(function (option) { var choice = document.createElement('option'); choice.textContent = option; choice.value = option; input.appendChild(choice); }); }
                else if (field[2] === 'textarea') input = document.createElement('textarea'); else input = document.createElement('input');
                if (input.tagName === 'INPUT') input.type = field[2] === 'date' ? 'date' : (field[2] === 'file' ? 'file' : 'text'); input.dataset.modalField = field[1]; input.required = field[1] === 'name' || field[1] === 'type' || (collection === 'materialUploads' && field[1] === 'file'); label.appendChild(input); document.getElementById('editorModalFields').appendChild(label);
            });
            document.getElementById('editorModal').hidden = false;
        }

        function closeEditorModal() {
            document.getElementById('editorModal').hidden = true;
            document.getElementById('editorModalForm').reset();
            if (editorModalCollection === 'materials') {
                configureMaterialsTabGuide(false);
            }
        }

        var editorModalCollection = '';
        var editorMappingProductIndex = null;

        function saveEditorField(event) {
            if (!state) return;
            var input = event.currentTarget;
            var group = input.dataset.editorGroup;
            var field = input.dataset.editorField;
            state.data[group] = state.data[group] || {};
            state.data[group][field] = input.value;
            input.classList.remove('editor-invalid');
            if (group === 'application' && field === 'productType') state.data.productCategory = input.value;
            if (group === 'application' && field === 'kbli') state.data.kbli = input.value;
            if (group === 'application' && field === 'facilitationCode') state.data.facilitationCode = input.value;
            saveState();
        }

        function saveEditorSection() {
            var activePanel = document.querySelector('[data-editor-panel].active');
            if (activePanel && activePanel.dataset.editorPanel === 'process') {
                var processDescription = document.getElementById('editorProcessDescription').value.trim();
                state.processes = processDescription.split('\n').map(function (line) { return line.replace(/^\s*\d+[.)]\s*/, '').trim(); }).filter(Boolean).map(function (name) { return { name: name, description: '' }; });
                if (!state.processes.length || !processDescription) {
                    var processName = document.getElementById('editorProcessName');
                    var processError = document.getElementById('editorProcessError');
                    processError.hidden = false;
                    processName.focus();
                    return;
                }
                state.data.processDescription = processDescription;
            }
            var requiredFields = activePanel && activePanel.dataset.editorPanel === 'application'
                ? ['requestNumber', 'requestDate', 'serviceType', 'productType', 'brand', 'market', 'companion', 'mentor', 'province']
                : (activePanel && activePanel.dataset.editorPanel === 'business' ? ['name', 'phone', 'email'] : []);
            var missing = [];
            requiredFields.forEach(function (field) {
                var input = activePanel.querySelector('[data-editor-field="' + field + '"]');
                if (input && !input.value.trim()) { input.classList.add('editor-invalid'); missing.push(input); }
            });
            if (missing.length) { missing[0].focus(); tampilkanToast('Lengkapi semua data wajib pada bagian ini.'); return; }
            if (activePanel && activePanel.dataset.editorPanel === 'application') {
                state.data.application.saved = true;
                document.getElementById('facilitationCode').disabled = false;
                document.getElementById('facilitationCodeNotice').hidden = true;
            }
            saveState();
            renderDetails();
            tampilkanToast('Perubahan berhasil disimpan.');
        }

        function accountCanApply() {
            return !account.tipe || account.tipe === 'Pelaku Usaha';
        }

        function profileCanApply() {
            return !profile.kategori || profile.kategori === 'UMK';
        }

        function configureEditorGuide() {
            window.configureSihalalTour('self-declare-editor', [
                { popover: { title: 'Panduan pengajuan Self Declare', description: 'Isi bagian pengajuan secara berurutan. Beberapa tab baru aktif setelah syarat pada tab sebelumnya terpenuhi.' } },
                { element: '[data-editor-tab="business"]', popover: { title: 'Pelaku Usaha', description: 'Pastikan informasi pelaku usaha dan penanggung jawab sudah benar.' } },
                { element: '[data-editor-tab="application"]', popover: { title: 'Pengajuan dan KBLI', description: 'Pilih KBLI kegiatan usaha. Pilihan jenis produk mengikuti KBLI; jika produk yang dicari tidak tersedia, periksa KBLI di profil lalu perbarui data OSS.' } },
                { element: '[data-editor-tab="facilities"]', popover: { title: 'Pabrik & Outlet', description: 'Isi lokasi dan informasi tempat produksi atau outlet yang digunakan.' } },
                { element: '[data-editor-tab="materials"]', popover: { title: 'Bahan', description: 'Catat bahan, kemasan, dan cleaning agent yang benar-benar digunakan. Katalog memberi rekomendasi sesuai KBLI dan jenis produk, sedangkan bahan aktual harus mengikuti resep dan proses usaha.' } },
                { element: '[data-editor-tab="products"]', popover: { title: 'Produk', description: 'Pilih klasifikasi dan jenis produk yang sesuai dengan kegiatan usaha, lalu petakan bahan yang digunakan pada tiap produk.' } },
                { element: '[data-editor-tab="process"]', popover: { title: 'Proses Produksi Halal', description: 'Tab ini terbuka setelah data produk dan pemetaan bahan dilengkapi. Tuliskan tahapan proses produksi.' } },
                { element: '[data-editor-tab="declaration"]', popover: { title: 'Pernyataan', description: 'Periksa pernyataan pelaku usaha, setujui, lalu unduh ikrar bila diperlukan sebelum mengirim pengajuan untuk pemeriksaan.' } }
            ], true);
        }

        function showInitialState() {
            if (!accountCanApply()) {
                document.getElementById('roleNotice').hidden = false;
                document.getElementById('startApplication').disabled = true;
            }
            if (!profileCanApply()) {
                var notice = document.getElementById('businessNotice');
                notice.textContent = 'Profil usaha yang dipilih berkategori Non UMK sehingga tidak memenuhi jalur Self Declare.';
                notice.hidden = false;
                document.getElementById('startApplication').disabled = true;
            }
            renderSubmissionRows();
            if (!state) {
                window.configureSihalalTour('self-declare-list', [
                    { popover: { title: 'Panduan Pengajuan Self Declare', description: 'Siapkan profil usaha dan data OSS terlebih dahulu. Setelah siap, buat pengajuan dan ikuti kuesioner untuk menentukan kelayakan jalur Self Declare.' } },
                    { element: '#startApplication', popover: { title: 'Buat pengajuan', description: 'Klik tombol ini untuk memulai kuesioner. Jika profil belum memenuhi syarat, lengkapi profil atau data OSS terlebih dahulu.' } },
                    { element: '#submissionRows', popover: { title: 'Pantau pengajuan', description: 'Draf dan pengajuan yang dikirim akan tampil pada daftar ini.' } }
                ], true);
                return;
            }
            if (state.status === 'submitted') {
                document.getElementById('emptyState').hidden = true;
                document.getElementById('submittedState').hidden = false;
                return;
            }
            restoreForm();
            renderAll();
            if (state.status === 'questionnaire') {
                document.getElementById('emptyState').hidden = true;
                document.getElementById('wizard').classList.add('questionnaire-mode');
                document.getElementById('wizard').hidden = false;
                showStep(0);
            } else {
                showDetails();
            }
        }

        function selectedValue(name) {
            var selected = document.querySelector('input[name="' + name + '"]:checked');
            return selected ? selected.value : '';
        }

        function checkRadio(name, value) {
            var input = document.querySelector('input[name="' + name + '"][value="' + value + '"]');
            if (input) input.checked = true;
        }

        function captureStep(step) {
            if (step === 0) {
                state.questionnaire.answers = Array.from({ length: 7 }, function (_, index) { return selectedValue('question' + (index + 1)); });
                state.questionnaire.umk = selectedValue('questionUmk');
                state.questionnaire.material = selectedValue('questionMaterial');
                state.questionnaire.process = selectedValue('questionProcess');
                state.business = businesses.find(function (item) { return item.nib === document.getElementById('businessSelect').value; }) || null;
            }
            if (step === 1) {
                state.data.facilitationCode = document.getElementById('facilitationCode').value.trim();
                state.data.supervisorName = document.getElementById('supervisorName').value.trim();
                state.data.productCategory = document.getElementById('productCategory').value;
                state.data.businessAddress = document.getElementById('businessAddress').value.trim();
            }
            if (step === 5) {
                state.declaration.agreed = document.getElementById('declarationAgreement').checked;
            }
            saveState();
        }

        function restoreForm() {
            (state.questionnaire.answers || []).forEach(function (value, index) { checkRadio('question' + (index + 1), value); });
            checkRadio('questionUmk', state.questionnaire.umk);
            checkRadio('questionMaterial', state.questionnaire.material);
            checkRadio('questionProcess', state.questionnaire.process);
            document.getElementById('businessSelect').value = state.business ? state.business.nib : '';
            document.getElementById('facilitationCode').value = state.data.facilitationCode || '';
            document.getElementById('supervisorName').value = state.data.supervisorName || '';
            document.getElementById('productCategory').value = state.data.productCategory || '';
            document.getElementById('businessAddress').value = state.data.businessAddress || '';
            document.getElementById('declarationAgreement').checked = Boolean(state.declaration.agreed);
            syncBusinessFields();
        }

        function syncBusinessFields() {
            document.getElementById('applicationBusiness').value = state && state.business ? state.business.nama_perusahaan : '';
            document.getElementById('applicationNib').value = state && state.business ? state.business.nib : '';
            if (state && state.business && !document.getElementById('businessAddress').value) {
                document.getElementById('businessAddress').value = state.business.alamat;
            }
        }

        function validationMessage(step) {
            if (step === 0) {
                var answers = state.questionnaire.answers || [];
                if (answers.length !== 7 || answers.some(function (answer) { return !answer; })) return 'Jawab seluruh 7 pertanyaan terlebih dahulu.';
                if (answers.some(function (answer) { return answer !== 'ya'; })) return 'Jawaban belum memenuhi kriteria jalur Self Declare.';
                if (!state.business) state.business = businesses[0];
                if (state.business.kategori !== 'UMK') return 'Usaha Non UMK harus menggunakan jalur reguler.';
                if (state.business.status !== 'tersedia') return 'NIB contoh tersebut sudah digunakan. Pilih usaha lain.';
            }
            if (step === 1 && (!state.data.facilitationCode || !state.data.supervisorName || !state.data.productCategory || !state.data.businessAddress || !state.documents.request || !state.documents.statement)) return 'Lengkapi data pengajuan dan bentuk kedua surat.';
            if (step === 2 && !hasMinimumMaterials(state.materials)) { var counts = getMaterialMinimumCounts(state.materials); var needed = []; if (counts.ingredients < 3) needed.push((3 - counts.ingredients) + ' bahan'); if (counts.packaging < 1) needed.push('1 kemasan'); if (counts.cleaning < 1) needed.push('1 cleaning agent'); return 'Lengkapi syarat minimum sebelum lanjut: ' + needed.join(', ') + '.'; }
            if (step === 3 && (state.products.length === 0 || state.products.some(function (product) { return !product.classification || !product.detail || !product.name || (product.materialIds || []).length === 0; }))) return 'Lengkapi klasifikasi, rincian, nama produk, dan mapping bahan yang digunakan.';
            if (step === 3 && state.products.some(function (product) { var allowedTypes = (activityForBusiness(state.business, state.data.kbli || (state.data.application || {}).kbli) || {}).jenis_produk || []; return allowedTypes.indexOf(product.classification) === -1; })) return 'Perbarui klasifikasi produk agar sesuai dengan KBLI yang dipilih.';
            if (step === 4 && state.processes.length === 0) return 'Tambahkan minimal satu tahap proses produksi.';
            if (step === 5 && (!state.declaration.agreed || !state.declaration.pledgeDownloaded)) return 'Setujui pernyataan dan unduh ikrar contoh.';
            return '';
        }

        function validateStep(step, showError) {
            captureStep(step);
            var message = validationMessage(step);
            if (showError) setError(message);
            return message === '';
        }

        function setError(message) {
            var error = document.getElementById('stepError');
            error.textContent = message;
            error.classList.toggle('show', Boolean(message));
        }

        function updateQuestionProgress() {
            var answers = Array.from({ length: 7 }, function (_, index) { return selectedValue('question' + (index + 1)); });
            var answered = answers.filter(Boolean).length;
            document.getElementById('questionProgress').firstChild.textContent = answered + ' dari 7 terjawab ';
            document.getElementById('questionProgressBar').style.width = ((answered / 7) * 100) + '%';
        }

        function openServiceModal() {
            var business = state && state.business ? state.business : (businesses.find(function (item) { return item.nib === activeNib; }) || businesses[0]);
            var select = document.getElementById('serviceKbli');
            fillKbliSelect(select, business, '');
            document.getElementById('wizard').hidden = true;
            document.getElementById('serviceModal').hidden = false;
            window.configureSihalalTour('self-declare-service', [
                { element: '#serviceModal', popover: { title: 'Pilih layanan sertifikasi', description: 'Untuk latihan pengajuan baru, pilih layanan Baru.' } },
                { element: '#serviceKbli', popover: { title: 'Pilih KBLI usaha', description: 'Daftar ini memakai KBLI yang tersimpan pada data OSS simulasi. Jika kegiatan yang sesuai belum ada, kembali ke profil usaha, tambahkan KBLI, lalu klik Update Data OSS.' } },
                { element: '#chooseNewService', popover: { title: 'Lanjutkan pengajuan', description: 'Setelah memilih KBLI yang sesuai, klik Daftar untuk membuka draf Self Declare.' } }
            ], true);
        }
        function closeServiceModal() { document.getElementById('serviceModal').hidden = true; if (state && state.status === 'questionnaire') { document.getElementById('wizard').classList.add('questionnaire-mode'); document.getElementById('wizard').hidden = false; return; } document.getElementById('wizard').hidden = true; document.getElementById('emptyState').hidden = false; document.getElementById('selfDeclareHeading').hidden = false; }
        function cancelApplication() { if (state && state.number) { submissions = submissions.filter(function (item) { return item.number !== state.number; }); sessionStorage.setItem(submissionsKey, JSON.stringify(submissions)); } sessionStorage.removeItem(storageKey); state = null; document.getElementById('wizard').hidden = true; document.getElementById('serviceModal').hidden = true; document.getElementById('emptyState').hidden = false; document.getElementById('selfDeclareHeading').hidden = false; renderSubmissionRows(); }

        function showStep(step) {
            currentStep = Math.max(document.getElementById('wizard').classList.contains('questionnaire-mode') ? 0 : 1, Math.min(6, step));
            document.querySelectorAll('.wizard-panel').forEach(function (panel) {
                panel.classList.toggle('active', Number(panel.dataset.panel) === currentStep);
            });
            document.querySelectorAll('.wizard-step-button').forEach(function (button) {
                var buttonStep = Number(button.dataset.step);
                button.classList.toggle('active', buttonStep === currentStep);
                button.classList.toggle('done', buttonStep < currentStep && validationMessage(buttonStep) === '');
            });
            document.getElementById('previousStep').disabled = false;
            document.getElementById('previousStep').textContent = document.getElementById('wizard').dataset.mode === 'edit' ? 'Kembali ke Detail' : (document.getElementById('wizard').classList.contains('questionnaire-mode') || currentStep === 1 ? 'Batal' : 'Sebelumnya');
            document.getElementById('nextStep').textContent = document.getElementById('wizard').classList.contains('questionnaire-mode') || document.getElementById('wizard').dataset.mode === 'edit' ? 'Simpan' : 'Simpan & Lanjut';
            document.getElementById('nextStep').hidden = currentStep === 6;
            setError('');
            if (currentStep === 3) renderMaterialPicks();
            if (currentStep === 6) renderReview();
            updateQuestionProgress();
            saveState();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function createCell(text) {
            var cell = document.createElement('td');
            cell.textContent = text;
            return cell;
        }

        function createDeleteButton(index, type) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'workspace-icon-button';
            button.textContent = '×';
            button.setAttribute('aria-label', 'Hapus');
            button.dataset.index = String(index);
            button.dataset.remove = type;
            return button;
        }

        function renderMaterials() {
            var body = document.getElementById('materialTable');
            body.replaceChildren();
            if (state.materials.length === 0) {
                var row = document.createElement('tr');
                var cell = createCell('Belum ada bahan.');
                cell.colSpan = 5;
                cell.className = 'workspace-table-empty';
                row.appendChild(cell);
                body.appendChild(row);
                return;
            }
            state.materials.forEach(function (material, index) {
                var row = document.createElement('tr');
                row.appendChild(createCell(material.type));
                row.appendChild(createCell(material.name));
                row.appendChild(createCell(material.brand + ' / ' + material.producer));
                row.appendChild(createCell(material.certificate || 'Tidak dicantumkan'));
                var action = document.createElement('td');
                action.appendChild(createDeleteButton(index, 'material'));
                row.appendChild(action);
                body.appendChild(row);
            });
        }

        function renderMaterialPicks() {
            var wrap = document.getElementById('materialPicks');
            wrap.replaceChildren();
            if (state.materials.length === 0) {
                var empty = document.createElement('span');
                empty.textContent = 'Tambahkan bahan terlebih dahulu.';
                wrap.appendChild(empty);
                return;
            }
            state.materials.forEach(function (material) {
                var label = document.createElement('label');
                var input = document.createElement('input');
                input.type = 'checkbox';
                input.name = 'productMaterial';
                input.value = material.id;
                label.appendChild(input);
                label.appendChild(document.createTextNode(material.name));
                wrap.appendChild(label);
            });
        }

        function materialNames(ids) {
            return ids.map(function (id) {
                var material = state.materials.find(function (item) { return item.id === id; });
                return material ? material.name : '';
            }).filter(Boolean).join(', ');
        }

        function renderProducts() {
            fillProductTypeSelect(document.getElementById('productClassification'), state.data.kbli || (state.data.application || {}).kbli, '');
            var body = document.getElementById('productTable');
            body.replaceChildren();
            if (state.products.length === 0) {
                var row = document.createElement('tr');
                var cell = createCell('Belum ada produk.');
                cell.colSpan = 5;
                cell.className = 'workspace-table-empty';
                row.appendChild(cell);
                body.appendChild(row);
                return;
            }
            state.products.forEach(function (product, index) {
                var row = document.createElement('tr');
                row.appendChild(createCell(product.name + ' — ' + product.variant));
                row.appendChild(createCell(product.classification || '-'));
                row.appendChild(createCell(product.photo || 'Tanpa foto contoh'));
                row.appendChild(createCell(materialNames(product.materialIds)));
                var action = document.createElement('td');
                action.appendChild(createDeleteButton(index, 'product'));
                row.appendChild(action);
                body.appendChild(row);
            });
        }

        function renderProcesses() {
            var body = document.getElementById('processTable');
            body.replaceChildren();
            if (state.processes.length === 0) {
                var row = document.createElement('tr');
                var cell = createCell('Belum ada proses produksi.');
                cell.colSpan = 4;
                cell.className = 'workspace-table-empty';
                row.appendChild(cell);
                body.appendChild(row);
                return;
            }
            state.processes.forEach(function (process, index) {
                var row = document.createElement('tr');
                row.appendChild(createCell(String(index + 1)));
                row.appendChild(createCell(process.name));
                row.appendChild(createCell(process.description));
                var action = document.createElement('td');
                action.appendChild(createDeleteButton(index, 'process'));
                row.appendChild(action);
                body.appendChild(row);
            });
        }

        function renderDocuments() {
            document.getElementById('requestLetterStatus').textContent = state.documents.request ? 'Sudah terbentuk' : 'Belum dibentuk';
            document.getElementById('statementLetterStatus').textContent = state.documents.statement ? 'Sudah terbentuk' : 'Belum dibentuk';
            document.getElementById('pledgeStatus').textContent = state.declaration.pledgeDownloaded ? 'Ikrar sudah diunduh' : 'Ikrar belum diunduh';
            document.getElementById('pledgeStatus').className = state.declaration.pledgeDownloaded ? 'workspace-badge success' : 'workspace-badge warning';
        }

        function renderReview() {
            document.getElementById('reviewMaterialCount').textContent = String(state.materials.length);
            document.getElementById('reviewProductCount').textContent = String(state.products.length);
            document.getElementById('reviewProcessCount').textContent = String(state.processes.length);
            var items = [
                ['Kuesioner kelayakan', validationMessage(0) === ''],
                ['Data dan surat pengajuan', validationMessage(1) === ''],
                ['Daftar bahan', validationMessage(2) === ''],
                ['Produk dan penggunaan bahan', validationMessage(3) === ''],
                ['Proses produksi halal', validationMessage(4) === ''],
                ['Pernyataan dan ikrar', validationMessage(5) === '']
            ];
            var list = document.getElementById('reviewChecklist');
            list.replaceChildren();
            items.forEach(function (item) {
                var row = document.createElement('div');
                row.className = 'review-item ' + (item[1] ? 'ready' : 'missing');
                row.appendChild(document.createTextNode(item[0]));
                var status = document.createElement('span');
                status.textContent = item[1] ? 'Lengkap' : 'Belum lengkap';
                row.appendChild(status);
                list.appendChild(row);
            });
        }

        function renderAll() {
            document.getElementById('applicationNumber').textContent = state.number;
            renderMaterials();
            renderProducts();
            renderProcesses();
            renderDocuments();
            renderMaterialPicks();
            renderReview();
        }

        function downloadText(filename, title, content) {
            var blob = new Blob([title + '\n\n' + content], { type: 'text/plain;charset=utf-8' });
            var url = URL.createObjectURL(blob);
            var link = document.createElement('a');
            link.href = url;
            link.download = filename;
            link.click();
            URL.revokeObjectURL(url);
        }

        document.getElementById('startApplication').addEventListener('click', function () {
            if (!accountCanApply() || !profileCanApply()) return;
            state = createState();
            delete document.getElementById('wizard').dataset.mode;
            state.status = 'questionnaire';
            currentStep = 0;
            document.getElementById('emptyState').hidden = true;
            document.getElementById('wizard').classList.add('questionnaire-mode');
            document.getElementById('wizard').hidden = false;
            restoreForm();
            renderAll();
            showStep(0);
            window.configureSihalalTour('self-declare-questionnaire', [
                { element: '#questionProgress', popover: { title: 'Kuesioner kelayakan', description: 'Jawab seluruh tujuh pertanyaan berdasarkan kondisi usaha yang sebenarnya. Kuesioner ini menentukan apakah latihan dapat dilanjutkan melalui jalur Self Declare.' } },
                { element: '#nextStep', popover: { title: 'Simpan dan lanjut', description: 'Setelah semua pertanyaan pada bagian ini dijawab, lanjutkan untuk memilih layanan dan KBLI.' } }
            ], true);
        });

        document.getElementById('submissionSearch').addEventListener('input', renderSubmissionRows);
        document.getElementById('pageSize').addEventListener('change', function () { submissionPageSize = Number(this.value); currentSubmissionPage = 1; renderSubmissionRows(); });
        document.getElementById('firstPage').addEventListener('click', function () { currentSubmissionPage = 1; renderSubmissionRows(); });
        document.getElementById('previousPage').addEventListener('click', function () { currentSubmissionPage = Math.max(1, currentSubmissionPage - 1); renderSubmissionRows(); });
        document.getElementById('nextPage').addEventListener('click', function () { currentSubmissionPage += 1; renderSubmissionRows(); });
        document.getElementById('lastPage').addEventListener('click', function () { var query = document.getElementById('submissionSearch').value.toLowerCase(); var count = submissions.filter(function (item) { return [item.number, item.business, item.product, item.status].join(' ').toLowerCase().indexOf(query) !== -1; }).length; currentSubmissionPage = Math.max(1, Math.ceil(count / submissionPageSize)); renderSubmissionRows(); });

        document.getElementById('businessSelect').addEventListener('change', function () {
            state.business = businesses.find(function (item) { return item.nib === this.value; }, this) || null;
            var description = document.getElementById('businessDescription');
            if (description) description.textContent = state.business ? state.business.skenario : 'Gunakan salah satu NIB fiktif yang tersedia.';
            syncBusinessFields();
            saveState();
        });

        document.querySelectorAll('[data-document]').forEach(function (button) {
            button.addEventListener('click', function () {
                var type = button.dataset.document;
                state.documents[type] = true;
                var title = type === 'request' ? 'Surat Permohonan Self Declare' : 'Surat Pernyataan Pelaku Usaha';
                var filename = type === 'request' ? 'surat-permohonan-contoh.txt' : 'surat-pernyataan-contoh.txt';
                downloadText(filename, title, 'Nomor Pengajuan: ' + state.number + '\nUsaha: ' + (state.business ? state.business.nama_perusahaan : '-') + '\nDokumen simulasi, bukan dokumen resmi.');
                saveState();
                renderDocuments();
                renderDetails();
                tampilkanToast(title + ' berhasil dibentuk.');
            });
        });

        document.getElementById('materialForm').addEventListener('submit', function (event) {
            event.preventDefault();
            state.materials.push({
                id: 'material-' + Date.now(),
                type: document.getElementById('materialType').value,
                name: document.getElementById('materialName').value.trim(),
                brand: document.getElementById('materialBrand').value.trim(),
                producer: document.getElementById('materialProducer').value.trim(),
                certificate: document.getElementById('materialCertificate').value.trim()
            });
            event.currentTarget.reset();
            saveState();
            renderMaterials();
            renderMaterialPicks();
            tampilkanToast('Bahan berhasil ditambahkan.');
        });

        document.getElementById('productForm').addEventListener('submit', function (event) {
            event.preventDefault();
            var materialIds = Array.from(document.querySelectorAll('input[name="productMaterial"]:checked')).map(function (input) { return input.value; });
            if (materialIds.length === 0) {
                tampilkanToast('Pilih minimal satu bahan untuk produk.');
                return;
            }
            var photo = document.getElementById('productPhoto').files[0];
            state.products.push({
                id: 'product-' + Date.now(),
                name: document.getElementById('productName').value.trim(),
                variant: document.getElementById('productVariant').value.trim(),
                photo: photo ? photo.name : '',
                classification: document.getElementById('productClassification').value,
                materialIds: materialIds
            });
            event.currentTarget.reset();
            saveState();
            renderProducts();
            renderMaterialPicks();
            tampilkanToast('Produk berhasil ditambahkan.');
        });

        document.getElementById('processForm').addEventListener('submit', function (event) {
            event.preventDefault();
            state.processes.push({
                id: 'process-' + Date.now(),
                name: document.getElementById('processName').value.trim(),
                description: document.getElementById('processDescription').value.trim()
            });
            event.currentTarget.reset();
            saveState();
            renderProcesses();
            tampilkanToast('Tahap produksi berhasil ditambahkan.');
        });

        document.addEventListener('click', function (event) {
            var button = event.target.closest('[data-remove]');
            if (!button || !state) return;
            var index = Number(button.dataset.index);
            if (button.dataset.remove === 'material') {
                var removedId = state.materials[index].id;
                state.materials.splice(index, 1);
                state.products.forEach(function (product) {
                    product.materialIds = product.materialIds.filter(function (id) { return id !== removedId; });
                });
            }
            if (button.dataset.remove === 'product') state.products.splice(index, 1);
            if (button.dataset.remove === 'process') state.processes.splice(index, 1);
            saveState();
            renderAll();
        });

        document.getElementById('declarationAgreement').addEventListener('change', function () {
            state.declaration.agreed = this.checked;
            saveState();
        });

        document.getElementById('downloadPledge').addEventListener('click', function () {
            state.declaration.pledgeDownloaded = true;
            downloadText('ikrar-pelaku-usaha-contoh.txt', 'Ikrar Pelaku Usaha', 'Nomor Pengajuan: ' + state.number + '\nDokumen simulasi untuk kebutuhan pelatihan.');
            saveState();
            renderDocuments();
        });

        document.getElementById('previousStep').addEventListener('click', function () {
            if (document.getElementById('wizard').dataset.mode === 'edit') { captureStep(currentStep); showDetails(); return; }
            if (document.getElementById('wizard').classList.contains('questionnaire-mode') || currentStep <= 1) { cancelApplication(); return; }
            captureStep(currentStep);
            showStep(currentStep - 1);
        });

        document.getElementById('nextStep').addEventListener('click', function () {
            if (document.getElementById('wizard').dataset.mode === 'edit') { captureStep(currentStep); showDetails(); tampilkanToast('Perubahan draf berhasil disimpan.'); return; }
            if (!validateStep(currentStep, true)) return;
            if (document.getElementById('wizard').classList.contains('questionnaire-mode')) { openServiceModal(); return; }
            showStep(currentStep + 1);
        });

        document.getElementById('closeQuestionnaire').addEventListener('click', cancelApplication);
        document.querySelectorAll('input[type="radio"][name^="question"]').forEach(function (input) { input.addEventListener('change', updateQuestionProgress); });

        document.getElementById('closeServiceModal').addEventListener('click', closeServiceModal);
        document.getElementById('cancelServiceModal').addEventListener('click', closeServiceModal);
        document.getElementById('chooseNewService').addEventListener('click', function () { var select = document.getElementById('serviceKbli'); var selected = select.value; if (!selected) { tampilkanToast('Pilih KBLI/Usaha/Kegiatan terlebih dahulu.'); return; } state.status = 'draft'; state.step = 1; state.business = businesses.find(function (item) { return item.nib === (profile.nib || activeNib); }) || state.business || businesses[0]; state.data.kbli = selected; state.data.productCategory = ''; state.data.application.kbli = selected; state.data.application.productType = ''; currentStep = 1; document.getElementById('wizard').classList.remove('questionnaire-mode'); document.getElementById('serviceModal').hidden = true; restoreForm(); saveState(); renderAll(); showDetails(); });

        document.getElementById('backToSubmissions').addEventListener('click', function () { document.getElementById('detailState').hidden = true; document.getElementById('emptyState').hidden = false; document.getElementById('selfDeclareHeading').hidden = false; document.getElementById('simulationNotice').hidden = false; document.querySelector('.sim-banner').hidden = false; });
        document.getElementById('editApplication').addEventListener('click', function () { showEditor('business'); });
        document.getElementById('deleteDraft').addEventListener('click', function () { if (!state || !window.confirm('Hapus pengajuan ini?')) return; drafts = drafts.filter(function (item) { return item.number !== state.number; }); submissions = submissions.filter(function (item) { return item.number !== state.number; }); sessionStorage.setItem(draftsKey, JSON.stringify(drafts)); sessionStorage.setItem(submissionsKey, JSON.stringify(submissions)); sessionStorage.removeItem(storageKey); state = null; renderSubmissionRows(); document.getElementById('detailState').hidden = true; document.getElementById('emptyState').hidden = false; document.getElementById('selfDeclareHeading').hidden = false; document.getElementById('simulationNotice').hidden = false; document.querySelector('.sim-banner').hidden = false; });
        document.getElementById('updateDetailKbli').addEventListener('click', function () { if (!state) return; var select = document.getElementById('detailKbli'); if (!select.value) { tampilkanToast('Pilih KBLI dari data kegiatan usaha terlebih dahulu.'); return; } state.data.kbli = select.value; state.data.application.kbli = select.value; var choices = (activityForBusiness(state.business, select.value) || {}).jenis_produk || []; if (choices.indexOf(state.data.application.productType) === -1) { state.data.application.productType = ''; state.data.productCategory = ''; } saveState(); renderDetails(); tampilkanToast('KBLI pengajuan diperbarui. Pilihan jenis produk mengikuti KBLI tersebut.'); });
        document.getElementById('updateApplicationKbli').addEventListener('click', function () { if (!state) return; var select = document.getElementById('applicationKbli'); if (!select.value) { tampilkanToast('Pilih KBLI dari kegiatan usaha terlebih dahulu.'); return; } state.data.kbli = select.value; state.data.application.kbli = select.value; state.data.application.productType = ''; state.data.productCategory = ''; fillProductTypeSelect(document.getElementById('applicationProductType'), select.value, ''); saveState(); renderDetails(); tampilkanToast('Data OSS diperbarui. Pilihan jenis produk disesuaikan dengan KBLI.'); });
        document.getElementById('editorBack').addEventListener('click', function () { saveState(); showDetails(); });
        document.querySelectorAll('[data-editor-tab]').forEach(function (button) {
            button.addEventListener('click', function () {
                var tab = button.dataset.editorTab;
                setEditorTab(tab);
                configureEditorTabGuide(tab);
                if (tab === 'materials' && document.querySelector('[data-editor-panel="materials"]').classList.contains('active')) {
                    configureMaterialsTabGuide(true);
                }
                if (tab === 'products' && document.querySelector('[data-editor-panel="products"]').classList.contains('active')) {
                    window.configureSihalalTour('self-declare-products', [
                        { element: '#applicationProductType', popover: { title: 'Pilih jenis produk', description: 'Pilihan klasifikasi produk mengikuti KBLI usaha. Jika jenis produk yang sesuai belum muncul, kembali ke profil Pelaku Usaha, periksa atau tambahkan KBLI, lalu gunakan Update Data OSS.' } },
                        { element: '#updateApplicationKbli', popover: { title: 'Muat ulang pilihan produk', description: 'Setelah memastikan KBLI sudah benar, klik Update Data OSS agar pilihan jenis produk disegarkan berdasarkan KBLI tersebut.' } },
                        { element: '[data-add-record="products"]', popover: { title: 'Tambahkan produk dan petakan bahan', description: 'Setelah menambahkan produk, hubungkan bahan yang digunakan pada produk itu. Pemetaan ini menjadi syarat untuk mengisi proses produksi halal.' } }
                    ], true);
                }
            });
        });
        document.querySelectorAll('[data-edit-step]').forEach(function (button) { button.addEventListener('click', function () { var cardTitle = button.closest('article') ? button.closest('article').querySelector('h2') : null; var tab = cardTitle && /pabrik|outlet/i.test(cardTitle.textContent) ? 'facilities' : (cardTitle && /bahan/i.test(cardTitle.textContent) ? 'materials' : (cardTitle && /produk/i.test(cardTitle.textContent) ? 'products' : (cardTitle && /proses/i.test(cardTitle.textContent) ? 'process' : 'business'))); showEditor(tab); }); });
        document.querySelectorAll('[data-editor-group][data-editor-field]').forEach(function (input) { input.addEventListener('input', saveEditorField); input.addEventListener('change', saveEditorField); });
        document.querySelector('[data-editor-group="application"][data-editor-field="province"]').addEventListener('change', function () { var district = document.querySelector('[data-editor-group="application"][data-editor-field="district"]'); updateDistrictOptions(district, this.value, ''); saveEditorField({ currentTarget: this }); });
        document.getElementById('editorModalFields').addEventListener('change', function (event) {
            if (event.target.dataset.modalField === 'materialType') {
                var selectedMaterialType = event.target.value;
                renderMaterialEditor(selectedMaterialType);
                if (selectedMaterialType) {
                    configureMaterialEntryGuide(true);
                } else {
                    configureMaterialTypeGuide(false);
                }
                return;
            }
            if (event.target.dataset.modalField === 'classification') { updateProductDetailsSelect(event.target.value, ''); return; }
            if (event.target.dataset.modalField === 'detail') { var classification = document.querySelector('#editorModalFields [data-modal-field="classification"]'); updateProductTypeHint(classification.value, event.target.value); return; }
            if (event.target.dataset.modalField !== 'province') return;
            var district = document.querySelector('#editorModalFields [data-modal-field="district"]'); updateDistrictOptions(district, event.target.value, '');
        });
        document.getElementById('addEditorProcess').addEventListener('click', function () {
            var input = document.getElementById('editorProcessName');
            var name = input.value.trim();
            var error = document.getElementById('editorProcessError');
            if (!name) { error.hidden = false; input.focus(); return; }
            error.hidden = true;
            state.processes.push({ name: name, description: '' });
            var description = document.getElementById('editorProcessDescription');
            var lines = description.value.trim();
            description.value = (lines ? lines + '\n' : '') + state.processes.length + '. ' + name;
            state.data.processDescription = description.value;
            input.value = '';
            saveState();
            renderEditorTables();
            renderDetails();
        });
        document.getElementById('editorProcessName').addEventListener('input', function () { document.getElementById('editorProcessError').hidden = true; });
        document.getElementById('editorProcessDescription').addEventListener('input', function () {
            state.data.processDescription = this.value;
            saveState();
            updateEditorRequirements();
        });
        document.getElementById('agreeEditorDeclaration').addEventListener('click', function () {
            state.declaration = state.declaration || { agreed: false, pledgeDownloaded: false };
            state.declaration.agreed = true;
            saveState();
            renderEditorDeclaration();
            tampilkanToast('Pernyataan disetujui. Silakan unduh ikrar.');
            window.configureSihalalTour('self-declare-download-pledge', [
                { element: '#downloadEditorPledge', popover: { title: 'Unduh ikrar simulasi', description: 'Klik Download Ikrar untuk menyimpan dokumen latihan. Setelah itu, pastikan kelengkapan lain terpenuhi sebelum mengirim pengajuan.' } }
            ], true);
        });
        document.getElementById('downloadEditorPledge').addEventListener('click', function () {
            if (!state.declaration || !state.declaration.agreed) return;
            state.declaration.pledgeDownloaded = true;
            saveState();
            downloadText('ikrar-pelaku-usaha-simulasi.txt', 'Ikrar Pelaku Usaha', 'Nomor Pengajuan: ' + state.number + '\nNama Pelaku Usaha: ' + (document.getElementById('declarationOwner').textContent || '-') + '\nDokumen simulasi untuk kebutuhan pelatihan.');
            tampilkanToast('Ikrar simulasi berhasil diunduh.');
        });
        document.querySelectorAll('[data-save-editor]').forEach(function (button) { button.addEventListener('click', saveEditorSection); });
        document.querySelectorAll('[data-add-record]').forEach(function (button) {
            button.addEventListener('click', function () {
                var collection = button.dataset.addRecord;
                openEditorModal(collection);
                if (collection === 'materials') {
                    configureMaterialTypeGuide(true);
                }
            });
        });
        document.getElementById('editorProductTable').addEventListener('click', function (event) {
            var menuButton = event.target.closest('[data-product-menu]');
            if (!menuButton) return;
            var options = document.querySelector('.product-action-options[data-product-options="' + menuButton.dataset.productMenu + '"]');
            if (!options) return;
            var shouldOpen = options.hidden;
            closeProductActionMenus();
            if (shouldOpen) openProductActionMenu(menuButton, options);
        });
        document.addEventListener('click', function (event) {
            var mapButton = event.target.closest('[data-map-product]');
            if (mapButton) {
                var productIndex = Number(mapButton.dataset.mapProduct);
                closeProductActionMenus();
                openProductMaterialMapping(productIndex);
                return;
            }
            if (!event.target.closest('.product-action-menu') && !event.target.closest('.product-action-options')) closeProductActionMenus();
        });
        document.getElementById('closeEditorModal').addEventListener('click', closeEditorModal);
        document.getElementById('cancelEditorModal').addEventListener('click', closeEditorModal);
        document.getElementById('editorModalFields').addEventListener('click', function (event) {
            var searchButton = event.target.closest('[data-material-search-action="search"]');
            if (searchButton) {
                editorMaterialLookupType = document.querySelector('#editorModalFields [data-modal-field="materialType"]').value;
                document.getElementById('lookupName').value = document.querySelector('[data-material-search="catalog"]').value;
                document.getElementById('lookupProducer').value = '';
                document.getElementById('lookupCertificate').value = '';
                var isUncertified = editorMaterialLookupType === 'Bahan Tidak Bersertifikat';
                var isForeign = editorMaterialLookupType === 'Bahan Registrasi Sertifikat Halal Luar Negeri';
                var supplierInput = document.getElementById('lookupProducer');
                var certificateInput = document.getElementById('lookupCertificate');
                supplierInput.parentElement.hidden = isUncertified;
                certificateInput.parentElement.hidden = isUncertified;
                supplierInput.parentElement.firstChild.textContent = isForeign ? 'Nama Importir' : 'Nama Produsen';
                supplierInput.placeholder = isForeign ? 'Nama Importir' : 'Nama Produsen';
                certificateInput.parentElement.firstChild.textContent = 'Nomor Sertifikat';
                document.getElementById('materialLookupTitle').textContent = isUncertified ? 'Cari Bahan Tidak Bersertifikat' : (isForeign ? 'Cari Bahan Registrasi SH Luar Negeri' : 'Cari Bahan Bersertifikat');
                document.getElementById('certifiedMaterialResults').replaceChildren();
                document.getElementById('materialLookupModal').hidden = false;
                searchCertifiedMaterials();
            }
        });
        var lookupTableWrap = document.querySelector('.material-lookup-table-wrap');
        var lookupSummary = document.createElement('div'); lookupSummary.className = 'material-lookup-summary'; lookupSummary.id = 'materialLookupCount';
        lookupTableWrap.after(lookupSummary);
        var resetMaterialSearch = document.createElement('button'); resetMaterialSearch.type = 'button'; resetMaterialSearch.className = 'btn btn-garis btn-kecil'; resetMaterialSearch.textContent = 'Reset';
        document.getElementById('searchCertifiedMaterials').before(resetMaterialSearch);
        resetMaterialSearch.addEventListener('click', function () { document.getElementById('lookupName').value = ''; document.getElementById('lookupProducer').value = ''; document.getElementById('lookupCertificate').value = ''; searchCertifiedMaterials(); });
        document.getElementById('searchCertifiedMaterials').addEventListener('click', searchCertifiedMaterials);
        document.getElementById('closeMaterialLookup').addEventListener('click', function () { document.getElementById('materialLookupModal').hidden = true; configureMaterialEntryGuide(false); });
        document.getElementById('replayMaterialGuide').addEventListener('click', function () { window.startSihalalTour(); });
        document.getElementById('replayMaterialLookupGuide').addEventListener('click', function () { window.startSihalalTour(); });
        document.getElementById('certifiedMaterialResults').addEventListener('click', function (event) {
            var choose = event.target.closest('[data-choose-material]');
            if (!choose) return;
            var selectedCatalog = editorMaterialLookupType === 'Bahan Tidak Bersertifikat' ? uncertifiedMaterialCatalog : (editorMaterialLookupType === 'Bahan Registrasi Sertifikat Halal Luar Negeri' ? foreignMaterialCatalog : certifiedMaterialCatalog);
            var item = selectedCatalog.find(function (candidate) { return candidate.name === choose.dataset.chooseMaterial; });
            if (!item) return;
            var category = document.querySelector('#editorModalFields [data-modal-field="type"]');
             if (category) category.value = ['Bahan', 'Kemasan', 'Cleaning Agent'].indexOf(item.group) !== -1 ? item.group : 'Bahan';
            [['name', item.name], ['brand', item.brand], ['producer', item.producer], ['importer', item.importer], ['certificate', item.certificate], ['group', item.group]].forEach(function (entry) {
                var input = document.querySelector('#editorModalFields [data-modal-field="' + entry[0] + '"]');
                if (input) input.value = entry[1];
            });
            document.querySelector('#editorModalFields [data-material-search="catalog"]').value = item.name;
            document.getElementById('materialLookupModal').hidden = true;
            configureMaterialEntryGuide(false);
        });
        document.getElementById('downloadEditorTemplate').addEventListener('click', function () { downloadText('template-bahan.csv', 'Template Daftar Bahan', 'Jenis Bahan,Nama Bahan,Merek,Produsen,Status'); });
        document.getElementById('editorModalForm').addEventListener('submit', function (event) {
            event.preventDefault();
            if (editorModalCollection === 'productMapping') {
                var product = state.products[editorMappingProductIndex];
                if (!product) return;
                var selectedMaterials = Array.from(document.querySelectorAll('[data-product-material]:checked')).map(function (input) { return input.value; });
                if (!selectedMaterials.length) { tampilkanToast('Pilih setidaknya satu bahan yang digunakan produk ini.'); return; }
                product.materialIds = selectedMaterials;
                saveState();
                renderEditorTables();
                renderDetails();
                closeEditorModal();
                tampilkanToast('Mapping bahan produk berhasil disimpan.');
                return;
            }
            var record = {};
            document.querySelectorAll('[data-modal-field]').forEach(function (input) { record[input.dataset.modalField] = input.type === 'file' ? ((input.files[0] && input.files[0].name) || '') : input.value.trim(); });
            if (editorModalCollection === 'materials') { record.id = 'material-' + Date.now() + '-' + Math.random().toString(36).slice(2, 8); record.group = record.group || record.type; record.validity = '-'; record.verification = 'Belum'; }
            if (editorModalCollection === 'products') { record.variant = record.brand; record.materialIds = []; record.verification = 'Belum'; }
            state[editorModalCollection].push(record);
            saveState();
            renderEditorTables();
            renderDetails();
            closeEditorModal();
            tampilkanToast('Data berhasil ditambahkan.');
        });
        document.addEventListener('click', function (event) {
            var remove = event.target.closest('[data-record-collection]');
            if (!remove || !state) return;
            var collection = remove.dataset.recordCollection;
            var index = Number(remove.dataset.recordIndex);
            if (collection === 'materials') {
                var material = state.materials[index];
                if (material) state.products.forEach(function (product) { product.materialIds = (product.materialIds || []).filter(function (id) { return id !== material.id; }); });
            }
            state[collection].splice(index, 1);
            saveState();
            renderEditorTables();
            renderDetails();
        });
        document.getElementById('submitDraft').addEventListener('click', function () { if (!state) return; if (!window.confirm('Kirim pengajuan ini ke tahap pemeriksaan?')) return; state.status = 'submitted'; state.submittedAt = new Date().toISOString(); saveState(); document.getElementById('detailState').hidden = true; document.getElementById('submittedState').hidden = false; });

        document.getElementById('submissionRows').addEventListener('click', function (event) {
            var action = event.target.closest('[data-submission-action]');
            if (!action) return;
            var number = action.dataset.number;
            state = normalizeState(drafts.find(function (item) { return item.number === number; }) || readJson(storageKey));
            if (!state || state.number !== number) { tampilkanToast('Data draf tidak ditemukan di sesi browser ini.'); return; }
            sessionStorage.setItem(storageKey, JSON.stringify(state));
            currentStep = Math.max(1, Number(state.step || 1));
            restoreForm();
            renderAll();
            var selectedAction = action.dataset.submissionAction;
            if (selectedAction === 'delete') {
                if (!window.confirm('Hapus draf pengajuan ' + number + '?')) return;
                submissions = submissions.filter(function (item) { return item.number !== number; });
                drafts = drafts.filter(function (item) { return item.number !== number; });
                sessionStorage.setItem(submissionsKey, JSON.stringify(submissions));
                sessionStorage.setItem(draftsKey, JSON.stringify(drafts));
                if (readJson(storageKey) && readJson(storageKey).number === number) sessionStorage.removeItem(storageKey);
                state = readJson(storageKey);
                renderSubmissionRows();
                return;
            }
            if (selectedAction === 'edit') { showEditor(); return; }
            showDetails();
        });

        document.querySelectorAll('.wizard-step-button').forEach(function (button) {
            button.addEventListener('click', function () {
                var target = Number(button.dataset.step);
                captureStep(currentStep);
                if (document.getElementById('wizard').dataset.mode === 'edit') { showStep(target); return; }
                if (target <= currentStep) { showStep(target); return; }
                for (var step = currentStep; step < target; step += 1) {
                    if (!validateStep(step, true)) { showStep(step); setError(validationMessage(step)); return; }
                }
                showStep(target);
            });
        });

        document.getElementById('submitApplication').addEventListener('click', function () {
            captureStep(6);
            for (var step = 0; step < 6; step += 1) {
                var message = validationMessage(step);
                if (message) {
                    showStep(step);
                    setError(message);
                    return;
                }
            }
            state.status = 'submitted';
            state.submittedAt = new Date().toISOString();
            saveState();
            window.location.assign(statusUrl);
        });

        showInitialState();
    })();
</script>
@endpush
