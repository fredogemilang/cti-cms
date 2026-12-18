<?php

namespace Database\Seeders;

use App\Models\CptEntry;
use App\Models\CustomPostType;
use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class CsiClientInsightsSeeder extends Seeder
{
    public function run(): void
    {
        $cpt = CustomPostType::updateOrCreate(
            ['slug' => 'client_insight'],
            [
                'name' => 'Client Insights',
                'singular_label' => 'Client Insight',
                'plural_label' => 'Client Insights',
                'icon' => 'reviews',
                'description' => 'Client case studies and testimonials displayed in the Real Insights section on the homepage.',
                'is_hierarchical' => false,
                'show_in_menu' => true,
                'show_in_rest' => false,
                'has_archive' => false,
                'publicly_queryable' => false,
                'supports' => ['title', 'thumbnail'],
                'is_active' => true,
                'settings' => [
                    'meta_boxes' => [
                        [
                            'id' => 'insight_details',
                            'title' => 'Case Study & Testimonial Details',
                            'context' => 'normal',
                        ],
                    ],
                ],
                'translations' => [
                    'en' => [
                        'singular_label' => 'Client Insight',
                        'plural_label' => 'Client Insights',
                        'slug' => 'client_insight',
                        'description' => 'Client case studies and testimonials displayed in the Real Insights section on the homepage.',
                    ],
                    'id' => [
                        'singular_label' => 'Cerita Klien',
                        'plural_label' => 'Client Insights',
                        'slug' => 'client_insight',
                        'description' => 'Studi kasus dan testimoni klien yang ditampilkan pada seksi Real Insights di halaman depan.',
                    ],
                ],
            ]
        );

        $fields = [
            [
                'name' => 'industry_category',
                'label' => 'Industry Tab Label',
                'type' => 'text',
                'description' => 'Industry filter tab on Homepage (e.g. Education, Construction, Healthcare, Banking, Government, Manufacturing). Items sharing the same industry name are grouped into one tab.',
                'is_required' => true,
                'order' => 1,
            ],
            [
                'name' => 'quote',
                'label' => 'Client Testimonial / Quote',
                'type' => 'textarea',
                'description' => 'Customer testimonial quote shown inside the card.',
                'is_required' => true,
                'order' => 2,
            ],
            [
                'name' => 'author_name',
                'label' => 'Spokesperson / Author Name',
                'type' => 'text',
                'description' => 'Full name of the client spokesperson (e.g. Saefuddin).',
                'is_required' => false,
                'order' => 3,
            ],
            [
                'name' => 'author_role',
                'label' => 'Role / Position & Organization',
                'type' => 'textarea',
                'description' => 'Job title and company/institution name (supports multi-line).',
                'is_required' => false,
                'order' => 4,
            ],
            [
                'name' => 'case_image',
                'label' => 'Case Study Photo',
                'type' => 'media',
                'description' => 'Left-side case study photo on the card (falls back to Featured Image if empty).',
                'is_required' => false,
                'order' => 5,
            ],
            [
                'name' => 'client_logo',
                'label' => 'Client Organization Logo',
                'type' => 'media',
                'description' => 'Client logo displayed at the bottom-right of the testimonial card.',
                'is_required' => false,
                'order' => 6,
            ],
        ];

        $keptIds = [];
        foreach ($fields as $fieldDef) {
            $field = $cpt->metaFields()->updateOrCreate(
                ['name' => $fieldDef['name']],
                array_merge($fieldDef, [
                    'field_group' => 'insight_details',
                    'is_active' => true,
                ])
            );
            $keptIds[] = $field->id;
        }
        $cpt->metaFields()->whereNotIn('id', $keptIds)->delete();

        $authorId = User::query()->orderBy('id')->value('id') ?? 1;

        $seedItems = [
            [
                'slug' => 'universitas-halu-oleo',
                'menu_order' => 1,
                'industry_en' => 'Education',
                'industry_id' => 'Education',
                'title_en' => 'Accelerating Academic Productivity for 40,000+ Campus Community Members',
                'title_id' => 'Meningkatkan Produktivitas Akademik bagi Lebih dari 40.000 Sivitas Akademika',
                'quote_en' => '"Our enterprise networking solutions from Converion Informatica eliminate bottlenecks and Wi-Fi dead zones across the entire campus environment. Seamless connectivity powered by 788+ access points ensures smooth and uninterrupted access to academic information systems, research platforms, and daily administrative operations."',
                'quote_id' => '"Solusi enterprise networking dari Converion Informatica membantu mengatasi bottleneck dan area dengan jangkauan Wi-Fi terbatas di seluruh lingkungan kampus. Dengan konektivitas yang lancar melalui lebih dari 788 access point, sivitas akademika dapat mengakses sistem informasi akademik, platform penelitian, dan berbagai kebutuhan administrasi sehari-hari dengan lebih mudah dan tanpa gangguan."',
                'author_name' => 'Saefuddin',
                'role_en' => "Head of the Academic Support Unit (UPA)\nInformation and Communication Technology",
                'role_id' => "Kepala Unit Penunjang Akademik (UPA)\nTeknologi Informasi dan Komunikasi",
                'image_title' => 'case-halu-oleo-campus',
                'logo_title' => 'logo-halu-oleo',
            ],
            [
                'slug' => 'universitas-bengkulu',
                'menu_order' => 2,
                'industry_en' => 'Education',
                'industry_id' => 'Education',
                'title_en' => 'Supporting 8,000+ Students & Accelerating E-Learning Performance with All-Flash Storage',
                'title_id' => 'Mendukung Lebih dari 8.000 Mahasiswa dan Meningkatkan Performa E-Learning dengan All-Flash Storage',
                'quote_en' => '"To support the seamless academic activities of more than 8,000 students, our transition to all-flash storage with the Converion team has significantly increased data read and write speeds. Growing e-learning workloads and demands across campus applications can now be handled instantly without storage-related bottlenecks."',
                'quote_id' => '"Untuk mendukung kelancaran aktivitas akademik lebih dari 8.000 mahasiswa, transisi ke all-flash storage bersama tim Converion telah meningkatkan kecepatan baca dan tulis data secara signifikan. Kini, peningkatan beban kerja e-learning dan kebutuhan aplikasi kampus dapat ditangani dengan lebih cepat tanpa terkendala bottleneck pada storage."',
                'author_name' => 'Funny Farady',
                'role_en' => 'Head of SIM Center, LPTIK, Universitas Bengkulu',
                'role_id' => 'Head of SIM Center, LPTIK, Universitas Bengkulu',
                'image_title' => 'case-univ-bengkulu',
                'logo_title' => 'client-5',
            ],
            [
                'slug' => 'wika',
                'menu_order' => 3,
                'industry_en' => 'Construction',
                'industry_id' => 'Construction',
                'title_en' => 'Zero Downtime & Uninterrupted Operations for Mission-Critical Enterprise Systems',
                'title_id' => 'Modernisasi Sistem Enterprise Tanpa Downtime untuk Menjamin Kelancaran Operasional',
                'quote_en' => '"As a large-scale infrastructure company, our systems must remain operational 24/7. With Converion Informatica, our storage controller modernization and upgrade process was successfully completed outside business hours with zero downtime, ensuring the security and stability of all operational data and critical ERP backups."',
                'quote_id' => '"Sebagai perusahaan infrastruktur berskala besar, kami harus memastikan sistem tetap beroperasi 24/7. Bersama Converion Informatica, proses modernisasi dan upgrade storage controller berhasil diselesaikan di luar jam operasional tanpa downtime. Hal ini turut menjaga keamanan dan stabilitas seluruh data operasional serta backup ERP yang bersifat kritikal."',
                'author_name' => 'Boggi Haryo',
                'role_en' => 'Network Infrastructure & OM Manager, WIKA',
                'role_id' => 'Network Infrastructure & OM Manager, WIKA',
                'image_title' => 'case-wika',
                'logo_title' => 'client-2',
            ],
            [
                'slug' => 'rsud-dr-iskak-tulungagung',
                'menu_order' => 4,
                'industry_en' => 'Healthcare',
                'industry_id' => 'Healthcare',
                'title_en' => '24/7 IT Operational Readiness & Seamless Data Migration',
                'title_id' => 'Menjaga Kesiapan Operasional IT 24/7 dan Memastikan Migrasi Data Berjalan Lancar',
                'quote_en' => '"As a referral hospital operating 24/7, IT system reliability is critical to patient care and safety. Converion Informatica\'s enterprise storage solutions ensure that thousands of medical records and clinical histories can be accessed instantly by doctors and medical professionals, accurately and without disruption."',
                'quote_id' => '"Sebagai rumah sakit rujukan yang beroperasi 24/7, keandalan sistem IT sangat penting untuk mendukung pelayanan dan keselamatan pasien. Solusi enterprise storage dari Converion Informatica memastikan ribuan rekam medis dan riwayat klinis dapat diakses secara cepat dan akurat oleh dokter serta tenaga medis tanpa gangguan."',
                'author_name' => 'Heru Eko Susanto',
                'role_en' => 'Sub-Coordinator of Analysis & Monitoring, RSUD dr. Iskak Tulungagung',
                'role_id' => 'Sub-Coordinator of Analysis & Monitoring, RSUD dr. Iskak Tulungagung',
                'image_title' => 'case-rsud-iskak',
                'logo_title' => 'client-3',
            ],
            [
                'slug' => 'exim-bank-indonesia',
                'menu_order' => 5,
                'industry_en' => 'Banking',
                'industry_id' => 'Banking',
                'title_en' => 'Seamless Data Synchronization Across Branches Nationwide',
                'title_id' => 'Sinkronisasi Data Antar Cabang di Seluruh Indonesia dengan Lebih Lancar',
                'quote_en' => '"With EasiShare as our file-sharing and management solution, we now have an integrated on-premises system equipped with antivirus protection and early threat detection to ensure data control and security. Implemented by PT Converion Solution Informatica, the solution also enables seamless file synchronization and sharing across our branches throughout Indonesia. This solution has greatly supported our business operations."',
                'quote_id' => '"Dengan EasiShare sebagai solusi file sharing dan management, kini kami memiliki sistem on-premises yang terintegrasi, dilengkapi perlindungan antivirus dan deteksi dini ancaman untuk memastikan kontrol serta keamanan data. Diimplementasikan oleh PT Converion Solution Informatica, solusi ini juga memungkinkan sinkronisasi dan berbagi file antar cabang di seluruh Indonesia dengan lebih lancar. Kehadirannya sangat mendukung kelancaran operasional bisnis kami."',
                'author_name' => 'David Sugiana',
                'role_en' => 'IT Infrastructure Officer, Exim Bank Indonesia',
                'role_id' => 'IT Infrastructure Officer, Exim Bank Indonesia',
                'image_title' => 'case-eximbank',
                'logo_title' => 'client-4',
            ],
        ];

        // Seed initial 5 items only if they do not exist yet so future admin edits are never overwritten
        foreach ($seedItems as $item) {
            $existing = CptEntry::withTrashed()
                ->where('post_type_id', $cpt->id)
                ->where('slug', $item['slug'])
                ->first();

            if ($existing) {
                continue;
            }

            $imagePath = Media::where('title', $item['image_title'])->latest('id')->value('path') ?? '';
            $logoPath = Media::where('title', $item['logo_title'])->latest('id')->value('path') ?? '';

            CptEntry::create([
                'post_type_id' => $cpt->id,
                'title' => $item['title_en'],
                'slug' => $item['slug'],
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $authorId,
                'menu_order' => $item['menu_order'],
                'featured_image' => $imagePath ?: null,
                'translations' => [
                    'id' => [
                        'title' => $item['title_id'],
                        'slug' => $item['slug'],
                    ],
                ],
                'meta' => [
                    'industry_category' => $item['industry_en'],
                    'quote' => $item['quote_en'],
                    'author_name' => $item['author_name'],
                    'author_role' => $item['role_en'],
                    'case_image' => $imagePath,
                    'client_logo' => $logoPath,
                    '_translations' => [
                        'id' => [
                            'industry_category' => $item['industry_id'],
                            'quote' => $item['quote_id'],
                            'author_name' => $item['author_name'],
                            'author_role' => $item['role_id'],
                            'case_image' => $imagePath,
                            'client_logo' => $logoPath,
                        ],
                    ],
                ],
            ]);
        }
    }
}
