<?php

namespace Database\Seeders;

use App\Models\CptEntry;
use App\Models\Form;
use App\Models\FormField;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\SeoMeta;
use App\Models\StringTranslation;
use App\Models\StringTranslationKey;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Plugins\KouventaPages\Models\KouventaPage;

class KouventaQcIndoSyncSeeder extends Seeder
{
    public function run(): void
    {
        $this->syncPagesSeo();
        $this->syncPageBlocks();
        $this->syncKouventaPages();
        $this->syncTestimonials();
        $this->syncForms();
        $this->syncStringTranslations();

        Cache::forget('translations.en');
        Cache::forget('translations.id');
        Cache::flush();

        $this->command?->info('Kouventa QC Indonesian wording sync completed cleanly.');
    }

    protected function syncPagesSeo(): void
    {
        $pagesSeo = [
            'home' => [
                'slug' => 'home',
                'title' => 'Adopsi AI yang Tepat — Kouventa Enterprise AI & Customer Engagement',
                'meta_title' => 'Kouventa — Adopsi AI yang Tepat untuk Pelanggan & Tim Anda',
                'meta_description' => 'Maksimalkan berbagai proses bisnis dengan satu platform AI enterprise dan omnichannel customer engagement yang bekerja sesuai kebijakan perusahaan.',
            ],
            'about' => [
                'slug' => 'about',
                'title' => 'Tentang Kouventa',
                'meta_title' => 'Tentang Kouventa — Dari Komunikasi Bisnis Menuju Enterprise AI',
                'meta_description' => 'Kenali perjalanan Kouventa dari solusi customer engagement all-in-one hingga menjadi platform Generative AI & Agentic AI enterprise oleh PT Helios Informatika Nusantara.',
            ],
            'blog' => [
                'slug' => 'blog',
                'title' => 'Blog & Insight AI Enterprise',
                'meta_title' => 'Blog Kouventa — Artikel & Wawasan AI Enterprise serta WhatsApp Business',
                'meta_description' => 'Jelajahi artikel terbaru seputar Agentic AI, Generative AI perusahaan, otomasi WhatsApp Business API, dan strategi customer engagement.',
            ],
            'book-demo' => [
                'slug' => 'book-demo',
                'title' => 'Jadwalkan Demo Kouventa',
                'meta_title' => 'Jadwalkan Demo — Konsultasi AI Enterprise & WhatsApp Business Kouventa',
                'meta_description' => 'Hubungi tim solusi Kouventa untuk demo langsung dan konsultasi kebutuhan AI enterprise maupun platform customer engagement.',
            ],
            'terms-conditions' => [
                'slug' => 'terms-conditions',
                'title' => 'Syarat & Ketentuan',
                'meta_title' => 'Syarat & Ketentuan — Kouventa',
                'meta_description' => 'Ketentuan layanan penggunaan platform Artificial Intelligence, Customer Engagement, dan solusi enterprise Kouventa.',
            ],
            'privacy-policy' => [
                'slug' => 'privacy-policy',
                'title' => 'Kebijakan Privasi',
                'meta_title' => 'Kebijakan Privasi — Kouventa',
                'meta_description' => 'Kebijakan privasi Kouventa mengenai pengelolaan data pribadi, keamanan informasi, dan penggunaan kanal komunikasi resmi.',
            ],
        ];

        foreach ($pagesSeo as $slug => $idTrans) {
            $page = Page::where('slug', $slug)->first();
            if (! $page) continue;

            $seoTitle = $idTrans['meta_title'] ?? $idTrans['title'];
            $seoDesc = $idTrans['meta_description'] ?? '';

            $translations = is_array($page->translations) ? $page->translations : [];
            $existingId = is_array($translations['id'] ?? null) ? $translations['id'] : [];
            $translations['id'] = array_merge($existingId, $idTrans, [
                'seo' => [
                    'title' => $seoTitle,
                    'description' => $seoDesc,
                    'meta_title' => $seoTitle,
                    'meta_description' => $seoDesc,
                ],
            ]);
            $page->translations = $translations;
            $page->save();

            SeoMeta::updateOrCreate(
                [
                    'seoable_type' => Page::class,
                    'seoable_id' => $page->id,
                    'locale' => 'id',
                ],
                [
                    'title' => $seoTitle,
                    'description' => $seoDesc,
                    'og_title' => $seoTitle,
                    'og_description' => $seoDesc,
                ]
            );
        }
    }

    protected function syncPageBlocks(): void
    {
        $blocksByPage = [
            'home' => [
                'hero_title' => [
                    'prefix' => 'Adopsi AI',
                    'main' => 'yang Tepat',
                ],
                'hero_subtitle' => 'Untuk Pelanggan dan Tim Anda
Maksimalkan berbagai proses bisnis dengan satu platform AI enterprise yang bekerja sesuai kebijakan perusahaan.',
                'hero_cta' => [
                    'text' => 'Temukan Potensi AI untuk Bisnis',
                    'url' => '#pick-team',
                    'target' => '_self',
                ],
                'paths_title' => [
                    'prefix' => '',
                    'main' => 'Temukan Solusi yang Tepat untuk Bisnis Anda',
                ],
                'path1_badge' => 'AI UNTUK TIM INTERNAL',
                'path1_title' => [
                    'prefix' => 'Optimalkan Pekerjaan',
                    'main' => 'Tim Anda',
                ],
                'path1_desc' => 'Akses informasi perusahaan lebih cepat dan otomatisasikan tugas rutin dengan agen AI, agar tim makin produktif dan fokus pada pekerjaan penting.',
                'path1_button' => [
                    'text' => 'Kenali Solusinya',
                    'url' => '/product/ai',
                    'target' => '_self',
                ],
                'path2_badge' => 'AI UNTUK PELANGGAN',
                'path2_title' => [
                    'prefix' => 'Tingkatkan Kualitas',
                    'main' => 'Interaksi Pelanggan',
                ],
                'path2_desc' => 'Otomatiskan respons pelanggan di WhatsApp, Instagram, Facebook, dan Live Chat, serta alihkan percakapan ke tim Anda saat diperlukan.',
                'path2_button' => [
                    'text' => 'Kenali Solusinya',
                    'url' => '/product/customer-engagement',
                    'target' => '_self',
                ],
                'industries_title' => 'Terbukti di berbagai industri',
                'teams_title' => 'Lihat Bagaimana AI Mendukung Setiap Tim',
                'why_title' => [
                    'prefix' => 'Solusi AI Andal',
                    'main' => 'untuk Kebutuhan Enterprise',
                ],
                'partners_title' => 'Mitra Teknologi',
                'customers_title' => 'Dipilih oleh Berbagai Bisnis',
                'results_title' => 'Kata Mereka tentang Kouventa',
                'cta_title' => 'Maksimalkan Potensi AI untuk Bisnis Anda',
                'cta_subtitle' => 'Jadwalkan demo dan temukan bagaimana Kouventa dapat diterapkan sesuai kebutuhan bisnis Anda.',
                'cta_demo_button' => [
                    'text' => 'Jadwalkan Demo',
                    'url' => '/book-demo',
                    'target' => '_self',
                ],
                'cta_pricing_button' => [
                    'text' => 'Lihat Harga',
                    'url' => '/pricing/ai',
                    'target' => '_self',
                ],
                'videos_title' => 'Kenali Kouventa Lebih Dekat',
            ],
            'about' => [
                'hero_badge' => 'TENTANG KAMI',
                'hero_title' => [
                    'prefix' => 'Dari Komunikasi Bisnis',
                    'main' => 'Menuju Enterprise AI',
                ],
                'values_badge' => 'NILAI KAMI',
                'values_list' => [
                    [
                        'title' => 'Agile',
                        'description' => 'Kami mengutamakan kolaborasi, respons yang cepat, dan solusi yang benar-benar dapat dijalankan untuk mendorong inovasi serta melampaui ekspektasi para pemangku kepentingan.',
                        'icon' => '',
                    ],
                    [
                        'title' => 'Adaptive',
                        'description' => 'Kami tumbuh dengan kemampuan untuk beradaptasi, membangun solusi yang selaras dengan kebutuhan yang terus berkembang. Perjalanan kami didorong oleh semangat untuk terus berubah, berkembang, dan berinovasi.',
                        'icon' => '',
                    ],
                    [
                        'title' => 'AI Friendly',
                        'description' => 'Kami menghadirkan inovasi yang ramah AI dengan memanfaatkan teknologi untuk meningkatkan pengalaman pelanggan dan menciptakan interaksi yang relevan, bermakna, dan siap menghadapi masa depan.',
                        'icon' => '',
                    ],
                ],
                'history_title' => 'Perjalanan Kami',
                'history_timeline' => [
                    [
                        'year' => '2014',
                        'title' => 'Awal Pendirian',
                        'description' => 'PT Helios Informatika Nusantara (Helios) didirikan pada tahun 2014 sebagai Value Added Distributor (VAD) di bidang IT. Sebagai bagian dari CTI Group, Helios bekerja sama dengan berbagai perusahaan IT global terkemuka untuk menghadirkan teknologi inovatif dan terdepan bagi para pelanggan.',
                        'image' => 'images/about-milestone-office.webp',
                    ],
                    [
                        'year' => '2021',
                        'title' => 'Menyambut Era Digital',
                        'description' => 'Kami menghadirkan Kouventa sebagai solusi Customer Engagement all-in-one untuk membantu bisnis menjaga sekaligus meningkatkan interaksi dengan pelanggan. Kami juga berkomitmen mendukung pelanggan yang ingin memaksimalkan pemanfaatan teknologi seperti Generative AI dan integrasi API.',
                        'image' => 'images/about-milestone-planning.webp',
                    ],
                    [
                        'year' => '2022',
                        'title' => 'Mendorong Solusi Generative AI',
                        'description' => 'Kouventa menghadirkan AI Company Wikipedia, solusi berbasis Generative AI yang dirancang untuk menjawab kebutuhan perusahaan dalam mengadopsi AI secara lebih canggih di lingkungan operasional yang kompleks.',
                        'image' => 'images/about-milestone-genai.webp',
                    ],
                    [
                        'year' => '2026',
                        'title' => 'Agentic AI',
                        'description' => 'Kouventa meluncurkan AI Task Force, solusi Agentic AI yang memungkinkan agen cerdas untuk menganalisis, merencanakan, dan menjalankan tindakan di berbagai aplikasi perusahaan guna mengotomatiskan proses bisnis secara menyeluruh.',
                        'image' => 'images/about-milestone-agentic.webp',
                    ],
                ],
            ],
            'blog' => [
                'hero_badge' => 'Blog',
                'hero_title' => [
                    'prefix' => 'Jelajahi Artikel Terbaru',
                    'main' => 'di Blog Kami.',
                ],
            ],
            'book-demo' => [
                'hero_title' => [
                    'prefix' => 'Hubungi',
                    'main' => 'Kami',
                ],
                'hero_badge' => 'Nikmati free trial 30 hari',
                'location_title' => 'Lokasi',
                'location_text' => 'Centennial Tower, Lantai 12, Jl. Jend. Gatot Subroto Kav. 24-25, Jakarta',
                'phone_title' => 'Telepon',
                'phone_number' => '+62 8118 4968 89',
                'email_title' => 'Email',
                'email_address' => 'kouventa@helios.id',
            ],
        ];

        foreach ($blocksByPage as $pageSlug => $blocks) {
            $page = Page::where('slug', $pageSlug)->first();
            if (! $page) continue;

            foreach ($blocks as $blockName => $idValue) {
                $block = PageBlock::where('page_id', $page->id)->where('name', $blockName)->first();
                if (! $block) continue;

                $idEncoded = is_array($idValue) ? json_encode($idValue, JSON_UNESCAPED_UNICODE) : $idValue;
                $translations = is_array($block->translations) ? $block->translations : [];
                $translations['id'] = ['value' => $idEncoded];
                $block->translations = $translations;
                $block->save();
            }
        }
    }

    protected function syncKouventaPages(): void
    {
        if (! class_exists(KouventaPage::class)) return;

        $kpData = [
            'product/ai' => [
                'title' => 'Artificial Intelligence',
                'sections' => [
                    'hero' => [
                        'subnav' => [
                            'label' => 'Produk',
                            'ai_label' => 'Artificial Intelligence',
                            'ce_label' => 'Customer Engagement',
                        ],
                        'title' => [
                            'prefix' => 'Semua Kebutuhan AI',
                            'main' => 'dalam Satu Platform',
                        ],
                        'subtitle' => 'Bangun agen AI dengan mudah untuk menangani berbagai kebutuhan bisnis, dengan kendali dan penggunaan yang tetap terukur.',
                        'primary_cta' => [
                            'text' => 'Jadwalkan Demo',
                            'url' => '/book-demo',
                        ],
                        'secondary_cta' => [
                            'text' => 'Jelajahi Produk',
                            'url' => '#ai-products',
                        ],
                    ],
                    'challenges' => [
                        'title' => [
                            'prefix' => 'Makin Banyak AI,',
                            'main' => 'Makin Sulit Dikelola',
                        ],
                        'cards' => [
                            [
                                'id' => 'scattered',
                                'title' => 'Tools AI Tersebar di Berbagai Tim',
                                'desc' => 'Setiap tim menggunakan tools AI yang berbeda, membuat penggunaan AI tersebar dan sulit dikelola secara terpusat.',
                            ],
                            [
                                'id' => 'control',
                                'title' => 'Penggunaan AI di Luar Kendali',
                                'desc' => 'Tanpa pengelolaan terpusat, perusahaan kesulitan mengawasi bagaimana AI digunakan dan memastikan keamanan data perusahaan.',
                            ],
                            [
                                'id' => 'billing',
                                'title' => 'Biaya AI Makin Sulit Dikontrol',
                                'desc' => 'Langganan AI yang beragam membuat perusahaan kesulitan untuk memantau pemakaian AI dari tiap tim, mengelola langganan AI, dan mengendalikan pengeluaran.',
                            ],
                        ],
                    ],
                    'journey' => [
                        'title' => [
                            'prefix' => 'Satu AI,',
                            'main' => 'dari Analisis hingga Eksekusi',
                        ],
                        'subtitle' => 'Kouventa AI membantu bisnis memaksimalkan potensi AI, mulai dari menjawab pertanyaan, menggali insight, hingga menjalankan proses bisnis secara otomatis di berbagai sistem yang terhubung.',
                        'stages' => [
                            [
                                'id' => 'answer',
                                'number' => '01',
                                'name' => 'Jawab',
                                'headline' => 'Jawaban Cepat & Tepat dari Informasi Perusahaan',
                                'sub' => 'Kouventa AI mengubah dokumen dan informasi perusahaan menjadi asisten AI yang memberikan jawaban cepat dan akurat bagi pelanggan maupun karyawan, tanpa perlu menelusuri dokumen atau menunggu bantuan tim lain.',
                                'cta' => [
                                    'text' => 'Lihat Produk untuk Menjawab',
                                    'default_product' => 'wiki',
                                ],
                            ],
                            [
                                'id' => 'analyze',
                                'number' => '02',
                                'name' => 'Analisis',
                                'headline' => 'Ubah Data Jadi Insight untuk Keputusan Lebih Tepat',
                                'sub' => 'Tak hanya menjawab pertanyaan, Kouventa AI juga menganalisis data bisnis dan percakapan untuk menemukan pola, mengidentifikasi risiko dan peluang, serta merekomendasikan langkah berikutnya.',
                                'cta' => [
                                    'text' => 'Lihat Produk untuk Analisis',
                                    'default_product' => 'taskforce',
                                ],
                            ],
                            [
                                'id' => 'execute',
                                'number' => '03',
                                'name' => 'Eksekusi',
                                'headline' => 'AI Siap Bertindak, Persetujuan Tetap di Tangan Anda',
                                'sub' => 'Setelah rekomendasi disetujui, agen Kouventa AI dapat menyusun langkah dan menjalankan tugas di berbagai sistem yang terhubung, sehingga hasil analisis dapat langsung ditindaklanjuti.',
                                'cta' => [
                                    'text' => 'Lihat Produk untuk Eksekusi',
                                    'default_product' => 'taskforce',
                                ],
                            ],
                        ],
                    ],
                    'products' => [
                        'title' => 'Maksimalkan AI, Pertahankan Kendali Anda',
                        'items' => [
                            'wiki' => [
                                'name' => 'AI Company Wikipedia',
                                'tag' => 'Asisten Pengetahuan',
                                'headline' => 'Chatbot AI yang memahami konteks pertanyaan dan memberikan jawaban cepat serta akurat dalam hitungan detik, berdasarkan informasi perusahaan, situs web, database, dan berbagai sumber data yang terhubung.',
                                'features' => [
                                    [
                                        'title' => 'Jawaban Cepat & Akurat',
                                        'desc' => 'Ajukan pertanyaan dan dapatkan informasi yang tepat dan cepat.',
                                    ],
                                    [
                                        'title' => 'Referensi yang Jelas',
                                        'desc' => 'Setiap jawaban dilengkapi referensi sumber agar informasinya mudah diverifikasi.',
                                    ],
                                    [
                                        'title' => '19+ Format Sumber Data',
                                        'desc' => 'Telusuri informasi dari berbagai sumber data seperti dokumen, database, situs web, hingga sistem bisnis.',
                                    ],
                                    [
                                        'title' => 'Pengalihan Percakapan yang Mudah ke Tim Anda',
                                        'desc' => 'Teruskan percakapan kepada agen manusia saat diperlukan, tanpa mengganggu alur layanan.',
                                    ],
                                ],
                            ],
                            'taskforce' => [
                                'name' => 'AI Task Force',
                                'tag' => 'Solusi Agentic AI',
                                'headline' => 'Solusi Agentic AI yang dapat memahami tujuan bisnis Anda dan dapat menjalankan workflow di berbagai sistem yang terhubung. Agen AI mampu menganalisis tugas, menentukan langkah yang tepat, dan meminta persetujuan Anda sebelum melakukan tugas yang penting.',
                                'features' => [
                                    [
                                        'title' => 'Otomatisasi Proses secara Keseluruhan',
                                        'desc' => 'Otomatiskan berbagai proses bisnis di beberapa sistem sekaligus.',
                                    ],
                                    [
                                        'title' => 'Analisis Sesuai Konteks',
                                        'desc' => 'Analisis data dan konteks untuk menentukan langkah yang paling tepat.',
                                    ],
                                    [
                                        'title' => 'Agen AI yang Saling Bekerja Sama',
                                        'desc' => 'Berbagai agen AI dengan keahlian khusus dapat bekerja sama menyelesaikan tugas kompleks.',
                                    ],
                                    [
                                        'title' => 'Konektor MCP',
                                        'desc' => 'Jalankan berbagai tindakan langsung melalui sistem ERP, CRM, OMS, HRIS, dan lainnya.',
                                    ],
                                    [
                                        'title' => 'Persetujuan Sebelum Eksekusi',
                                        'desc' => 'Tinjau dan setujui tindakan penting sebelum agen AI menjalankannya.',
                                    ],
                                ],
                            ],
                            'playground' => [
                                'name' => 'Chat Playground',
                                'tag' => 'Dapat digunakan bersama AI Company Wikipedia dan AI Task Force',
                                'headline' => 'Chat Playground adalah workspace yang dapat dikontrol untuk chat dengan AI Company Wikipedia, serta menjalankan dan memantau agen AI Task Force secara aman, efisien, dan sesuai dengan kebijakan serta batasan yang ditetapkan perusahaan.',
                                'features' => [
                                    [
                                        'title' => 'Jalankan Alur Kerja Agen AI',
                                        'desc' => 'Analisis informasi, jalankan tindakan, dan dapatkan hasil melalui tools yang sudah digunakan, seperti email, Slack, dashboard, dan lainnya.',
                                    ],
                                    [
                                        'title' => 'Runner & Agen AI Tetap dalam Kendali',
                                        'desc' => 'Gunakan runner dan agen AI yang telah mendapat persetujuan administrator.',
                                    ],
                                    [
                                        'title' => 'Akses Sesuai Peran & Struktur Organisasi',
                                        'desc' => 'Atur akses pengguna berdasarkan peran, hierarki, dan departemen agar setiap orang mendapatkan hak akses yang tepat.',
                                    ],
                                    [
                                        'title' => 'Pantau Penggunaan & Anggaran',
                                        'desc' => 'Pantau penggunaan dan biaya secara real-time, lengkap dengan anggaran per pengguna, batas pemakaian, dan peringatan saat penggunaan melebihi batas.',
                                    ],
                                ],
                            ],
                            'workflow' => [
                                'name' => 'TaskO',
                                'tag' => 'Bagian dari AI Task Force',
                                'badge' => 'SEGERA HADIR',
                                'headline' => 'TaskO (Task Automation) memudahkan perusahaan merancang dan mengotomatiskan proses bisnis dengan menghubungkan tugas, agen AI, sistem, dan data tanpa perlu coding yang rumit.',
                                'features' => [
                                    [
                                        'title' => 'Rancang Alur Kerja Secara Visual',
                                        'desc' => 'Susun alur kerja dengan mudah melalui fitur drag-and-drop, menggunakan blok dan konektor yang siap digunakan.',
                                    ],
                                    [
                                        'title' => 'Bangun Agen AI Tanpa Coding',
                                        'desc' => 'Atur peran, cara kerja, dan batasan agen AI, lalu uji kemampuannya melalui berbagai skenario.',
                                    ],
                                    [
                                        'title' => 'Hubungkan Sistem & Data',
                                        'desc' => 'Integrasikan database, API, aplikasi SaaS, dan berbagai sistem perusahaan dalam satu alur kerja.',
                                    ],
                                    [
                                        'title' => 'Guardrails & Persetujuan',
                                        'desc' => 'Tambahkan validasi, persetujuan manusia, dan kebijakan untuk memastikan setiap proses berjalan aman dan sesuai ketentuan.',
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'governance' => [
                        'title' => 'Kendalikan Penggunaan AI di Perusahaan Anda',
                        'cards' => [
                            [
                                'id' => 'guardrails',
                                'title' => 'AI Guardrails',
                                'desc' => 'Tetapkan batasan mengenai informasi yang dapat diakses dan diproses, respons yang diberikan, serta tindakan yang boleh dijalankan AI, termasuk penyamaran data pribadi sensitif (PII Masking).',
                            ],
                            [
                                'id' => 'rbac',
                                'title' => 'Akses AI Berdasarkan Peran',
                                'desc' => 'Atur akses terhadap fitur dan sumber daya AI berdasarkan peran pengguna, struktur organisasi, dan hak akses yang ditetapkan.',
                            ],
                            [
                                'id' => 'analytics',
                                'title' => 'Analitik Penggunaan AI',
                                'desc' => 'Pantau aktivitas dan penggunaan AI untuk memahami tingkat adopsi, pola penggunaan, serta konsumsi sumber daya.',
                            ],
                            [
                                'id' => 'learning',
                                'title' => 'Peningkatan Kualitas AI',
                                'desc' => 'Manfaatkan masukan dan koreksi untuk terus meningkatkan kualitas respons dan kinerja AI.',
                            ],
                            [
                                'id' => 'audit',
                                'title' => 'Pencatatan Log Audit',
                                'desc' => 'Catat aktivitas pengguna, akses, tindakan, dan hasil eksekusi agar setiap proses mudah ditelusuri dan diawasi.',
                            ],
                            [
                                'id' => 'change_mgmt',
                                'title' => 'Pengelolaan Sumber Pengetahuan AI',
                                'desc' => 'Pastikan setiap perubahan pada sumber pengetahuan AI melalui proses peninjauan dan persetujuan sebelum diterapkan.',
                            ],
                        ],
                    ],
                    'why' => [
                        'title' => [
                            'prefix' => 'Atasi Tantangan dalam',
                            'main' => 'Mengadopsi AI',
                        ],
                        'cards' => [
                            [
                                'id' => 'multi_model',
                                'title' => 'AI Multi-Model',
                                'desc' => 'Akses berbagai model AI dan pilih yang paling sesuai untuk setiap kebutuhan bisnis, semuanya melalui satu platform.',
                                'badge' => 'Mengatasi tools AI yang tersebar',
                            ],
                            [
                                'id' => 'controlled',
                                'title' => 'AI yang Terkontrol',
                                'desc' => 'Kendalikan cara AI bekerja dalam berbagai proses bisnis melalui pengaturan hak akses, alur kerja, dan aturan eksekusi yang jelas.',
                                'badge' => 'Mengatasi keterbatasan kendali',
                            ],
                            [
                                'id' => 'secure',
                                'title' => 'AI yang Aman',
                                'desc' => 'Lindungi pemrosesan dan implementasi AI dengan fitur keamanan seperti penyamaran data pribadi (PII), sehingga informasi sensitif perusahaan tetap dalam kendali Anda.',
                                'badge' => 'Mengatasi keterbatasan kendali',
                            ],
                            [
                                'id' => 'budget',
                                'title' => 'Pengaturan Budget',
                                'desc' => 'Pantau dan kendalikan penggunaan serta biaya AI melalui pengaturan anggaran per pengguna, batas pemakaian, dan notifikasi saat penggunaan melebihi batas.',
                                'badge' => 'Mengatasi kesulitan pengelolaan biaya',
                            ],
                        ],
                    ],
                    'cta' => [
                        'title' => 'Satu Platform untuk Berbagai Kebutuhan AI Organisasi Anda',
                        'primary_cta' => [
                            'text' => 'Jadwalkan Demo',
                            'url' => '/book-demo',
                        ],
                        'secondary_cta' => [
                            'text' => 'Lihat Harga',
                            'url' => '/pricing/ai',
                        ],
                    ],
                    'seo' => [
                        'meta_title' => 'Platform Enterprise AI — Artificial Intelligence | Kouventa',
                        'meta_description' => 'Bangun agen AI dengan mudah untuk berbagai kebutuhan bisnis dengan AI Company Wikipedia, AI Task Force, Chat Playground, dan TaskO dalam satu platform terkontrol.',
                        'keywords' => 'enterprise AI platform, AI agent indonesia, AI Company Wikipedia, AI Task Force, Chat Playground, TaskO',
                        'canonical_url' => '',
                    ],
                ],
            ],
            'product/customer-engagement' => [
                'title' => 'Customer Engagement',
                'sections' => [
                    'hero' => [
                        'subnav' => [
                            'label' => 'Produk',
                            'ai_label' => 'Artificial Intelligence',
                            'ce_label' => 'Customer Engagement',
                        ],
                        'eyebrow' => 'Official Meta Business Solution Provider',
                        'title' => [
                            'prefix' => 'Berinteraksi Lebih Mudah',
                            'main' => 'dengan Pelanggan di Setiap Kanal',
                        ],
                        'subtitle' => 'Jangkau lebih banyak pelanggan, berikan respons cepat, dan kelola percakapan tanpa hambatan melalui WhatsApp dan berbagai kanal lainnya.',
                        'primary_cta' => [
                            'text' => 'Jadwalkan Demo',
                            'url' => '/book-demo',
                        ],
                        'mockup' => [
                            'header_title' => 'Kouventa',
                            'header_subtitle' => 'Interactions › Chat',
                            'all_channels' => 'Semua kanal',
                            'profile_label' => 'Satu profil, dua kanal',
                            'summarize_btn' => 'Ringkas',
                            'chat_m1' => 'Halo! Weekend Sale masih berlaku?',
                            'chat_m2' => 'Masih, sampai Minggu! Mau akses awal lewat WhatsApp?',
                            'chat_divider' => 'Esok hari · kampanye WhatsApp',
                            'chat_m3_badge' => 'WEEKEND SALE',
                            'chat_m3_text' => 'Halo Rina, akses awal Anda sudah dibuka: diskon 30% sampai Minggu.',
                            'chat_m4' => 'Ukuran M masih ada?',
                            'chat_m5' => 'Ukuran M masih tersedia. Sudah saya simpankan untuk Anda.',
                            'input_placeholder' => 'Balas di WhatsApp…',
                            'send_btn' => 'Kirim',
                        ],
                    ],
                    'challenges' => [
                        'title' => [
                            'prefix' => 'Pesan Terlewat,',
                            'main' => 'Peluang Penjualan Ikut Hilang',
                        ],
                        'cards' => [
                            [
                                'id' => 'wait',
                                'title' => 'Respons Lambat, Pelanggan Menunggu',
                                'desc' => 'Saat pertanyaan pelanggan terus berdatangan, tim sering kewalahan memberikan respons dengan cepat. Padahal, pelanggan mengharapkan jawaban dalam hitungan menit, bahkan di luar jam kerja.',
                            ],
                            [
                                'id' => 'reach',
                                'title' => 'Promosi Belum Tepat Sasaran',
                                'desc' => 'Pengiriman promosi secara manual membuat jangkauan pelanggan terbatas. Perusahaan juga kesulitan untuk mengetahui siapa saja yang sudah menerima, membaca, atau merespons pesan.',
                            ],
                            [
                                'id' => 'scattered',
                                'title' => 'Percakapan Tersebar di Berbagai Kanal',
                                'desc' => 'Pesan dari WhatsApp, Instagram, Facebook, dan Live Chat tersebar di berbagai tempat, membuat riwayat percakapan sulit dilacak.',
                            ],
                        ],
                    ],
                    'journey' => [
                        'title' => [
                            'prefix' => 'Ubah Setiap Interaksi',
                            'main' => 'Jadi Peluang.',
                        ],
                        'subtitle' => 'Dari interaksi pertama hingga layanan setelah penjualan, temukan solusi Kouventa untuk setiap tahap perjalanan pelanggan.',
                        'customer_badge' => 'Pelanggan Anda',
                        'see_products_btn' => 'Lihat Produk Terkait untuk',
                        'stages' => [
                            [
                                'number' => '01',
                                'name' => 'Prospecting',
                                'headline' => 'Ubah Prospek Jadi Pelanggan.',
                                'sub' => 'Jangkau calon pelanggan melalui kampanye yang tepat sasaran di berbagai kanal dan bangun interaksi sejak pertama kali menghubungi pelanggan.',
                                'defaultTool' => 'broadcast',
                                'tools' => [
                                    'broadcast' => 'Jangkau lebih banyak prospek dalam skala besar',
                                    'chatbot' => 'Respons prospek secara instan',
                                    'omni' => 'Terhubung di semua kanal',
                                ],
                            ],
                            [
                                'number' => '02',
                                'name' => 'Onboarding',
                                'headline' => 'Permudah Proses Pendaftaran Pelanggan.',
                                'sub' => 'Bantu pelanggan baru menyelesaikan registrasi, verifikasi, dan pengisian data diri secara langsung melalui chat.',
                                'defaultTool' => 'flows',
                                'tools' => [
                                    'flows' => 'Registrasi dan pengisian data yang simpel',
                                    'auth' => 'Verifikasi identitas dengan aman',
                                    'integration' => 'Sebagai Utility Messages: update onboarding tepat waktu',
                                    'chatbot' => 'Pandu dan jawab pertanyaan',
                                    'omni' => 'Satu percakapan, semua kanal',
                                ],
                            ],
                            [
                                'number' => '03',
                                'name' => 'Upselling',
                                'headline' => 'Maksimalkan Peluang dari Setiap Pelanggan.',
                                'sub' => 'Tingkatkan peluang penjualan dengan penawaran relevan dan rekomendasi personal berdasarkan minat pelanggan.',
                                'defaultTool' => 'broadcast',
                                'tools' => [
                                    'broadcast' => 'Jangkau pelanggan dengan penawaran yang relevan',
                                    'chatbot' => 'Rekomendasikan produk, tingkatkan interaksi',
                                ],
                            ],
                            [
                                'number' => '04',
                                'name' => 'Support',
                                'headline' => 'Layanan Pelanggan Lebih Cepat, Kapan Pun Dibutuhkan.',
                                'sub' => 'Bantu pelanggan menemukan jawaban, mengatasi kendala yang ditemui, dan terhubung dengan tim Anda secara praktis.',
                                'defaultTool' => 'chatbot',
                                'tools' => [
                                    'chatbot' => 'Jawab pertanyaan secara instan',
                                    'omni' => 'Layani pelanggan di kanal apa pun',
                                ],
                            ],
                        ],
                    ],
                    'products' => [
                        'title' => [
                            'prefix' => 'Satu Platform,',
                            'main' => 'Semua Percakapan Bisa Terkelola',
                        ],
                        'pill_highlighted' => 'Sorotan: Peran setiap produk dalam tahap',
                        'btn_show_all' => 'Tampilkan Semua Produk',
                        'hint_pick_stage' => 'Pilih tahap perjalanan pelanggan di atas untuk melihat produk yang mendukung',
                        'items' => [
                            'auth' => [
                                'id' => 'auth',
                                'name' => 'Authentication',
                                'tag' => 'Verifikasi OTP yang aman',
                                'headline' => 'Amankan setiap proses login.',
                                'desc' => 'Verifikasi pengguna melalui kode OTP yang dikirim langsung ke WhatsApp.',
                                'bullets' => [
                                    'Verifikasi cepat dan aman',
                                    'Autentikasi OTP saat login',
                                    'Perlindungan dari akses yang tanpa izin',
                                ],
                                'alt' => 'Ilustrasi animasi: kode OTP dikirim ke WhatsApp dan pengguna terverifikasi',
                            ],
                            'broadcast' => [
                                'id' => 'broadcast',
                                'name' => 'Broadcasting',
                                'tag' => 'Kampanye promosi dalam skala besar',
                                'headline' => 'Jangkau lebih banyak pelanggan.',
                                'desc' => 'Kirim promosi, kampanye, dan permintaan feedback melalui WhatsApp dalam skala besar.',
                                'bullets' => [
                                    'Jadwalkan pengiriman pesan untuk promosi',
                                    'Pantau performa melalui laporan dan analitik',
                                    'Perluas jangkauan kampanye dan tingkatkan brand awareness',
                                ],
                                'alt' => 'Ilustrasi animasi: satu promo dikirim ke banyak pelanggan dan laporan kampanye terisi',
                            ],
                            'chatbot' => [
                                'id' => 'chatbot',
                                'name' => 'Chatbot',
                                'tag' => 'Jawab pertanyaan pelanggan dengan cepat',
                                'headline' => 'Layanan pelanggan responsif 24/7.',
                                'desc' => 'Chatbot berbasis aturan dan AI menjawab pertanyaan secara otomatis serta meneruskan percakapan ke tim support jika diperlukan.',
                                'bullets' => [
                                    'Percepat respons untuk membalas pesan pelanggan',
                                    'Layani pelanggan 24/7',
                                    'Otomatiskan pembuatan tiket support',
                                ],
                                'alt' => 'Ilustrasi animasi: chatbot menyapa pelanggan lalu meneruskan percakapan ke agen layanan',
                            ],
                            'integration' => [
                                'id' => 'integration',
                                'name' => 'Cross Platform Integration',
                                'tag' => 'Update otomatis dari sistem bisnis',
                                'headline' => 'Kirim notifikasi bisnis secara otomatis.',
                                'desc' => 'Sampaikan pengingat, konfirmasi pesanan, informasi pengiriman, dan janji temu melalui WhatsApp.',
                                'bullets' => [
                                    'Notifikasi otomatis berdasarkan aktivitas bisnis',
                                    'Template pesan personal siap pakai',
                                    'Update pelanggan secara real-time',
                                ],
                                'alt' => 'Ilustrasi animasi: aktivitas di sistem bisnis memicu notifikasi WhatsApp otomatis',
                            ],
                            'flows' => [
                                'id' => 'flows',
                                'name' => 'WhatsApp Flows',
                                'tag' => 'Formulir dalam chat WhatsApp',
                                'headline' => 'Kumpulkan data langsung melalui WhatsApp.',
                                'desc' => 'Pelanggan dapat mengisi formulir interaktif tanpa meninggalkan WhatsApp.',
                                'bullets' => [
                                    'Tanpa perlu aplikasi atau website tambahan',
                                    'Formulir sesuai kebutuhan bisnis',
                                    'Pengumpulan data lebih praktis dan efisien',
                                ],
                                'alt' => 'Ilustrasi animasi: pelanggan mengisi formulir registrasi di dalam WhatsApp',
                            ],
                            'omni' => [
                                'id' => 'omni',
                                'name' => 'Omnichannel',
                                'tag' => 'Layani pelanggan di berbagai kanal',
                                'headline' => 'Kelola semua percakapan dalam satu platform.',
                                'desc' => 'Satukan chat, DM, dan komentar dari WhatsApp, Instagram, Facebook, serta Live Chat dalam satu inbox terpusat.',
                                'bullets' => [
                                    'Satu inbox untuk semua kanal komunikasi',
                                    'Pantau performa agen dan pencapaian SLA',
                                    'Ukur kepuasan pelanggan melalui CSAT',
                                ],
                                'alt' => 'Ilustrasi animasi: pesan dari empat kanal masuk ke satu inbox terpusat',
                            ],
                        ],
                    ],
                    'platform_control' => [
                        'title' => 'Kelola Setiap Percakapan dengan Mudah.',
                        'cards' => [
                            [
                                'id' => 'supervisor',
                                'title' => 'Mode Supervisor',
                                'desc' => 'Supervisor dapat memantau percakapan seluruh tim, sementara agen hanya mengakses percakapan yang menjadi tanggung jawabnya.',
                            ],
                            [
                                'id' => 'multi_account',
                                'title' => 'Multi-Account',
                                'desc' => 'Kelola berbagai akun dan nomor bisnis dalam satu platform.',
                            ],
                            [
                                'id' => 'role_access',
                                'title' => 'Akses Berbasis Peran',
                                'desc' => 'Atur akses ke modul, fitur, dan akun sesuai peran serta hak akses pengguna.',
                            ],
                            [
                                'id' => 'history',
                                'title' => 'Riwayat Percakapan',
                                'desc' => 'Setiap percakapan tersimpan agar mudah dipantau.',
                            ],
                            [
                                'id' => 'ticketing',
                                'title' => 'Tiket Layanan Otomatis',
                                'desc' => 'Tiket layanan otomatis dibuat ketika pelanggan membutuhkan penanganan dari agen.',
                            ],
                        ],
                    ],
                    'why' => [
                        'title' => [
                            'prefix' => 'Keunggulan Kouventa untuk',
                            'main' => 'Interaksi Pelanggan',
                        ],
                        'cards' => [
                            [
                                'id' => 'meta_bsp',
                                'title' => 'Official Meta Business Solution Provider',
                                'desc' => 'Akses tepercaya ke WhatsApp Business Platform melalui penyedia solusi bisnis resmi Meta.',
                            ],
                            [
                                'id' => 'custom_business',
                                'title' => 'Dirancang Sesuai Kebutuhan Bisnis',
                                'desc' => 'Sesuaikan solusi dengan kebutuhan industri, alur kerja, dan sistem perusahaan Anda.',
                            ],
                            [
                                'id' => 'secure_trusted',
                                'title' => 'Keamanan Data Jadi Prioritas',
                                'desc' => 'Lindungi data bisnis dan pelanggan dengan standar keamanan tingkat enterprise.',
                            ],
                            [
                                'id' => 'post_paid',
                                'title' => 'Pembayaran Sesuai Pemakaian',
                                'desc' => 'Kirim pesan terlebih dahulu dan bayar kemudian sesuai jumlah penggunaan aktual.',
                            ],
                        ],
                    ],
                    'cta' => [
                        'title' => 'Tingkatkan Interaksi Pelanggan lewat WhatsApp',
                        'primary_btn' => [
                            'text' => 'Jadwalkan Demo',
                            'url' => '/book-demo',
                        ],
                        'secondary_btn' => [
                            'text' => 'Lihat Harga',
                            'url' => '/pricing/customer-engagement',
                        ],
                    ],
                    'seo' => [
                        'meta_title' => 'Platform Customer Engagement & WhatsApp Business API | Kouventa',
                        'meta_description' => 'Jangkau lebih banyak pelanggan melalui WhatsApp, Instagram, Facebook, dan Live Chat dengan chatbot AI, WhatsApp Broadcast, OTP, dan WhatsApp Flows.',
                        'keywords' => 'WhatsApp Business API Indonesia, platform customer engagement, omnichannel inbox, WhatsApp Flows, chatbot customer service',
                        'canonical_url' => '',
                    ],
                ],
            ],
            'solutions/ai' => [
                'title' => 'Solusi AI Enterprise',
                'sections' => [
                    'hero' => [
                        'subnav' => [
                            'label' => 'Solusi',
                            'ai_label' => 'Artificial Intelligence',
                            'ce_label' => 'Customer Engagement',
                        ],
                        'title' => [
                            'prefix' => 'Dapatkan Insight, Ambil Keputusan,',
                            'main' => 'dan Jalankan Tindakan dengan AI.',
                        ],
                        'subtitle' => 'Kouventa AI membantu bisnis menemukan informasi, mengolahnya menjadi insight yang dapat ditindaklanjuti, hingga mengotomatiskan proses bisnis melalui agen AI yang mampu bekerja secara mandiri.',
                        'primary_cta' => [
                            'text' => 'Jadwalkan Demo',
                            'url' => '/book-demo',
                        ],
                        'secondary_btn' => [
                            'text' => 'Lihat Cara Kerjanya',
                        ],
                    ],
                    'departments' => [
                        'cs' => [
                            'id' => 'cs',
                            'name' => 'Layanan Pelanggan',
                            'challenges' => [
                                [
                                    'text' => 'Tim layanan pelanggan menghabiskan banyak waktu menjawab pertanyaan yang sama setiap hari.',
                                ],
                                [
                                    'text' => 'Pelanggan mengharapkan respons cepat, sementara tim harus menangani banyak percakapan sekaligus.',
                                ],
                                [
                                    'text' => 'Tim harus berpindah antara CRM, sistem tiket, dan aplikasi lain untuk mencari informasi, sehingga penyelesaian masalah menjadi lambat.',
                                ],
                            ],
                            'solutions' => [
                                [
                                    'title' => 'Customer Support Agent',
                                    'desc' => 'Memahami pertanyaan sesuai konteks, memberikan jawaban akurat dari informasi perusahaan, dan menangani pertanyaan rutin secara otomatis.',
                                ],
                                [
                                    'title' => 'Ticket Management Agent',
                                    'desc' => 'Membuat tiket layanan otomatis dari percakapan pelanggan, mencatat informasi penting, dan meneruskannya ke tim yang tepat.',
                                ],
                            ],
                            'impacts' => [
                                [
                                    'text' => 'Mempercepat respons dalam menjawab pertanyaan dan masalah pelanggan sehingga meningkatkan pengalaman pelanggan.',
                                ],
                                [
                                    'text' => 'Kurangi pekerjaan repetitif agar tim dapat fokus menangani pekerjaan yang lebih kompleks.',
                                ],
                                [
                                    'text' => 'Otomatiskan respons untuk menjawab pertanyaan berulang dan pengelolaan tiket layanan pelanggan.',
                                ],
                            ],
                        ],
                        'recruitment' => [
                            'id' => 'recruitment',
                            'name' => 'Rekrutmen',
                            'challenges' => [
                                [
                                    'text' => 'Tim HR menghabiskan waktu berjam-jam meninjau CV, mencocokkan kualifikasi kandidat, serta mengevaluasi hasil tes dan wawancara.',
                                ],
                                [
                                    'text' => 'Tim rekrutmen harus berpindah ke berbagai platform untuk mencari informasi kandidat dan memantau proses perekrutan.',
                                ],
                                [
                                    'text' => 'Input data, pembuatan dokumen, penjadwalan wawancara, hingga notifikasi kandidat masih menyita banyak waktu.',
                                ],
                            ],
                            'solutions' => [
                                [
                                    'title' => 'Candidate Screening & Sourcing Agent',
                                    'desc' => 'Mencari kandidat dari berbagai portal kerja, lalu menyeleksi dan mencocokkannya dengan persyaratan serta kualifikasi posisi.',
                                ],
                                [
                                    'title' => 'Candidate Communication Agent',
                                    'desc' => 'Mengirim undangan wawancara dan psikotes, menyampaikan perkembangan rekrutmen, serta menjawab pertanyaan kandidat sepanjang proses seleksi.',
                                ],
                                [
                                    'title' => 'Candidate Scheduling Agent',
                                    'desc' => 'Mengatur jadwal wawancara dan psikotes berdasarkan ketersediaan tim HR, pewawancara, dan kandidat.',
                                ],
                                [
                                    'title' => 'Recruitment Insight Agent',
                                    'desc' => 'Menganalisis profil kandidat beserta hasil wawancara dan psikotes untuk menghasilkan insight serta rekomendasi yang relevan.',
                                ],
                            ],
                            'impacts' => [
                                [
                                    'text' => 'Percepat proses seleksi kandidat agar tim punya lebih banyak waktu menemukan talenta yang tepat.',
                                ],
                                [
                                    'text' => 'Ringankan beban kerja HR dengan mengotomatiskan tugas administratif yang berulang.',
                                ],
                                [
                                    'text' => 'Ambil keputusan rekrutmen dengan lebih yakin melalui insight dari data kandidat dan hasil evaluasi.',
                                ],
                            ],
                        ],
                        'sales_marketing' => [
                            'id' => 'sales_marketing',
                            'name' => 'Penjualan & Pemasaran',
                            'challenges' => [
                                [
                                    'text' => 'Respons yang lama membuat prospek dapat menghilang, sementara pelanggan berharap dibalas cepat bahkan di luar jam kerja.',
                                ],
                                [
                                    'text' => 'Tim penjualan harus menjawab pertanyaan berulang sambil mencari informasi dari berbagai dokumen dan sistem.',
                                ],
                                [
                                    'text' => 'Follow-up manual membuat calon pelanggan mudah terlewat, sehingga peluang penjualan berpotensi hilang.',
                                ],
                            ],
                            'solutions' => [
                                [
                                    'title' => 'Sales Assistant Agent',
                                    'desc' => 'Memahami kebutuhan pelanggan, merekomendasikan produk, menjawab pertanyaan seputar ketersediaan produk, serta menghubungi kembali pelanggan yang belum merespons.',
                                ],
                                [
                                    'title' => 'Order Agent',
                                    'desc' => 'Membuat pesanan, memproses pembayaran, memverifikasi transaksi, dan mengonfirmasi pembelian secara otomatis.',
                                ],
                                [
                                    'title' => 'Shipment Tracking Agent',
                                    'desc' => 'Melacak status pesanan dan pengiriman, memberikan pembaruan informasi, serta menjawab pertanyaan pelanggan setelah pembelian.',
                                ],
                            ],
                            'impacts' => [
                                [
                                    'text' => 'Tingkatkan Pengalaman Pelanggan',
                                    'desc' => 'Berikan respons cepat serta informasi produk, pesanan, dan pengiriman yang akurat.',
                                ],
                                [
                                    'text' => 'Dorong Produktivitas Tim Penjualan',
                                    'desc' => 'Kurangi pertanyaan berulang dan follow-up manual agar tim dapat fokus pada peluang penjualan yang lebih besar.',
                                ],
                                [
                                    'text' => 'Tingkatkan Konversi & Retensi Pelanggan',
                                    'desc' => 'Maksimalkan peluang penjualan melalui follow-up dan layanan yang lancar sepanjang perjalanan pelanggan.',
                                ],
                            ],
                        ],
                        'operations' => [
                            'id' => 'operations',
                            'name' => 'Operasional Bisnis',
                            'challenges' => [
                                [
                                    'text' => 'Informasi internal tersebar di berbagai dokumen dan sistem, sehingga karyawan kesulitan menemukan kebijakan, SOP, dan informasi bisnis yang tepat.',
                                ],
                                [
                                    'text' => 'Karyawan menghabiskan banyak waktu mencari jawaban, bahkan ketika informasi penting harus segera diakses.',
                                ],
                                [
                                    'text' => 'Tim support terus menangani pertanyaan berulang seputar kebijakan, prosedur, dan informasi perusahaan.',
                                ],
                            ],
                            'solutions' => [
                                [
                                    'title' => 'Knowledge Assistant Agent',
                                    'desc' => 'Mencari informasi terkait dan menjelaskannya dari dokumen internal, kebijakan, SOP, serta sumber pengetahuan perusahaan.',
                                ],
                                [
                                    'title' => 'Action Agent',
                                    'desc' => 'Menindaklanjuti permintaan karyawan melalui sistem internal, mulai dari mengajukan permintaan hingga menjalankan tugas rutin dengan persetujuan yang diperlukan.',
                                ],
                            ],
                            'impacts' => [
                                [
                                    'text' => 'Permudah akses informasi penting bagi karyawan, kapan pun dibutuhkan.',
                                ],
                                [
                                    'text' => 'Kurangi pertanyaan internal berulang dan pencarian manual agar tim pendukung dapat fokus pada tugas lain.',
                                ],
                                [
                                    'text' => 'Pangkas waktu pencarian informasi agar karyawan bisa fokus menyelesaikan pekerjaan.',
                                ],
                            ],
                        ],
                        'payment_prioritization' => [
                            'id' => 'payment_prioritization',
                            'name' => 'Prioritas Pembayaran',
                            'challenges' => [
                                [
                                    'text' => 'Tim keuangan harus memeriksa invoice, tanggal jatuh tempo, arus kas, dan data vendor satu per satu sebelum menentukan prioritas pembayaran.',
                                ],
                                [
                                    'text' => 'Penentuan prioritas pembayaran masih memerlukan analisis manual terhadap berbagai data keuangan.',
                                ],
                                [
                                    'text' => 'Analisis dan validasi pembayaran secara manual meningkatkan risiko kesalahan serta keputusan yang tidak konsisten.',
                                ],
                            ],
                            'solutions' => [
                                [
                                    'title' => 'Payment Prioritization Agent',
                                    'desc' => '',
                                    'bullets' => [
                                        'Menganalisis invoice, jatuh tempo, arus kas, dan data vendor',
                                        'Menentukan prioritas pembayaran',
                                        'Merekomendasikan dan mengelompokkan pembayaran invoice untuk disetujui',
                                        'Menjalankan pembayaran yang telah disetujui melalui ERP',
                                    ],
                                ],
                            ],
                            'impacts' => [
                                [
                                    'text' => 'Tentukan prioritas pembayaran lebih cepat dengan keputusan yang didukung analisis data.',
                                ],
                                [
                                    'text' => 'Tingkatkan efisiensi operasional dengan mengurangi analisis manual dan menyederhanakan proses penentuan prioritas pembayaran.',
                                ],
                                [
                                    'text' => 'Tingkatkan akurasi melalui analisis data invoice yang konsisten sekaligus mengurangi kesalahan manual.',
                                ],
                            ],
                        ],
                        'bank_reconciliation' => [
                            'id' => 'bank_reconciliation',
                            'name' => 'Rekonsiliasi Bank',
                            'challenges' => [
                                [
                                    'text' => 'Rekonsiliasi masih dilakukan secara manual untuk mencocokkan transaksi bank dengan invoice dan catatan keuangan.',
                                ],
                                [
                                    'text' => 'Tim keuangan harus menelusuri selisih, memeriksa detail transaksi, dan mencari akar masalah secara manual.',
                                ],
                                [
                                    'text' => 'Volume transaksi yang terus meningkat membuat rekonsiliasi manual makin sulit dikelola secara efisien.',
                                ],
                            ],
                            'solutions' => [
                                [
                                    'title' => 'Transaction Matching Agent',
                                    'desc' => 'Mencocokkan transaksi bank dengan invoice secara otomatis, termasuk transaksi parsial dan massal.',
                                ],
                                [
                                    'title' => 'Reconciliation Analysis Agent',
                                    'desc' => 'Menganalisis aspek valuta asing dan pajak, mengidentifikasi transaksi yang tidak cocok serta selisih, dan menjelaskan akar masalahnya.',
                                ],
                                [
                                    'title' => 'Clearing Agent',
                                    'desc' => 'Menyiapkan usulan clearing dan menjalankan prosesnya melalui sistem ERP.',
                                ],
                                [
                                    'title' => 'Audit & Notification Agent',
                                    'desc' => 'Mencatat aktivitas dan mengirimkan notifikasi yang relevan kepada tim terkait.',
                                ],
                            ],
                            'impacts' => [
                                [
                                    'text' => 'Kurangi pekerjaan manual dengan otomatisasi pencocokan dan analisis transaksi.',
                                ],
                                [
                                    'text' => 'Percepat rekonsiliasi dengan menemukan selisih transaksi dan mengidentifikasi akar masalah secara jelas.',
                                ],
                                [
                                    'text' => 'Tangani volume transaksi yang terus meningkat tanpa menambah beban kerja manual.',
                                ],
                            ],
                        ],
                        'legal_compliance' => [
                            'id' => 'legal_compliance',
                            'name' => 'Hukum & Regulasi',
                            'challenges' => [
                                [
                                    'text' => 'Peninjauan kontrak memakan waktu karena tim hukum harus mencari ketentuan penting dalam dokumen panjang secara manual.',
                                ],
                                [
                                    'text' => 'Ketentuan kontrak, kebijakan, dan regulasi tersebar di berbagai dokumen, sehingga informasi penting berisiko terlewat.',
                                ],
                                [
                                    'text' => 'Meningkatnya jumlah kontrak dan regulasi memperbesar risiko terlewatnya kewajiban kepatuhan dan munculnya masalah hukum.',
                                ],
                            ],
                            'solutions' => [
                                [
                                    'title' => 'Contract Review Agent',
                                    'desc' => 'Meninjau kontrak dan mengidentifikasi ketentuan, persyaratan penting, serta potensi masalah yang perlu diperhatikan.',
                                ],
                                [
                                    'title' => 'Legal Research Agent',
                                    'desc' => 'Menemukan kebijakan, regulasi, dan informasi hukum yang relevan berdasarkan konteks kontrak.',
                                ],
                                [
                                    'title' => 'Contract Insights Agent',
                                    'desc' => 'Menjawab pertanyaan dan merangkum ketentuan serta informasi penting dari dokumen kontrak.',
                                ],
                            ],
                            'impacts' => [
                                [
                                    'text' => 'Tingkatkan kualitas kepatuhan dengan mengidentifikasi ketentuan dan kebijakan penting untuk mengurangi risiko kewajiban yang terlewat.',
                                ],
                                [
                                    'text' => 'Percepat peninjauan kontrak dengan menemukan ketentuan, persyaratan, dan kebijakan relevan tanpa menelusuri seluruh dokumen.',
                                ],
                                [
                                    'text' => 'Kurangi pekerjaan manual melalui tanya jawab dan rangkuman kontrak otomatis, agar tim hukum dapat fokus pada pekerjaan yang lebih strategis.',
                                ],
                            ],
                        ],
                    ],
                    'journey' => [
                        'title' => 'Tahapan Implementasi',
                        'steps' => [
                            [
                                'number' => 1,
                                'title' => 'Pemetaan Kebutuhan',
                                'desc' => 'Tim kami memetakan proses bisnis, kendala, dan kebutuhan perusahaan untuk menemukan area yang paling tepat dalam penerapan Agentic AI.',
                            ],
                            [
                                'number' => 2,
                                'title' => 'Integrasi Sistem',
                                'desc' => 'Hubungkan sumber data, aplikasi, dan sistem yang dibutuhkan agar agen AI dapat menjalankan tugas sesuai proses bisnis.',
                            ],
                            [
                                'number' => 3,
                                'title' => 'Konfigurasi Alur Kerja',
                                'desc' => 'Tentukan alur kerja, aturan bisnis, tindakan, dan batasan operasional agen AI sesuai kebutuhan perusahaan.',
                            ],
                            [
                                'number' => 4,
                                'title' => 'Implementasi & Pengembangan',
                                'desc' => 'Jalankan agen AI dalam operasional, pantau kinerjanya, lalu perluas penerapannya ke berbagai proses bisnis lainnya.',
                            ],
                        ],
                    ],
                    'cta' => [
                        'title' => 'Mulai Sesuai Kebutuhan, Kembangkan Saat Diperlukan.',
                        'subtitle' => 'Gunakan AI untuk membantu pekerjaan sehari-hari dengan tetap mengikuti kebijakan perusahaan. Seiring berkembangnya kebutuhan bisnis, manfaatkan AI Agent untuk mengotomatiskan proses bisnis yang lebih kompleks.',
                        'primary_btn' => [
                            'text' => 'Temukan Penerapan AI yang Tepat',
                            'url' => '#solution-tabs',
                        ],
                        'secondary_btn' => [
                            'text' => 'Konsultasi dengan Tim Sales',
                            'url' => '#whatsapp',
                        ],
                    ],
                    'seo' => [
                        'meta_title' => 'Solusi Agen AI untuk Setiap Tim & Departemen Enterprise | Kouventa',
                        'meta_description' => 'Berdayakan tim layanan pelanggan, rekrutmen, penjualan, operasional bisnis, keuangan, dan hukum dengan agen AI otonom Kouventa.',
                        'keywords' => 'solusi AI enterprise, agen AI otonom, otomatisasi proses bisnis, AI keuangan, AI rekrutmen, AI layanan pelanggan',
                        'canonical_url' => '',
                    ],
                ],
            ],
            'solutions/customer-engagement' => [
                'title' => 'Solusi Customer Engagement',
                'sections' => [
                    'hero' => [
                        'subnav' => [
                            'label' => 'Solusi',
                            'ai_label' => 'Artificial Intelligence',
                            'ce_label' => 'Customer Engagement',
                        ],
                        'title' => [
                            'prefix' => 'Jangkau Lebih Luas,',
                            'main' => 'Layani Lebih Cepat.',
                        ],
                        'subtitle' => 'Dari kampanye pemasaran dan layanan pelanggan hingga update operasional, Kouventa membantu bisnis menjangkau, merespons, dan melayani pelanggan dengan lebih mudah.',
                        'primary_cta' => [
                            'text' => 'Jadwalkan Demo',
                            'url' => '/book-demo',
                        ],
                        'secondary_btn' => [
                            'text' => 'Lihat Cara Kerjanya',
                        ],
                    ],
                    'roles' => [
                        'sales_marketing' => [
                            'id' => 'sales_marketing',
                            'badge' => 'S&M',
                            'name' => 'Penjualan & Pemasaran',
                            'challenges' => [
                                [
                                    'text' => 'Jangkauan kampanye dan personalisasi pesan masih terbatas.',
                                ],
                                [
                                    'text' => 'Respons yang lambat membuat prospek berisiko hilang.',
                                ],
                                [
                                    'text' => 'Percakapan pelanggan tersebar di berbagai kanal komunikasi.',
                                ],
                                [
                                    'text' => 'Pelanggan membutuhkan verifikasi identitas yang cepat dan aman, tanpa menghambat pengalaman mereka.',
                                ],
                            ],
                            'solutions' => [
                                [
                                    'title' => 'WhatsApp Broadcast',
                                    'desc' => 'Kirim kampanye promosi, informasi terkait produk terbaru, serta berbagai diskon dan penawaran kepada lebih banyak pelanggan.',
                                ],
                                [
                                    'title' => 'Chatbot',
                                    'desc' => 'Jawab pertanyaan produk dan layanan melalui chatbot berbasis aturan maupun AI, serta alihkan pertanyaan kompleks ke agen manusia saat diperlukan.',
                                ],
                                [
                                    'title' => 'Omnichannel',
                                    'desc' => 'Kelola percakapan dan tanggapi komentar pelanggan dari WhatsApp, Instagram, Facebook, dan Live Chat dalam satu platform.',
                                ],
                                [
                                    'title' => 'Authentication',
                                    'desc' => 'Amankan proses login dan transaksi pelanggan melalui verifikasi OTP WhatsApp yang cepat dan praktis.',
                                ],
                                [
                                    'title' => 'WhatsApp Flows',
                                    'desc' => 'Permudah pengumpulan data pelanggan untuk pembelian, registrasi membership, dan kebutuhan lainnya.',
                                ],
                            ],
                            'impacts' => [
                                [
                                    'title' => 'Jangkau Lebih Banyak Pelanggan secara Efektif',
                                    'desc' => '',
                                ],
                                [
                                    'title' => 'Kurangi Risiko Kehilangan Prospek, Tingkatkan Pengalaman Pelanggan',
                                    'desc' => '',
                                ],
                                [
                                    'title' => 'Tingkatkan Efisiensi Penjualan & Pemasaran',
                                    'desc' => '',
                                ],
                                [
                                    'title' => 'Bangun Interaksi Pelanggan di Berbagai Kanal',
                                    'desc' => '',
                                ],
                            ],
                        ],
                        'customer_service' => [
                            'id' => 'customer_service',
                            'badge' => 'CS',
                            'name' => 'Layanan Pelanggan',
                            'challenges' => [
                                [
                                    'text' => 'Pelanggan ingin keluhannya ditangani dengan cepat, sementara tim customer service harus menangani berbagai permasalahan dan permintaan sekaligus.',
                                ],
                                [
                                    'text' => 'Tim customer service menghabiskan banyak waktu untuk pertanyaan yang berulang sehingga sulit untuk fokus pada masalah yang cukup kompleks.',
                                ],
                                [
                                    'text' => 'Pembuatan dan pencatatan tiket secara manual berisiko adanya human error, informasi yang tidak lengkap, hingga miskomunikasi dalam menangani masalah.',
                                ],
                            ],
                            'solutions' => [
                                [
                                    'title' => 'Omnichannel',
                                    'desc' => 'Satukan kritik, saran, dan keluhan pelanggan dari WhatsApp, Instagram, Facebook, dan Live Chat dalam satu platform agar setiap masalah mudah dipantau dan ditindaklanjuti.',
                                ],
                                [
                                    'title' => 'Chatbot',
                                    'desc' => 'Tangani keluhan secara otomatis melalui chatbot berbasis aturan maupun AI, serta alihkan kasus kompleks ke agen manusia saat diperlukan.',
                                ],
                                [
                                    'title' => 'Ticket Creation',
                                    'desc' => 'Buat tiket otomatis dari keluhan pelanggan untuk mengurangi pekerjaan manual, kesalahan pencatatan, dan miskomunikasi selama penanganan masalah.',
                                ],
                                [
                                    'title' => 'CSAT Survey',
                                    'desc' => 'Kumpulkan masukan pelanggan secara otomatis setelah keluhan ditangani untuk mengukur kepuasan dan menemukan peluang peningkatan kualitas layanan.',
                                ],
                            ],
                            'impacts' => [
                                [
                                    'title' => 'Keluhan Pelanggan Cepat Teratasi',
                                    'desc' => 'Respons otomatis dan pengalihan percakapan yang lancar ke tim untuk menangani kasus yang lebih kompleks.',
                                ],
                                [
                                    'title' => 'Layanan Pelanggan Makin Efisien',
                                    'desc' => 'Otomatiskan pertanyaan berulang dan pembuatan tiket agar tim dapat fokus menangani masalah yang membutuhkan perhatian khusus.',
                                ],
                                [
                                    'title' => 'Pengalaman Pelanggan yang Lebih Baik',
                                    'desc' => 'Berikan layanan yang konsisten dan responsif kepada pelanggan, serta didukung oleh masukan dari pelanggan untuk terus meningkatkan kualitas pelayanan.',
                                ],
                            ],
                        ],
                        'operations' => [
                            'id' => 'operations',
                            'badge' => 'OPS',
                            'name' => 'Operasional',
                            'challenges' => [
                                [
                                    'text' => 'Pengiriman informasi pesanan, pengiriman barang, pembayaran, dan jadwal secara manual menyita waktu serta berisiko menimbulkan keterlambatan atau kesalahan notifikasi.',
                                ],
                                [
                                    'text' => 'Seiring meningkatnya volume transaksi, pengiriman notifikasi berulang secara manual makin sulit dikelola secara konsisten dan tepat waktu.',
                                ],
                            ],
                            'solutions' => [
                                [
                                    'title' => 'Cross Platform Integrations',
                                    'desc' => 'Otomatiskan pengiriman pesan WhatsApp dari sistem bisnis berdasarkan aktivitas operasional, seperti konfirmasi pesanan, pembaruan pengiriman, pengingat pembayaran, dan notifikasi jadwal.',
                                ],
                            ],
                            'impacts' => [
                                [
                                    'title' => 'Pelanggan Tak Ketinggalan Informasi',
                                    'desc' => 'Kirim notifikasi tepat waktu secara otomatis berdasarkan aktivitas operasional bisnis.',
                                ],
                                [
                                    'title' => 'Komunikasi Pelanggan Lebih Konsisten',
                                    'desc' => 'Sampaikan informasi yang jelas dan terstandar di setiap proses bisnis.',
                                ],
                            ],
                        ],
                    ],
                    'cta' => [
                        'title' => 'Siap Berikan Pengalaman Terbaik untuk Pelanggan Anda?',
                        'subtitle' => 'Yuk, diskusikan kebutuhan bisnis Anda dan cari tahu bagaimana Kouventa dapat membantu memberikan layanan yang lebih baik kepada pelanggan Anda.',
                        'primary_btn' => [
                            'text' => 'Jadwalkan Demo',
                            'url' => '/book-demo',
                        ],
                        'secondary_btn' => [
                            'text' => 'Konsultasi dengan Tim Sales',
                            'url' => '#whatsapp',
                        ],
                    ],
                    'seo' => [
                        'meta_title' => 'Solusi Customer Engagement untuk Penjualan, Layanan Pelanggan & Operasional | Kouventa',
                        'meta_description' => 'Jalankan kampanye WhatsApp, kelola interaksi pelanggan di semua kanal, otomatiskan pembuatan tiket, dan kirim notifikasi transaksi real-time bersama Kouventa.',
                        'keywords' => 'solusi customer engagement, WhatsApp marketing, omnichannel support, notifikasi operasional otomatis',
                        'canonical_url' => '',
                    ],
                ],
            ],
            'pricing' => [
                'title' => 'Harga & Paket',
                'sections' => [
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
                    'seo' => [
                        'meta_title' => 'Harga & Paket AI Enterprise dan Customer Engagement | Kouventa',
                        'meta_description' => 'Bandingkan paket harga Kouventa Artificial Intelligence (Starter, Grow, Scale) dan Customer Engagement (Starter, Professional, Enterprise) beserta kalkulator biaya WhatsApp.',
                        'keywords' => 'harga Kouventa, harga WhatsApp Business API, harga AI enterprise, kalkulator biaya WhatsApp',
                        'canonical_url' => '',
                    ],
                ],
            ],
        ];

        foreach ($kpData as $slug => $idPayload) {
            $kp = KouventaPage::where('slug', $slug)->first();
            if (! $kp) continue;

            $seoSec = is_array($idPayload['sections']['seo'] ?? null) ? $idPayload['sections']['seo'] : [];
            $seoTitle = $seoSec['meta_title'] ?? ($idPayload['title'] ?? '');
            $seoDesc = $seoSec['meta_description'] ?? '';

            $idPayload['seo'] = [
                'title' => $seoTitle,
                'description' => $seoDesc,
                'meta_title' => $seoTitle,
                'meta_description' => $seoDesc,
                'keywords' => $seoSec['keywords'] ?? '',
            ];

            $translations = is_array($kp->translations) ? $kp->translations : [];
            $translations['id'] = $idPayload;
            $kp->translations = $translations;
            $kp->save();

            SeoMeta::updateOrCreate(
                [
                    'seoable_type' => KouventaPage::class,
                    'seoable_id' => $kp->id,
                    'locale' => 'id',
                ],
                [
                    'title' => $seoTitle,
                    'description' => $seoDesc,
                    'og_title' => $seoTitle,
                    'og_description' => $seoDesc,
                ]
            );
        }
    }

    protected function syncTestimonials(): void
    {
        $testimonials = [
            'DPay' => [
                'stat' => '+60%',
                'stat_label' => 'Penurunan jumlah tiket layanan pelanggan',
                'stat2' => '+40%',
                'stat2_label' => 'Peningkatan efisiensi waktu operasional',
                'quote' => 'Solusi otomasi WhatsApp dari Kouventa mengubah cara kami memantau logistik, mengurangi pertanyaan pelanggan hingga 60%, dan memungkinkan tim kami fokus pada inovasi layanan. Integrasi pun berjalan lancar berkat API yang fleksibel dan dukungan tim yang responsif.',
                'client_name' => 'Sebastian Hadinata',
                'role' => 'General Manager DPay',
            ],
            'Liberta Hotel' => [
                'stat' => '+70%',
                'stat_label' => 'Penghematan waktu pengiriman pesan promosi dan konfirmasi',
                'stat2' => '+45%',
                'stat2_label' => 'Peningkatan tingkat respons tamu',
                'quote' => 'Otomasi WhatsApp dari Kouventa mempermudah proses promosi dan reservasi kami, menghemat 70% waktu kerja tim sekaligus meningkatkan tingkat respons tamu hingga 45%. Platform yang mudah digunakan dan dukungan tim yang selalu siap membantu menjadikan Kouventa mitra yang dapat kami andalkan.',
                'client_name' => 'Novellinda Putri Kairo',
                'role' => 'Corporate Sales Admin Liberta',
            ],
            'PakeDriver' => [
                'stat' => '+45%',
                'stat_label' => 'Peningkatan interaksi pelanggan',
                'stat2' => '+30%',
                'stat2_label' => 'Respons kepada pelanggan yang lebih cepat',
                'quote' => 'Kouventa memudahkan kami berinteraksi langsung dengan pelanggan, mulai dari informasi layanan hingga penawaran promosi. Fitur AI yang intuitif membantu memperkuat citra profesional kami sekaligus meningkatkan interaksi melalui pengalaman pelanggan yang lebih cerdas dan terhubung.',
                'client_name' => 'Yudhistira',
                'role' => 'CEO PakeDriver',
            ],
            'Luna\'s Doughnuts' => [
                'stat' => '+55%',
                'stat_label' => 'Penghematan waktu komunikasi dan koordinasi harian',
                'stat2' => '+35%',
                'stat2_label' => 'Penurunan biaya operasional',
                'quote' => 'Kouventa menghadirkan solusi komunikasi yang efisien, fleksibel, dan sesuai dengan kebutuhan bisnis kami. Sejak menggunakannya, kami dapat merespons pelanggan dengan lebih cepat sekaligus menghemat biaya operasional secara signifikan.',
                'client_name' => 'Caca Patricia',
                'role' => 'Partnership Specialist, PT Kaluna Indonesia Group',
            ],
        ];

        foreach ($testimonials as $title => $idFields) {
            $entry = CptEntry::where('title', $title)->first();
            if (! $entry) continue;

            $meta = is_array($entry->meta) ? $entry->meta : [];
            $tr = is_array($meta['_translations'] ?? null) ? $meta['_translations'] : [];
            $tr['id'] = array_merge(is_array($tr['id'] ?? null) ? $tr['id'] : [], $idFields);
            $meta['_translations'] = $tr;
            $entry->meta = $meta;
            $entry->save();
        }
    }

    protected function syncForms(): void
    {
        $formsData = [
            'book-demo' => [
                'form' => [
                    'name' => 'Jadwalkan Demo',
                    'submit_button_text' => 'Kirim Permintaan Demo',
                    'success_message' => 'Terima kasih! Permintaan demo Anda telah kami terima. Tim solusi kami akan segera menghubungi Anda.',
                ],
                'fields' => [
                    'Full name' => [
                        'label' => 'Nama lengkap',
                        'placeholder' => 'Nama lengkap Anda',
                    ],
                    'Phone number' => [
                        'label' => 'Nomor telepon',
                        'placeholder' => 'Nomor WhatsApp aktif',
                    ],
                    'Work email' => [
                        'label' => 'Email kerja',
                        'placeholder' => 'nama@perusahaan.com',
                    ],
                    'Company name' => [
                        'label' => 'Nama perusahaan',
                        'placeholder' => 'Nama perusahaan Anda',
                    ],
                    'Job Role' => [
                        'label' => 'Peran / Divisi',
                        'placeholder' => 'Pilih Peran / Divisi',
                    ],
                    'Position' => [
                        'label' => 'Jabatan',
                        'placeholder' => 'Pilih Jabatan Anda',
                    ],
                    'Solution of Interest' => [
                        'label' => 'Solusi yang Diminati',
                        'placeholder' => 'Pilih salah satu solusi',
                        'options_map' => [
                            'Kouventa AI' => 'Kouventa AI',
                            'Kouventa Customer Engagement' => 'Kouventa Customer Engagement',
                            'Both Solutions' => 'Kedua Solusi (AI & Customer Engagement)',
                            'Others / Need Consultation' => 'Lainnya / Butuh Konsultasi',
                        ],
                    ],
                    'Notes (optional)' => [
                        'label' => 'Catatan (opsional)',
                        'placeholder' => 'Ceritakan kebutuhan atau hal yang ingin Anda lihat dalam sesi demo',
                    ],
                    'Consent' => [
                        'label' => 'Persetujuan Privasi',
                    ],
                ],
            ],
            'whatsapp-chat' => [
                'form' => [
                    'name' => 'Chat WhatsApp',
                    'submit_button_text' => 'Kirim',
                    'success_message' => 'Terima kasih! Kami sedang membuka percakapan WhatsApp dengan tim solusi kami.',
                ],
                'fields' => [
                    'Name' => [
                        'label' => 'Nama',
                        'placeholder' => 'Budi Santoso',
                    ],
                    'Working Email' => [
                        'label' => 'Email Kerja',
                        'placeholder' => 'budi@perusahaan.com',
                    ],
                    'Company' => [
                        'label' => 'Perusahaan',
                        'placeholder' => 'PT Perusahaan Anda',
                    ],
                    'Job Role' => [
                        'label' => 'Peran / Divisi',
                        'placeholder' => 'Pilih Peran / Divisi',
                    ],
                    'Position' => [
                        'label' => 'Jabatan',
                        'placeholder' => 'Pilih Jabatan Anda',
                    ],
                    'Privacy Consent' => [
                        'label' => 'Persetujuan Privasi',
                    ],
                ],
            ],
        ];

        foreach ($formsData as $slug => $cfg) {
            $form = Form::with('fields')->where('slug', $slug)->first();
            if (! $form) continue;

            $formTr = is_array($form->translations) ? $form->translations : [];
            $formTr['id'] = array_merge(is_array($formTr['id'] ?? null) ? $formTr['id'] : [], $cfg['form']);
            $form->translations = $formTr;
            $form->save();

            foreach ($form->fields as $field) {
                $rawLabel = $field->getRawOriginal('label');
                if (! isset($cfg['fields'][$rawLabel])) continue;

                $fCfg = $cfg['fields'][$rawLabel];
                $fTr = is_array($field->translations) ? $field->translations : [];
                $existingId = is_array($fTr['id'] ?? null) ? $fTr['id'] : [];
                $existingId['label'] = $fCfg['label'];
                if (isset($fCfg['placeholder'])) {
                    $existingId['placeholder'] = $fCfg['placeholder'];
                }
                if (isset($fCfg['options_map']) && is_array($field->options)) {
                    $idOpts = [];
                    foreach ($field->options as $opt) {
                        $val = is_array($opt) ? ($opt['value'] ?? '') : $opt;
                        $lbl = is_array($opt) ? ($opt['label'] ?? $val) : $opt;
                        $idOpts[] = [
                            'value' => $val,
                            'label' => $fCfg['options_map'][$lbl] ?? $lbl,
                        ];
                    }
                    $existingId['options'] = $idOpts;
                }
                $fTr['id'] = $existingId;
                $field->translations = $fTr;
                $field->save();
            }
        }
    }

    protected function syncStringTranslations(): void
    {
        $groups = [
            'kouventa' => [
            'Product' => 'Produk',
            'Solution' => 'Solusi',
            'Solutions' => 'Solusi',
            'Pricing' => 'Harga',
            'Insight' => 'Insight',
            'Insights' => 'Insight',
            'Blog' => 'Blog',
            'About us' => 'Tentang Kami',
            'Book demo' => 'Jadwalkan Demo',
            'Book a demo' => 'Jadwalkan Demo',
            'Artificial Intelligence' => 'Artificial Intelligence',
            'Customer Engagement' => 'Customer Engagement',
            'Knowledge & automation agents' => 'Agen pengetahuan & otomatisasi',
            'WhatsApp & omnichannel' => 'WhatsApp & omnichannel',
            'Thought leadership & AI articles' => 'Wawasan & artikel seputar AI',
            'Our story, team & enterprise mission' => 'Kisah, tim, dan misi perusahaan kami',
            'Mission, leadership, and milestones' => 'Misi, tim kepemimpinan, dan perjalanan kami',
            'Articles, case studies & updates' => 'Artikel, studi kasus & pembaruan terkini',
            'Get in touch for enterprise consultation' => 'Hubungi kami untuk konsultasi enterprise',
            'Follow us' => 'Ikuti kami',
            'Contact us' => 'Hubungi Kami',
            'Certified & Registered' => 'Tersertifikasi & Terdaftar',
            'Terms & Conditions' => 'Syarat & Ketentuan',
            'Privacy Policy' => 'Kebijakan Privasi',
            'Product Offerings' => 'Pilihan Produk',
            'Enterprise Solutions' => 'Solusi Enterprise',
            'Artificial Intelligence Solutions' => 'Solusi Artificial Intelligence',
            'Customer Engagement Solutions' => 'Solusi Customer Engagement',
            'Pricing & Plans' => 'Harga & Paket',
            'WhatsApp Cost Calculator' => 'Kalkulator Biaya WhatsApp',
            'More' => 'Lainnya',
            'More Navigation' => 'Navigasi Lainnya',
            'Customer Service' => 'Layanan Pelanggan',
            'Recruitment' => 'Rekrutmen',
            'Sales & Marketing' => 'Penjualan & Pemasaran',
            'Business Operation' => 'Operasional Bisnis',
            'Business Operations' => 'Operasional Bisnis',
            'Finance' => 'Keuangan',
            'Bank Reconciliation' => 'Rekonsiliasi Bank',
            'Legal & Compliance' => 'Hukum & Regulasi',
            'Operation' => 'Operasional',
            'Operations' => 'Operasional',
            'Your AI agent handles' => 'Agen AI Siap Membantu',
            'See how it works →' => 'Lihat Cara Kerjanya →',
            'Resolve routine inquiries, route the rest.' => 'Jawab Pertanyaan Repetitif Secara Otomatis, Eskalasikan Pertanyaan yang Lebih Kompleks',
            'Answer routine questions from your knowledge' => 'Menjawab pertanyaan rutin berdasarkan informasi perusahaan',
            'Create and assign support tickets' => 'Membuat dan mendistribusikan tiket layanan pelanggan',
            'Escalate complex cases to the right team' => 'Meneruskan kasus kompleks ke tim yang tepat',
            'Hire faster, with less admin.' => 'Proses rekrutmen lebih cepat dengan AI, dan kurangi pekerjaan administratif',
            'Candidate screening and sourcing' => 'Menyeleksi dan mencari kandidat potensial',
            'Interview scheduling' => 'Mengatur jadwal wawancara',
            'Insights from candidate data' => 'Menyajikan insight dari data kandidat',
            'Reply faster, follow up, close more.' => 'Percepat Respons, Maksimalkan Peluang Penjualan',
            'Product and availability answers' => 'Menjawab pertanyaan terkait produk dan ketersediaan stok',
            'Order and payment confirmation' => 'Mengonfirmasi pesanan dan pembayaran',
            'Shipment tracking updates' => 'Memberikan informasi terbaru tentang status pengiriman',
            'Answers from your SOPs, actions in your systems.' => 'Informasi Mudah Diakses, Tugas Cepat Diproses',
            'Answers from policies and SOPs' => 'Menjawab pertanyaan berdasarkan kebijakan dan SOP perusahaan',
            'Requests submitted on your behalf' => 'Memproses Pengajuan Sesuai Instruksi Anda',
            'Updates across business systems' => 'Memperbarui informasi di berbagai sistem bisnis',
            'Reconcile in minutes, with reasons.' => 'Percepat Rekonsiliasi, lengkap dengan alasannya',
            'Payment prioritization' => 'Menentukan prioritas pembayaran',
            'Transaction matching' => 'Mencocokkan data transaksi secara otomatis',
            'Audit trail and notifications' => 'Mencatat jejak audit dan mengirimkan notifikasi',
            'Never miss a clause or regulation.' => 'Tinjau Kontrak dan Regulasi dengan Lebih Teliti',
            'Ask your documents' => 'Tanya tentang dokumen Anda',
            'Summarize key terms' => 'Merangkum Klausul dan Ketentuan Penting dalam dokumen',
            'Find relevant regulations' => 'Mencari dan menemukan regulasi yang relevan',
            'Enterprise ready' => 'Solusi AI Andal',
            'from day one' => 'untuk Kebutuhan Enterprise',
            'from day one.' => 'untuk Kebutuhan Enterprise.',
            'Secure by design' => 'Keamanan Data Jadi Prioritas',
            'Your business and customer data stays private. Personal data is masked to keep sensitive information protected, backed by ISO 27001 certified security practices.' => 'Data perusahaan dan pelanggan tetap terlindungi. Informasi pribadi disamarkan untuk menjaga kerahasiaan data sensitif, didukung praktik keamanan bersertifikasi ISO 27001.',
            'ISO 27001' => 'ISO 27001',
            'Data masking' => 'Data Masking',
            'Deploy anywhere' => 'Fleksibel Sesuai Infrastruktur Anda',
            'Run Kouventa in the cloud, on-premise on your own servers, or hybrid, so it fits your IT policies, infrastructure and data residency needs.' => 'Jalankan Kouventa melalui cloud, on-premise, atau hybrid, sesuai infrastruktur, kebijakan IT, dan kebutuhan penyimpanan data perusahaan Anda.',
            'Cloud' => 'Cloud',
            'On-premise' => 'On-premise',
            'Hybrid' => 'Hybrid',
            'You\'re in control' => 'Kendali Penuh di Tangan Anda',
            'Decide who can see and do what with role-based access, review every activity with a complete audit trail, and set custom rules so AI works within your policies.' => 'Atur hak akses berdasarkan peran, pantau setiap aktivitas melalui jejak audit yang lengkap, dan tetapkan aturan khusus agar AI selalu bekerja sesuai kebijakan perusahaan.',
            'Role-based access' => 'Akses Berbasis Peran',
            'Audit trail' => 'Jejak Audit',
            'Custom rules' => 'Aturan Khusus',
            'Local support' => 'Dukungan Lokal untuk Bisnis',
            'A local team that understands your business, from onboarding to daily operations, with support up to 24/7, available online and on-site.' => 'Tim lokal Kouventa siap mendampingi Anda, mulai dari implementasi hingga operasional harian, dengan dukungan online maupun on-site hingga 24/7.',
            'Up to 24/7' => 'Hingga 24/7',
            'Online' => 'Online',
            'On-site' => 'On-site',
            'Technology Partners' => 'Mitra Teknologi',
            'Watch more on YouTube' => 'Tonton Video Lainnya di YouTube',
            'Previous video' => 'Video sebelumnya',
            'Next video' => 'Video berikutnya',
            'Previous story' => 'Testimoni sebelumnya',
            'Next story' => 'Testimoni berikutnya',
            'Close modal' => 'Tutup',
            'See Kouventa in action.' => 'Kenali Kouventa Lebih Dekat',
            'Ready to see it work for your business?' => 'Maksimalkan Potensi AI untuk Bisnis Anda',
            'Explore more →' => 'Kenali Solusinya →',
            'AI Company Wikipedia: instant answers from your company knowledge' => 'AI Company Wikipedia: jawaban instan dari informasi perusahaan Anda',
            'AI Task Force: automate invoice reconciliation with human approval' => 'AI Task Force: otomatisasi rekonsiliasi invoice dengan persetujuan Anda',
            'Omnichannel inbox: from Instagram DM to WhatsApp campaign' => 'Omnichannel inbox: dari DM Instagram hingga kampanye WhatsApp',
            'And many more' => 'Dan masih banyak lagi',
            'reduction in customer service tickets.' => 'Penurunan jumlah tiket layanan pelanggan',
            'efficiency gain in operational lead time.' => 'Peningkatan efisiensi waktu operasional',
            'General Manager of DPay' => 'General Manager DPay',
            'time saved in sending promotional broadcasts & confirmations.' => 'Penghematan waktu pengiriman pesan promosi dan konfirmasi',
            'increase in guest response rates.' => 'Peningkatan tingkat respons tamu',
            'Corporate Sales Admin at Liberta' => 'Corporate Sales Admin Liberta',
            'improvement in customer engagement' => 'Peningkatan interaksi pelanggan',
            'faster customer response time' => 'Respons kepada pelanggan yang lebih cepat',
            'CEO of PakeDriver' => 'CEO PakeDriver',
            'time savings in daily communication and coordination' => 'Penghematan waktu komunikasi dan koordinasi harian',
            'reduction in operational costs' => 'Penurunan biaya operasional',
            'Partnership Specialist, PT Kaluna Indonesia Group' => 'Partnership Specialist, PT Kaluna Indonesia Group',
            'Your AI needs' => 'Kebutuhan AI Anda',
            'See the products for' => 'Lihat Produk untuk',
            'Highlighted: how each product helps in' => 'Sorotan: Peran setiap produk dalam tahap',
            'Show all products' => 'Tampilkan Semua Produk',
            'Pick a journey stage above to see which products help' => 'Pilih tahapan di atas untuk melihat produk yang mendukung',
            'What held your AI back,' => 'Atasi Tantangan dalam',
            'now solved' => 'Mengadopsi AI',
            'now solved.' => 'Mengadopsi AI.',
            'from answers to action' => 'dari Analisis hingga Eksekusi',
            'Integrate with Any Channel' => 'Hubungkan AI ke Berbagai Aplikasi & Kanal',
            'Plug your AI into any app or channel your teams and customers already use.' => 'Integrasikan AI dengan aplikasi dan kanal komunikasi yang sudah digunakan oleh tim maupun pelanggan Anda.',
            'Internal apps' => 'Aplikasi Internal',
            'Replay' => 'Putar Ulang',
            'COMING SOON' => 'SEGERA HADIR',
            'via Webhook' => 'via Webhook',
            'Challenges' => 'Tantangan',
            'How Kouventa AI helps' => 'Solusi Kouventa AI',
            'How Kouventa helps' => 'Solusi Kouventa',
            'Business impact' => 'Dampak Nyata bagi Bisnis',
            'WhatsApp Broadcast' => 'WhatsApp Broadcast',
            'Chatbot' => 'Chatbot',
            'Omnichannel' => 'Omnichannel',
            'Authentication' => 'Authentication',
            'WhatsApp Flows' => 'WhatsApp Flows',
            'Cross Platform Integrations' => 'Cross Platform Integrations',
            'Ticket Creation' => 'Ticket Creation',
            'CSAT Survey' => 'CSAT Survey',
            '1 profile · 4 channels' => '1 profil · 4 kanal',
            'All channels' => 'Semua kanal',
            'One profile, two channels' => 'Satu profil, dua kanal',
            'One inbox for all channels' => 'Satu inbox untuk semua kanal',
            'One inbox for every channel' => 'Satu inbox untuk semua kanal',
            'Connect across channels' => 'Terhubung di semua kanal',
            'One conversation, every channel' => 'Satu percakapan, semua kanal',
            'Support customers on any channel' => 'Layani pelanggan di kanal apa pun',
            'Conversations are scattered across channels' => 'Percakapan tersebar di berbagai kanal',
            'Customer conversations scattered across multiple channels' => 'Percakapan pelanggan tersebar di berbagai kanal',
            'Reach and engage potential customers with targeted campaigns across channels.' => 'Jangkau calon pelanggan melalui kampanye yang tepat sasaran di berbagai kanal.',
            'Improve customer engagement across channels' => 'Bangun interaksi pelanggan di berbagai kanal',
            'Bring answers to the channels people already use' => 'Hadirkan jawaban di kanal yang sudah biasa dipakai',
            'Deploy on Any Channel' => 'Terapkan di Kanal Apa Pun',
            'Delivery channels' => 'Kanal Komunikasi',
            'Livechat channel' => 'Kanal Live Chat',
            'Custom APIs, dashboards, channels, or integrations.' => 'Kembangkan API, dashboard, kanal komunikasi, atau integrasi khusus sesuai kebutuhan perusahaan.',
            'Add WhatsApp delivery channel with omnichannel inbox.' => 'Tambahkan WhatsApp sebagai kanal komunikasi, lengkap dengan omnichannel inbox untuk mengelola percakapan pelanggan.',
            'Reach more customers, respond faster, and keep conversations seamless on WhatsApp and beyond.' => 'Jangkau lebih banyak pelanggan, berikan respons cepat, dan kelola percakapan tanpa hambatan melalui WhatsApp dan berbagai kanal lainnya.',
            'Compare every feature' => 'Bandingkan Fitur Setiap Paket',
            'The full picture of what each Artificial Intelligence tier includes.' => 'Lihat seluruh fitur yang tersedia dalam masing-masing paket Artificial Intelligence.',
            'The full picture of what each Customer Engagement tier includes.' => 'Lihat seluruh fitur yang tersedia dalam masing-masing paket Customer Engagement.',
            'Expand all' => 'Tampilkan Semua',
            'Collapse all' => 'Tutup Semua',
            'Feature' => 'Fitur',
            'Add-on' => 'Add-on',
            'Conversations / month' => 'Jumlah Percakapan / Bulan',
            'Rate (IDR)' => 'Tarif (IDR)',
            'Subtotal (IDR)' => 'Subtotal (IDR)',
            'Monthly active users' => 'Pengguna Aktif Bulanan',
            'Unique numbers broadcast to' => 'Jumlah Nomor Unik Penerima Broadcast',
            'Unique inbound numbers' => 'Jumlah Nomor Unik Pesan Masuk',
            'Up to 3,000 users: Starter. 3,001 to 15,000: Professional. Above 15,000: custom plan.' => 'Ketentuan Paket: Hingga 3.000 pengguna: Starter · 3.001–15.000 pengguna: Professional · Di atas 15.000 pengguna: Paket khusus.',
            'Rates are per conversation and follow Meta\'s WhatsApp pricing, which may change.' => 'Tarif dihitung per percakapan dan mengikuti ketentuan harga WhatsApp dari Meta yang dapat berubah sewaktu-waktu.',
            'YOUR ESTIMATE' => 'ESTIMASI BIAYA ANDA',
            'Your plan' => 'Paket Anda',
            'Platform fee / month' => 'Biaya platform / bulan',
            'Conversation fee / month' => 'Biaya percakapan / bulan',
            'Platform + conversation / month' => 'Biaya platform + percakapan / bulan',
            'Grand total / year' => 'Total estimasi / tahun',
            'More than 15,000 active users?' => 'Lebih dari 15.000 pengguna aktif?',
            'You\'re ready for an enterprise setup. Talk to our team for a plan tailored to your volume, channels and integrations.' => 'Anda siap untuk solusi skala enterprise. Diskusikan dengan tim kami untuk paket yang disesuaikan dengan volume, kanal komunikasi, dan integrasi bisnis Anda.',
            'Talk to sales' => 'Hubungi Tim Sales',
            'Talk to Sales' => 'Hubungi Tim Sales',
            'Contact sales' => 'Hubungi Tim Sales',
            'Book a working session' => 'Jadwalkan Sesi Konsultasi',
            'category_articles_prefix' => 'Artikel dalam kategori',
            'tag_articles_prefix' => 'Artikel bertopik',
            'search_results_prefix' => 'Hasil pencarian untuk',
            'insight_desc' => 'Temukan pemikiran dan wawasan terbaru kami seputar Agentic AI, otomatisasi WhatsApp Business, dan inovasi Generative AI.',
            'cta_sidebar_title' => 'Tingkatkan Skala Alur Kerja Perusahaan dengan Agentic AI',
            'cta_sidebar_desc' => 'Hubungkan sistem, otomatiskan proses keuangan, HR, dan interaksi pelanggan dengan kendali yang terukur.',
            'Back to Blog' => 'Kembali ke Blog',
            'View all articles' => 'Lihat semua artikel',
            'Schedule a Live Product Consultation' => 'Jadwalkan Konsultasi Produk Langsung',
            'Book a working session with our solution team. We\'ll map your use cases to the right tier and deployment.' => 'Jadwalkan sesi konsultasi bersama tim solusi kami. Kami bantu memetakan kebutuhan Anda ke paket dan deployment yang tepat.',
            'Please fix the errors below:' => 'Mohon perbaiki kesalahan berikut:',
            'Select an option' => 'Pilih salah satu',
            'Verification Code' => 'Kode Verifikasi',
            'Enter 4-digit code sent to' => 'Masukkan 4 digit kode yang dikirim ke',
            'Sent' => 'Terkirim',
            'Verify' => 'Verifikasi',
            'Verified' => 'Terverifikasi',
            'Verifying...' => 'Memverifikasi...',
            'Confirm OTP' => 'Konfirmasi OTP',
            'Didn\'t receive the code?' => 'Belum menerima kode?',
            'Resend' => 'Kirim ulang',
            'Resend in' => 'Kirim ulang dalam',
            'Resend via WhatsApp' => 'Kirim ulang via WhatsApp',
            'WhatsApp Number' => 'Nomor WhatsApp',
            'WhatsApp number verified successfully' => 'Nomor WhatsApp berhasil diverifikasi',
            'Change number' => 'Ubah nomor',
            'Please verify your WhatsApp phone number with the OTP code.' => 'Mohon verifikasi nomor WhatsApp Anda menggunakan kode OTP.',
            'Please enter a valid phone number (min. 10 digits).' => 'Mohon masukkan nomor telepon yang valid (min. 10 digit).',
            'OTP sent to your WhatsApp.' => 'Kode OTP telah dikirim ke WhatsApp Anda.',
            'Failed to send OTP.' => 'Gagal mengirim kode OTP.',
            'Network error while sending OTP. Please try again.' => 'Gangguan jaringan saat mengirim OTP. Silakan coba lagi.',
            'Invalid verification code.' => 'Kode verifikasi tidak valid.',
            'Network error while verifying OTP.' => 'Gangguan jaringan saat memverifikasi OTP.',
            'This field is required' => 'Kolom ini wajib diisi',
            'Start a Conversation' => 'Mulai Percakapan',
            'Connecting to WhatsApp...' => 'Menghubungkan ke WhatsApp...',
            'Thank you! We are opening a WhatsApp conversation with our solution specialist.' => 'Terima kasih! Kami sedang membuka percakapan WhatsApp dengan spesialis solusi kami.',
            'Please enter your name' => 'Mohon masukkan nama Anda',
            'Please enter your email' => 'Mohon masukkan alamat email Anda',
            'Please enter your company' => 'Mohon masukkan nama perusahaan Anda',
            'Please select your job role' => 'Mohon pilih peran/divisi Anda',
            'Please select your position' => 'Mohon pilih jabatan Anda',
            'Please accept the privacy policy' => 'Mohon setujui kebijakan privasi',
            'An error occurred. Please try again.' => 'Terjadi kesalahan. Silakan coba lagi.',
            'Failed to submit. Please try again.' => 'Gagal mengirim formulir. Silakan coba lagi.',
            'Sending...' => 'Mengirim...',
            'Send' => 'Kirim',
            'Submit' => 'Kirim Permintaan Demo',
            'Chat on WhatsApp' => 'Chat via WhatsApp',
            'consent_book-demo' => 'Dengan mengirimkan data pribadi Anda pada kolom di atas, PT Helios Informatika Nusantara beserta afiliasinya akan mengumpulkan dan memproses informasi tersebut. Untuk mempelajari praktik privasi kami lebih lanjut, silakan merujuk pada <a href=\'/id/privacy-policy/\' style=\'color: #13803F; font-weight: 600\'>Kebijakan Privasi</a> dan <a href=\'/id/terms-conditions/\' style=\'color: #13803F; font-weight: 600\'>Syarat & Ketentuan</a> PT Helios Informatika Nusantara.',
            'consent_whatsapp-chat' => 'Dengan mengirimkan data pribadi Anda pada kolom di atas, PT Helios Informatika Nusantara beserta afiliasinya akan mengumpulkan dan memproses informasi tersebut sesuai dengan <a href=\'/id/privacy-policy/\' style=\'color: #13803F; font-weight: 600\'>Kebijakan Privasi</a> PT Helios Informatika Nusantara.',
            'Kouventa AI' => 'Kouventa AI',
            'Kouventa Customer Engagement' => 'Kouventa Customer Engagement',
            'Both Solutions' => 'Kedua Solusi (AI & Customer Engagement)',
            'Others / Need Consultation' => 'Lainnya / Butuh Konsultasi',
            'Developer/DBA/System Analysis' => 'Developer/DBA/System Analyst',
            'HR' => 'HR / Sumber Daya Manusia',
            'IT/MIS' => 'IT/MIS',
            'Legal' => 'Hukum (Legal)',
            'Logistic/Purchasing' => 'Logistik / Pengadaan',
            'Management Operational' => 'Manajemen Operasional',
            'Media' => 'Media & Komunikasi',
            'Pre-Sales' => 'Pre-Sales',
            'Sales/Frontliner' => 'Penjualan / Frontliner',
            'System Engineer' => 'System Engineer',
            'User' => 'Pengguna / User',
            'Other' => 'Lainnya',
            'President Director' => 'Presiden Direktur',
            'C-Level' => 'C-Level (CEO / CTO / CFO / COO)',
            'General Manager' => 'General Manager',
            'Manager' => 'Manajer',
            'Supervisor/Team Leader' => 'Supervisor / Team Leader',
            'Staff' => 'Staf',
            'Agile' => 'Agile',
            'Adaptive' => 'Adaptive',
            'AI Friendly' => 'AI Friendly',
            'We focus on collaboration, responsiveness, and delivering working solutions to foster innovation and exceed stakeholder expectations.' => 'Kami mengutamakan kolaborasi, respons yang cepat, dan solusi yang benar-benar dapat dijalankan untuk mendorong inovasi serta melampaui ekspektasi para pemangku kepentingan.',
            'We thrive on adaptability, shaping solutions to evolving needs. Our success is rooted in embracing change, growth, and innovation.' => 'Kami tumbuh dengan kemampuan untuk beradaptasi, membangun solusi yang selaras dengan kebutuhan yang terus berkembang. Perjalanan kami didorong oleh semangat untuk terus berubah, berkembang, dan berinovasi.',
            'We excel with AI-friendly innovation, leveraging technology to enhance customer experiences and create meaningful, future-ready interactions.' => 'Kami menghadirkan inovasi yang ramah AI dengan memanfaatkan teknologi untuk meningkatkan pengalaman pelanggan dan menciptakan interaksi yang relevan, bermakna, dan siap menghadapi masa depan.',
            'Established' => 'Awal Pendirian',
            'PT Helios Informatika Nusantara (Helios) was established in 2014 as IT Value Added Distributor (VAD). As a member of PT Computrade Technology International (CTI Group), Helios collaborates with some of the world\'s leading IT global companies to provide our clients with cutting-edge and innovative technologies.' => 'PT Helios Informatika Nusantara (Helios) didirikan pada tahun 2014 sebagai Value Added Distributor (VAD) di bidang IT. Sebagai bagian dari CTI Group, Helios bekerja sama dengan berbagai perusahaan IT global terkemuka untuk menghadirkan teknologi inovatif dan terdepan bagi para pelanggan.',
            'Embracing The Digital Era' => 'Menyambut Era Digital',
            'We created Kouventa, an All-In-One Customer Engagement solution, to help businesses maintain and grow their customer engagement. We are also committed to providing great service and support to our clients who wish to maximize the usefulness of technology such as Generative AI technology, and API Integration.' => 'Kami menghadirkan Kouventa sebagai solusi Customer Engagement all-in-one untuk membantu bisnis menjaga sekaligus meningkatkan interaksi dengan pelanggan. Kami juga berkomitmen mendukung pelanggan yang ingin memaksimalkan pemanfaatan teknologi seperti Generative AI dan integrasi API.',
            'Advancing The Generative AI Solutions' => 'Mendorong Solusi Generative AI',
            'Kouventa provides an AI Company Wikipedia solution based on Gen-AI technology, crafted to address enterprise demands for advanced AI adoption in complex operations.' => 'Kouventa menghadirkan AI Company Wikipedia, solusi berbasis Generative AI yang dirancang untuk menjawab kebutuhan perusahaan dalam mengadopsi AI secara lebih canggih di lingkungan operasional yang kompleks.',
            'Agentic AI with AI Task Force' => 'Agentic AI',
            'Kouventa launched AI Task Force, its Agentic AI solution, allowing intelligent agents to reason, plan, and take action across enterprise applications to automate business processes from start to finish.' => 'Kouventa meluncurkan AI Task Force, solusi Agentic AI yang memungkinkan agen cerdas untuk menganalisis, merencanakan, dan menjalankan tindakan di berbagai aplikasi perusahaan guna mengotomatiskan proses bisnis secara menyeluruh.',
        ],
            'default' => [
            'All' => 'Semua',
            'Search' => 'Cari',
            'No articles in this category yet.' => 'Belum ada artikel dalam kategori ini.',
            'minutes reading' => 'menit baca',
            'Read More' => 'Baca Selengkapnya',
            'Share' => 'Bagikan',
            'Tags' => 'Topik',
            'Previous Article' => 'Artikel Sebelumnya',
            'All Articles' => 'Semua Artikel',
            'Next Article' => 'Artikel Berikutnya',
            'Table of Contents' => 'Daftar Isi',
            'Book a Demo' => 'Jadwalkan Demo',
            'READ NEXT' => 'BACA JUGA',
            'Related Articles' => 'Artikel Terkait',
        ],
        ];

        foreach ($groups as $group => $items) {
            foreach ($items as $key => $idVal) {
                $stk = StringTranslationKey::firstOrCreate(
                    ['group' => $group, 'key' => $key],
                    ['default_value' => $key]
                );

                // Ensure EN default exists when not yet populated (never overwrite non-consent EN text if custom)
                if (! str_starts_with($key, 'consent_')) {
                    $enTrans = StringTranslation::firstOrNew([
                        'translation_key_id' => $stk->id,
                        'locale' => 'en',
                    ]);
                    if (! $enTrans->exists || $enTrans->value === '' || $enTrans->value === null) {
                        $enTrans->value = $key;
                        $enTrans->save();
                    }
                }

                $idTrans = StringTranslation::firstOrNew([
                    'translation_key_id' => $stk->id,
                    'locale' => 'id',
                ]);
                if ($idTrans->value !== $idVal) {
                    $idTrans->value = $idVal;
                    $idTrans->save();
                }
            }
        }

        // Sweep any remaining Indonesian StringTranslation values containing standalone "channel"/"saluran" (preserving Omnichannel)
        StringTranslation::where('locale', 'id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                $val = (string) $row->value;
                $updated = preg_replace('/(?<!omni)\bChannels\b/', 'Kanal', $val);
                $updated = preg_replace('/(?<!omni)\bChannel\b/', 'Kanal', $updated);
                $updated = preg_replace('/(?<!omni)\bchannels\b/', 'kanal', $updated);
                $updated = preg_replace('/(?<!omni)\bchannel\b/', 'kanal', $updated);
                $updated = preg_replace('/\bSaluran\b/', 'Kanal', $updated);
                $updated = preg_replace('/\bsaluran\b/', 'kanal', $updated);
                if ($updated !== $val) {
                    $row->value = $updated;
                    $row->save();
                }
            }
        });
    }
}
