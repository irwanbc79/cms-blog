<?php

return [
    'site_domain' => 'gma-world.id',
    'allow_published' => true,
    'review_notes' => 'AdSense low-value remediation: curate thin legacy articles with duplicate canonical targets (ID 20 and 23) to draft status.',
    'articles' => [
        [
            'article_id' => 20,
            'expected' => [
                'title' => 'Mengenal Jenis Kapal Kargo dan Kapasitasnya',
                'slug' => 'jenis-kapal-kargo-dan-kapasitasnya',
                'status' => 'published',
                'editorial_status' => 'legacy',
                'canonical_url' => 'https://gma-world.id/blog/panduan-lengkap-jenis-kapal-kargo-logistik-2026',
                'content_sha256' => '76b4df3ec94a8c5649e76bb5fcb4cb2bea6aeb8e1b9b377ecb631722608385d9',
            ],
        ],
        [
            'article_id' => 23,
            'expected' => [
                'title' => 'Tips Mengelola Gudang Agar Efisien untuk UMKM',
                'slug' => 'tips-mengelola-gudang-efisien-umkm',
                'status' => 'published',
                'editorial_status' => 'legacy',
                'canonical_url' => 'https://gma-world.id/blog/strategi-optimasi-gudang-hemat-biaya-2025-ukm',
                'content_sha256' => 'b5bcddf20c7796a6ca4bb758716201bb86512a5ce19ab1f5094c32711d0fa05d',
            ],
        ],
    ],
];
