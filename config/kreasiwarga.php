<?php

return [
    /*
     | Folder berkas unggahan (di luar direktori publik). Nilai bawaan dan nama
     | env lama (KEMENHAM_UPLOAD_PATH) sengaja dipertahankan agar berkas yang
     | sudah diunggah sebelumnya tetap ditemukan.
     */
    'upload_path' => env('KREASIWARGA_UPLOAD_PATH', env('KEMENHAM_UPLOAD_PATH', dirname(base_path(), 2).DIRECTORY_SEPARATOR.'kemenham-uploads')),

    'status' => ['Terdaftar', 'Karya terkirim', 'Diverifikasi', 'Perlu revisi', 'Ditolak'],

    'ai_policies' => [
        'strict' => 'Karya buatan AI tidak diizinkan',
        'assist' => 'AI boleh sebagai alat bantu, wajib diungkapkan',
    ],

    'poster_formats' => ['jpg', 'jpeg', 'png', 'pdf'],
    'poster_max_kb' => 10240,

    /*
     | Katalog kompetisi. Kuncinya harus sama dengan kolom `lomba.kode`.
     | Tanggal tutup pendaftaran dibaca dari `lomba.batas_daftar`.
     | Isi di bawah adalah contoh dari desain; ubah sesuai lomba sebenarnya.
     */
    'competitions' => [
        'lingkunganku-bersih' => [
            'name' => 'Lingkunganku Bersih, Wargaku Sehat',
            'short_name' => 'Lingkunganku Bersih',
            'category' => 'Poster Digital',
            'scope' => 'Semua RT/RW',
            'cover' => 'images/kreasiwarga/poster-1.jpg',
            'tagline' => 'Ajak tetangga peduli kebersihan lewat poster yang mudah diingat.',
            'description' => 'Rancang poster yang mengajak warga menjaga kebersihan lingkungan: buang sampah pada tempatnya, kerja bakti rutin, dan merawat selokan. Poster terbaik dipajang di papan informasi RT/RW.',
            'ai_policy' => 'strict',
            'rules' => [
                'Peserta adalah warga RT/RW, individu atau kelompok (maksimal 3 orang).',
                'Satu pendaftaran mengirim satu poster.',
                'Format file JPG, PNG, atau PDF dengan ukuran maksimal 10 MB.',
                'Disarankan rasio A3/A4 tegak dengan resolusi minimal 300 dpi.',
                'Tanpa nama atau identitas peserta di dalam poster.',
                'Karya harus orisinal buatan sendiri.',
            ],
        ],
        'gotong-royong' => [
            'name' => 'Semangat Gotong Royong RW 05',
            'short_name' => 'Gotong Royong',
            'category' => 'Poster Cetak',
            'scope' => 'RW 05',
            'cover' => 'images/kreasiwarga/poster-2.jpg',
            'tagline' => 'Rayakan kebersamaan warga dalam satu karya visual yang hangat.',
            'description' => 'Tuangkan semangat gotong royong warga RW 05 ke dalam satu poster yang hangat dan mudah dikenali, dari kerja bakti sampai ronda bersama.',
            'ai_policy' => 'assist',
            'rules' => [
                'Peserta adalah warga RW 05, individu atau kelompok (maksimal 3 orang).',
                'Satu pendaftaran mengirim satu poster.',
                'Format file JPG, PNG, atau PDF dengan ukuran maksimal 10 MB.',
                'AI boleh dipakai sebagai alat bantu, tetapi wajib diungkapkan kepada panitia.',
                'Tanpa nama atau identitas peserta di dalam poster.',
            ],
        ],
        'pesta-rakyat' => [
            'name' => 'Pesta Rakyat & Hari Jadi Kampung',
            'short_name' => 'Pesta Rakyat',
            'category' => 'Poster Digital',
            'scope' => 'Semua RT',
            'cover' => 'images/kreasiwarga/poster-3.jpg',
            'tagline' => 'Rancang poster acara tahunan untuk dipasang di seluruh gang.',
            'description' => 'Buat poster acara tahunan Pesta Rakyat dan Hari Jadi Kampung. Poster terbaik akan dicetak dan dipasang di seluruh gang.',
            'ai_policy' => 'strict',
            'rules' => [
                'Peserta adalah warga dari semua RT, individu atau kelompok (maksimal 3 orang).',
                'Satu pendaftaran mengirim satu poster.',
                'Format file JPG, PNG, atau PDF dengan ukuran maksimal 10 MB.',
                'Karya harus orisinal buatan sendiri.',
            ],
        ],
    ],
];
