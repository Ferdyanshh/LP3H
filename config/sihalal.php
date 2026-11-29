<?php

return [
    'pengguna' => [
        'tipe' => 'Pelaku Usaha',
        'status' => 'Akun Aktif',
    ],

    'tipe_pengguna' => ['Pelaku Usaha', 'Fasilitator'],

    'menu' => [
        [
            'judul' => 'Menu Utama',
            'item' => [
                ['label' => 'Pelaku Usaha', 'ikon' => 'user', 'route' => 'simulasi.sihalal.pelaku-usaha'],
                ['label' => 'Dashboard', 'ikon' => 'home', 'route' => 'simulasi.sihalal.dashboard'],
            ],
        ],
        [
            'judul' => 'Sertifikasi Halal',
            'item' => [
                ['label' => 'Pengajuan Self Declare', 'ikon' => 'id', 'route' => 'simulasi.sihalal.self-declare'],
                ['label' => 'Status Permohonan', 'ikon' => 'list', 'route' => 'simulasi.sihalal.status'],
            ],
        ],
    ],

    'langkah_cepat' => [
        ['judul' => 'Lengkapi Profil Usaha', 'isi' => 'Pastikan data legalitas dan kontak selalu terbaru.'],
        ['judul' => 'Siapkan Dokumen', 'isi' => 'Cek daftar dokumen wajib sebelum mengajukan.'],
        ['judul' => 'Pantau Status', 'isi' => 'Respon cepat jika ada catatan perbaikan.'],
    ],

    'dokumen_publik' => [
        ['judul' => 'Survei Kepuasan Masyarakat (SKM)', 'isi' => 'Lihat atau unduh dokumen contoh Survei Kepuasan Masyarakat.'],
        ['judul' => 'Standar Pelayanan', 'isi' => 'Lihat atau unduh dokumen contoh Standar Pelayanan.'],
    ],

    'keamanan' => [
        ['judul' => 'Perbarui kata sandi', 'isi' => 'Disarankan memperbarui kata sandi secara berkala.', 'badge' => 'OK', 'ikon' => 'lock', 'aksi' => 'Perbarui'],
        ['judul' => 'Verifikasi 2 Langkah', 'isi' => 'Akun terlindungi verifikasi dua langkah.', 'badge' => 'Aktif', 'ikon' => 'shield', 'aksi' => 'Kelola 2FA'],
    ],

    'survei' => [
        'judul' => 'Survei Kepuasan Masyarakat per Layanan',
        'daftar' => [
            'Penerbitan Kode Fasilitasi Sertifikasi Halal Pernyataan Pelaku Usaha Mikro dan Kecil',
            'Penerbitan Kode Fasilitasi Sertifikasi Halal Reguler',
            'Penerbitan Sertifikat Halal Pernyataan Pelaku Usaha Mikro dan Kecil',
            'Penerbitan Sertifikat Halal Reguler',
        ],
        'kartu' => [
            ['judul' => 'Sensus Ekonomi', 'isi' => 'Contoh kartu informasi. Pada simulasi ini tidak ada tautan ke situs luar.', 'tombol' => 'Kunjungi Sensus'],
            ['judul' => 'Survei Kepuasan Masyarakat', 'isi' => 'Contoh kartu survei. Pada simulasi ini tidak ada tautan ke situs luar.', 'tombol' => 'Isi Survei'],
        ],
    ],

    'kbli_makanan' => [
        [
            'kode' => '56101',
            'nama' => 'Restoran dan Rumah Makan',
            'uraian' => 'Penyediaan jasa makanan dan minuman untuk dikonsumsi di tempat usaha.',
            'jenis_produk' => ['Makanan siap saji', 'Makanan ringan siap santap'],
        ],
        [
            'kode' => '10794',
            'nama' => 'Industri Kerupuk, Keripik, Peyek dan Sejenisnya',
            'uraian' => 'Contoh klasifikasi dan rincian produk makanan ringan untuk simulasi pelatihan.',
            'jenis_produk' => [
                'Makanan olahan berbahan dasar kentang, umbi, serealia, tepung atau pati',
                'Olahan kacang, termasuk kacang terlapisi dan campuran kacang',
                'Makanan ringan berbasis ikan',
            ],
        ],
        [
            'kode' => '10710',
            'nama' => 'Industri Produk Roti dan Kue',
            'uraian' => 'Pembuatan roti, kue, biskuit, produk bakeri, dan makanan ringan.',
            'jenis_produk' => ['Roti dan kue'],
        ],
        [
            'kode' => '10799',
            'nama' => 'Industri Produk Makanan Lainnya YTDL',
            'uraian' => 'Pembuatan produk makanan lain yang tidak diklasifikasikan di tempat lain. Cakupannya antara lain produk telur seperti telur asin dan albumin telur.',
            'jenis_produk' => ['Telur olahan dan produk-produk telur hasil olahan'],
        ],
    ],

    'rincian_produk_makanan' => [
        '10794' => [
            'Makanan olahan berbahan dasar kentang, umbi, serealia, tepung atau pati' => ['Keripik kentang', 'Keripik gadung', 'Krekers beras (senbei)', 'Krekers sandwich', 'Krekers rasa', 'Keripik singkong', 'Dakak-dakak', 'Lanting/karak kaliang', 'Keripik talas', 'Keripik ubi'],
            'Olahan kacang, termasuk kacang terlapisi dan campuran kacang' => ['Kacang salut', 'Kacang bawang', 'Kacang telur', 'Kacang atom', 'Kacang panggang', 'Campuran kacang dan buah kering'],
            'Makanan ringan berbasis ikan' => ['Kerupuk ikan', 'Keripik kulit ikan', 'Kemplang ikan', 'Amplang ikan', 'Stik ikan'],
        ],
        '10710' => [
            'Roti dan kue' => ['Roti tawar', 'Roti manis', 'Roti isi', 'Donat', 'Bolu', 'Brownies', 'Biskuit', 'Kue kering'],
        ],
        '10799' => [
            'Telur olahan dan produk-produk telur hasil olahan' => ['Telur asin', 'Telur pindang', 'Telur asap', 'Mayones', 'Pasta telur'],
            'Produk makanan lainnya' => ['Bumbu racik', 'Sambal siap saji', 'Makanan ringan lainnya'],
        ],
        '56101' => [
            'Makanan siap saji' => ['Nasi ayam', 'Nasi goreng', 'Mie goreng', 'Soto ayam', 'Bakso', 'Ayam goreng'],
            'Makanan ringan siap santap' => ['Keripik talas rasa keju', 'Keripik talas BBQ', 'Keripik tempe BBQ'],
        ],
    ],

    'katalog_bahan' => [
        'bersertifikat' => [
            ['name' => 'Tepung Terigu Serbaguna', 'brand' => 'Cakra Contoh', 'producer' => 'PT Pangan Latihan', 'certificate' => 'ID00410000010000123', 'group' => 'Bahan'],
            ['name' => 'Tepung Beras', 'brand' => 'Sawah Contoh', 'producer' => 'CV Beras Sejahtera', 'certificate' => 'ID00410000010000124', 'group' => 'Bahan'],
            ['name' => 'Gula Pasir', 'brand' => 'Manis Contoh', 'producer' => 'PT Gula Nusantara', 'certificate' => 'ID00410000010000125', 'group' => 'Bahan'],
            ['name' => 'Minyak Goreng Sawit', 'brand' => 'Minyak Kita', 'producer' => 'PT Permata Hijau Sawit', 'certificate' => 'ID00410000058491219', 'group' => 'Bahan'],
            ['name' => 'Margarin', 'brand' => 'Dapur Lestari', 'producer' => 'PT Lemak Pangan Indonesia', 'certificate' => 'ID00410000010000126', 'group' => 'Bahan'],
            ['name' => 'Mentega', 'brand' => 'Susu Lembah', 'producer' => 'PT Dairy Contoh', 'certificate' => 'ID00410000010000127', 'group' => 'Bahan'],
            ['name' => 'Susu Bubuk Full Cream', 'brand' => 'Susu Lembah', 'producer' => 'PT Dairy Contoh', 'certificate' => 'ID00410000010000128', 'group' => 'Bahan'],
            ['name' => 'Keju Cheddar', 'brand' => 'Keju Kita', 'producer' => 'PT Dairy Contoh', 'certificate' => 'ID00410000010000129', 'group' => 'Bahan'],
            ['name' => 'Bubuk Kakao', 'brand' => 'Kakao Pilihan', 'producer' => 'CV Cokelat Makmur', 'certificate' => 'ID00410000010000130', 'group' => 'Bahan'],
            ['name' => 'Cokelat Compound', 'brand' => 'Choco Dapur', 'producer' => 'PT Cokelat Nusantara', 'certificate' => 'ID00410000010000131', 'group' => 'Bahan'],
            ['name' => 'Ragi Roti Instan', 'brand' => 'Ragi Aktif', 'producer' => 'PT Fermentasi Pangan', 'certificate' => 'ID00410000010000132', 'group' => 'Bahan'],
            ['name' => 'Baking Powder', 'brand' => 'Baking Ceria', 'producer' => 'PT Bahan Kue Mandiri', 'certificate' => 'ID00410000010000133', 'group' => 'Bahan'],
            ['name' => 'Vanili Bubuk', 'brand' => 'Aroma Dapur', 'producer' => 'CV Rempah Harum', 'certificate' => 'ID00410000010000134', 'group' => 'Bahan'],
            ['name' => 'Saus Kedelai Manis', 'brand' => 'Kecap Nusantara', 'producer' => 'PT Bumbu Rasa', 'certificate' => 'ID00410000010000135', 'group' => 'Bahan'],
            ['name' => 'Saus Tiram', 'brand' => 'Saus Bahari', 'producer' => 'PT Bumbu Rasa', 'certificate' => 'ID00410000010000136', 'group' => 'Bahan'],
            ['name' => 'Santan Kelapa', 'brand' => 'Kelapa Segar', 'producer' => 'PT Pangan Tropis', 'certificate' => 'ID00410000010000137', 'group' => 'Bahan'],
            ['name' => 'Sosis Ayam', 'brand' => 'Ayam Lezat', 'producer' => 'PT Olahan Unggas', 'certificate' => 'ID00410000010000138', 'group' => 'Bahan'],
            ['name' => 'Daging Ayam Beku', 'brand' => 'Unggas Sehat', 'producer' => 'PT Protein Pangan', 'certificate' => 'ID00410000010000139', 'group' => 'Bahan'],
            ['name' => 'Kaldu Ayam Bubuk', 'brand' => 'Rasa Gurih', 'producer' => 'PT Bumbu Rasa', 'certificate' => 'ID00410000010000140', 'group' => 'Bahan'],
            ['name' => 'Tepung Maizena', 'brand' => 'Jagung Emas', 'producer' => 'PT Pati Indonesia', 'certificate' => 'ID00410000010000141', 'group' => 'Bahan'],
            ['name' => 'Plastik Kemasan Food Grade', 'brand' => 'Food Grade', 'producer' => 'PT Kemasan Nusantara', 'certificate' => 'ID00410000012345678', 'group' => 'Kemasan'],
            ['name' => 'Pembersih Peralatan Dapur', 'brand' => 'WIPOL', 'producer' => 'PT Lotus Mas', 'certificate' => 'ID00410000017268012', 'group' => 'Cleaning Agent'],
        ],
        'tidak_bersertifikat' => [
            ['name' => 'Air Sumur', 'group' => 'Air Murni'],
            ['name' => 'Air Mineral Murni', 'group' => 'Air Murni'],
            ['name' => 'Air Murni / Air Masak', 'group' => 'Air Murni'],
            ['name' => 'Air Kelapa Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Kelapa Parut Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Pisang Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Mangga Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Jeruk Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Wortel Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Bayam Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Bawang Merah Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Bawang Putih Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Cabai Merah Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Jahe Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Kunyit Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Daun Pandan Segar', 'group' => 'Bahan Nabati'],
            ['name' => 'Daun Pisang', 'group' => 'Bahan Nabati'],
            ['name' => 'Telur Ayam Segar', 'group' => 'Bahan Hewani'],
            ['name' => 'Ikan Segar', 'group' => 'Bahan Hewani'],
            ['name' => 'Garam Dapur', 'group' => 'Bahan Mineral'],
            ['name' => 'Gula Aren', 'group' => 'Bahan Nabati'],
            ['name' => 'Beras Putih', 'group' => 'Bahan Nabati'],
        ],
        'luar_negeri' => [
            ['name' => 'Susu Bubuk Full Cream Import', 'brand' => 'NZMP', 'importer' => 'PT Pangan Impor Contoh', 'certificate' => 'REG RI HL NZ000000030924', 'group' => 'Bahan'],
            ['name' => 'Bubuk Whey', 'brand' => 'Fonterra', 'importer' => 'PT Dairy Import Contoh', 'certificate' => 'REG RI HL NZ000000030925', 'group' => 'Bahan'],
            ['name' => 'Keju Mozzarella', 'brand' => 'Dairy Valley', 'importer' => 'PT Dairy Import Contoh', 'certificate' => 'REG RI HL AU000000030926', 'group' => 'Bahan'],
            ['name' => 'Mentega Unsalted', 'brand' => 'Golden Farm', 'importer' => 'PT Dairy Import Contoh', 'certificate' => 'REG RI HL AU000000030927', 'group' => 'Bahan'],
            ['name' => 'Cokelat Bubuk', 'brand' => 'Cacao Select', 'importer' => 'PT Cokelat Impor Contoh', 'certificate' => 'REG RI HL MY000000020128', 'group' => 'Bahan'],
            ['name' => 'Cokelat Compound', 'brand' => 'Choco World', 'importer' => 'PT Cokelat Impor Contoh', 'certificate' => 'REG RI HL MY000000020129', 'group' => 'Bahan'],
            ['name' => 'Kopi Instan 3 in 1', 'brand' => 'Gate of Famosa', 'importer' => 'PT Manshuri Contoh', 'certificate' => 'REG RI HL MY000000020124', 'group' => 'Bahan'],
            ['name' => 'Kopi Instan 2 in 1', 'brand' => 'Gate of Famosa', 'importer' => 'PT Manshuri Contoh', 'certificate' => 'REG RI HL MY000000020124', 'group' => 'Bahan'],
            ['name' => 'Teh Tarik Instan', 'brand' => 'Gate of Famosa', 'importer' => 'PT Manshuri Contoh', 'certificate' => 'REG RI HL MY000000020124', 'group' => 'Bahan'],
            ['name' => 'Krimer Nabati', 'brand' => 'Creamy Import', 'importer' => 'PT Pangan Impor Contoh', 'certificate' => 'REG RI HL MY000000020130', 'group' => 'Bahan'],
            ['name' => 'Pasta Tomat Kalengan', 'brand' => 'Roma Foods', 'importer' => 'PT Pangan Impor Contoh', 'certificate' => 'REG RI HL IT000000020131', 'group' => 'Bahan'],
            ['name' => 'Jamur Kancing Kalengan', 'brand' => 'AYAM BRAND', 'importer' => 'PT Faretina Contoh', 'certificate' => 'REG RI HL MY000000020132', 'group' => 'Bahan'],
            ['name' => 'Saus Pasta', 'brand' => 'Casa Mia', 'importer' => 'PT Pangan Impor Contoh', 'certificate' => 'REG RI HL IT000000020133', 'group' => 'Bahan'],
            ['name' => 'Makaroni Kering', 'brand' => 'Pasta Prima', 'importer' => 'PT Pangan Impor Contoh', 'certificate' => 'REG RI HL IT000000020134', 'group' => 'Bahan'],
            ['name' => 'Mi Instan', 'brand' => 'Noodle House', 'importer' => 'PT Pangan Impor Contoh', 'certificate' => 'REG RI HL KR000000020135', 'group' => 'Bahan'],
            ['name' => 'Tepung Roti Panko', 'brand' => 'Crunchy Crumb', 'importer' => 'PT Bahan Kue Impor Contoh', 'certificate' => 'REG RI HL JP000000020136', 'group' => 'Bahan'],
            ['name' => 'Vanili Ekstrak', 'brand' => 'Baker Choice', 'importer' => 'PT Bahan Kue Impor Contoh', 'certificate' => 'REG RI HL US000000020137', 'group' => 'Bahan'],
            ['name' => 'Kacang Almond', 'brand' => 'Nut Valley', 'importer' => 'PT Pangan Impor Contoh', 'certificate' => 'REG RI HL AU000000020138', 'group' => 'Bahan'],
            ['name' => 'Kismis', 'brand' => 'Fruit Select', 'importer' => 'PT Pangan Impor Contoh', 'certificate' => 'REG RI HL TR000000020139', 'group' => 'Bahan'],
            ['name' => 'Sosis Ayam Beku', 'brand' => 'Farm Choice', 'importer' => 'PT Protein Impor Contoh', 'certificate' => 'REG RI HL MY000000020140', 'group' => 'Bahan'],
            ['name' => 'Saus Tiram', 'brand' => 'Ocean Taste', 'importer' => 'PT Bumbu Impor Contoh', 'certificate' => 'REG RI HL CN000000020141', 'group' => 'Bahan'],
            ['name' => 'Kecap Asin', 'brand' => 'Soy House', 'importer' => 'PT Bumbu Impor Contoh', 'certificate' => 'REG RI HL JP000000020142', 'group' => 'Bahan'],
        ],
    ],

    'nib_contoh' => [
        [
            'nib' => '1001000000001',
            'nama_perusahaan' => 'WARUNG MAKAN BU SARI (CONTOH)',
            'alamat' => 'Jl. Contoh Raya No. 1, Kota Bandung, Jawa Barat',
            'npwp' => '00.000.001.0-000.000',
            'kategori' => 'UMK',
            'skala' => 'Usaha Mikro',
            'modal_dasar' => 25000000,
            'status' => 'tersedia',
            'didaftarkan_oleh' => null,
            'skenario' => 'UMK (mikro): lanjut normal, cocok untuk Self Declare',
            'kegiatan' => [
                ['kbli' => '56101', 'nama' => 'Restoran dan Rumah Makan', 'alamat' => 'Jl. Contoh Raya No. 1, Bandung', 'modal' => 25000000],
                ['kbli' => '10794', 'nama' => 'Industri Kerupuk, Keripik, Peyek dan Sejenisnya', 'alamat' => 'Jl. Contoh Raya No. 1, Bandung', 'modal' => 25000000],
            ],
        ],
        [
            'nib' => '1001000000002',
            'nama_perusahaan' => 'DAPUR KUE NUSANTARA (CONTOH)',
            'alamat' => 'Jl. Latihan Indah No. 22, Kota Bandung, Jawa Barat',
            'npwp' => '00.000.002.0-000.000',
            'kategori' => 'UMK',
            'skala' => 'Usaha Kecil',
            'modal_dasar' => 450000000,
            'status' => 'tersedia',
            'didaftarkan_oleh' => null,
            'skenario' => 'UMK (kecil): lanjut normal, cocok untuk Self Declare',
            'kegiatan' => [
                ['kbli' => '10710', 'nama' => 'Industri Roti dan Kue', 'alamat' => 'Jl. Latihan Indah No. 22, Bandung', 'modal' => 450000000],
            ],
        ],
        [
            'nib' => '1001000000003',
            'nama_perusahaan' => 'PT PANGAN SEJAHTERA CONTOH',
            'alamat' => 'Kawasan Industri Contoh Blok C-3, Kab. Bekasi, Jawa Barat',
            'npwp' => '00.000.003.0-000.000',
            'kategori' => 'Non UMK',
            'skala' => 'Usaha Besar',
            'modal_dasar' => 55000000000,
            'status' => 'tersedia',
            'didaftarkan_oleh' => null,
            'skenario' => 'Non UMK: tidak bisa Self Declare, harus jalur Reguler',
            'kegiatan' => [
                ['kbli' => '10710', 'nama' => 'Industri Roti dan Kue', 'alamat' => 'Kawasan Industri Contoh Blok C-3, Bekasi', 'modal' => 55000000000],
            ],
        ],
        [
            'nib' => '1001000000004',
            'nama_perusahaan' => 'RUMAH MAKAN PADANG CONTOH',
            'alamat' => 'Jl. Simulasi No. 8, Kota Padang, Sumatera Barat',
            'npwp' => '00.000.004.0-000.000',
            'kategori' => 'UMK',
            'skala' => 'Usaha Mikro',
            'modal_dasar' => 60000000,
            'status' => 'terdaftar',
            'didaftarkan_oleh' => 'pengguna.lain@contoh.test',
            'skenario' => 'Sudah didaftarkan pengguna lain: tidak bisa dilanjutkan',
            'kegiatan' => [
                ['kbli' => '56101', 'nama' => 'Restoran dan Rumah Makan', 'alamat' => 'Jl. Simulasi No. 8, Padang', 'modal' => 60000000],
            ],
        ],
    ],
];
