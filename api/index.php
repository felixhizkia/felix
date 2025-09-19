<?php

// File ini berfungsi sebagai pusat data untuk portofolio Anda.
// Cukup ubah informasi di sini, dan halaman web akan otomatis ter-update.

return [
    'profile' => [
        'name' => 'Felix Hizkia Fanuela',
        'tagline' => 'Business Information Technology Student',
        'email' => 'felix.fanuela@email.com',
        'phone' => '+62 812-3456-7890',
        'linkedin' => 'https://linkedin.com/in/felixfanuela', // URL Lengkap
        'github' => 'https://github.com/felixfanuela',       // URL Lengkap
        'summary' => 'Mahasiswa Business Information Technology di Binus University dengan antusiasme dalam menjembatani bisnis dan teknologi. Fokus pada analisis data dan manajemen proyek TI untuk mendorong efisiensi operasional.'
    ],
    'projects' => [
        [
            'title' => 'Dashboard Analisis Penjualan E-commerce',
            'description' => 'Membuat dashboard interaktif untuk menganalisis data penjualan, mengidentifikasi produk terlaris, dan memahami demografi pelanggan.',
            'tags' => ['Tableau', 'SQL', 'Python', 'Data Analysis'],
            'link' => '#' // Ganti dengan link proyek jika ada
        ],
        [
            'title' => 'Desain Ulang Proses Bisnis Inventaris UKM',
            'description' => 'Menganalisis dan merancang ulang proses manajemen inventaris manual menjadi sistem yang lebih efisien dengan dukungan teknologi.',
            'tags' => ['BPMN', 'Lucidchart', 'System Design'],
            'link' => '#' // Ganti dengan link proyek jika ada
        ],
        [
            'title' => 'Prototipe Sistem Reservasi Futsal',
            'description' => 'Membangun prototipe aplikasi web sederhana untuk manajemen jadwal dan reservasi lapangan futsal menggunakan PHP dan MySQL.',
            'tags' => ['PHP', 'MySQL', 'HTML', 'CSS'],
            'link' => 'https://github.com/felixfanuela/reservasi-futsal' // Ganti dengan link proyek jika ada
        ]
    ],
    'skills' => [
        'Analisis Data & Visualisasi' => ['SQL', 'Python (Pandas)', 'Excel', 'Tableau', 'Power BI'],
        'Manajemen Database' => ['MySQL', 'PostgreSQL'],
        'Pemodelan Proses' => ['BPMN', 'UML', 'ERD'],
        'Bahasa & Lainnya' => ['PHP (Dasar)', 'HTML & CSS', 'Git', 'JavaScript']
    ],
    'education' => [
        'university' => 'BINUS University',
        'major' => 'S1 - Business Information Technology',
        'years' => '2022 – 2026 (Diperkirakan)'
    ]
];