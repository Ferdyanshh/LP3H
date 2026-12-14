<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun OSS - Sistem Perizinan Berusaha Terintegrasi Secara Elektronik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .oss-navy { background-color: #00478F; }
        .oss-navy-hover:hover { background-color: #00366D; }
        .oss-maroon { background-color: #7B1B17; }
        .oss-border-active { border-color: #00478F; }
    </style>
</head>
<body class="bg-[#F8F9FA] text-gray-800 min-h-screen flex flex-col font-sans">

    {{-- Banner Mode Simulasi LP3H --}}
    <div class="bg-amber-500 text-white text-xs py-1.5 px-4 flex items-center justify-between shadow-sm sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <span class="bg-white text-amber-700 font-bold px-2 py-0.5 rounded text-[11px] uppercase tracking-wider">Mode Simulasi NIB</span>
            <span>Tampilan dibuat persis sesuai portal resmi OSS RBA (Kementerian Investasi dan Hilirisasi/BKPM).</span>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" id="btnPanduanDaftar" onclick="if (window.startOssTour) window.startOssTour();" class="bg-amber-700/60 hover:bg-amber-700 text-white px-2.5 py-0.5 rounded text-xs font-medium transition">
                <i class="fa-solid fa-circle-question mr-1"></i> Panduan
            </button>
            <button type="button" id="btnIsiOtomatisDaftar" onclick="isiOtomatis()" class="bg-amber-600 hover:bg-amber-700 text-white px-2.5 py-0.5 rounded text-xs font-medium transition">
                <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Isi Otomatis Contoh Data
            </button>
            <a href="{{ route('pelatihan_nib') }}" class="text-amber-100 hover:text-white underline text-xs">Keluar Simulasi</a>
        </div>
    </div>

    {{-- Header Bar --}}
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('pelatihan_nib') }}" class="text-[#00478F] hover:text-[#00366D] text-sm font-semibold flex items-center gap-2">
                <i class="fa-solid fa-chevron-left text-xs"></i> Kembali ke Beranda
            </a>
            <div class="flex items-center">
                <img src="{{ asset('img/oss-logo-header.png') }}" alt="Logo OSS Kementerian Investasi dan Hilirisasi / BKPM" class="h-10 md:h-12 w-auto object-contain">
            </div>
            <div class="w-24 text-right">
                <span class="text-xs text-gray-500 hidden sm:inline">Pendaftaran Akun OSS</span>
            </div>
        </div>
    </div>

    {{-- Main Container --}}
    <main class="flex-grow max-w-2xl w-full mx-auto px-4 py-8">
        {{-- Card Utama --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">

            {{-- Stepper 3 Tahap --}}
            <div class="mb-8">
                <div class="flex items-center justify-between relative">
                    {{-- Garis Penghubung --}}
                    <div class="absolute top-4 left-8 right-8 h-0.5 bg-gray-200 -z-0">
                        <div id="stepProgress" class="h-full bg-[#00478F] transition-all duration-300" style="width: 0%;"></div>
                    </div>

                    {{-- Step 1 --}}
                    <div class="flex flex-col items-center relative z-10 cursor-pointer" onclick="goToStep(1)">
                        <div id="circleStep1" class="w-8 h-8 rounded-full bg-[#00478F] text-white flex items-center justify-center font-bold text-sm shadow-sm ring-4 ring-blue-50 transition">
                            1
                        </div>
                        <span id="labelStep1" class="text-xs font-semibold text-[#00478F] mt-2 text-center">Verifikasi Data</span>
                    </div>

                    {{-- Step 2 --}}
                    <div class="flex flex-col items-center relative z-10">
                        <div id="circleStep2" class="w-8 h-8 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center font-bold text-sm transition">
                            2
                        </div>
                        <span id="labelStep2" class="text-xs font-medium text-gray-500 mt-2 text-center">Kata Sandi</span>
                    </div>

                    {{-- Step 3 --}}
                    <div class="flex flex-col items-center relative z-10">
                        <div id="circleStep3" class="w-8 h-8 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center font-bold text-sm transition">
                            3
                        </div>
                        <span id="labelStep3" class="text-xs font-medium text-gray-500 mt-2 text-center">Profil Pelaku Usaha</span>
                    </div>
                </div>
            </div>

            {{-- Step 1A: Verifikasi Data (NIK & Email) --}}
            <div id="panelStep1A" class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Jenis Pelaku Usaha <span class="text-red-500">*</span>
                    </label>
                    <select id="jenisPelakuUsaha" class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none">
                        <option value="Orang Perseorangan" selected>Orang Perseorangan - Usaha Mikro dan Kecil (UMK)</option>
                        <option value="PT Perorangan">PT Perorangan</option>
                        <option value="Badan Usaha">Badan Usaha (PT / CV / Yayasan / Koperasi)</option>
                    </select>
                    <p class="text-[11px] text-gray-500 mt-1">Pilih Orang Perseorangan untuk pemilik usaha perorangan, warung, atau UMK skala mikro/kecil.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Nomor Induk Kependudukan (NIK) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nik" maxlength="16" placeholder="Masukkan 16 digit NIK pemilik usaha"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none tracking-wider"
                           oninput="checkStep1Valid()">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" placeholder="contoh: budi.santoso@gmail.com"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none"
                           oninput="checkStep1Valid()">
                    <p class="text-[11px] text-gray-500 mt-1">Pastikan email aktif untuk menerima kode verifikasi OTP dan notifikasi hak akses.</p>
                </div>

                <div class="pt-3">
                    <button type="button" id="btnVerifikasi" onclick="lanjutKeOtp()"
                            class="w-full py-3 rounded-lg font-semibold text-sm transition shadow-sm bg-gray-300 text-gray-500 cursor-not-allowed"
                            disabled>
                        Verifikasi
                    </button>
                </div>
            </div>

            {{-- Step 1B: Verifikasi OTP Email --}}
            <div id="panelStep1B" class="hidden space-y-6 text-center">
                <div class="w-14 h-14 bg-blue-50 text-[#00478F] rounded-full flex items-center justify-center mx-auto text-2xl">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-800">Verifikasi Email Anda</h3>
                    <p class="text-xs text-gray-600 mt-1">
                        Masukkan 6 digit kode OTP yang telah dikirimkan ke email:<br>
                        <span id="otpTargetEmail" class="font-bold text-[#00478F]">budi.santoso@gmail.com</span>
                    </p>
                </div>

                <div class="flex justify-center gap-2 sm:gap-3 my-4">
                    <input type="text" maxlength="1" class="otp-box w-10 h-12 text-center text-xl font-bold border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none" oninput="moveOtp(this, 1)">
                    <input type="text" maxlength="1" class="otp-box w-10 h-12 text-center text-xl font-bold border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none" oninput="moveOtp(this, 2)">
                    <input type="text" maxlength="1" class="otp-box w-10 h-12 text-center text-xl font-bold border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none" oninput="moveOtp(this, 3)">
                    <input type="text" maxlength="1" class="otp-box w-10 h-12 text-center text-xl font-bold border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none" oninput="moveOtp(this, 4)">
                    <input type="text" maxlength="1" class="otp-box w-10 h-12 text-center text-xl font-bold border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none" oninput="moveOtp(this, 5)">
                    <input type="text" maxlength="1" class="otp-box w-10 h-12 text-center text-xl font-bold border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none" oninput="moveOtp(this, 6)">
                </div>

                <div class="flex items-center justify-between text-xs px-2">
                    <button type="button" onclick="kembaliKeInputEmail()" class="text-[#00478F] font-semibold hover:underline">
                        <i class="fa-solid fa-pen-to-square mr-1"></i> Ubah Email
                    </button>
                    <span id="otpCountdown" class="text-gray-500">Kirim ulang (01:45)</span>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-left flex items-start gap-3">
                    <i class="fa-solid fa-circle-info text-[#00478F] mt-0.5 text-sm"></i>
                    <div class="text-xs text-blue-900">
                        <span class="font-semibold">Petunjuk Simulasi:</span> Anda dapat mengetik kode <code class="bg-white px-1.5 py-0.5 rounded border border-blue-200 font-mono font-bold text-[#00478F]">123456</code> atau klik tombol di bawah untuk mengisi otomatis.
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="autoFillOtp()" class="w-1/2 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-semibold text-xs hover:bg-gray-50">
                        Gunakan Kode: 123456
                    </button>
                    <button type="button" id="btnVerifikasiOtp" onclick="verifikasiOtp()" class="w-1/2 py-2.5 bg-[#00478F] hover:bg-[#00366D] text-white rounded-lg font-semibold text-xs transition shadow-sm">
                        Lanjut
                    </button>
                </div>
            </div>

            {{-- Step 2: Kata Sandi --}}
            <div id="panelStep2" class="hidden space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Kata Sandi <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password" placeholder="Masukkan kata sandi baru"
                               class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none pr-10"
                               oninput="checkPasswordValid()">
                        <button type="button" onclick="togglePassword('password', 'eye1')" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                            <i id="eye1" class="fa-regular fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Konfirmasi Kata Sandi <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="passwordConfirm" placeholder="Masukkan ulang kata sandi baru"
                               class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none pr-10"
                               oninput="checkPasswordValid()">
                        <button type="button" onclick="togglePassword('passwordConfirm', 'eye2')" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                            <i id="eye2" class="fa-regular fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                </div>

                {{-- Indikator Aturan Sandi (Live Realtime Check) --}}
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-2 text-xs">
                    <p class="font-semibold text-gray-700 mb-2">Kata sandi harus memenuhi kriteria berikut:</p>
                    <div id="ruleLength" class="flex items-center gap-2 text-gray-500">
                        <i class="fa-regular fa-circle-check text-gray-400"></i>
                        <span>Minimal 8 karakter</span>
                    </div>
                    <div id="ruleLetter" class="flex items-center gap-2 text-gray-500">
                        <i class="fa-regular fa-circle-check text-gray-400"></i>
                        <span>Menggunakan huruf (besar / kecil)</span>
                    </div>
                    <div id="ruleNumber" class="flex items-center gap-2 text-gray-500">
                        <i class="fa-regular fa-circle-check text-gray-400"></i>
                        <span>Menggunakan angka (0-9)</span>
                    </div>
                    <div id="ruleSpecial" class="flex items-center gap-2 text-gray-500">
                        <i class="fa-regular fa-circle-check text-gray-400"></i>
                        <span>Menggunakan karakter spesial (!@#$%^&*_-)</span>
                    </div>
                    <div id="ruleMatch" class="flex items-center gap-2 text-gray-500 pt-1 border-t border-gray-200">
                        <i class="fa-regular fa-circle-check text-gray-400"></i>
                        <span>Konfirmasi kata sandi cocok</span>
                    </div>
                </div>

                <div class="pt-3 flex gap-3">
                    <button type="button" onclick="goToStep(1)" class="w-1/3 py-3 rounded-lg font-semibold text-sm border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                        Kembali
                    </button>
                    <button type="button" id="btnLanjutStep2" onclick="goToStep(3)"
                            class="w-2/3 py-3 rounded-lg font-semibold text-sm transition shadow-sm bg-gray-300 text-gray-500 cursor-not-allowed"
                            disabled>
                        Lanjut
                    </button>
                </div>
            </div>

            {{-- Step 3: Profil Pelaku Usaha --}}
            <div id="panelStep3" class="hidden space-y-5">
                <div class="border-b border-gray-200 pb-2">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider text-[#00478F]">Data Usaha</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            Nama Usaha / Merek Dagang <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="namaUsaha" placeholder="contoh: Dapur Barokah Ibu"
                               class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            NPWP Pemilik/Badan (16 digit)
                        </label>
                        <input type="text" id="npwp" maxlength="16" placeholder="Opsional untuk mikro"
                               class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">
                        Nomor Ponsel (WhatsApp) <span class="text-red-500">*</span>
                    </label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 text-xs text-gray-500 bg-gray-100 border border-r-0 border-gray-300 rounded-l-lg font-semibold">
                            +62
                        </span>
                        <input type="text" id="noHp" placeholder="81234567890"
                               class="w-full px-3 py-2 rounded-r-lg border border-gray-300 text-xs focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none">
                    </div>
                </div>

                <div class="border-b border-gray-200 pb-2 pt-2">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider text-[#00478F]">Data Pengurus / Penanggung Jawab</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            Nama Lengkap (Sesuai KTP) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="namaPengurus" placeholder="Budi Santoso"
                               class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            Jabatan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="jabatan" value="Pemilik Usaha"
                               class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center gap-4 pt-1.5">
                            <label class="inline-flex items-center text-xs">
                                <input type="radio" name="gender" value="L" checked class="text-[#00478F] focus:ring-[#00478F]">
                                <span class="ml-1.5">Laki-laki</span>
                            </label>
                            <label class="inline-flex items-center text-xs">
                                <input type="radio" name="gender" value="P" class="text-[#00478F] focus:ring-[#00478F]">
                                <span class="ml-1.5">Perempuan</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            Tanggal Lahir <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="tglLahir" value="1990-05-15"
                               class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">
                        Alamat Domisili Sesuai KTP <span class="text-red-500">*</span>
                    </label>
                    <textarea id="alamat" rows="2" placeholder="Jl. Merdeka No. 123, RT 01 / RW 02"
                              class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Provinsi <span class="text-red-500">*</span></label>
                        <select id="provinsi" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none">
                            <option>JAWA BARAT</option>
                            <option>DKI JAKARTA</option>
                            <option>JAWA TENGAH</option>
                            <option>JAWA TIMUR</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Kabupaten / Kota <span class="text-red-500">*</span></label>
                        <select id="kabupaten" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-[#00478F] focus:border-[#00478F] outline-none">
                            <option>KOTA BANDUNG</option>
                            <option>KABUPATEN BANDUNG</option>
                            <option>KOTA BOGOR</option>
                        </select>
                    </div>
                </div>

                <div class="pt-2">
                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" id="persetujuan" class="mt-1 w-4 h-4 text-[#00478F] border-gray-300 rounded focus:ring-[#00478F]">
                        <span class="text-xs text-gray-600 leading-relaxed">
                            Dengan ini saya menyatakan bahwa data yang saya masukkan adalah benar dan dapat dipertanggungjawabkan serta menyetujui <a href="#" class="text-[#00478F] underline">Syarat & Ketentuan</a> dan <a href="#" class="text-[#00478F] underline">Kebijakan Privasi</a> OSS.
                        </span>
                    </label>
                </div>

                <div class="pt-3 flex gap-3">
                    <button type="button" onclick="goToStep(2)" class="w-1/3 py-3 rounded-lg font-semibold text-sm border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                        Kembali
                    </button>
                    <button type="button" onclick="kirimPendaftaran()" class="w-2/3 py-3 bg-[#00478F] hover:bg-[#00366D] text-white rounded-lg font-semibold text-sm transition shadow-sm">
                        Daftar
                    </button>
                </div>
            </div>

            {{-- Link Masuk Akun --}}
            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <p class="text-xs text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('simulasi.nib.login') }}" class="font-bold text-[#00478F] hover:underline ml-1">Masuk</a>
                </p>
            </div>

        </div>
    </main>

    {{-- Modal Pop-up Berhasil Daftar --}}
    <div id="modalSuccess" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 text-center shadow-xl space-y-4">
            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto text-3xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Pendaftaran Akun Berhasil!</h3>
            <p class="text-xs text-gray-600 leading-relaxed">
                Akun Hak Akses OSS Anda telah dibuat. Link aktivasi akun telah dikirimkan ke email Anda:
                <br><span id="modalEmail" class="font-bold text-[#00478F]">budi.santoso@gmail.com</span>
            </p>
            <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg text-left text-xs text-blue-900">
                <i class="fa-solid fa-info-circle mr-1 text-[#00478F]"></i>
                <strong>Langkah Selanjutnya:</strong> Pada alur pelatihan ini, silakan klik tombol di bawah untuk membuka simulasi email aktivasi.
            </div>
            <div class="pt-2">
                <a href="{{ route('simulasi.nib.aktivasi') }}" class="block w-full py-3 bg-[#00478F] hover:bg-[#00366D] text-white rounded-lg font-semibold text-sm shadow-md transition">
                    Buka Email Aktivasi Akun OSS <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Footer Resmi Kementerian Investasi dan Hilirisasi / BKPM --}}
    <footer class="bg-[#7B1B17] text-white pt-10 pb-6 text-xs mt-12 border-t-4 border-amber-500">
        <div class="max-w-5xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 mb-8">
                {{-- Kolom 1: Logo & Alamat --}}
                <div class="md:col-span-7 space-y-4">
                    <img src="{{ asset('img/bkpm-logo-footer.png') }}" alt="Kementerian Investasi dan Hilirisasi / BKPM" class="h-10 w-auto brightness-0 invert">
                    <div class="space-y-1 text-red-100 text-[11px] leading-relaxed">
                        <p class="font-bold text-white text-xs">Kementerian Investasi dan Hilirisasi / BKPM</p>
                        <p>Jl. Jend. Gatot Subroto No.44, Jakarta 12190, Indonesia</p>
                    </div>
                </div>

                {{-- Kolom 2: Kontak & Media Sosial --}}
                <div class="md:col-span-5 space-y-3">
                    <p class="font-bold text-white uppercase tracking-wider text-xs border-b border-red-800 pb-1">Kontak Kami</p>
                    <div class="space-y-2 text-red-100 text-[11px]">
                        <div class="flex items-center gap-2">
                            <i class="fa-brands fa-whatsapp text-green-400 text-sm w-4"></i>
                            <span>+62 815 1182 8000 (Chatbot OSS)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-regular fa-envelope text-yellow-300 text-sm w-4"></i>
                            <span>kontak@oss.go.id</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-phone text-blue-300 text-sm w-4"></i>
                            <span>Call Center 169</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <p class="font-bold text-white text-[11px] mb-2">Ikuti Kami</p>
                        <div class="flex gap-3 text-base">
                            <a href="#" class="w-8 h-8 rounded-full bg-red-900/60 hover:bg-red-800 flex items-center justify-center transition"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#" class="w-8 h-8 rounded-full bg-red-900/60 hover:bg-red-800 flex items-center justify-center transition"><i class="fa-brands fa-youtube"></i></a>
                            <a href="#" class="w-8 h-8 rounded-full bg-red-900/60 hover:bg-red-800 flex items-center justify-center transition"><i class="fa-brands fa-facebook"></i></a>
                            <a href="#" class="w-8 h-8 rounded-full bg-red-900/60 hover:bg-red-800 flex items-center justify-center transition"><i class="fa-brands fa-x-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-red-900/80 text-center text-red-200 text-[11px]">
                <p>&copy; 2024 Kementerian Investasi dan Hilirisasi / BKPM. Hak cipta dilindungi undang-undang.</p>
                <p class="text-[10px] text-red-300/80 mt-1">Simulasi Pembelajaran Pembuatan NIB - Lembaga Pendamping Proses Produk Halal (LP3H)</p>
            </div>
        </div>
    </footer>

    {{-- Interactive Logic Script --}}
    <script>
        let currentStep = 1;

        function goToStep(step) {
            currentStep = step;
            // Update Stepper Visual
            const circle1 = document.getElementById('circleStep1');
            const circle2 = document.getElementById('circleStep2');
            const circle3 = document.getElementById('circleStep3');
            const label1 = document.getElementById('labelStep1');
            const label2 = document.getElementById('labelStep2');
            const label3 = document.getElementById('labelStep3');
            const progress = document.getElementById('stepProgress');

            const panel1A = document.getElementById('panelStep1A');
            const panel1B = document.getElementById('panelStep1B');
            const panel2 = document.getElementById('panelStep2');
            const panel3 = document.getElementById('panelStep3');

            // Reset panels
            panel1A.classList.add('hidden');
            panel1B.classList.add('hidden');
            panel2.classList.add('hidden');
            panel3.classList.add('hidden');

            if (step === 1) {
                panel1A.classList.remove('hidden');
                progress.style.width = '0%';
                setStepCircle(circle1, label1, true);
                setStepCircle(circle2, label2, false);
                setStepCircle(circle3, label3, false);
            } else if (step === 2) {
                panel2.classList.remove('hidden');
                progress.style.width = '50%';
                setStepCircle(circle1, label1, true);
                setStepCircle(circle2, label2, true);
                setStepCircle(circle3, label3, false);
            } else if (step === 3) {
                panel3.classList.remove('hidden');
                progress.style.width = '100%';
                setStepCircle(circle1, label1, true);
                setStepCircle(circle2, label2, true);
                setStepCircle(circle3, label3, true);
            }
        }

        function setStepCircle(circle, label, isActive) {
            if (isActive) {
                circle.className = "w-8 h-8 rounded-full bg-[#00478F] text-white flex items-center justify-center font-bold text-sm shadow-sm ring-4 ring-blue-50 transition";
                label.className = "text-xs font-semibold text-[#00478F] mt-2 text-center";
            } else {
                circle.className = "w-8 h-8 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center font-bold text-sm transition";
                label.className = "text-xs font-medium text-gray-500 mt-2 text-center";
            }
        }

        function checkStep1Valid() {
            const nik = document.getElementById('nik').value.trim();
            const email = document.getElementById('email').value.trim();
            const btn = document.getElementById('btnVerifikasi');

            if (nik.length >= 16 && email.includes('@') && email.includes('.')) {
                btn.disabled = false;
                btn.className = "w-full py-3 rounded-lg font-semibold text-sm transition shadow-sm bg-[#00478F] hover:bg-[#00366D] text-white cursor-pointer";
            } else {
                btn.disabled = true;
                btn.className = "w-full py-3 rounded-lg font-semibold text-sm transition shadow-sm bg-gray-300 text-gray-500 cursor-not-allowed";
            }
        }

        function lanjutKeOtp() {
            const email = document.getElementById('email').value.trim();
            document.getElementById('otpTargetEmail').innerText = email;
            document.getElementById('panelStep1A').classList.add('hidden');
            document.getElementById('panelStep1B').classList.remove('hidden');

            // Countdown timer simulation
            startOtpTimer(105);
        }

        function kembaliKeInputEmail() {
            document.getElementById('panelStep1B').classList.add('hidden');
            document.getElementById('panelStep1A').classList.remove('hidden');
        }

        let timerInterval;
        function startOtpTimer(duration) {
            clearInterval(timerInterval);
            let timer = duration, minutes, seconds;
            const display = document.getElementById('otpCountdown');
            timerInterval = setInterval(function () {
                minutes = parseInt(timer / 60, 10);
                seconds = parseInt(timer % 60, 10);

                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                display.textContent = "Kirim ulang (" + minutes + ":" + seconds + ")";

                if (--timer < 0) {
                    clearInterval(timerInterval);
                    display.innerHTML = '<button onclick="startOtpTimer(105)" class="text-[#00478F] font-bold hover:underline">Kirim Ulang OTP</button>';
                }
            }, 1000);
        }

        function moveOtp(current, index) {
            if (current.value.length >= 1) {
                const boxes = document.querySelectorAll('.otp-box');
                if (index < boxes.length) {
                    boxes[index].focus();
                }
            }
        }

        function autoFillOtp() {
            const boxes = document.querySelectorAll('.otp-box');
            const code = '123456';
            boxes.forEach((box, i) => {
                box.value = code[i];
            });
            document.getElementById('btnVerifikasiOtp').focus();
        }

        function verifikasiOtp() {
            goToStep(2);
        }

        function togglePassword(inputId, eyeId) {
            const input = document.getElementById(inputId);
            const eye = document.getElementById(eyeId);
            if (input.type === 'password') {
                input.type = 'text';
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
            } else {
                input.type = 'password';
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
            }
        }

        function checkPasswordValid() {
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('passwordConfirm').value;
            const btn = document.getElementById('btnLanjutStep2');

            const hasMin8 = pass.length >= 8;
            const hasLetter = /[a-zA-Z]/.test(pass);
            const hasNumber = /[0-9]/.test(pass);
            const hasSpecial = /[!@#$%^&*_\-]/.test(pass);
            const isMatch = pass === confirm && pass.length > 0;

            updateRuleDisplay('ruleLength', hasMin8);
            updateRuleDisplay('ruleLetter', hasLetter);
            updateRuleDisplay('ruleNumber', hasNumber);
            updateRuleDisplay('ruleSpecial', hasSpecial);
            updateRuleDisplay('ruleMatch', isMatch);

            if (hasMin8 && hasLetter && hasNumber && hasSpecial && isMatch) {
                btn.disabled = false;
                btn.className = "w-2/3 py-3 rounded-lg font-semibold text-sm transition shadow-sm bg-[#00478F] hover:bg-[#00366D] text-white cursor-pointer";
            } else {
                btn.disabled = true;
                btn.className = "w-2/3 py-3 rounded-lg font-semibold text-sm transition shadow-sm bg-gray-300 text-gray-500 cursor-not-allowed";
            }
        }

        function updateRuleDisplay(elementId, isValid) {
            const el = document.getElementById(elementId);
            const icon = el.querySelector('i');
            if (isValid) {
                el.className = "flex items-center gap-2 text-green-600 font-medium";
                icon.className = "fa-solid fa-circle-check text-green-600";
            } else {
                el.className = "flex items-center gap-2 text-gray-500";
                icon.className = "fa-regular fa-circle-check text-gray-400";
            }
        }

        function isiOtomatis() {
            document.getElementById('nik').value = '3201234567890001';
            document.getElementById('email').value = 'budi.santoso@gmail.com';
            checkStep1Valid();

            document.getElementById('password').value = 'P@ssword123';
            document.getElementById('passwordConfirm').value = 'P@ssword123';
            checkPasswordValid();

            document.getElementById('namaUsaha').value = 'Dapur Berkah Bunda';
            document.getElementById('npwp').value = '3201234567890000';
            document.getElementById('noHp').value = '81234567890';
            document.getElementById('namaPengurus').value = 'Budi Santoso';
            document.getElementById('alamat').value = 'Jl. Sukajadi No. 45 RT 02 RW 05, Sukasari';
            document.getElementById('persetujuan').checked = true;

            autoFillOtp();
        }

        function kirimPendaftaran() {
            const email = document.getElementById('email').value.trim() || 'budi.santoso@gmail.com';
            const agree = document.getElementById('persetujuan').checked;

            if (!agree) {
                alert('Silakan centang persetujuan Syarat & Ketentuan serta Kebijakan Privasi terlebih dahulu.');
                return;
            }

            document.getElementById('modalEmail').innerText = email;
            document.getElementById('modalSuccess').classList.remove('hidden');
        }
    </script>
    @include('simulasi.partials.oss-tour')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.initOssTour) {
                window.initOssTour('nib_daftar', [
                    {
                        popover: {
                            title: 'Selamat Datang di Simulasi NIB OSS',
                            description: 'Ini adalah simulasi langkah demi langkah pendaftaran akun OSS. Anda bisa mengikuti panduan ini atau klik tombol <b>Panduan</b> di atas kapan saja.'
                        }
                    },
                    {
                        element: '#jenisPelakuUsaha',
                        popover: {
                            title: '1. Pilih Jenis Pelaku Usaha',
                            description: 'Untuk pelaku UMKM perorangan, pilih <b>Orang Perseorangan - Usaha Mikro dan Kecil (UMK)</b>.',
                            side: 'bottom'
                        }
                    },
                    {
                        element: '#nik',
                        popover: {
                            title: '2. Masukkan NIK & Email Aktif',
                            description: 'Isi 16 digit NIK pemilik usaha dan email aktif, lalu lanjutkan verifikasi OTP & buat kata sandi.',
                            side: 'bottom'
                        }
                    },
                    {
                        element: '#btnIsiOtomatisDaftar',
                        popover: {
                            title: 'Tips Cepat Simulasi',
                            description: 'Ingin mencoba alur lebih cepat? Klik tombol ini untuk mengisi contoh data secara otomatis.',
                            side: 'bottom'
                        }
                    }
                ]);
            }
        });
    </script>
</body>
</html>
