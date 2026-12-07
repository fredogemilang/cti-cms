<?php

namespace Database\Seeders;

use App\Models\CptEntry;
use App\Models\CustomPostType;
use App\Models\Media;
use App\Models\MetaField;
use App\Services\MediaService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Plugins\CsiMenus\Models\NavMenu;
use Plugins\CsiMenus\Models\NavMenuItem;

class SolutionsSeeder extends Seeder
{
    public function run(): void
    {
        $cpt = $this->upsertPostTypeAndFields();
        $mediaMap = $this->importSolutionMedia();

        $alliancesCpt = CustomPostType::where('slug', 'technology-alliances')->first();
        $vendorIdsBySlug = $alliancesCpt
            ? CptEntry::where('post_type_id', $alliancesCpt->id)
                ->where('status', 'published')
                ->pluck('id', 'slug')
                ->all()
            : [];

        $resolveVendors = static function (array $slugs) use ($vendorIdsBySlug): array {
            $ids = [];
            foreach ($slugs as $slug) {
                if (isset($vendorIdsBySlug[$slug])) {
                    $ids[] = (int) $vendorIdsBySlug[$slug];
                }
            }

            return $ids;
        };

        foreach ($this->solutionsPayload($mediaMap, $resolveVendors) as $order => $item) {
            $entry = CptEntry::withTrashed()
                ->where('post_type_id', $cpt->id)
                ->where('slug', $item['slug'])
                ->first();

            if (! $entry) {
                $entry = new CptEntry;
                $entry->post_type_id = $cpt->id;
                $entry->slug = $item['slug'];
                $entry->author_id = 1;
            } elseif ($entry->trashed()) {
                $entry->restore();
            }

            $entry->title = $item['title_en'];
            $entry->excerpt = $item['subtitle_en'];
            $entry->content = $item['hero_subtitle_en'];
            $entry->featured_image = $item['modules_image'];
            $entry->status = 'published';
            $entry->published_at ??= now();
            $entry->menu_order = $order + 1;

            $entry->translations = [
                'en' => [
                    'title' => $item['title_en'],
                    'slug' => $item['slug'],
                    'excerpt' => $item['subtitle_en'],
                    'content' => $item['hero_subtitle_en'],
                ],
                'id' => [
                    'title' => $item['title_id'],
                    'slug' => $item['slug_id'],
                    'excerpt' => $item['subtitle_id'],
                    'content' => $item['hero_subtitle_id'],
                ],
            ];

            $entry->meta = [
                'subtitle' => $item['subtitle_en'],
                'archive_summary' => $item['archive_summary_en'],
                'archive_bullets' => implode("\n", $item['archive_bullets_en']),
                'cta_text' => $item['cta_en'],
                'icon' => $item['icon'],
                'accent_variant' => $item['accent_variant'],
                'hero_subtitle' => $item['hero_subtitle_en'],
                'modules_image' => $item['modules_image'],
                'modules_heading' => $item['modules_heading_en'],
                'modules' => $item['modules_en'],
                'services_heading' => $item['services_heading_en'],
                'services_subtitle' => $item['services_subtitle_en'],
                'services_cards' => $item['services_cards_en'],
                '_translations' => [
                    'id' => [
                        'subtitle' => $item['subtitle_id'],
                        'archive_summary' => $item['archive_summary_id'],
                        'archive_bullets' => implode("\n", $item['archive_bullets_id']),
                        'cta_text' => $item['cta_id'],
                        'hero_subtitle' => $item['hero_subtitle_id'],
                        'modules_heading' => $item['modules_heading_id'],
                        'modules' => $item['modules_id'],
                        'services_heading' => $item['services_heading_id'],
                        'services_subtitle' => $item['services_subtitle_id'],
                        'services_cards' => $item['services_cards_id'],
                    ],
                ],
            ];

            $entry->seo = [
                'title' => $item['title_en'].' Solutions | Converion Solution Informatica',
                'description' => $item['hero_subtitle_en'],
                '_translations' => [
                    'id' => [
                        'title' => 'Solusi '.$item['title_id'].' | Converion Solution Informatica',
                        'description' => $item['hero_subtitle_id'],
                    ],
                ],
            ];

            $entry->save();
            $this->command?->info("Synced solution: {$item['slug']} (#{$entry->id})");
        }

        $this->syncSolutionNavLinks();
    }

    protected function upsertPostTypeAndFields(): CustomPostType
    {
        $metaBoxes = [
            ['id' => 'overview_card', 'title' => 'Homepage Card & Hero Overview', 'context' => 'normal'],
            ['id' => 'modules_section', 'title' => 'Solution Modules & Related Products', 'context' => 'normal'],
            ['id' => 'services_section', 'title' => 'Related Services', 'context' => 'normal'],
        ];

        $cpt = CustomPostType::updateOrCreate(
            ['slug' => 'solutions'],
            [
                'name' => 'Solutions',
                'singular_label' => 'Solution',
                'plural_label' => 'Solutions',
                'description' => 'Enterprise IT solution pillars (Infrastructure, Cloud, Data & Platform, Security, AI).',
                'icon' => 'grid_view',
                'has_archive' => true,
                'publicly_queryable' => true,
                'show_in_menu' => true,
                'supports' => ['title', 'excerpt', 'thumbnail'],
                'is_active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Solutions',
                        'slug' => 'solutions',
                        'singular_label' => 'Solution',
                        'plural_label' => 'Solutions',
                    ],
                    'id' => [
                        'name' => 'Solusi',
                        'slug' => 'solusi',
                        'singular_label' => 'Solusi',
                        'plural_label' => 'Solusi',
                    ],
                ],
                'settings' => [
                    'meta_boxes' => $metaBoxes,
                ],
            ]
        );

        $fields = [
            [
                'name' => 'subtitle',
                'label' => 'Card Subtitle',
                'type' => 'text',
                'field_group' => 'overview_card',
                'description' => 'Short summary displayed on homepage card and mega menu',
                'order' => 1,
            ],
            [
                'name' => 'archive_summary',
                'label' => 'Solutions Archive Intro',
                'type' => 'textarea',
                'field_group' => 'overview_card',
                'description' => 'Overview paragraph displayed inside the /solutions accordion item.',
                'order' => 2,
            ],
            [
                'name' => 'archive_bullets',
                'label' => 'Solutions Archive Highlights (One per line)',
                'type' => 'textarea',
                'field_group' => 'overview_card',
                'description' => 'Bullet list displayed below the archive intro (use "Label: Description" per line).',
                'order' => 3,
            ],
            [
                'name' => 'cta_text',
                'label' => 'Card CTA Text',
                'type' => 'text',
                'field_group' => 'overview_card',
                'description' => 'Example: Explore Infrastructure Solutions',
                'order' => 4,
            ],
            [
                'name' => 'icon',
                'label' => 'Category Icon',
                'type' => 'media',
                'field_group' => 'overview_card',
                'order' => 5,
            ],
            [
                'name' => 'accent_variant',
                'label' => 'Accent Color Variant',
                'type' => 'select',
                'field_group' => 'overview_card',
                'options' => [
                    'choices' => [
                        'cyan' => 'Cyan -> Blue',
                        'orange' => 'Orange',
                    ],
                ],
                'order' => 6,
            ],
            [
                'name' => 'hero_subtitle',
                'label' => 'Hero Description',
                'type' => 'textarea',
                'field_group' => 'overview_card',
                'description' => 'Full description displayed below the H1 heading on the detail page.',
                'order' => 7,
            ],
            [
                'name' => 'modules_image',
                'label' => 'Default Modules Showcase Image',
                'type' => 'media',
                'field_group' => 'overview_card',
                'order' => 8,
            ],
            [
                'name' => 'modules_heading',
                'label' => 'Modules Section Heading',
                'type' => 'text',
                'field_group' => 'modules_section',
                'description' => 'Example: Core Infrastructure Modules',
                'order' => 7,
            ],
            [
                'name' => 'modules',
                'label' => 'Solution Modules',
                'type' => 'repeater',
                'field_group' => 'modules_section',
                'order' => 8,
                'options' => [
                    'repeater_fields' => [
                        ['name' => 'title', 'label' => 'Module Title', 'type' => 'text'],
                        ['name' => 'description', 'label' => 'Module Description', 'type' => 'textarea'],
                        ['name' => 'image', 'label' => 'Module Image (Optional Override)', 'type' => 'media'],
                        [
                            'name' => 'related_products',
                            'label' => 'Related Products (Technology Alliances)',
                            'type' => 'relationship',
                            'target_post_type' => 'technology-alliances',
                            'cardinality' => 'many_to_many',
                        ],
                    ],
                ],
            ],
            [
                'name' => 'services_heading',
                'label' => 'Related Services Heading',
                'type' => 'text',
                'field_group' => 'services_section',
                'description' => 'Example: Service Related to Infrastructure Solution',
                'order' => 9,
            ],
            [
                'name' => 'services_subtitle',
                'label' => 'Related Services Subtitle',
                'type' => 'textarea',
                'field_group' => 'services_section',
                'order' => 10,
            ],
            [
                'name' => 'services_cards',
                'label' => 'Service Cards',
                'type' => 'repeater',
                'field_group' => 'services_section',
                'order' => 11,
                'options' => [
                    'repeater_fields' => [
                        ['name' => 'icon', 'label' => 'Service Icon', 'type' => 'media'],
                        ['name' => 'title', 'label' => 'Service Title', 'type' => 'text'],
                        ['name' => 'description', 'label' => 'Summary Paragraph (Optional)', 'type' => 'textarea'],
                        ['name' => 'checklist_items', 'label' => 'Checklist Items (One per line)', 'type' => 'textarea'],
                    ],
                ],
            ],
        ];

        $activeNames = [];
        foreach ($fields as $f) {
            $activeNames[] = $f['name'];
            MetaField::updateOrCreate(
                [
                    'fieldable_type' => CustomPostType::class,
                    'fieldable_id' => $cpt->id,
                    'name' => $f['name'],
                ],
                [
                    'label' => $f['label'],
                    'type' => $f['type'],
                    'field_group' => $f['field_group'],
                    'description' => $f['description'] ?? null,
                    'options' => $f['options'] ?? null,
                    'is_required' => false,
                    'is_active' => true,
                    'order' => $f['order'],
                ]
            );
        }

        MetaField::where('fieldable_type', CustomPostType::class)
            ->where('fieldable_id', $cpt->id)
            ->whereNotIn('name', $activeNames)
            ->delete();

        return $cpt;
    }

    /**
     * Import local solution assets cleanly via MediaService (idempotent by original_filename).
     *
     * @return array<string, string> Map of filename => $media->path
     */
    protected function importSolutionMedia(): array
    {
        $dir = database_path('seeders/assets/solutions');
        $service = app(MediaService::class);
        $paths = [];

        foreach (glob($dir.'/*') ?: [] as $fullPath) {
            if (! is_file($fullPath)) {
                continue;
            }
            $basename = basename($fullPath);
            $existing = Media::where('original_filename', $basename)->latest('id')->first();

            if ($existing) {
                $paths[$basename] = $existing->path;

                continue;
            }

            $mime = str_ends_with($basename, '.svg') ? 'image/svg+xml' : (mime_content_type($fullPath) ?: 'image/png');
            $uploaded = new UploadedFile($fullPath, $basename, $mime, null, true);
            $media = $service->upload($uploaded, [
                'title' => pathinfo($basename, PATHINFO_FILENAME),
                'alt_text' => str_replace(['-', '.png', '.svg'], [' ', '', ''], $basename),
                'uploaded_by' => 1,
            ]);
            $paths[$basename] = $media->path;
        }

        return $paths;
    }

    /**
     * Update header/footer NavMenu links so Solutions & its 5 pillars point cleanly to the live CPT URLs.
     */
    protected function syncSolutionNavLinks(): void
    {
        if (! class_exists(NavMenu::class) || ! class_exists(NavMenuItem::class)) {
            return;
        }

        NavMenuItem::where('item_type', 'mega_solutions')
            ->get()
            ->each(function (NavMenuItem $item) {
                $trans = is_array($item->translations) ? $item->translations : [];
                $trans['id']['url'] = '/solusi';
                $item->update([
                    'url' => '/solutions',
                    'translations' => $trans,
                ]);
            });

        $footerPagesMenu = NavMenu::where('location', 'footer_pages')->first();
        if ($footerPagesMenu) {
            NavMenuItem::where('menu_id', $footerPagesMenu->id)
                ->where('title', 'Solutions')
                ->get()
                ->each(function (NavMenuItem $item) {
                    $trans = is_array($item->translations) ? $item->translations : [];
                    $trans['id']['url'] = '/solusi';
                    $item->update([
                        'url' => '/solutions',
                        'translations' => $trans,
                    ]);
                });
        }

        $footerSolutionsMenu = NavMenu::where('location', 'footer_solutions')->first();
        if ($footerSolutionsMenu) {
            $slugMap = [
                'Infrastructure' => ['/solutions/infrastructure', '/solusi/infrastruktur'],
                'Cloud' => ['/solutions/cloud', '/solusi/cloud'],
                'Data & Platform' => ['/solutions/data-platform', '/solusi/data-platform'],
                'Security' => ['/solutions/security', '/solusi/keamanan'],
                'Artificial Intelligence' => ['/solutions/artificial-intelligence', '/solusi/artificial-intelligence'],
            ];

            foreach ($slugMap as $title => [$enUrl, $idUrl]) {
                NavMenuItem::where('menu_id', $footerSolutionsMenu->id)
                    ->where('title', $title)
                    ->get()
                    ->each(function (NavMenuItem $item) use ($enUrl, $idUrl) {
                        $trans = is_array($item->translations) ? $item->translations : [];
                        $trans['id']['url'] = $idUrl;
                        $item->update([
                            'url' => $enUrl,
                            'translations' => $trans,
                        ]);
                    });
            }
        }
    }

    /**
     * Complete bilingual dataset for all 5 Solutions mapped strictly to Figma + technology-alliances slugs.
     *
     * @param  array<string, string>  $m
     * @return array<int, array<string, mixed>>
     */
    protected function solutionsPayload(array $m, callable $resolveVendors): array
    {
        $buildModules = static function (array $rows) use ($resolveVendors): array {
            $en = [];
            $id = [];
            foreach ($rows as $row) {
                $vendorIds = $resolveVendors($row['vendors']);
                $en[] = [
                    'title' => $row['title_en'],
                    'description' => $row['desc_en'],
                    'image' => $row['image'] ?? '',
                    'related_products' => $vendorIds,
                ];
                $id[] = [
                    'title' => $row['title_id'],
                    'description' => $row['desc_id'],
                    'image' => $row['image'] ?? '',
                    'related_products' => $vendorIds,
                ];
            }

            return [$en, $id];
        };

        $buildServices = static function (array $rows): array {
            $en = [];
            $id = [];
            foreach ($rows as $row) {
                $en[] = [
                    'icon' => $row['icon'],
                    'title' => $row['title_en'],
                    'description' => $row['desc_en'] ?? '',
                    'checklist_items' => implode("\n", $row['checks_en'] ?? []),
                ];
                $id[] = [
                    'icon' => $row['icon'],
                    'title' => $row['title_id'],
                    'description' => $row['desc_id'] ?? '',
                    'checklist_items' => implode("\n", $row['checks_id'] ?? []),
                ];
            }

            return [$en, $id];
        };

        [$infraModEn, $infraModId] = $buildModules([
            [
                'title_en' => 'Server & Storage Infrastructure',
                'title_id' => 'Infrastruktur Server & Storage',
                'desc_en' => 'Run mission-critical virtualization and cloud workloads on enterprise servers, HCI clusters, and high-density all-flash NVMe storage.',
                'desc_id' => 'Jalankan virtualisasi workload dan cloud yang kritis dengan server enterprise, klaster HCI, dan storage all-flash NVMe berkapasitas tinggi.',
                'vendors' => ['lenovo', 'penguin-solutions', 'asrock-rack', 'netapp', 'supermicro'],
            ],
            [
                'title_en' => 'Network Solutions',
                'title_id' => 'Solusi Jaringan',
                'desc_en' => 'Move traffic through low-latency spine-and-leaf fabrics and non-blocking switches, connect sites with SD-WAN, and enforce zero-trust microsegmentation.',
                'desc_id' => 'Hubungkan jaringan antarlokasi lewat SD-WAN, lancarkan trafik dengan spine-and-leaf berlatensi rendah dan switch non-blocking, lalu batasi akses melalui mikrosegmentasi zero-trust.',
                'vendors' => ['smartoptics', 'cambium-networks', 'cpacket-networks', 'edgecore-networks', 'extreme-networks', 'ip-infusion', 'ruijie-networks'],
            ],
            [
                'title_en' => 'Infrastructure Management & Monitoring',
                'title_id' => 'Pengelolaan & Pemantauan Infrastruktur',
                'desc_en' => 'Track multivendor systems through centralized observability, real-time hardware telemetry, and proactive alerts that help catch issues early.',
                'desc_id' => 'Pantau sistem dari berbagai vendor melalui observabilitas terpusat, telemetri hardware real-time, dan peringatan dini agar masalah lebih cepat ditangani.',
                'vendors' => ['progress'],
            ],
            [
                'title_en' => 'Database Solutions',
                'title_id' => 'Solusi Database',
                'desc_en' => 'Support data-intensive applications with relational and distributed databases, in-memory caching, and automated cluster balancing to keep queries responsive.',
                'desc_id' => 'Dukung aplikasi yang mengolah data dalam jumlah besar dengan database relasional dan terdistribusi, in-memory caching, serta penyeimbangan klaster otomatis untuk menjaga respons query.',
                'vendors' => ['progress'],
            ],
            [
                'title_en' => 'Backup & Recovery',
                'title_id' => 'Backup & Pemulihan',
                'desc_en' => 'Protect recovery points with immutable backups and replication, then restore critical workloads when disruption strikes.',
                'desc_id' => 'Lindungi titik pemulihan dengan immutable backup dan replikasi agar workload penting siap dipulihkan saat terjadi gangguan.',
                'vendors' => ['falconstor', 'nakivo', 'netapp'],
            ],
        ]);

        [$infraSvcEn, $infraSvcId] = $buildServices([
            [
                'icon' => $m['svc-technical-services.svg'] ?? '',
                'title_en' => 'Technical Services',
                'title_id' => 'Layanan Teknis',
                'checks_en' => [
                    'Server & HCI Deployment',
                    'Scale-Out NAS & Object Storage Implementation',
                    'Virtualization Implementation',
                    'Hybrid Cloud Implementation',
                    'Backup & Recovery',
                    'VDI Implementation',
                ],
                'checks_id' => [
                    'Implementasi Server & HCI',
                    'Implementasi Scale-Out NAS & Object Storage',
                    'Implementasi Virtualisasi',
                    'Implementasi Hybrid Cloud',
                    'Backup & Pemulihan',
                    'Implementasi VDI',
                ],
            ],
            [
                'icon' => $m['svc-managed-services.svg'] ?? '',
                'title_en' => 'Managed Services',
                'title_id' => 'Layanan Terkelola',
                'checks_en' => [
                    'IT System Health Checks & Audits',
                    'Dedicated Resident Engineers',
                    '24/7 Hardware & Network Telemetry',
                    'Automated Firmware & Patch Management',
                ],
                'checks_id' => [
                    'Pemeriksaan Kondisi & Audit Sistem IT',
                    'Resident Engineer Khusus',
                    'Telemetri Perangkat Keras & Jaringan 24/7',
                    'Pengelolaan Firmware & Patch Otomatis',
                ],
            ],
            [
                'icon' => $m['svc-professional-services.svg'] ?? '',
                'title_en' => 'Professional Services',
                'title_id' => 'Layanan Profesional',
                'checks_en' => [
                    'IT System Assessment & Modernization',
                    'Multiplatform VM Migration',
                    'Container Platform Implementation',
                ],
                'checks_id' => [
                    'Asesmen & Modernisasi Sistem IT',
                    'Migrasi VM Lintas Platform',
                    'Implementasi Platform Container',
                ],
            ],
        ]);

        [$cloudModEn, $cloudModId] = $buildModules([
            [
                'title_en' => 'Infrastructure as a Service (IaaS)',
                'title_id' => 'Layanan Infrastruktur Cloud (IaaS)',
                'desc_en' => 'Build a flexible, scalable infrastructure with high-performance computing, storage, secure networking, and seamless connectivity.',
                'desc_id' => 'Bangun infrastruktur yang fleksibel dan scalable dengan computing berperforma tinggi, storage andal, jaringan aman, dan konektivitas seamless.',
                'vendors' => ['alibaba-cloud', 'digitalocean', 'oracle'],
            ],
            [
                'title_en' => 'Platform as a Service (PaaS)',
                'title_id' => 'Layanan Platform Cloud (PaaS)',
                'desc_en' => 'Accelerate application development with managed Kubernetes, serverless computing, CI/CD, and streamlined API management.',
                'desc_id' => 'Percepat pengembangan aplikasi dengan Kubernetes terkelola, serverless computing, CI/CD, dan manajemen API yang lebih efisien.',
                'vendors' => ['alibaba-cloud', 'digitalocean', 'byteplus'],
            ],
            [
                'title_en' => 'Software as a Service (SaaS)',
                'title_id' => 'Layanan Software Cloud (SaaS)',
                'desc_en' => 'Boost productivity with cloud-based tools, digital workspaces, seamless document workflows, and secure single sign-on.',
                'desc_id' => 'Tingkatkan produktivitas dengan tools berbasis cloud, digital workspace, alur pengelolaan dokumen yang praktis, dan akses single sign-on yang aman.',
                'vendors' => ['alibaba-cloud', 'byteplus'],
            ],
            [
                'title_en' => 'Database as a Service (DBaaS)',
                'title_id' => 'Layanan Database Cloud (DBaaS)',
                'desc_en' => 'Power your data with scalable databases, automated clustering, reliable recovery, in-memory caching, and high-speed query processing.',
                'desc_id' => 'Optimalkan pengelolaan data dengan scalable database, clustering otomatis, pemulihan data andal, in-memory caching, dan pemrosesan query cepat.',
                'vendors' => ['alibaba-cloud', 'digitalocean'],
            ],
        ]);

        [$cloudSvcEn, $cloudSvcId] = $buildServices([
            [
                'icon' => $m['svc-cloud-migration.svg'] ?? '',
                'title_en' => 'Cloud Migration & Optimization',
                'title_id' => 'Migrasi & Optimasi Cloud',
                'desc_en' => 'Move to the cloud seamlessly, optimize performance, maximize efficiency, and keep costs in check.',
                'desc_id' => 'Migrasi ke cloud mudah, optimalkan performa, tingkatkan efisiensi, dan kendalikan biaya.',
            ],
            [
                'icon' => $m['svc-managed-services.svg'] ?? '',
                'title_en' => 'Professional & Managed Services',
                'title_id' => 'Layanan Profesional & Managed Services',
                'desc_en' => 'Keep your cloud running at its best with expert support and proactive management.',
                'desc_id' => 'Pastikan cloud selalu optimal dengan dukungan ahli dan pengelolaan proaktif.',
            ],
            [
                'icon' => $m['svc-consultation.svg'] ?? '',
                'title_en' => 'Cloud Consulting',
                'title_id' => 'Konsultasi Cloud',
                'desc_en' => 'Make the most of cloud technology with expert guidance and strategies built around your business goals.',
                'desc_id' => 'Maksimalkan potensi teknologi cloud melalui panduan ahli dan strategi yang sesuai dengan tujuan bisnis.',
            ],
        ]);

        [$dataModEn, $dataModId] = $buildModules([
            [
                'title_en' => 'Data Management',
                'title_id' => 'Pengelolaan Data',
                'desc_en' => 'Keep enterprise data organized and ready to use with lifecycle governance, master data catalogs, quality checks, and fast queries.',
                'desc_id' => 'Kelola siklus hidup data, jaga kualitasnya, dan temukan informasi lintas sistem melalui katalog data master serta query cepat.',
                'vendors' => ['oracle', 'couchbase', 'teradata', 'oceanbase'],
            ],
            [
                'title_en' => 'Middleware & Application Integration',
                'title_id' => 'Middleware & Integrasi Aplikasi',
                'desc_en' => 'Bridge legacy and modern applications with an enterprise service bus, event-driven messaging, API orchestration, and low-latency microservice connections.',
                'desc_id' => 'Jembatani aplikasi lama dan layanan modern lewat enterprise service bus, event-driven messaging, orkestrasi API, serta koneksi microservices berlatensi rendah.',
                'vendors' => ['oracle', 'couchbase'],
            ],
            [
                'title_en' => 'Analytics & Business Intelligence',
                'title_id' => 'Analitik & Business Intelligence',
                'desc_en' => 'Turn streaming data into live dashboards and predictive insights with automated ETL/ELT pipelines and self-service analytics.',
                'desc_id' => 'Olah data lewat pipeline ETL/ELT otomatis, lalu sajikan dashboard real-time dan analitik prediktif yang bisa digunakan langsung oleh tim bisnis.',
                'vendors' => ['teradata', 'oracle'],
            ],
            [
                'title_en' => 'Geographic Information Systems (GIS)',
                'title_id' => 'Sistem Informasi Geografis (GIS)',
                'desc_en' => 'Map assets, model locations, and use spatial analysis to plan routes and manage complex supply chains.',
                'desc_id' => 'Petakan aset, modelkan data lokasi, dan analisis wilayah untuk merencanakan rute serta mengelola rantai pasok.',
                'vendors' => ['esri'],
            ],
            [
                'title_en' => 'E-KYC & Digital Identity',
                'title_id' => 'E-KYC & Identitas Digital',
                'desc_en' => 'Verify identities with biometric liveness checks and document OCR, then connect fraud screening and AML workflows to onboarding.',
                'desc_id' => 'Verifikasi identitas lewat biometrik dan OCR dokumen, lalu periksa risiko penipuan dan kepatuhan AML dalam proses onboarding.',
                'vendors' => ['oracle'],
            ],
            [
                'title_en' => 'On-Premises Data Management',
                'title_id' => 'Pengelolaan Data On-Premises',
                'desc_en' => 'Run high-throughput database clusters and SAN/NAS storage on-site, with direct control over sensitive data and access.',
                'desc_id' => 'Jalankan database kritis di data center sendiri dengan klaster berperforma tinggi dan storage SAN/NAS, sambil mengendalikan akses ke data sensitif.',
                'vendors' => ['oracle', 'teradata', 'oceanbase', 'couchbase'],
            ],
            [
                'title_en' => 'Cloud Data Management',
                'title_id' => 'Pengelolaan Data Cloud',
                'desc_en' => 'Scale data lakes and databases across cloud regions, automate storage tiering, and bring SaaS data into one analytics view.',
                'desc_id' => 'Skalakan data lake dan database di berbagai wilayah cloud, otomatisasikan storage tiering, dan hubungkan data SaaS untuk analitik terpusat.',
                'vendors' => ['oracle', 'couchbase', 'teradata', 'oceanbase'],
            ],
            [
                'title_en' => 'Data Protection & Security',
                'title_id' => 'Perlindungan & Keamanan Data',
                'desc_en' => 'Protect data in storage and transit with encryption, masking, and access audits that help reduce exposure and support compliance.',
                'desc_id' => 'Jaga keamanan data saat disimpan maupun dikirim lewat enkripsi, masking, dan audit akses untuk mengurangi risiko kebocoran serta mendukung kepatuhan.',
                'vendors' => ['oracle', 'easishare'],
            ],
        ]);

        [$dataSvcEn, $dataSvcId] = $buildServices([
            [
                'icon' => $m['svc-data-implementation.svg'] ?? '',
                'title_en' => 'Implementation',
                'title_id' => 'Implementasi',
                'checks_en' => ['Expert Installation', 'Systems Integration', 'Data Migration', 'Ongoing Maintenance'],
                'checks_id' => ['Instalasi oleh Tim Ahli', 'Integrasi Sistem', 'Migrasi Data', 'Pemeliharaan Berkelanjutan'],
            ],
            [
                'icon' => $m['svc-service-integration.svg'] ?? '',
                'title_en' => 'Service Integration & Management',
                'title_id' => 'Integrasi & Pengelolaan Layanan',
                'checks_en' => ['Cross-Platform Service Coordination', 'Data Service Management'],
                'checks_id' => ['Koordinasi Layanan Lintas Platform', 'Pengelolaan Layanan Data'],
            ],
            [
                'icon' => $m['svc-cloud-integration.svg'] ?? '',
                'title_en' => 'On-Premises to Cloud Data Integration & Visualization',
                'title_id' => 'Integrasi & Visualisasi Data On-Premises ke Cloud',
                'checks_en' => ['Environment Setup', 'Platform Configuration', 'Data Policy Definition', 'Performance Optimization'],
                'checks_id' => ['Penyiapan Lingkungan', 'Konfigurasi Platform', 'Penetapan Kebijakan Data', 'Optimasi Performa'],
            ],
        ]);

        [$secModEn, $secModId] = $buildModules([
            [
                'title_en' => 'Infrastructure Security',
                'title_id' => 'Keamanan Infrastruktur',
                'desc_en' => 'Secure IT assets, hardware, and virtual environments against vulnerabilities, unauthorized access, and system disruptions.',
                'desc_id' => 'Amankan aset IT, hardware, dan lingkungan virtual dari kerentanan, akses tidak sah, dan gangguan sistem.',
                'vendors' => ['thales', 'swissbit', 'axidian'],
            ],
            [
                'title_en' => 'Data & File Security',
                'title_id' => 'Keamanan Data & File',
                'desc_en' => 'Prevent data leaks and safeguard sensitive files and databases through encryption and access controls across storage and endpoint environments.',
                'desc_id' => 'Cegah kebocoran file dan database sensitif melalui enkripsi dan kontrol akses di lingkungan storage maupun endpoint.',
                'vendors' => ['thales', 'swissbit', 'barracuda-networks'],
            ],
            [
                'title_en' => 'Web Application Firewall',
                'title_id' => 'Firewall Aplikasi Web',
                'desc_en' => 'Filter malicious HTTP/HTTPS traffic to prevent bots, exploits, and application-layer attacks targeting web applications and APIs.',
                'desc_id' => 'Filter trafik HTTP/HTTPS berbahaya untuk mencegah bot, eksploitasi, dan serangan pada aplikasi web serta API.',
                'vendors' => ['barracuda-networks', 'imperva'],
            ],
            [
                'title_en' => 'Unified Intelligent Platform',
                'title_id' => 'Platform Keamanan Terpadu',
                'desc_en' => 'Integrate data and alerts from multiple security components to support threat detection, prevention, and response.',
                'desc_id' => 'Integrasikan data dan alert dari berbagai komponen keamanan untuk mendukung deteksi, pencegahan, dan penanganan ancaman.',
                'vendors' => ['barracuda-networks', 'imperva'],
            ],
            [
                'title_en' => 'Network Detection and Response (NDR)',
                'title_id' => 'Network Detection and Response (NDR)',
                'desc_en' => 'Continuously monitor network activity using AI-powered technology to detect anomalies and potential threats.',
                'desc_id' => 'Pantau aktivitas jaringan secara berkelanjutan dengan teknologi AI untuk mendeteksi anomali dan potensi ancaman.',
                'vendors' => ['barracuda-networks', 'imperva', 'menlo-security'],
            ],
            [
                'title_en' => 'Data Security',
                'title_id' => 'Keamanan Data',
                'desc_en' => 'Strengthen data resilience against threats, maintain data availability, and support business continuity.',
                'desc_id' => 'Perkuat ketahanan data untuk menghadapi ancaman, menjaga ketersediaan informasi, dan memastikan kelangsungan bisnis.',
                'vendors' => ['thales', 'imperva', 'swissbit'],
            ],
            [
                'title_en' => 'Monitor and Manage Data Access',
                'title_id' => 'Pemantauan dan Pengelolaan Akses Data',
                'desc_en' => 'Manage data access through granular access controls, audit trails, and privileged access management.',
                'desc_id' => 'Kelola akses data melalui pengaturan hak akses terperinci, audit trail, dan manajemen hak istimewa.',
                'vendors' => ['imperva', 'thales', 'i-sprint'],
            ],
            [
                'title_en' => 'Secure Administrative Control for Databases',
                'title_id' => 'Pengamanan Kontrol Administratif Database',
                'desc_en' => 'Strengthen database security through access management, encryption, regular audits, strong authentication, and Role-Based Access Control (RBAC).',
                'desc_id' => 'Perkuat keamanan database melalui pengelolaan akses, enkripsi, audit berkala, autentikasi kuat, dan Role-Based Access Control (RBAC).',
                'vendors' => ['imperva', 'thales', 'i-sprint', 'axidian'],
            ],
        ]);

        [$secSvcEn, $secSvcId] = $buildServices([
            [
                'icon' => $m['svc-unified-platform.svg'] ?? '',
                'title_en' => 'Unified Intelligent Platform',
                'title_id' => 'Platform Keamanan Terpadu',
                'checks_en' => ['Implementation and Installation'],
                'checks_id' => ['Implementasi dan Instalasi'],
            ],
            [
                'icon' => $m['svc-ndr.svg'] ?? '',
                'title_en' => 'Network Detection and Response (NDR)',
                'title_id' => 'Network Detection and Response (NDR)',
                'checks_en' => ['Implementation and Installation'],
                'checks_id' => ['Implementasi dan Instalasi'],
            ],
            [
                'icon' => $m['svc-data-security.svg'] ?? '',
                'title_en' => 'Data Security',
                'title_id' => 'Keamanan Data',
                'checks_en' => ['Data Assessment', 'Data Encryption Configuration', 'Data Policy Definition', 'Security Recommendations'],
                'checks_id' => ['Penilaian Keamanan Data', 'Konfigurasi Enkripsi Data', 'Penyusunan Kebijakan Data', 'Rekomendasi Keamanan'],
            ],
            [
                'icon' => $m['svc-threat-detection.svg'] ?? '',
                'title_en' => 'Advanced Threat Detection Services',
                'title_id' => 'Layanan Deteksi Ancaman Lanjutan',
                'checks_en' => ['Security Vulnerabilities Assessment', 'Implementing Security Best Practices', 'Threat Monitoring'],
                'checks_id' => ['Penilaian Kerentanan Keamanan', 'Implementasi Best Practices Keamanan', 'Pemantauan Ancaman'],
            ],
            [
                'icon' => $m['svc-db-admin-control.svg'] ?? '',
                'title_en' => 'Strengthening Administrative Controls in Database',
                'title_id' => 'Penguatan Kontrol Administratif Database',
                'checks_en' => ['Installation and Configuration of Security Tools', 'Administering Database Security Objects', 'Maintaining Database Security'],
                'checks_id' => ['Instalasi dan Konfigurasi Tools Keamanan', 'Pengelolaan Objek Keamanan Database', 'Pemeliharaan Keamanan Database'],
            ],
        ]);

        [$aiModEn, $aiModId] = $buildModules([
            [
                'title_en' => 'AI-Ready Data Center',
                'title_id' => 'Data Center Siap AI',
                'desc_en' => 'Make better use of power, cooling, and GPU capacity to run AI workloads efficiently and keep costs in check.',
                'desc_id' => 'Atur daya, pendinginan, storage, dan penempatan workload GPU agar infrastruktur AI lebih efisien dan biaya operasional terkendali.',
                'vendors' => ['supermicro', 'lenovo', 'penguin-solutions', 'asrock-rack'],
            ],
            [
                'title_en' => 'High-Speed, Low-Latency Networking',
                'title_id' => 'Jaringan Cepat Berlatensi Rendah',
                'desc_en' => 'Keep data flowing between GPU clusters and storage with high-throughput networking that reduces bottlenecks.',
                'desc_id' => 'Alirkan data AI antarklaster dan data center melalui konektivitas berkapasitas tinggi untuk mengurangi bottleneck.',
                'vendors' => ['smartoptics', 'cpacket-networks', 'edgecore-networks', 'ip-infusion'],
            ],
            [
                'title_en' => 'GPU-Accelerated Servers',
                'title_id' => 'Server GPU untuk AI',
                'desc_en' => 'Run demanding AI workloads on GPU servers with efficient cooling and redundant power to support stable performance.',
                'desc_id' => 'Jalankan training dan inferensi AI pada server GPU dengan pendinginan efisien dan desain redundan untuk menjaga sistem tetap stabil.',
                'vendors' => ['supermicro', 'lenovo', 'asrock-rack'],
            ],
            [
                'title_en' => 'Hybrid Vector Database',
                'title_id' => 'Database Vektor Hybrid',
                'desc_en' => 'Bring vector, text, and operational data together for GenAI, semantic search, and multimodal applications.',
                'desc_id' => 'Gabungkan data vektor, teks, dan operasional untuk mendukung GenAI, pencarian semantik, dan aplikasi multimodal.',
                'vendors' => ['couchbase', 'teradata', 'oceanbase'],
            ],
            [
                'title_en' => 'Advanced Search Engine',
                'title_id' => 'Pencarian Data Enterprise',
                'desc_en' => 'Connect data across systems and make it searchable without disrupting the applications already running.',
                'desc_id' => 'Hubungkan dan indeks data dari berbagai sumber agar dapat ditelusuri tanpa mengganti sistem yang sudah berjalan.',
                'vendors' => ['couchbase', 'byteplus'],
            ],
            [
                'title_en' => 'In-Memory Database Acceleration',
                'title_id' => 'Akselerasi Database In-Memory',
                'desc_en' => 'Process and analyze data faster with in-memory access built for AI applications that need real-time results.',
                'desc_id' => 'Percepat akses data dan query untuk pemrosesan serta analitik AI secara real-time.',
                'vendors' => ['couchbase', 'oracle', 'oceanbase'],
            ],
            [
                'title_en' => 'Container Platform',
                'title_id' => 'Platform Container',
                'desc_en' => 'Deploy and scale AI workloads across environments with portable containers and consistent security controls.',
                'desc_id' => 'Deploy dan skalakan workload AI dalam container portabel dengan kontrol keamanan dan sumber daya yang konsisten di berbagai lingkungan.',
                'vendors' => ['alibaba-cloud', 'digitalocean', 'netapp'],
            ],
            [
                'title_en' => 'Data Science Platform',
                'title_id' => 'Platform Data Science',
                'desc_en' => 'Give data teams one place to explore data, train models, and take AI into production.',
                'desc_id' => 'Kelola eksplorasi data, training, dan deployment model dalam satu lingkungan untuk membawa proyek AI ke tahap produksi.',
                'vendors' => ['byteplus', 'teradata', 'alibaba-cloud'],
            ],
        ]);

        [$aiSvcEn, $aiSvcId] = $buildServices([
            [
                'icon' => $m['svc-ai-consulting.svg'] ?? '',
                'title_en' => 'AI Consulting & Readiness Assessment',
                'title_id' => 'Konsultasi & Asesmen Kesiapan AI',
                'desc_en' => 'See where your infrastructure, data, and IT architecture stand, then set practical priorities for AI.',
                'desc_id' => 'Tinjau infrastruktur, data, dan arsitektur IT untuk menemukan kebutuhan utama dan menyusun langkah implementasi.',
            ],
            [
                'icon' => $m['svc-ai-architecture.svg'] ?? '',
                'title_en' => 'Architecture Design & Implementation',
                'title_id' => 'Perancangan & Implementasi Arsitektur',
                'desc_en' => 'Design and deploy GPU clusters, high-speed networking, and container platforms that fit your AI workloads.',
                'desc_id' => 'Rancang dan deploy klaster GPU, jaringan berkecepatan tinggi, serta platform container sesuai kebutuhan workload AI.',
            ],
            [
                'icon' => $m['svc-ai-model-dev.svg'] ?? '',
                'title_en' => 'Model Development & Fine-Tuning',
                'title_id' => 'Pengembangan & Fine-Tuning Model',
                'desc_en' => 'Build, fine-tune, and optimize machine learning and GenAI models around specific business use cases.',
                'desc_id' => 'Kembangkan, fine-tune, dan optimalkan model machine learning serta GenAI untuk use case bisnis yang spesifik.',
            ],
            [
                'icon' => $m['svc-ai-mlops.svg'] ?? '',
                'title_en' => 'Data Pipeline & MLOps Enablement',
                'title_id' => 'Data Pipeline & MLOps',
                'desc_en' => 'Automate ingestion, data preparation, training, and monitoring to keep models performing once they’re live.',
                'desc_id' => 'Otomatiskan ingestion, persiapan data, training, dan pemantauan performa model di lingkungan produksi.',
            ],
            [
                'icon' => $m['svc-managed-services.svg'] ?? '',
                'title_en' => 'Managed Services & 24/7 Support',
                'title_id' => 'Layanan Terkelola & Dukungan 24/7',
                'desc_en' => 'Keep AI systems running with proactive monitoring, maintenance, performance tuning, and technical support around the clock.',
                'desc_id' => 'Pantau infrastruktur AI, pelihara sistem, dan optimalkan performa melalui dukungan teknis sepanjang waktu.',
            ],
        ]);

        return [
            [
                'slug' => 'infrastructure',
                'slug_id' => 'infrastruktur',
                'title_en' => 'Infrastructure',
                'title_id' => 'Infrastruktur',
                'subtitle_en' => 'Reliable servers, storage, and networks for your enterprise.',
                'subtitle_id' => 'Server, penyimpanan, dan jaringan andal untuk enterprise Anda.',
                'archive_summary_en' => 'Power critical workloads with high-performance computing, storage, networking, and data center solutions built for reliability and scale.',
                'archive_summary_id' => 'Dukung workload kritis dengan komputasi, storage, jaringan, dan data center berperforma tinggi untuk menjaga keandalan operasional.',
                'archive_bullets_en' => [
                    'Mission-Critical Computing & Storage: Enterprise servers and all-flash SAN storage with ultra-low latency (less than 1 ms).',
                    'Modern Networking: SD-WAN, modern network fabrics, and resilient switching with speeds up to 400GbE.',
                    'Data Center Modernization: Tier III/IV-standard redundancy and energy-efficient data center designs.',
                ],
                'archive_bullets_id' => [
                    'Mission-Critical Computing & Storage: Server enterprise dan all-flash SAN storage dengan latensi di bawah 1 ms.',
                    'Modern Networking: SD-WAN, modern network fabrics, dan switching andal hingga 400GbE.',
                    'Data Center Modernization: Redundansi berstandar Tier III/IV dan desain data center hemat energi.',
                ],
                'cta_en' => 'Explore Infrastructure Solutions',
                'cta_id' => 'Jelajahi Solusi Infrastruktur',
                'hero_subtitle_en' => 'Power demanding workloads and keep business moving with reliable servers, storage, networking, databases, and monitoring.',
                'hero_subtitle_id' => 'Jalankan workload kritis dengan server, storage, jaringan, database, dan pemantauan yang menjaga operasional tetap lancar.',
                'icon' => $m['solution-icon-infrastructure.svg'] ?? '',
                'accent_variant' => 'cyan',
                'modules_image' => $m['module-infrastructure.png'] ?? '',
                'modules_heading_en' => 'Infrastructure Solutions',
                'modules_heading_id' => 'Pilihan Solusi Infrastruktur',
                'modules_en' => $infraModEn,
                'modules_id' => $infraModId,
                'services_heading_en' => 'Infrastructure Services & Support',
                'services_heading_id' => 'Layanan & Dukungan Infrastruktur',
                'services_subtitle_en' => 'Get practical support to deploy, manage, and modernize the systems your business depends on.',
                'services_subtitle_id' => 'Dapatkan dukungan untuk menerapkan, mengelola, dan memodernisasi sistem yang menopang operasional bisnis.',
                'services_cards_en' => $infraSvcEn,
                'services_cards_id' => $infraSvcId,
            ],
            [
                'slug' => 'cloud',
                'slug_id' => 'cloud',
                'title_en' => 'Cloud',
                'title_id' => 'Cloud',
                'subtitle_en' => 'Flexible, scalable, and efficient cloud services (IaaS, PaaS, SaaS).',
                'subtitle_id' => 'Layanan cloud fleksibel, skalabel, dan efisien (IaaS, PaaS, SaaS).',
                'archive_summary_en' => 'Unify public and private cloud environments with integrated IaaS, PaaS, SaaS, and managed multicloud solutions.',
                'archive_summary_id' => 'Kelola lingkungan public dan private cloud melalui solusi IaaS, PaaS, SaaS, dan multicloud terintegrasi.',
                'archive_bullets_en' => [
                    'Multicloud Orchestration: Coordinate cloud deployments with availability targets of up to 99.99% and flexible workload management.',
                    'Cloud Optimization: Automated scaling, FinOps cost governance, and Kubernetes container optimization.',
                    'Hybrid Cloud Integration: Seamless connectivity between on-premises private clouds and leading hyperscale public cloud platforms.',
                ],
                'archive_bullets_id' => [
                    'Multicloud Orchestration: Kelola deployment cloud dengan target ketersediaan hingga 99,99%.',
                    'Cloud Optimization: Penskalaan otomatis, pengendalian biaya FinOps, dan optimasi container Kubernetes.',
                    'Hybrid Cloud Integration: Integrasi private cloud on-premises dengan platform public cloud berskala global.',
                ],
                'cta_en' => 'Explore Cloud Solutions',
                'cta_id' => 'Jelajahi Solusi Cloud',
                'hero_subtitle_en' => 'Build, run, and scale with flexible IaaS, PaaS, and SaaS solutions tailored to your business.',
                'hero_subtitle_id' => 'Sesuaikan layanan cloud dengan kebutuhan bisnis melalui pilihan IaaS, PaaS, dan SaaS yang fleksibel dan efisien.',
                'icon' => $m['solution-icon-cloud.svg'] ?? '',
                'accent_variant' => 'cyan',
                'modules_image' => $m['module-cloud.png'] ?? '',
                'modules_heading_en' => 'Cloud Service Models',
                'modules_heading_id' => 'Pilihan Layanan Cloud',
                'modules_en' => $cloudModEn,
                'modules_id' => $cloudModId,
                'services_heading_en' => 'Cloud Services & Support',
                'services_heading_id' => 'Layanan & Dukungan Cloud',
                'services_subtitle_en' => 'Get practical support to deploy, manage, and modernize the systems your business depends on.',
                'services_subtitle_id' => 'Dapatkan dukungan untuk menerapkan, mengelola, dan memodernisasi sistem yang menopang operasional bisnis.',
                'services_cards_en' => $cloudSvcEn,
                'services_cards_id' => $cloudSvcId,
            ],
            [
                'slug' => 'data-platform',
                'slug_id' => 'data-platform',
                'title_en' => 'Data & Platform',
                'title_id' => 'Data & Platform',
                'subtitle_en' => 'Unlock the true value of your data and platforms.',
                'subtitle_id' => 'Optimalkan nilai sejati dari data dan platform Anda.',
                'archive_summary_en' => 'Connect enterprise systems, simplify data management, and turn complex data into real-time business insights.',
                'archive_summary_id' => 'Hubungkan sistem enterprise, optimalkan database, dan ubah data menjadi insight bisnis secara real-time.',
                'archive_bullets_en' => [
                    'Enterprise Integration: API gateways, integration platforms, and high-performance databases.',
                    'Real-Time Analytics: Modern data warehouse orchestration and real-time data processing.',
                    'Data Governance: Automated data pipelines, enterprise data governance, and privacy compliance.',
                ],
                'archive_bullets_id' => [
                    'Enterprise Integration: API gateway, platform integrasi, dan database berperforma tinggi.',
                    'Real-Time Analytics: Data warehouse modern dan pemrosesan data real-time untuk keputusan yang lebih cepat.',
                    'Data Governance: Otomatisasi alur data, tata kelola, dan kepatuhan privasi.',
                ],
                'cta_en' => 'Explore Data & Platform Solutions',
                'cta_id' => 'Jelajahi Solusi Data & Platform',
                'hero_subtitle_en' => 'Put enterprise data to work across on-premises and cloud environments with platforms that manage, connect, analyze, and protect it.',
                'hero_subtitle_id' => 'Kelola, hubungkan, dan lindungi data di lingkungan on-premises maupun cloud agar siap mendukung operasional dan pengambilan keputusan.',
                'icon' => $m['solution-icon-data-platform.svg'] ?? '',
                'accent_variant' => 'cyan',
                'modules_image' => $m['module-data-platform.png'] ?? '',
                'modules_heading_en' => 'Data & Platform Solutions',
                'modules_heading_id' => 'Pilihan Solusi Data & Platform',
                'modules_en' => $dataModEn,
                'modules_id' => $dataModId,
                'services_heading_en' => 'Data & Platform Services & Support',
                'services_heading_id' => 'Layanan & Dukungan Data & Platform',
                'services_subtitle_en' => 'Get hands-on help installing, integrating, migrating, and managing data platforms on-premises and in the cloud.',
                'services_subtitle_id' => 'Dapatkan dukungan untuk instalasi, integrasi, migrasi, dan pengelolaan platform data di lingkungan on-premises maupun cloud.',
                'services_cards_en' => $dataSvcEn,
                'services_cards_id' => $dataSvcId,
            ],
            [
                'slug' => 'security',
                'slug_id' => 'keamanan',
                'title_en' => 'Security',
                'title_id' => 'Keamanan',
                'subtitle_en' => 'Protect your business against evolving digital threats.',
                'subtitle_id' => 'Lindungi bisnis Anda dari ancaman digital yang terus berkembang.',
                'archive_summary_en' => 'Secure your data, networks, and identities with integrated protection and proactive threat detection.',
                'archive_summary_id' => 'Lindungi data, jaringan, dan identitas dengan keamanan terintegrasi dan deteksi ancaman proaktif.',
                'archive_bullets_en' => [
                    'Advanced Threat Protection: XDR, Identity Governance, and Zero Trust Architecture (ZTA).',
                    'Security Operations: 24/7/365 SOC services and AI-powered threat detection and automated response.',
                    'Security & Compliance: ISO 27001 audits, vulnerability assessments, and security posture management.',
                ],
                'archive_bullets_id' => [
                    'Advanced Threat Protection: XDR, Identity Governance, dan Zero Trust Architecture (ZTA).',
                    'Security Operations: Layanan SOC 24/7/365, deteksi ancaman berbasis AI, dan respons otomatis.',
                    'Security & Compliance: Audit ISO 27001, asesmen kerentanan, dan pengelolaan postur keamanan.',
                ],
                'cta_en' => 'Explore Security Solutions',
                'cta_id' => 'Jelajahi Solusi Keamanan',
                'hero_subtitle_en' => 'Keep your infrastructure, data, files, and web applications secure against evolving threats with reliable security solutions.',
                'hero_subtitle_id' => 'Jaga keamanan infrastruktur, data, file, dan aplikasi web dari berbagai ancaman dengan solusi perlindungan yang andal.',
                'icon' => $m['solution-icon-security.svg'] ?? '',
                'accent_variant' => 'orange',
                'modules_image' => $m['module-security.png'] ?? '',
                'modules_heading_en' => 'Security Modules',
                'modules_heading_id' => 'Pilihan Solusi Keamanan',
                'modules_en' => $secModEn,
                'modules_id' => $secModId,
                'services_heading_en' => 'Security Services & Support',
                'services_heading_id' => 'Layanan & Dukungan Keamanan',
                'services_subtitle_en' => 'Get expert support to assess risks, implement security solutions, and maintain secure IT environments.',
                'services_subtitle_id' => 'Dapatkan dukungan ahli untuk menilai risiko, menerapkan solusi keamanan, dan menjaga lingkungan IT tetap aman.',
                'services_cards_en' => $secSvcEn,
                'services_cards_id' => $secSvcId,
            ],
            [
                'slug' => 'artificial-intelligence',
                'slug_id' => 'artificial-intelligence',
                'title_en' => 'Artificial Intelligence',
                'title_id' => 'Artificial Intelligence',
                'subtitle_en' => 'Accelerate innovation with integrated AI infrastructure & platforms.',
                'subtitle_id' => 'Percepat inovasi dengan infrastruktur dan platform AI terintegrasi.',
                'archive_summary_en' => 'Turn AI capabilities into business outcomes with GPU-powered infrastructure, machine learning, and intelligent analytics.',
                'archive_summary_id' => 'Kembangkan kapabilitas AI melalui infrastruktur GPU, machine learning, dan analitik cerdas.',
                'archive_bullets_en' => [
                    'AI-Ready Infrastructure: AI-ready data centers, high-speed GPU acceleration, and hybrid vector databases.',
                    'AI & Automation: AI/ML model development, intelligent automation, and enterprise AI workflow integration.',
                    'AI Governance & Vision: Data governance, AI security, and computer vision for operational efficiency.',
                ],
                'archive_bullets_id' => [
                    'AI-Ready Infrastructure: Data center siap AI, akselerasi GPU, dan database vektor hybrid.',
                    'AI & Automation: Pengembangan model AI/ML, otomatisasi cerdas, dan integrasi AI enterprise.',
                    'AI Governance & Vision: Tata kelola data, keamanan AI, dan computer vision untuk efisiensi operasional.',
                ],
                'cta_en' => 'Explore AI Solutions',
                'cta_id' => 'Jelajahi Solusi AI',
                'hero_subtitle_en' => 'Develop and deploy AI faster with GPU infrastructure, container platforms, and data solutions built for enterprise workloads.',
                'hero_subtitle_id' => 'Percepat pengembangan dan deployment model AI untuk bisnis dengan infrastruktur GPU, platform container, dan solusi data yang terintegrasi.',
                'icon' => $m['solution-icon-ai.svg'] ?? '',
                'accent_variant' => 'orange',
                'modules_image' => $m['module-ai.png'] ?? '',
                'modules_heading_en' => 'AI Solutions',
                'modules_heading_id' => 'Pilihan Solusi AI',
                'modules_en' => $aiModEn,
                'modules_id' => $aiModId,
                'services_heading_en' => 'AI Services & Support',
                'services_heading_id' => 'Layanan & Dukungan AI',
                'services_subtitle_en' => 'Get hands-on support at every stage, from AI planning and architecture to model deployment and day-to-day operations.',
                'services_subtitle_id' => 'Dapatkan dukungan dari perencanaan hingga operasional untuk membangun, menerapkan, dan mengelola AI sesuai kebutuhan bisnis.',
                'services_cards_en' => $aiSvcEn,
                'services_cards_id' => $aiSvcId,
            ],
        ];
    }
}
