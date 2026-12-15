<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.3.1/dist/driver.css">
<style>
    .driver-popover.sihalal-tour-popover { max-width: 360px; border: 1px solid #e6d6ee; border-radius: 12px; box-shadow: 0 18px 40px rgba(61, 22, 81, .22); font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    .driver-popover.sihalal-tour-popover .driver-popover-title { color: #3d1651; font-size: 15px; font-weight: 800; }
    .driver-popover.sihalal-tour-popover .driver-popover-description { color: #51465c; font-size: 13px; line-height: 1.55; }
    .driver-popover.sihalal-tour-popover .driver-popover-next-btn { border: 0; border-radius: 7px; background: #6b2a85; color: #fff; font-size: 12px; font-weight: 700; text-shadow: none; }
    .driver-popover.sihalal-tour-popover .driver-popover-next-btn:hover { background: #4b1d5e; }
    .driver-popover.sihalal-tour-popover .driver-popover-prev-btn { border: 1px solid #e6d6ee; border-radius: 7px; background: #f7f3fa; color: #4b1d5e; font-size: 12px; text-shadow: none; }
    .driver-popover.sihalal-tour-popover .driver-popover-close-btn { color: #6b2a85; }
</style>
<script src="https://cdn.jsdelivr.net/npm/driver.js@1.3.1/dist/driver.js.iife.js"></script>
<script>
    (function () {
        var activeConfig = null;
        var autoStartTimer = null;

        function visibleSteps(steps) {
            return (steps || []).filter(function (step) {
                if (!step.element) return true;
                var element = document.querySelector(step.element);
                return element && element.getClientRects().length > 0;
            });
        }

        window.configureSihalalTour = function (pageKey, steps, autoStart) {
            activeConfig = { pageKey: pageKey, steps: steps };
            window.clearTimeout(autoStartTimer);
            if (autoStart) {
                var isDone = false;
                try { isDone = localStorage.getItem('sihalal_guide_done_' + pageKey) === '1'; } catch (e) {}
                if (!isDone) autoStartTimer = window.setTimeout(window.startSihalalTour, 500);
            }
        };

        window.startSihalalTour = function () {
            if (!activeConfig || !window.driver || !window.driver.js) return;
            var steps = visibleSteps(activeConfig.steps);
            if (!steps.length) return;
            var pageKey = activeConfig.pageKey;
            try { localStorage.setItem('sihalal_guide_done_' + pageKey, '1'); } catch (e) {}
            window.driver.js.driver({
                showProgress: true,
                animate: true,
                allowClose: true,
                overlayOpacity: 0.55,
                popoverClass: 'sihalal-tour-popover',
                nextBtnText: 'Lanjut &rarr;',
                prevBtnText: '&larr; Kembali',
                doneBtnText: 'Selesai',
                progressText: 'Langkah @{{current}} dari @{{total}}',
                steps: steps,
                onDestroyed: function () {
                    try { localStorage.setItem('sihalal_guide_done_' + pageKey, '1'); } catch (e) {}
                }
            }).drive();
        };

        var guideButton = document.getElementById('panduanSihalal');
        if (guideButton) guideButton.addEventListener('click', function () { window.startSihalalTour(); });

        @if (request()->routeIs('simulasi.sihalal.login'))
            window.configureSihalalTour('sihalal-login', [
                { popover: { title: 'Panduan masuk SiHalal', description: 'Halaman ini bagian dari simulasi pelatihan. Gunakan isian fiktif; tidak perlu memasukkan akun atau data pribadi yang sebenarnya.' } },
                { element: '.auth-kartu input[aria-label="Username"]', popover: { title: 'Isi username contoh', description: 'Masukkan username latihan. Data login pada simulasi ini tidak diverifikasi seperti akun resmi.' } },
                { element: '#sandi', popover: { title: 'Isi kata sandi contoh', description: 'Gunakan kata sandi fiktif. Tombol mata dapat dipakai untuk melihat atau menyembunyikan isian.' } },
                { element: '#captcha', popover: { title: 'Tandai captcha simulasi', description: 'Centang captcha latihan agar tombol Masuk aktif.' } },
                { element: '#btnMasuk', popover: { title: 'Lanjut ke simulasi', description: 'Setelah captcha dicentang, klik Masuk untuk memilih asal pelaku usaha.' } }
            ], true);
        @endif

        @if (request()->routeIs('simulasi.sihalal.daftar'))
            window.configureSihalalTour('sihalal-register', [
                { popover: { title: 'Panduan pendaftaran akun', description: 'Isi data contoh untuk memahami alur. Pendaftaran ini tidak membuat akun sungguhan; isian hanya dipakai sementara di browser untuk melanjutkan simulasi.' } },
                { element: '#tipe', popover: { title: 'Pilih tipe pengguna', description: 'Pilih peran yang akan digunakan dalam latihan.' } },
                { element: '#nama', popover: { title: 'Isi nama contoh', description: 'Gunakan nama fiktif, bukan data pribadi asli.' } },
                { element: '#email', popover: { title: 'Isi email latihan', description: 'Email ini dipakai untuk meneruskan simulasi verifikasi.' } },
                { element: '#hp', popover: { title: 'Isi nomor latihan', description: 'Masukkan nomor contoh untuk melihat alur verifikasi. Tidak ada SMS sungguhan yang dikirim.' } },
                { element: '#sandi1', popover: { title: 'Buat kata sandi contoh', description: 'Masukkan kata sandi latihan, lalu ulangi pada kolom konfirmasi.' } },
                { element: '#sandi2', popover: { title: 'Konfirmasi kata sandi', description: 'Pastikan isinya sama dengan kata sandi sebelumnya.' } },
                { element: '#formDaftar button[type="submit"]', popover: { title: 'Lanjut ke verifikasi', description: 'Klik Buat Akun untuk membuka simulasi verifikasi email atau nomor handphone.' } }
            ], true);
        @endif

        @if (request()->routeIs('simulasi.sihalal.onboarding.asal'))
            window.configureSihalalTour('sihalal-onboarding-origin', [
                { popover: { title: 'Pilih asal pelaku usaha', description: 'Untuk latihan ini, alur yang tersedia adalah pelaku usaha dalam negeri.' } },
                { element: 'input[name="asal"][value="dalam"]', popover: { title: 'Pilih Dalam Negeri', description: 'Pilih opsi ini untuk melanjutkan simulasi menggunakan NIB Indonesia.' } },
                { element: '#btnLanjut', popover: { title: 'Lanjutkan', description: 'Setelah memilih Dalam Negeri, klik Selanjutnya untuk memasukkan NIB contoh.' } }
            ], true);
        @endif

        @if (request()->routeIs('simulasi.sihalal.onboarding.nib'))
            window.configureSihalalTour('sihalal-onboarding-nib', [
                { element: '#nib', popover: { title: 'Masukkan NIB', description: 'Gunakan NIB contoh yang disediakan pada panel latihan. Jangan masukkan NIB usaha yang sebenarnya.' } },
                { element: '#pilihSkenario', popover: { title: 'Pilih skenario usaha', description: 'Ganti skenario untuk melihat contoh NIB dan data kegiatan usaha yang berbeda.' } },
                { element: '#btnIsi', popover: { title: 'Isi NIB contoh otomatis', description: 'Klik tombol ini untuk menyalin NIB skenario ke kolom isian.' } },
                { element: '#btnKirim', popover: { title: 'Periksa NIB', description: 'Kirim NIB contoh untuk menampilkan data usaha dan kegiatan pada langkah berikutnya.' } }
            ], true);
        @endif

        @if (request()->routeIs('simulasi.sihalal.onboarding.data'))
            window.configureSihalalTour('sihalal-onboarding-data', [
                { element: '.data-grid', popover: { title: 'Periksa ringkasan usaha', description: 'Tinjau NIB, nama usaha, alamat, kategori, dan modal dari skenario yang dipilih.' } },
                { element: '#tbKegiatan', popover: { title: 'Tinjau kegiatan dan KBLI', description: 'Pastikan kegiatan usaha dan KBLI pada NIB contoh sesuai skenario latihan.' } },
                { element: '#btnKirim', popover: { title: 'Simpan profil simulasi', description: 'Jika NIB contoh belum terdaftar, klik Kirim untuk membuka dashboard. Jika NIB sudah digunakan pada skenario, kembali dan pilih contoh NIB lain.' } }
            ], true);
        @endif

        @if (request()->routeIs('simulasi.sihalal.verifikasi'))
            window.configureSihalalTour('sihalal-verification', [
                { popover: { title: 'Panduan verifikasi simulasi', description: 'Pilih kanal verifikasi dan ikuti langkahnya. Kode hanya ditampilkan di halaman latihan; SMS atau email tidak benar-benar dikirim.' } },
                { element: '#tabHp', popover: { title: 'Verifikasi lewat handphone', description: 'Gunakan kanal ini untuk melihat simulasi kode verifikasi melalui nomor handphone.' } },
                { element: '#tabEmail', popover: { title: 'Atau pilih email', description: 'Kamu dapat mengganti kanal ke email sebelum meminta kode.' } },
                { element: '#btnKirim', popover: { title: 'Minta kode latihan', description: 'Klik tombol ini untuk menampilkan kode simulasi, lalu masukkan kode pada kolom yang muncul.' } }
            ], true);
        @endif

        @if (request()->routeIs('simulasi.sihalal.dashboard'))
            window.configureSihalalTour('sihalal-dashboard', [
                { popover: { title: 'Mulai latihan SiHalal', description: 'Lengkapi profil usaha dan data OSS terlebih dahulu. KBLI kegiatan usaha akan dipakai untuk menyesuaikan pilihan jenis produk di pengajuan.' } },
                { element: 'a[href="{{ route('simulasi.sihalal.pelaku-usaha') }}"]', popover: { title: 'Lengkapi profil usaha', description: 'Buka profil usaha, periksa data, tambahkan KBLI kegiatan makanan yang sesuai bila perlu, lalu lakukan Update Data OSS.' } },
                { element: 'a[href="{{ route('simulasi.sihalal.self-declare') }}"]', popover: { title: 'Buat pengajuan', description: 'Setelah profil dan data OSS siap, lanjut ke pengajuan Self Declare. Ikuti panduan pada kuesioner dan setiap bagian formulir.' } }
            ], true);
        @endif

        @if (request()->routeIs('simulasi.sihalal.status'))
            window.configureSihalalTour('sihalal-status', [
                { popover: { title: 'Panduan Status Permohonan', description: 'Halaman ini menampilkan perkembangan pengajuan Self Declare yang tersimpan pada browser simulasi.' } },
                { element: '.workspace-heading', popover: { title: 'Kembali ke pengajuan', description: 'Gunakan tombol Pengajuan Self Declare untuk membuat atau melanjutkan draf.' } },
                { element: '.workspace-alert', popover: { title: 'Status simulasi', description: 'Informasi status dan tahapan di halaman ini hanya untuk latihan, tidak dikirim ke sistem resmi BPJPH.' } },
                { element: '#noApplication', popover: { title: 'Belum ada pengajuan', description: 'Buat pengajuan terlebih dahulu. Setelah tersimpan atau dikirim, status dan riwayatnya akan ditampilkan di sini.' } },
                { element: '#applicationStatus', popover: { title: 'Pantau progres', description: 'Jika sudah ada pengajuan, bagian ini menunjukkan status, kelengkapan, dan riwayat pemeriksaannya.' } }
            ], true);
        @endif
    })();
</script>
