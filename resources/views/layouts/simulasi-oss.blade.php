<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'OSS - Perizinan Berusaha Berbasis Risiko') - Simulasi LP3H</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cinzel:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --oss-navy: #002B49;
            --oss-blue: #005691;
            --oss-light-blue: #0088CC;
            --oss-amber: #F59E0B;
            --oss-slate: #0F172A;
            --oss-gray-bg: #F8FAFC;
            --oss-border: #E2E8F0;
            --oss-text: #1E293B;
            --oss-muted: #64748B;
            --oss-green: #10B981;
            --oss-green-bg: #ECFDF5;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--oss-text);
            background: var(--oss-gray-bg);
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }

        .sim-banner-oss {
            position: sticky;
            top: 0;
            z-index: 200;
            background: #FEE2E2;
            color: #991B1B;
            border-bottom: 2px solid #FCA5A5;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            text-align: center;
        }
        .sim-banner-oss a {
            color: #7F1D1D;
            text-decoration: underline;
            font-weight: 700;
            margin-left: 6px;
        }
        .sim-banner-oss a:hover {
            color: #000;
        }

        .oss-topbar {
            background: #FFFFFF;
            border-bottom: 1px solid var(--oss-border);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 37px;
            z-index: 150;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .oss-logo-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .oss-logo-img {
            height: 40px;
            display: flex;
            align-items: center;
        }
        .oss-brand-text {
            border-left: 2px solid var(--oss-border);
            padding-left: 12px;
        }
        .oss-brand-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--oss-navy);
            letter-spacing: -0.3px;
            line-height: 1.2;
        }
        .oss-brand-sub {
            font-size: 11px;
            color: var(--oss-muted);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .oss-nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            font-size: 13px;
            font-weight: 600;
            color: var(--oss-text);
        }
        .oss-nav-links a:hover {
            color: var(--oss-blue);
        }
        .oss-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 8px;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }
        .oss-btn-primary {
            background: var(--oss-blue);
            color: #FFFFFF;
        }
        .oss-btn-primary:hover {
            background: var(--oss-navy);
        }
        .oss-btn-secondary {
            background: #E2E8F0;
            color: var(--oss-text);
        }
        .oss-btn-secondary:hover {
            background: #CBD5E1;
        }
        .oss-btn-outline {
            background: transparent;
            border: 1.5px solid var(--oss-blue);
            color: var(--oss-blue);
        }
        .oss-btn-outline:hover {
            background: #F0F9FF;
        }
        .oss-btn-success {
            background: #10B981;
            color: #FFFFFF;
        }
        .oss-btn-success:hover {
            background: #059669;
        }
        .oss-btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        .oss-btn-block {
            width: 100%;
        }

        .oss-card {
            background: #FFFFFF;
            border: 1px solid var(--oss-border);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 24px;
        }

        .form-group {
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--oss-slate);
            margin-bottom: 6px;
        }
        .form-label span.req {
            color: #EF4444;
            margin-left: 2px;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--oss-border);
            border-radius: 8px;
            font: inherit;
            font-size: 14px;
            color: var(--oss-text);
            background: #FFFFFF;
            transition: border-color 0.15s;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--oss-blue);
            box-shadow: 0 0 0 3px rgba(0, 86, 145, 0.12);
        }
        .form-hint {
            font-size: 11px;
            color: var(--oss-muted);
            margin-top: 4px;
        }

        /* Toast Alert */
        #ossToast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(30px);
            background: var(--oss-slate);
            color: #FFFFFF;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            opacity: 0;
            pointer-events: none;
            transition: all 0.25s ease-out;
            z-index: 999;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            max-width: 90vw;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        #ossToast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        @media (max-width: 768px) {
            .oss-nav-links { display: none; }
            .oss-topbar { padding: 10px 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sim-banner-oss">
        <span>⚠️ <strong>SIMULASI LP3H</strong> &ndash; Simulasi Sistem OSS (Kementerian Investasi/BKPM). Bukan sistem resmi pemerintah. Semua data di sini fiktif.</span>
        <div>
            <a href="#" onclick="event.preventDefault(); if (window.startOssTour) window.startOssTour();" id="btnPanduanOSS">Panduan</a>
            <a href="{{ route('simulasi.nib.daftar') }}" id="btnUlangiNIB">Ulangi Simulasi NIB</a>
            <a href="{{ route('pelatihan_nib') }}">Keluar dari Simulasi</a>
        </div>
    </div>

    @yield('content')

    <div id="ossToast">
        <svg style="width:18px;height:18px;fill:none;stroke:#10B981;stroke-width:2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
        <span id="ossToastText">Pesan pemberitahuan</span>
    </div>

    <script>
        function tampilkanToast(pesan) {
            const t = document.getElementById('ossToast');
            const txt = document.getElementById('ossToastText');
            if (!t || !txt) return;
            txt.textContent = pesan;
            t.classList.add('show');
            clearTimeout(window.__ossToastTimer);
            window.__ossToastTimer = setTimeout(() => {
                t.classList.remove('show');
            }, 3000);
        }

        document.addEventListener('click', (e) => {
            const el = e.target.closest('[data-segera]');
            if (!el) return;
            e.preventDefault();
            tampilkanToast('Fitur ini hanya untuk keperluan navigasi simulasi.');
        });

        // Helper storage data NIB simulasi
        function getSimNIB() {
            try {
                return JSON.parse(sessionStorage.getItem('sim_nib_data') || '{}');
            } catch (e) {
                return {};
            }
        }
        function saveSimNIB(data) {
            try {
                const cur = getSimNIB();
                const merged = Object.assign({}, cur, data);
                sessionStorage.setItem('sim_nib_data', JSON.stringify(merged));
            } catch (e) {}
        }
        document.getElementById('btnUlangiNIB')?.addEventListener('click', () => {
            sessionStorage.removeItem('sim_nib_data');
            if (window.resetOssTours) window.resetOssTours();
        });
    </script>
    @include('simulasi.partials.oss-tour')
    @stack('scripts')
</body>
</html>
