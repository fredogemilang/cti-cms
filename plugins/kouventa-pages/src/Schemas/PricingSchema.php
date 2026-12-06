<?php

namespace Plugins\KouventaPages\Schemas;

class PricingSchema
{
    /**
     * Get list of admin section tabs for this page.
     */
    public static function getTabs(): array
    {
        return [
            ['id' => 'hero', 'label' => '1. Hero & Toggle', 'icon' => 'home'],
            ['id' => 'tiers_ai', 'label' => '2. AI Tiers (3 Plans)', 'icon' => 'smart_toy'],
            ['id' => 'tiers_ce', 'label' => '3. CE Tiers (3 Plans)', 'icon' => 'forum'],
            ['id' => 'compare_ai', 'label' => '4. Compare AI Features', 'icon' => 'table_chart'],
            ['id' => 'compare_ce', 'label' => '5. Compare CE Features', 'icon' => 'table_view'],
            ['id' => 'addons', 'label' => '6. Add-ons & Extensions', 'icon' => 'extension'],
            ['id' => 'templates', 'label' => '7. WhatsApp Templates', 'icon' => 'mark_chat_read'],
            ['id' => 'calculator', 'label' => '8. WhatsApp Calculator Rates', 'icon' => 'calculate'],
            ['id' => 'cta', 'label' => '9. Bottom CTA', 'icon' => 'call_to_action'],
            ['id' => 'seo', 'label' => '10. SEO & Settings', 'icon' => 'travel_explore'],
        ];
    }

    /**
     * Get full default structured data for this page.
     */
    public static function getDefaults(string $locale = 'en'): array
    {
        $isId = ($locale === 'id');

        if ($isId) {
            return [
                'hero' => [
                    'badge' => 'HARGA',
                    'title' => [
                        'prefix' => 'Solusi AI Anda,',
                        'highlight' => 'Pilihan Sesuai',
                        'suffix' => 'Kebutuhan Anda',
                    ],
                    'subtitle' => 'Dua platform, masing-masing dengan tiga pilihan paket. Pilih sesuai kebutuhan dan tingkatkan kapasitas seiring perkembangan bisnis, tanpa perlu beralih ke vendor lain.',
                    'toggle_ai' => 'Artificial Intelligence',
                    'toggle_ce' => 'Customer Engagement',
                ],
                'tiers_ai' => [
                    'starter' => [
                        'name' => 'Starter',
                        'desc' => 'Mulai adopsi AI untuk mendukung proses kerja pertama Anda.',
                        'price' => 'IDR 5.999.000',
                        'period' => 'per bulan, ditagihkan setiap tahun',
                        'highlight' => 'Penggunaan AI Company Wikipedia tanpa batas',
                        'bullets' => [
                            'Generative AI dengan referensi sumber',
                            'Mendukung 19+ jenis sumber data',
                            'Curated LLM dengan pemilihan model yang dinamis',
                            'Penyimpanan 100 GB, 100 ribu API call/bulan',
                            'AI Guardrails & penyamaran PII',
                            'Akses melalui Live Chat dan SDK',
                        ],
                        'cta_text' => 'Hubungi Tim Sales',
                        'cta_url' => '#whatsapp',
                    ],
                    'grow' => [
                        'name' => 'Grow',
                        'badge' => 'Paling Populer',
                        'desc' => 'Perluas kemampuan Agentic AI ke berbagai tim Anda.',
                        'price' => 'Harga Khusus',
                        'period' => 'langganan tahunan',
                        'highlight' => 'Penggunaan AI Company Wikipedia tanpa batas + 3 use case AI Task Force',
                        'bullets' => [
                            'Seluruh fitur Starter',
                            'Agentic AI dengan orkestrasi multiagen',
                            'Dukungan Custom LLM',
                            'Konektor Slack, SAP, SQL, dan konektor khusus',
                            'Penyimpanan 500 GB dan Chat Playground',
                            'Fitur pembuatan file dan grafik',
                        ],
                        'cta_text' => 'Hubungi Tim Sales',
                        'cta_url' => '#whatsapp',
                    ],
                    'scale' => [
                        'name' => 'Scale',
                        'desc' => 'Maksimalkan AI enterprise dengan orkestrasi menyeluruh.',
                        'price' => 'Harga Khusus',
                        'period' => 'sesuai kebutuhan, dengan opsi pembayaran satu kali atau berlangganan',
                        'highlight' => 'Use case dan alur kerja tanpa batas',
                        'bullets' => [
                            'Seluruh fitur Grow',
                            'Otomatisasi dan orkestrasi alur kerja menyeluruh',
                            'Deployment hybrid, private cloud, atau on-premise',
                            'Konektor khusus dan fine-tuning',
                            'Tim engineering khusus',
                            'Audit Log dan persetujuan perubahan',
                        ],
                        'cta_text' => 'Hubungi Tim Sales',
                        'cta_url' => '#whatsapp',
                    ],
                ],
                'tiers_ce' => [
                    'starter' => [
                        'name' => 'Starter',
                        'desc' => 'Mulai kelola komunikasi pelanggan melalui berbagai kanal dalam satu platform.',
                        'price' => 'IDR 1.499.000',
                        'period' => 'per bulan',
                        'highlight' => 'Hingga 3.000 pengguna aktif bulanan',
                        'bullets' => [
                            'WhatsApp, Instagram, dan Facebook',
                            'Agen layanan pelanggan tanpa batas',
                            'Chatbot statis dan pengalihan percakapan ke agen',
                            'Database hingga 10.000 kontak',
                            'Analitik, akses berbasis peran, dan autentikasi multifaktor (MFA)',
                            'Deployment melalui SaaS Cloud',
                        ],
                        'cta_text' => 'Hubungi Tim Sales',
                        'cta_url' => '#whatsapp',
                    ],
                    'pro' => [
                        'name' => 'Professional',
                        'badge' => 'Paling Populer',
                        'desc' => 'Perluas jangkauan dan kelola interaksi pelanggan di berbagai kanal.',
                        'price' => 'IDR 4.499.000',
                        'period' => 'per bulan',
                        'highlight' => 'Hingga 15.000 pengguna aktif bulanan',
                        'bullets' => [
                            'Seluruh fitur Starter',
                            'Pencarian riwayat percakapan',
                            'Database hingga 45.000 kontak',
                            'Formulir dan template WhatsApp Flows',
                            'Penjadwalan broadcast dan survei kepuasan pelanggan (CSAT)',
                            'Dukungan standar 9×5 dan uptime 99,5%',
                        ],
                        'cta_text' => 'Hubungi Tim Sales',
                        'cta_url' => '#whatsapp',
                    ],
                    'enterprise' => [
                        'name' => 'Enterprise',
                        'desc' => 'Kendali menyeluruh untuk operasional bisnis skala enterprise.',
                        'price' => 'Harga Khusus',
                        'period' => 'sesuai kebutuhan, dengan opsi pembayaran satu kali atau berlangganan',
                        'highlight' => 'Kapasitas pengguna aktif dan database kontak dapat disesuaikan',
                        'bullets' => [
                            'Seluruh fitur Professional',
                            'Deployment hybrid, private cloud, atau on-premise',
                            'Dukungan Platinum 24×7',
                            'Uptime SLA 99,9%',
                            'Tim implementasi khusus',
                            'Penyamaran data dan pencatatan jejak audit',
                        ],
                        'cta_text' => 'Hubungi Tim Sales',
                        'cta_url' => '#whatsapp',
                    ],
                ],
                'compare_ai' => [
                    [
                        'category' => 'Use Case Bisnis',
                        'rows' => [
                            [
                                'feature' => 'AI Company Wikipedia (Generative AI)',
                                'col1' => 'Tanpa batas',
                                'col2' => 'Tanpa batas',
                                'col3' => 'Tanpa batas',
                            ],
                            [
                                'feature' => 'AI Task Force (Agentic AI)',
                                'col1' => '—',
                                'col2' => '3',
                                'col3' => 'Tanpa batas',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Generative AI — AI Company Wikipedia',
                        'rows' => [
                            [
                                'feature' => 'Pemilihan Model Dinamis',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pencarian Informasi di Web',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Konfigurasi Persona AI',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pemrosesan Multibahasa',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pemrosesan Audio Menjadi Teks',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pemrosesan Gambar Menjadi Teks',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Konfigurasi Template Prompt',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Agentic AI — AI Task Force',
                        'rows' => [
                            [
                                'feature' => 'Penjadwalan Tugas',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pemilihan Model Dinamis',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Konfigurasi Persona & Tahapan Kerja',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pemrosesan Multibahasa',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pemrosesan Audio Menjadi Teks',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pemrosesan Gambar Menjadi Teks',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Konfigurasi Multiagen AI',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Pengelolaan Sumber Data',
                        'rows' => [
                            [
                                'feature' => 'Embedding',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pengelompokan Data',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Alur Persetujuan Perubahan',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Dokumen (PDF, Word, Excel, PPT, TXT, EML, PST)',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Sumber Web (HTML, Situs Web, SharePoint, Google Drive)',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Data Terstruktur (CSV/TSV, SQL, SQL API)',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Media (Gambar, TIFF)',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Konektor & Tools',
                        'rows' => [
                            [
                                'feature' => 'Pembuatan File (Teks, PDF, Word, Excel)',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pembuatan Grafik & Visualisasi Data',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Web Scraping',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Slack Workspace',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'SAP OData',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Sumber Data RAG',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Database SQL',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Konektor Khusus',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                        ],
                    ],
                    [
                        'category' => 'LLM & Penggunaan',
                        'rows' => [
                            [
                                'feature' => 'Curated LLM',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Custom LLM',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Token AI (Model Terkurasi)',
                                'col1' => 'Add-on',
                                'col2' => 'Add-on',
                                'col3' => 'Add-on',
                            ],
                            [
                                'feature' => 'Kuota Panggilan API',
                                'col1' => '100 ribu/bulan',
                                'col2' => '400 ribu/bulan',
                                'col3' => 'Tanpa batas (Full On-premise)',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Sandbox & Learning',
                        'rows' => [
                            [
                                'feature' => 'Identifikasi Masukan dari Uji Coba',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Evaluasi Kelayakan Penggunaan melalui Uji Coba',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pembelajaran AI',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pengelolaan Masukan',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Akses Platform',
                        'rows' => [
                            [
                                'feature' => 'Jumlah Pengguna Platform',
                                'col1' => 'Tanpa batas',
                                'col2' => 'Tanpa batas',
                                'col3' => 'Dapat disesuaikan',
                            ],
                            [
                                'feature' => 'Pengguna Chat Playground',
                                'col1' => 'Hingga 300',
                                'col2' => 'Tanpa batas',
                                'col3' => 'Dapat disesuaikan',
                            ],
                            [
                                'feature' => 'Analitik',
                                'col1' => 'Standar',
                                'col2' => 'Lanjutan',
                                'col3' => 'Lanjutan',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Manajemen Akses',
                        'rows' => [
                            [
                                'feature' => 'Akses Berbasis Peran pada Platform',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Akses Berdasarkan Sumber Data',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Akses Berdasarkan Runner',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Akses Berdasarkan Agen AI',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Kendali Platform',
                        'rows' => [
                            [
                                'feature' => 'AI Guardrails',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Penyamaran Data Pribadi (PII)',
                                'col1' => 'Add-on',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pencatatan Jejak Audit',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Penyimpanan & Pengelolaan Data',
                                'col1' => '100 GB',
                                'col2' => '500 GB',
                                'col3' => 'Dapat disesuaikan',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Kanal Komunikasi',
                        'rows' => [
                            [
                                'feature' => 'Live Chat',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'WhatsApp',
                                'col1' => 'Add-on',
                                'col2' => 'Add-on',
                                'col3' => 'Add-on',
                            ],
                            [
                                'feature' => 'Chat Playground',
                                'col1' => '—',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'SDK',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pengelolaan Otomatisasi Alur Kerja',
                                'col1' => '—',
                                'col2' => '—',
                                'col3' => '✓',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Penyimpanan Riwayat Data',
                        'rows' => [
                            [
                                'feature' => 'Riwayat Percakapan',
                                'col1' => '365 hari',
                                'col2' => '365 hari',
                                'col3' => 'Dapat disesuaikan',
                            ],
                            [
                                'feature' => 'Log Audit',
                                'col1' => '365 hari',
                                'col2' => '365 hari',
                                'col3' => 'Dapat disesuaikan',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Layanan & Dukungan',
                        'rows' => [
                            [
                                'feature' => 'Uptime SLA',
                                'col1' => '99,5%',
                                'col2' => '99,5%',
                                'col3' => '99,9%',
                            ],
                            [
                                'feature' => 'Dukungan Teknis',
                                'col1' => 'Standar 9×5',
                                'col2' => 'Standar 9×5',
                                'col3' => 'Dapat disesuaikan, hingga 24×7',
                            ],
                            [
                                'feature' => 'Waktu Respons',
                                'col1' => '≤ 4 jam',
                                'col2' => '≤ 4 jam',
                                'col3' => '≤ 4 jam',
                            ],
                            [
                                'feature' => 'Garansi',
                                'col1' => '1 tahun',
                                'col2' => '1 tahun',
                                'col3' => '1 tahun',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Deployment & Implementasi',
                        'rows' => [
                            [
                                'feature' => 'Metode Deployment',
                                'col1' => 'SaaS Cloud',
                                'col2' => 'SaaS Cloud',
                                'col3' => 'Hybrid, Private Cloud, atau On-premise',
                            ],
                            [
                                'feature' => 'Implementasi Standar',
                                'col1' => 'Pendampingan + Panduan Pengguna',
                                'col2' => 'Pendampingan + Panduan Pengguna',
                                'col3' => 'Pendampingan + Panduan Pengguna',
                            ],
                            [
                                'feature' => 'Implementasi Khusus',
                                'col1' => 'Add-on',
                                'col2' => 'Add-on',
                                'col3' => 'Add-on',
                            ],
                        ],
                    ],
                ],
                'compare_ce' => [
                    [
                        'category' => 'Batas Penggunaan',
                        'rows' => [
                            [
                                'feature' => 'Pengguna Aktif Bulanan',
                                'col1' => 'Hingga 3.000',
                                'col2' => 'Hingga 15.000',
                                'col3' => 'Dapat disesuaikan',
                            ],
                            [
                                'feature' => 'Database Kontak',
                                'col1' => '10.000',
                                'col2' => '45.000',
                                'col3' => 'Dapat disesuaikan',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Kanal Komunikasi',
                        'rows' => [
                            [
                                'feature' => 'WhatsApp',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Instagram',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Facebook',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Live Chat',
                                'col1' => 'Add-on',
                                'col2' => 'Add-on',
                                'col3' => 'Add-on',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Penanganan Pesan Masuk',
                        'rows' => [
                            [
                                'feature' => 'Konfigurasi Profil Bisnis',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Chatbot Statis',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Chatbot AI',
                                'col1' => 'Add-on',
                                'col2' => 'Add-on',
                                'col3' => 'Add-on',
                            ],
                            [
                                'feature' => 'Agen Layanan Pelanggan',
                                'col1' => 'Tanpa batas',
                                'col2' => 'Tanpa batas',
                                'col3' => 'Tanpa batas',
                            ],
                            [
                                'feature' => 'Mode Supervisor',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pengalihan & Distribusi Percakapan ke Agen',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Template Respons Cepat',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Notifikasi Agen',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pencarian Riwayat Percakapan',
                                'col1' => 'Add-on',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Survei Kepuasan Pelanggan (CSAT)',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Pesan Keluar (WhatsApp)',
                        'rows' => [
                            [
                                'feature' => 'Penjadwalan Broadcast',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Template Pesan (Marketing, Service, Utility, OTP)',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Integrasi Media (Gambar & Video)',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pembuatan Formulir (WhatsApp Flows)',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Penyimpanan Media',
                                'col1' => '100 GB',
                                'col2' => '250 GB',
                                'col3' => 'Dapat disesuaikan',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Manajemen Kontak',
                        'rows' => [
                            [
                                'feature' => 'Pelabelan Kontak',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pengelompokan Kontak',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Riwayat Percakapan',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Kendali Platform',
                        'rows' => [
                            [
                                'feature' => 'Akses Berbasis Peran',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Autentikasi Multifaktor (MFA)',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pengelolaan Banyak Nomor & Akun',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Dashboard Analitik',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Integrasi API',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Pencatatan Aktivitas',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                            [
                                'feature' => 'Penyamaran Data',
                                'col1' => '✓',
                                'col2' => '✓',
                                'col3' => '✓',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Penyimpanan Riwayat Data',
                        'rows' => [
                            [
                                'feature' => 'Penyimpanan Riwayat Percakapan',
                                'col1' => '365 hari',
                                'col2' => '365 hari',
                                'col3' => 'Dapat disesuaikan',
                            ],
                            [
                                'feature' => 'Penyimpanan Log Audit',
                                'col1' => '365 hari',
                                'col2' => '365 hari',
                                'col3' => 'Dapat disesuaikan',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Layanan & Dukungan',
                        'rows' => [
                            [
                                'feature' => 'Uptime SLA',
                                'col1' => '99,5%',
                                'col2' => '99,5%',
                                'col3' => '99,9%',
                            ],
                            [
                                'feature' => 'Dukungan Teknis',
                                'col1' => 'Standar 9×5',
                                'col2' => 'Standar 9×5',
                                'col3' => 'Dapat disesuaikan, hingga 24×7',
                            ],
                            [
                                'feature' => 'Waktu Respons',
                                'col1' => '≤ 4 jam',
                                'col2' => '≤ 4 jam',
                                'col3' => '≤ 4 jam',
                            ],
                            [
                                'feature' => 'Garansi',
                                'col1' => '1 tahun',
                                'col2' => '1 tahun',
                                'col3' => '1 tahun',
                            ],
                        ],
                    ],
                    [
                        'category' => 'Deployment & Implementasi',
                        'rows' => [
                            [
                                'feature' => 'Metode Deployment',
                                'col1' => 'SaaS Cloud',
                                'col2' => 'SaaS Cloud',
                                'col3' => 'Hybrid, Private Cloud, atau On-premise',
                            ],
                            [
                                'feature' => 'Implementasi Standar',
                                'col1' => 'Pendampingan + Panduan Pengguna',
                                'col2' => 'Pendampingan + Panduan Pengguna',
                                'col3' => 'Pendampingan + Panduan Pengguna',
                            ],
                            [
                                'feature' => 'Implementasi Khusus',
                                'col1' => 'Add-on',
                                'col2' => 'Add-on',
                                'col3' => 'Add-on',
                            ],
                        ],
                    ],
                ],
                'addons' => [
                    'title' => 'Perluas Paket Sesuai Kebutuhan Anda',
                    'subtitle_ai' => 'Tambahkan fitur dan kapasitas seiring berkembangnya penggunaan AI di perusahaan Anda.',
                    'subtitle_ce' => 'Tambahkan fitur sesuai kebutuhan bisnis Anda, kapan pun diperlukan.',
                    'note_text' => 'Tersedia untuk seluruh paket.',
                    'note_link_text' => 'Hubungi tim Sales',
                    'note_suffix' => 'untuk konsultasi kebutuhan dan informasi harga.',
                    'items_ai' => [
                        [
                            'title' => 'Customer Engagement Platform',
                            'desc' => 'Tambahkan WhatsApp sebagai kanal komunikasi, lengkap dengan omnichannel inbox untuk mengelola percakapan pelanggan.',
                        ],
                        [
                            'title' => 'Additional Task Force Use Case',
                            'desc' => 'Perluas otomatisasi dengan menambahkan use case Agentic AI di luar kuota yang tersedia dalam paket Anda.',
                        ],
                        [
                            'title' => 'AI Token Pack',
                            'desc' => 'Tambahkan kapasitas token AI untuk penggunaan model yang telah dikurasi.',
                        ],
                        [
                            'title' => 'API Call Token Pack',
                            'desc' => 'Tingkatkan kuota panggilan API bulanan sesuai kebutuhan bisnis.',
                        ],
                        [
                            'title' => 'Extended Storage',
                            'desc' => 'Tambahkan kapasitas penyimpanan untuk sumber data dan embedding.',
                        ],
                        [
                            'title' => 'Extended Data Retention',
                            'desc' => 'Perpanjang penyimpanan riwayat percakapan dan log audit melampaui 365 hari.',
                        ],
                        [
                            'title' => 'Golden 9×5 Support',
                            'desc' => 'Dapatkan dukungan tambahan selama jam kerja, termasuk penanganan tiket permintaan perubahan.',
                        ],
                        [
                            'title' => 'Platinum 24×7 Support',
                            'desc' => 'Nikmati dukungan sepanjang waktu dengan prioritas penanganan permintaan perubahan.',
                        ],
                        [
                            'title' => 'Training Sessions',
                            'desc' => 'Sesi pelatihan dan pendampingan bagi tim Anda, tersedia secara online maupun langsung di wilayah Jabodetabek.',
                        ],
                        [
                            'title' => 'Custom Development',
                            'desc' => 'Kembangkan API, dashboard, kanal komunikasi, atau integrasi khusus sesuai kebutuhan perusahaan.',
                        ],
                    ],
                    'items_ce' => [
                        [
                            'title' => 'Live Chat',
                            'desc' => 'Tambahkan kanal Live Chat berbasis web ke dalam omnichannel inbox untuk mengelola percakapan pelanggan.',
                        ],
                        [
                            'title' => 'Chatbot AI',
                            'desc' => 'Optimalkan respons pelanggan dengan paket Starter AI Company Wikipedia yang didukung teknologi RAG.',
                        ],
                        [
                            'title' => 'Kapasitas Database Kontak Tambahan',
                            'desc' => 'Perluas kapasitas penyimpanan kontak seiring bertambahnya jumlah pelanggan.',
                        ],
                        [
                            'title' => 'Kapasitas Penyimpanan Media Tambahan',
                            'desc' => 'Tambahkan ruang penyimpanan untuk gambar dan video yang dibagikan melalui platform.',
                        ],
                        [
                            'title' => 'Pencarian Riwayat Percakapan',
                            'desc' => 'Temukan informasi dalam percakapan sebelumnya melalui fitur pencarian teks menyeluruh.',
                        ],
                        [
                            'title' => 'Perpanjangan Penyimpanan Riwayat Data',
                            'desc' => 'Simpan riwayat percakapan dan log audit lebih dari 365 hari sesuai kebutuhan perusahaan.',
                        ],
                        [
                            'title' => 'Golden 9×5 Support',
                            'desc' => 'Dapatkan dukungan tambahan selama jam kerja, termasuk penanganan tiket permintaan perubahan.',
                        ],
                        [
                            'title' => 'Platinum 24×7 Support',
                            'desc' => 'Nikmati dukungan sepanjang waktu dengan prioritas penanganan permintaan perubahan.',
                        ],
                        [
                            'title' => 'Sesi Pelatihan',
                            'desc' => 'Dapatkan pelatihan dan pendampingan bagi tim Anda, tersedia secara online maupun langsung di wilayah Jabodetabek.',
                        ],
                        [
                            'title' => 'Pengembangan Khusus',
                            'desc' => 'Kembangkan API, dashboard, kanal komunikasi, dan integrasi khusus sesuai kebutuhan perusahaan.',
                        ],
                    ],
                ],
                'templates' => [
                    'title' => 'Template Pesan WhatsApp',
                    'subtitle' => 'Kenali setiap kategori pesan WhatsApp dan sesuaikan penggunaannya dengan kebutuhan komunikasi bisnis Anda.',
                    'items' => [
                        [
                            'key' => 'mk',
                            'name' => 'Marketing',
                            'items' => [
                                'Pesan ucapan, informasi acara, dan promosi',
                                'Pengumuman produk baru',
                                'Pengingat keranjang belanja yang belum diselesaikan',
                            ],
                        ],
                        [
                            'key' => 'ut',
                            'name' => 'Utility',
                            'items' => [
                                'Tindak lanjut aktivitas atau permintaan pelanggan',
                                'Konfirmasi persetujuan pelanggan (opt-in)',
                                'Pembaruan akun dan pengingat penting, seperti pembayaran',
                                'Survei masukan pelanggan',
                            ],
                        ],
                        [
                            'key' => 'au',
                            'name' => 'Authentication',
                            'items' => [
                                'Kode OTP untuk verifikasi pengguna',
                                'Verifikasi login, pemulihan akun, pembayaran, dan pemeriksaan keamanan',
                            ],
                        ],
                        [
                            'key' => 'sv',
                            'name' => 'Service',
                            'items' => [
                                'Percakapan pelanggan yang dipersonalisasi',
                                'Bantuan terkait pesanan',
                                'Penanganan masalah secara proaktif',
                                'Rekomendasi produk interaktif',
                            ],
                        ],
                    ],
                ],
                'calculator' => [
                    'title' => 'Hitung Estimasi Biaya WhatsApp Anda',
                    'subtitle' => 'Masukkan perkiraan jumlah percakapan bulanan untuk setiap kategori dan lihat estimasi biaya per bulan maupun per tahun.',
                    'rates' => [
                        'mk' => 616,
                        'ut' => 375,
                        'au' => 375,
                        'sv' => 375,
                    ],
                    'fees' => [
                        'starter_mau' => 3000,
                        'starter_fee' => 1499000,
                        'pro_mau' => 15000,
                        'pro_fee' => 4499000,
                    ],
                ],
                'cta' => [
                    'title' => 'Temukan Paket yang Tepat untuk Tim Anda',
                    'subtitle' => 'Diskusikan kebutuhan bisnis bersama tim solusi Kouventa dan temukan paket serta metode implementasi yang paling sesuai.',
                    'primary_btn' => [
                        'text' => 'Jadwalkan Sesi Konsultasi',
                        'url' => '/book-demo',
                    ],
                    'secondary_btn' => [
                        'text' => 'Hubungi Tim Sales',
                        'url' => '#whatsapp',
                    ],
                ],
            ];
        }

        return array (
  'hero' => 
  array (
    'badge' => 'PRICING',
    'title' => 
    array (
      'prefix' => 'Intelligence you',
      'highlight' => 'control,',
      'suffix' => 'priced for how you grow',
    ),
    'subtitle' => 'Two platforms, three tiers each. Start where your team is today, and scale without switching vendors',
    'toggle_ai' => 'Artificial Intelligence',
    'toggle_ce' => 'Customer Engagement',
  ),
  'tiers_ai' => 
  array (
    'starter' => 
    array (
      'name' => 'Starter',
      'desc' => 'Bring AI to your first workflow.',
      'price' => 'IDR 5.999.000',
      'period' => 'per month, billed annually',
      'highlight' => 'Unlimited Company Wikipedia use cases',
      'bullets' => 
      array (
        0 => 'Generative AI with source citation',
        1 => '19+ supported data source types',
        2 => 'Curated LLM with dynamic selection',
        3 => '100 GB storage, 100k API calls/month',
        4 => 'AI guardrails & PII masking',
        5 => 'Livechat delivery, SDK access',
      ),
      'cta_text' => 'Talk to sales',
      'cta_url' => '#whatsapp',
    ),
    'grow' => 
    array (
      'name' => 'Grow',
      'badge' => 'Most popular',
      'desc' => 'Add agentic capability across your teams.',
      'price' => 'Custom pricing',
      'period' => 'annual subscription',
      'highlight' => 'Unlimited Wikipedia + 3 Task Force use cases',
      'bullets' => 
      array (
        0 => 'Everything in Starter',
        1 => 'Agentic AI with multi-agent orchestration',
        2 => 'Custom LLM support',
        3 => 'Connectors: Slack, SAP, SQL, custom',
        4 => '500 GB storage, chat playground',
        5 => 'File & chart generation tools',
      ),
      'cta_text' => 'Talk to sales',
      'cta_url' => '#whatsapp',
    ),
    'scale' => 
    array (
      'name' => 'Scale',
      'desc' => 'Enterprise AI, fully orchestrated.',
      'price' => 'Custom pricing',
      'period' => 'custom scope, one-time or subscription',
      'highlight' => 'Unlimited use cases & workflows',
      'bullets' => 
      array (
        0 => 'Everything in Grow',
        1 => 'Full workflow automation orchestration',
        2 => 'Hybrid, private cloud, or on-premise',
        3 => 'Custom connectors & fine-tuning',
        4 => 'Dedicated engineering pod',
        5 => 'Audit trail & change approval gates',
      ),
      'cta_text' => 'Talk to sales',
      'cta_url' => '#whatsapp',
    ),
  ),
  'tiers_ce' => 
  array (
    'starter' => 
    array (
      'name' => 'Starter',
      'desc' => 'For teams starting their omnichannel journey.',
      'price' => 'IDR 1.499.000',
      'period' => 'per month',
      'highlight' => 'Up to 3,000 monthly active users',
      'bullets' => 
      array (
        0 => 'WhatsApp, Instagram, Facebook',
        1 => 'Unlimited customer service agents',
        2 => 'Static chatbot & agent routing',
        3 => '10,000 contact database',
        4 => 'Analytics, role-based access, MFA',
        5 => 'SaaS cloud deployment',
      ),
      'cta_text' => 'Talk to sales',
      'cta_url' => '#whatsapp',
    ),
    'pro' => 
    array (
      'name' => 'Professional',
      'badge' => 'Most popular',
      'desc' => 'For growing teams scaling engagement across channels.',
      'price' => 'IDR 4.499.000',
      'period' => 'per month',
      'highlight' => 'Up to 15,000 monthly active users',
      'bullets' => 
      array (
        0 => 'Everything in Starter',
        1 => 'Conversation search across history',
        2 => '45,000 contact database',
        3 => 'WhatsApp Flow forms & templates',
        4 => 'Broadcast scheduling & CSAT',
        5 => 'Standard 9×5 support, 99.5% uptime',
      ),
      'cta_text' => 'Talk to sales',
      'cta_url' => '#whatsapp',
    ),
    'enterprise' => 
    array (
      'name' => 'Enterprise',
      'desc' => 'Full control for enterprise-scale operations.',
      'price' => 'Custom pricing',
      'period' => 'custom scope, one-time or subscription',
      'highlight' => 'Customizable MAU & contact database',
      'bullets' => 
      array (
        0 => 'Everything in Professional',
        1 => 'Hybrid, private cloud, or on-premise',
        2 => 'Platinum 24×7 support',
        3 => '99.9% uptime SLA',
        4 => 'Dedicated implementation team',
        5 => 'Data masking & audit trail',
      ),
      'cta_text' => 'Talk to sales',
      'cta_url' => '#whatsapp',
    ),
  ),
  'compare_ai' => array (
    0 => array (
      'category' => 'Business use cases',
      'rows' => array (
        0 => array (
          'feature' => 'Company Wikipedia (Generative AI)',
          'col1' => 'Unlimited',
          'col2' => 'Unlimited',
          'col3' => 'Unlimited',
        ),
        1 => array (
          'feature' => 'Task Force (Agentic AI)',
          'col1' => '—',
          'col2' => '3',
          'col3' => 'Unlimited',
        ),
      ),
    ),
    1 => array (
      'category' => 'Generative AI: Company Wikipedia',
      'rows' => array (
        0 => array (
          'feature' => 'Dynamic model selection',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Search the web',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'Persona configuration',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        3 => array (
          'feature' => 'Multi-language processing',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        4 => array (
          'feature' => 'Audio-to-text processing',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        5 => array (
          'feature' => 'Image-to-text processing',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        6 => array (
          'feature' => 'Prompt template configuration',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
      ),
    ),
    2 => array (
      'category' => 'Agentic AI: Task Force',
      'rows' => array (
        0 => array (
          'feature' => 'Task scheduler',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Dynamic model selection',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'Persona & work step configuration',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        3 => array (
          'feature' => 'Multi-language processing',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        4 => array (
          'feature' => 'Audio-to-text processing',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        5 => array (
          'feature' => 'Image-to-text processing',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        6 => array (
          'feature' => 'Multi-agent configuration',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
      ),
    ),
    3 => array (
      'category' => 'Data source management',
      'rows' => array (
        0 => array (
          'feature' => 'Embedding',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Grouping',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'Change approval workflow',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        3 => array (
          'feature' => 'Documents (PDF, Word, Excel, PPT, TXT, EML, PST)',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        4 => array (
          'feature' => 'Web sources (HTML, website, SharePoint, Google Drive)',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        5 => array (
          'feature' => 'Structured data (CSV/TSV, SQL, SQL API)',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        6 => array (
          'feature' => 'Media (Image, TIFF)',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
      ),
    ),
    4 => array (
      'category' => 'Connectors & tools',
      'rows' => array (
        0 => array (
          'feature' => 'File creation (Text, PDF, Word, Excel)',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Plot & chart generation',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'Web scraping',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        3 => array (
          'feature' => 'Slack workspace',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        4 => array (
          'feature' => 'SAP OData',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        5 => array (
          'feature' => 'RAG datasource',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        6 => array (
          'feature' => 'SQL database',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        7 => array (
          'feature' => 'Custom connectors',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
      ),
    ),
    5 => array (
      'category' => 'LLM & usage',
      'rows' => array (
        0 => array (
          'feature' => 'Curated LLM',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Custom LLM',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'AI token (curated model)',
          'col1' => 'Add-on',
          'col2' => 'Add-on',
          'col3' => 'Add-on',
        ),
        3 => array (
          'feature' => 'API call token',
          'col1' => '100k / month',
          'col2' => '400k / month',
          'col3' => 'Unlimited (full on-prem)',
        ),
        4 => array (
          'feature' => 'Data storage',
          'col1' => '100 GB',
          'col2' => '500 GB',
          'col3' => 'Customizable',
        ),
      ),
    ),
    6 => array (
      'category' => 'Sandbox & learning',
      'rows' => array (
        0 => array (
          'feature' => 'Trial run feedback identification',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Trial run usage feasibility',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'AI learning',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        3 => array (
          'feature' => 'Feedback management',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
      ),
    ),
    7 => array (
      'category' => 'Platform access',
      'rows' => array (
        0 => array (
          'feature' => 'Platform seats',
          'col1' => 'Unlimited',
          'col2' => 'Unlimited',
          'col3' => 'Customizable',
        ),
        1 => array (
          'feature' => 'Chat playground seats',
          'col1' => 'Up to 300',
          'col2' => 'Unlimited',
          'col3' => 'Customizable',
        ),
        2 => array (
          'feature' => 'Analytics',
          'col1' => 'Standard',
          'col2' => 'Advanced',
          'col3' => 'Advanced',
        ),
      ),
    ),
    8 => array (
      'category' => 'Access management',
      'rows' => array (
        0 => array (
          'feature' => 'Platform-level role-based access',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Datasource-level access',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'Runner-level access',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        3 => array (
          'feature' => 'Agent-level access',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
      ),
    ),
    9 => array (
      'category' => 'Platform control',
      'rows' => array (
        0 => array (
          'feature' => 'AI guardrails & PII masking',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Audit trail logs',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
      ),
    ),
    10 => array (
      'category' => 'Delivery channels',
      'rows' => array (
        0 => array (
          'feature' => 'Livechat',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'WhatsApp',
          'col1' => 'Add-on',
          'col2' => 'Add-on',
          'col3' => 'Add-on',
        ),
        2 => array (
          'feature' => 'Chat playground',
          'col1' => '—',
          'col2' => '✓',
          'col3' => '✓',
        ),
        3 => array (
          'feature' => 'SDK',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        4 => array (
          'feature' => 'Workflow automation management',
          'col1' => '—',
          'col2' => '—',
          'col3' => '✓',
        ),
      ),
    ),
    11 => array (
      'category' => 'Data retention',
      'rows' => array (
        0 => array (
          'feature' => 'Conversation history retention',
          'col1' => '365 days',
          'col2' => '365 days',
          'col3' => 'Customizable',
        ),
        1 => array (
          'feature' => 'Audit log retention',
          'col1' => '365 days',
          'col2' => '365 days',
          'col3' => 'Customizable',
        ),
      ),
    ),
    12 => array (
      'category' => 'Service level & support',
      'rows' => array (
        0 => array (
          'feature' => 'Uptime SLA',
          'col1' => '99.5%',
          'col2' => '99.5%',
          'col3' => '99.9%',
        ),
        1 => array (
          'feature' => 'Technical support',
          'col1' => 'Standard 9×5',
          'col2' => 'Standard 9×5',
          'col3' => 'Customizable, up to 24×7',
        ),
        2 => array (
          'feature' => 'Response time',
          'col1' => '≤ 4 hours',
          'col2' => '≤ 4 hours',
          'col3' => '≤ 4 hours',
        ),
        3 => array (
          'feature' => 'Warranty',
          'col1' => '1 year',
          'col2' => '1 year',
          'col3' => '1 year',
        ),
      ),
    ),
    13 => array (
      'category' => 'Deployment & implementation',
      'rows' => array (
        0 => array (
          'feature' => 'Deployment mode',
          'col1' => 'SaaS cloud',
          'col2' => 'SaaS cloud',
          'col3' => 'Hybrid / private cloud / on-premise',
        ),
        1 => array (
          'feature' => 'Standard implementation',
          'col1' => 'Guided + user guideline',
          'col2' => 'Guided + user guideline',
          'col3' => 'Guided + user guideline',
        ),
        2 => array (
          'feature' => 'Custom implementation',
          'col1' => 'Add-on',
          'col2' => 'Add-on',
          'col3' => 'Add-on',
        ),
      ),
    ),
  ),
  'compare_ce' => array (
    0 => array (
      'category' => 'Usage limits',
      'rows' => array (
        0 => array (
          'feature' => 'Monthly active users',
          'col1' => 'Up to 3,000',
          'col2' => 'Up to 15,000',
          'col3' => 'Customizable',
        ),
        1 => array (
          'feature' => 'Contact database',
          'col1' => '10,000',
          'col2' => '45,000',
          'col3' => 'Customizable',
        ),
      ),
    ),
    1 => array (
      'category' => 'Channels',
      'rows' => array (
        0 => array (
          'feature' => 'WhatsApp',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Instagram',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'Facebook',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        3 => array (
          'feature' => 'Livechat',
          'col1' => 'Add-on',
          'col2' => 'Add-on',
          'col3' => 'Add-on',
        ),
      ),
    ),
    2 => array (
      'category' => 'Inbound handling',
      'rows' => array (
        0 => array (
          'feature' => 'Business profile configuration',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Static chatbot',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'AI chatbot',
          'col1' => 'Add-on',
          'col2' => 'Add-on',
          'col3' => 'Add-on',
        ),
        3 => array (
          'feature' => 'Customer service agents',
          'col1' => 'Unlimited',
          'col2' => 'Unlimited',
          'col3' => 'Unlimited',
        ),
        4 => array (
          'feature' => 'Supervisor mode',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        5 => array (
          'feature' => 'Agent handoff & routing',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        6 => array (
          'feature' => 'Response presets',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        7 => array (
          'feature' => 'Agent notifications',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        8 => array (
          'feature' => 'Conversation search',
          'col1' => 'Add-on',
          'col2' => '✓',
          'col3' => '✓',
        ),
        9 => array (
          'feature' => 'CSAT feedback',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
      ),
    ),
    3 => array (
      'category' => 'Outbound (WhatsApp)',
      'rows' => array (
        0 => array (
          'feature' => 'Broadcast scheduling',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Message templates (marketing, service, utility, OTP)',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'Media integration (image & video)',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        3 => array (
          'feature' => 'Form builder (WhatsApp Flow)',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        4 => array (
          'feature' => 'Media storage',
          'col1' => '100 GB',
          'col2' => '250 GB',
          'col3' => 'Customizable',
        ),
      ),
    ),
    4 => array (
      'category' => 'Contact management',
      'rows' => array (
        0 => array (
          'feature' => 'Contact labeling',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Contact grouping',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'Conversation history',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
      ),
    ),
    5 => array (
      'category' => 'Platform control',
      'rows' => array (
        0 => array (
          'feature' => 'Role-based access',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        1 => array (
          'feature' => 'Multi-factor authentication',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        2 => array (
          'feature' => 'Multiple numbers & accounts',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        3 => array (
          'feature' => 'Analytics dashboard',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        4 => array (
          'feature' => 'API integration',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        5 => array (
          'feature' => 'Activity log',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
        6 => array (
          'feature' => 'Data masking',
          'col1' => '✓',
          'col2' => '✓',
          'col3' => '✓',
        ),
      ),
    ),
    6 => array (
      'category' => 'Data retention',
      'rows' => array (
        0 => array (
          'feature' => 'Conversation history retention',
          'col1' => '365 days',
          'col2' => '365 days',
          'col3' => 'Customizable',
        ),
        1 => array (
          'feature' => 'Audit log retention',
          'col1' => '365 days',
          'col2' => '365 days',
          'col3' => 'Customizable',
        ),
      ),
    ),
    7 => array (
      'category' => 'Service level & support',
      'rows' => array (
        0 => array (
          'feature' => 'Uptime SLA',
          'col1' => '99.5%',
          'col2' => '99.5%',
          'col3' => '99.9%',
        ),
        1 => array (
          'feature' => 'Technical support',
          'col1' => 'Standard 9×5',
          'col2' => 'Standard 9×5',
          'col3' => 'Customizable, up to 24×7',
        ),
        2 => array (
          'feature' => 'Response time',
          'col1' => '≤ 4 hours',
          'col2' => '≤ 4 hours',
          'col3' => '≤ 4 hours',
        ),
        3 => array (
          'feature' => 'Warranty',
          'col1' => '1 year',
          'col2' => '1 year',
          'col3' => '1 year',
        ),
      ),
    ),
    8 => array (
      'category' => 'Deployment & implementation',
      'rows' => array (
        0 => array (
          'feature' => 'Deployment mode',
          'col1' => 'SaaS cloud',
          'col2' => 'SaaS cloud',
          'col3' => 'Hybrid / private cloud / on-premise',
        ),
        1 => array (
          'feature' => 'Standard implementation',
          'col1' => 'Guided + user guideline',
          'col2' => 'Guided + user guideline',
          'col3' => 'Guided + user guideline',
        ),
        2 => array (
          'feature' => 'Custom implementation',
          'col1' => 'Add-on',
          'col2' => 'Add-on',
          'col3' => 'Add-on',
        ),
      ),
    ),
  ),
  'addons' => 
  array (
    'title' => 'Extend your plan',
    'subtitle_ai' => 'Add capabilities as your AI adoption grows.',
    'subtitle_ce' => 'Add capabilities as you need them, on any tier.',
    'note_text' => 'Available across all plans.',
    'note_link_text' => 'Talk to sales',
    'note_suffix' => 'for scoping and pricing.',
    'items_ai' => 
    array (
      0 => 
      array (
        'title' => 'Customer Engagement platform',
        'desc' => 'Add WhatsApp delivery channel with omnichannel inbox.',
      ),
      1 => 
      array (
        'title' => 'Additional Task Force use case',
        'desc' => 'Deploy more agentic workflows beyond your plan\'s included quota.',
      ),
      2 => 
      array (
        'title' => 'AI token pack',
        'desc' => 'Additional token capacity for curated model usage.',
      ),
      3 => 
      array (
        'title' => 'API call token pack',
        'desc' => 'Expand your monthly API call quota.',
      ),
      4 => 
      array (
        'title' => 'Extended storage',
        'desc' => 'Additional storage capacity for datasources and embeddings.',
      ),
      5 => 
      array (
        'title' => 'Extended data retention',
        'desc' => 'Keep conversation history and audit logs beyond 365 days.',
      ),
      6 => 
      array (
        'title' => 'Golden 9×5 support',
        'desc' => 'Extended business-hours support with change request tickets.',
      ),
      7 => 
      array (
        'title' => 'Platinum 24×7 support',
        'desc' => 'Round-the-clock coverage with prioritized change requests.',
      ),
      8 => 
      array (
        'title' => 'Training sessions',
        'desc' => 'Guided onboarding for your team, online or in Jabodetabek.',
      ),
      9 => 
      array (
        'title' => 'Custom development',
        'desc' => 'Custom APIs, dashboards, channels, or integrations.',
      ),
    ),
    'items_ce' => 
    array (
      0 => 
      array (
        'title' => 'Livechat channel',
        'desc' => 'Add web-based livechat to your omnichannel inbox.',
      ),
      1 => 
      array (
        'title' => 'AI chatbot',
        'desc' => 'Company Wikipedia starter package with RAG-powered responses.',
      ),
      2 => 
      array (
        'title' => 'Extended contact database',
        'desc' => 'Additional contact capacity for growing customer bases.',
      ),
      3 => 
      array (
        'title' => 'Extended media storage',
        'desc' => 'Additional storage for shared images and video.',
      ),
      4 => 
      array (
        'title' => 'Conversation search',
        'desc' => 'Full-text search across historical conversations.',
      ),
      5 => 
      array (
        'title' => 'Extended data retention',
        'desc' => 'Keep conversation history and audit logs beyond 365 days.',
      ),
      6 => 
      array (
        'title' => 'Golden 9×5 support',
        'desc' => 'Extended business-hours support with change request tickets.',
      ),
      7 => 
      array (
        'title' => 'Platinum 24×7 support',
        'desc' => 'Round-the-clock coverage with prioritized change requests.',
      ),
      8 => 
      array (
        'title' => 'Training sessions',
        'desc' => 'Guided onboarding for your team, online or in Jabodetabek.',
      ),
      9 => 
      array (
        'title' => 'Custom development',
        'desc' => 'Custom APIs, dashboards, channels, or integrations.',
      ),
    ),
  ),
  'templates' => 
  array (
    'title' => 'WhatsApp message templates',
    'subtitle' => 'WhatsApp charges per conversation, based on the template category you send.',
    'items' => 
    array (
      0 => 
      array (
        'key' => 'mk',
        'name' => 'Marketing',
        'items' => 
        array (
          0 => 'Greetings, events and promotions',
          1 => 'New product announcements',
          2 => 'Cart abandonment reminders',
        ),
      ),
      1 => 
      array (
        'key' => 'ut',
        'name' => 'Utility',
        'items' => 
        array (
          0 => 'Follow-ups on customer actions or requests',
          1 => 'Opt-in confirmations',
          2 => 'Account updates and alerts, like payment reminders',
          3 => 'Feedback surveys',
        ),
      ),
      2 => 
      array (
        'key' => 'au',
        'name' => 'Authentication',
        'items' => 
        array (
          0 => 'One-time passcodes to verify users',
          1 => 'Login, account recovery, payment and integrity checks',
        ),
      ),
      3 => 
      array (
        'key' => 'sv',
        'name' => 'Service',
        'items' => 
        array (
          0 => 'Personalized customer conversations',
          1 => 'Order assistance',
          2 => 'Proactive issue resolution',
          3 => 'Interactive product recommendations',
        ),
      ),
    ),
  ),
  'calculator' => 
  array (
    'title' => 'Estimate your WhatsApp cost',
    'subtitle' => 'Enter your expected monthly conversations per category to see your estimated monthly and yearly cost',
    'rates' => 
    array (
      'mk' => 616,
      'ut' => 375,
      'au' => 375,
      'sv' => 375,
    ),
    'fees' => 
    array (
      'starter_mau' => 3000,
      'starter_fee' => 1499000,
      'pro_mau' => 15000,
      'pro_fee' => 4499000,
    ),
  ),
  'cta' => 
  array (
    'title' => 'Ready to see how your team would use it?',
    'subtitle' => 'Book a working session with our solution team. We\'ll map your use cases to the right tier and deployment',
    'primary_btn' => 
    array (
      'text' => 'Book a working session',
      'url' => '/book-demo',
    ),
    'secondary_btn' => 
    array (
      'text' => 'Contact sales',
      'url' => '#whatsapp',
    ),
  ),
);
    }
}
