<?php

// File ini berfungsi sebagai "database" untuk portofolio Anda.
// Cukup ubah teks di dalam array ini, dan website akan ter-update secara otomatis.

return [
    'profile' => [
        'name' => 'Felix Hizkia Fanuela',
        'headline' => 'Business Information Technology Student',
        'summary' => 'Mahasiswa tingkat akhir di Binus University dengan fokus pada persimpangan antara strategi bisnis dan inovasi teknologi. Berpengalaman dalam menganalisis data, merancang sistem, dan mengelola proyek untuk mendorong efisiensi.',
        'email' => 'felix.fanuela@example.com',
        'linkedin_url' => 'https://linkedin.com/in/felixfanuela', // Ganti dengan URL LinkedIn Anda
        'github_url' => 'https://github.com/felixfanuela',       // Ganti dengan URL GitHub Anda
    ],
    'projects' => [
        [
            'title' => 'Dashboard Analisis Penjualan E-commerce',
            'description' => 'Merancang dan membangun dashboard interaktif menggunakan Tableau untuk memvisualisasikan data penjualan, melacak KPI, dan mengidentifikasi tren pelanggan.',
            'tags' => ['Tableau', 'SQL', 'Data Visualization'],
            'link' => '#' // Ganti '#' dengan URL proyek Anda jika ada
        ],
        [
            'title' => 'Desain Ulang Proses Bisnis & Sistem Inventaris',
            'description' => 'Menganalisis alur kerja manual sebuah UKM dan merancang proses bisnis baru yang lebih efisien dengan dukungan sistem informasi sederhana.',
            'tags' => ['BPMN', 'System Design', 'Analysis'],
            'link' => '#'
        ],
        [
            'title' => 'Prototipe Aplikasi Web Reservasi',
            'description' => 'Mengembangkan aplikasi web dasar menggunakan PHP & MySQL untuk manajemen reservasi, lengkap dengan fitur CRUD untuk admin.',
            'tags' => ['PHP', 'MySQL', 'Web Development'],
            'link' => '#'
        ]
    ],
    'skills' => [
        'Data & Analytics' => ['SQL', 'Python (Pandas)', 'Excel (Advanced)', 'Tableau', 'Power BI'],
        'Business & Systems' => ['Business Process Modeling (BPMN)', 'System Analysis & Design', 'UML', 'ERD'],
        'Technologies' => ['PHP (Dasar)', 'HTML & CSS', 'JavaScript (Dasar)', 'Git & GitHub']
    ],
    'education' => [
        'university' => 'BINUS University',
        'major' => 'S1 - Business Information Technology',
        'period' => '2022 – 2026 (Estimasi)'
    ]
];