<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SiHalal') - Simulasi LP3H</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('img/Logo-Halal.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --u900: #3d1651; --u800: #4b1d5e; --u700: #6b2a85; --u600: #7a2f94; --u500: #9b5fb0;
            --u200: #e6d6ee; --u100: #f1e8f6; --u50: #f7f3fa;
            --teks: #2d2438; --abu: #6b6575; --garis: #e7e3ec; --bg: #f6f5f9;
            --ok: #16a34a; --ok-bg: #e3f8e9;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; }
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; color: var(--teks); background: var(--bg); }
        a { color: inherit; }
        .ik { width: 1.15em; height: 1.15em; flex: none; }

        .sim-banner { position: sticky; top: 0; z-index: 100; min-height: 40px; background: #f59e0b; color: #fff; font-size: 12px; font-weight: 600;
            padding: 6px 20px; display: flex; gap: 12px; align-items: center; justify-content: space-between; flex-wrap: wrap; text-align: left; }
        .sim-banner-info, .sim-banner-actions { display: flex; align-items: center; gap: 9px; }
        .sim-banner-label { padding: 4px 10px; border-radius: 5px; background: #fff; color: #b45309; font-size: 11px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
        .sim-banner-actions a { color: #fff; text-decoration: underline; font-weight: 600; white-space: nowrap; }
        .sim-banner-button { display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; border: 0; border-radius: 6px; background: #d97706; color: #fff; font: inherit; font-size: 12px; font-weight: 700; cursor: pointer; white-space: nowrap; }
        .sim-banner-button:hover { background: #b45309; }
        @media (max-width: 760px) { .sim-banner { justify-content: center; text-align: center; }.sim-banner-info, .sim-banner-actions { justify-content: center; flex-wrap: wrap; } }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; border-radius: 10px; font: inherit; font-weight: 600;
            padding: 12px 20px; border: 1.5px solid var(--u700); cursor: pointer; text-decoration: none; transition: .15s; }
        .btn-primer { background: var(--u700); color: #fff; }
        .btn-primer:hover { background: var(--u800); }
        .btn-garis { background: #fff; color: var(--u700); }
        .btn-garis:hover { background: var(--u50); }
        .btn-kecil { padding: 6px 12px; font-size: 12px; border-radius: 8px; }
        .btn-blok { width: 100%; }
        .btn[disabled] { opacity: .55; cursor: not-allowed; }
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 13px; font-weight: 700; color: #3b3150; margin-bottom: 6px; }
        .input { width: 100%; padding: 12px 14px; border: 1.5px solid var(--garis); border-radius: 10px; font: inherit; font-size: 14px; background: #fff; color: var(--teks); }
        .input:focus { outline: none; border-color: var(--u600); box-shadow: 0 0 0 3px rgba(122,47,148,.15); }
        .input-ikon { position: relative; }
        .input-ikon .input { padding-right: 44px; }
        .input-ikon button { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: 0; color: var(--abu); cursor: pointer; padding: 6px; }

        #toast { position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%) translateY(20px); background: #2d2438; color: #fff; padding: 12px 18px;
            border-radius: 10px; font-size: 14px; opacity: 0; pointer-events: none; transition: .25s; z-index: 200; max-width: 90vw; }
        #toast.tampil { opacity: 1; transform: translateX(-50%) translateY(0); }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sim-banner">
        <div class="sim-banner-info">
            <span class="sim-banner-label">Mode Simulasi SiHalal</span>
            <span>Simulasi pelatihan. Gunakan data fiktif; isian hanya tersimpan di browser dan tidak dikirim ke BPJPH.</span>
        </div>
        <div class="sim-banner-actions">
            @if (request()->routeIs('simulasi.sihalal.login', 'simulasi.sihalal.daftar'))
                <button type="button" class="sim-banner-button" id="isiContohDataSihalal"><i class="fa-solid fa-wand-magic-sparkles mr-1" aria-hidden="true"></i> Isi Otomatis Contoh Data</button>
            @elseif (request()->routeIs('simulasi.sihalal.*'))
                <button type="button" class="sim-banner-button" id="panduanSihalal"><i class="fa-regular fa-circle-question" aria-hidden="true"></i> Panduan</button>
            @endif
            <a href="{{ route('pelatihan_sihalal') }}" id="keluarSimulasi">Keluar Simulasi</a>
        </div>
    </div>

    @yield('body')

    <div id="toast" role="status" aria-live="polite"></div>
    <script>
        function tampilkanToast(pesan) {
            var t = document.getElementById('toast');
            t.textContent = pesan;
            t.classList.add('tampil');
            clearTimeout(window.__toast);
            window.__toast = setTimeout(function () { t.classList.remove('tampil'); }, 2600);
        }
        document.addEventListener('click', function (e) {
            var el = e.target.closest('[data-segera]');
            if (!el) return;
            e.preventDefault();
            tampilkanToast('Fitur ini belum tersedia di simulasi.');
        });
        document.addEventListener('click', function (e) {
            var tb = e.target.closest('[data-toggle-sandi]');
            if (!tb) return;
            var inp = document.getElementById(tb.getAttribute('data-toggle-sandi'));
            inp.type = inp.type === 'password' ? 'text' : 'password';
        });
    </script>
    <script>
        (function () {
            function bersihkan() {
                try {
                    ['sim_sihalal', 'sim_sihalal_nama', 'sim_sihalal_nib', 'sim_sihalal_profil', 'sim_sihalal_self_declare'].forEach(function (k) { sessionStorage.removeItem(k); });
                } catch (e) {}
            }
            document.getElementById('keluarSimulasi').addEventListener('click', bersihkan);
        })();
    (function () {
        var button = document.getElementById('isiContohDataSihalal');
        if (!button) return;

        button.addEventListener('click', function () {
            var username = document.querySelector('input[aria-label="Username"]');
            var password = document.getElementById('sandi');
            var captcha = document.getElementById('captcha');

            if (username && password && captcha) {
                username.value = 'budi.santoso@example.test';
                password.value = 'Simulasi123!';
                captcha.checked = true;
                captcha.dispatchEvent(new Event('change', { bubbles: true }));
                tampilkanToast('Contoh login fiktif sudah diisi. Klik Masuk untuk melanjutkan.');
                return;
            }

            var contoh = {
                tipe: 'Pelaku Usaha',
                nama: 'Budi Santoso (Contoh)',
                email: 'budi.santoso@example.test',
                hp: '81234567890',
                sandi: 'Simulasi123!'
            };
            var tipe = document.getElementById('tipe');
            var opsiPelakuUsaha = Array.from(tipe.options).find(function (option) {
                return option.value === contoh.tipe;
            });

            if (!opsiPelakuUsaha) {
                tampilkanToast('Pilihan Pelaku Usaha tidak tersedia pada form ini.');
                return;
            }

            tipe.value = contoh.tipe;
            document.getElementById('nama').value = contoh.nama;
            document.getElementById('email').value = contoh.email;
            document.getElementById('hp').value = contoh.hp;
            document.getElementById('sandi1').value = contoh.sandi;
            document.getElementById('sandi2').value = contoh.sandi;

            tampilkanToast('Contoh data fiktif sudah diisi. Periksa lalu klik Buat Akun untuk melanjutkan.');
        });
    })();
    </script>
    @if (request()->routeIs('simulasi.sihalal.*'))
        @include('simulasi.partials.sihalal-tour')
    @endif
    @stack('scripts')
</body>
</html>
