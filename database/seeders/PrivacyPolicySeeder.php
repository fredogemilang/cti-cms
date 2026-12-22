<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageBlock;
use App\Models\User;
use App\Services\CacheManager;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Plugins\CsiMenus\Models\NavMenu;
use Plugins\CsiMenus\Models\NavMenuItem;

class PrivacyPolicySeeder extends Seeder
{
    public function run(): void
    {
        $authorId = auth()->id() ?? User::query()->value('id');

        $page = Page::withTrashed()->where('slug', 'privacy-policy')->first();
        if (! $page) {
            $page = new Page;
            $page->slug = 'privacy-policy';
            $page->author_id = $authorId;
        } elseif ($page->trashed()) {
            $page->restore();
        }

        $page->title = 'Privacy Policy';
        $page->template = 'privacy';
        $page->status = 'published';
        $page->published_at ??= now();
        $page->translations = [
            'id' => [
                'title' => 'Kebijakan Privasi',
                'slug' => 'kebijakan-privasi',
            ],
        ];
        $page->seo = [
            'title' => 'Privacy Policy | Converion Solution Informatica',
            'description' => 'Learn how PT Converion Solution Informatica collects, protects, stores, and processes personal data across our enterprise website and services.',
            '_translations' => [
                'id' => [
                    'title' => 'Kebijakan Privasi | Converion Solution Informatica',
                    'description' => 'Pelajari bagaimana PT Converion Solution Informatica mengumpulkan, melindungi, menyimpan, dan memproses data pribadi di seluruh layanan digital kami.',
                ],
            ],
        ];
        $page->save();

        [$clausesEn, $clausesId] = $this->bilingualClauses();

        $blocks = [
            [
                'name' => 'hero_title',
                'type' => 'text',
                'label' => 'Hero Title',
                'value' => 'Privacy Policy',
                'value_id' => 'Kebijakan Privasi',
            ],
            [
                'name' => 'hero_subtitle',
                'type' => 'textarea',
                'label' => 'Hero Subtitle',
                'value' => 'At Converion Solution Informatica (CSI), we are committed to protecting your personal data and respecting your privacy. This Privacy Policy explains how we collect, use, store, and protect your information when you interact with our website and digital services.',
                'value_id' => 'Di Converion Solution Informatica (CSI), kami berkomitmen untuk melindungi data pribadi dan menghormati privasi Anda. Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, menyimpan, dan melindungi informasi Anda saat berinteraksi dengan website dan layanan digital kami.',
            ],
            [
                'name' => 'intro_heading',
                'type' => 'text',
                'label' => 'Introduction Card Heading',
                'value' => 'Introduction & Scope',
                'value_id' => 'Pendahuluan & Ruang Lingkup',
            ],
            [
                'name' => 'intro_body',
                'type' => 'textarea',
                'label' => 'Introduction Card Body',
                'value' => "At Converion Solution Informatica (CSI), we value your privacy and are committed to protecting your personal data. This Privacy Policy applies to your use of our website, www.converion.com (the “Website”), and explains how we handle personal data collected through our digital channels.\n\nThis policy applies to visitors, business partners, customers, and other individuals who interact with our Website or services. It outlines the types of personal data we collect, how we use and share it, and the choices and rights available to you.\n\nBy accessing or using our Website, you acknowledge that you have read this Privacy Policy. Where applicable, we will obtain your consent before processing personal data when required by law.",
                'value_id' => "Di Converion Solution Informatica (CSI), kami menghargai privasi Anda dan berkomitmen untuk melindungi data pribadi Anda. Kebijakan Privasi ini berlaku atas penggunaan website kami, www.converion.com (selanjutnya disebut \"Website\"), serta menjelaskan bagaimana kami mengelola data pribadi yang dikumpulkan melalui kanal digital kami.\n\nKebijakan ini berlaku bagi pengunjung, partner bisnis, pelanggan, dan pihak lain yang berinteraksi dengan Website atau layanan kami. Di dalamnya dijelaskan jenis data pribadi yang kami kumpulkan, bagaimana data tersebut digunakan dan dibagikan, serta pilihan dan hak yang dapat Anda gunakan.\n\nDengan mengakses atau menggunakan Website kami, Anda menyatakan telah membaca Kebijakan Privasi ini. Apabila diwajibkan oleh hukum, kami akan meminta persetujuan Anda sebelum melakukan pemrosesan data pribadi.",
            ],
            [
                'name' => 'toc_heading',
                'type' => 'text',
                'label' => 'Policy Contents Sidebar Heading',
                'value' => 'Policy Contents',
                'value_id' => 'Daftar Isi Kebijakan',
            ],
            [
                'name' => 'clauses_list',
                'type' => 'repeater',
                'label' => 'Privacy Policy Clauses',
                'value' => json_encode($clausesEn, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                'value_id' => json_encode($clausesId, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
        ];

        foreach ($blocks as $index => $item) {
            PageBlock::updateOrCreate(
                [
                    'page_id' => $page->id,
                    'name' => $item['name'],
                    'parent_block_id' => null,
                ],
                [
                    'type' => $item['type'],
                    'label' => $item['label'],
                    'value' => $item['value'],
                    'translations' => $item['value_id'] !== null
                        ? ['id' => ['value' => $item['value_id']]]
                        : null,
                    'order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        $this->syncFooterMenuLink();

        CacheManager::purgeAll();
        $this->command?->info("Synced Privacy Policy page (#{$page->id}) & footer link.");
    }

    /**
     * Full 11-clause Privacy Policy content (EN & ID) aligned with https://www.converion.com/privacy-policy/.
     *
     * @return array{0: array<int, array<string, mixed>>, 1: array<int, array<string, mixed>>}
     */
    protected function bilingualClauses(): array
    {
        $clausesEn = [
            [
                'title' => 'Personal Data We Collect',
                'intro' => 'When you visit our Website or interact with our digital channels, we may collect or receive different types of information (“Personal Data”), including:',
                'cards' => json_encode([
                    [
                        'icon' => 'card-identifiable.svg',
                        'title' => 'Identifiable Information',
                        'description' => 'Your name, business email address, WhatsApp or mobile number, company name, job title, and information about your business or technology requirements.',
                    ],
                    [
                        'icon' => 'card-technical.svg',
                        'title' => 'Technical Information',
                        'description' => 'Your browser type and version, operating system, device type, IP address, and referral URLs.',
                    ],
                    [
                        'icon' => 'card-usage.svg',
                        'title' => 'Usage Data',
                        'description' => 'Information about how you interact with our Website, such as pages viewed, session duration, downloaded materials, email engagement, clicks, and referral links.',
                    ],
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                'items' => '',
                'outro' => '',
            ],
            [
                'title' => 'Methods of Collection',
                'intro' => 'We collect Personal Data through several methods, depending on how you interact with us:',
                'cards' => '',
                'items' => implode("\n", [
                    'Direct Submission: Information you provide when requesting product demonstrations, downloading whitepapers, registering for webinars, subscribing to technology updates, or contacting our team.',
                    'Cookies and Automated Technologies: Information collected through cookies, analytics tools, and similar technologies to remember your preferences, understand Website usage, and monitor performance and stability.',
                    'Third-Party Sources: Information received from authorized business partners, technology providers, and service providers, including analytics platforms and technology alliances, where permitted by applicable law.',
                ]),
                'outro' => '',
            ],
            [
                'title' => 'Purposes of Processing',
                'intro' => 'We process Personal Data for legitimate business purposes and in accordance with applicable data protection laws, including:',
                'cards' => '',
                'items' => implode("\n", [
                    'Commercial Consultation: Responding to enterprise RFPs, preparing customized hardware and software bills of materials (BOMs), and conducting authorized partner follow-ups via WhatsApp or phone.',
                    'Security and Fraud Prevention: Maintaining the security of our systems and networks, reviewing infrastructure logs, detecting potential cyber threats, and verifying business partner information.',
                    'Technology Insights: Sharing product updates, technical event invitations, and security advisories, subject to applicable communication preferences and opt-out options.',
                    'Regulatory Compliance: Meeting statutory obligations under Indonesian legislation, tax reporting requirements, corporate governance standards, and lawful government requests.',
                ]),
                'outro' => '',
            ],
            [
                'title' => 'Disclosure & Sharing',
                'intro' => 'We do not sell or monetize your Personal Data. However, we may share relevant information with trusted third parties when necessary for business operations, service delivery, or legal compliance. These parties may include:',
                'cards' => '',
                'items' => implode("\n", [
                    'Corporate Affiliates (CTI Group): Relevant subsidiaries, regional offices, and affiliated entities to support internal business operations and coordination.',
                    'Technology Partners: Technology providers and manufacturers, such as Lenovo, NetApp, Supermicro, Penguin Solutions, and Alibaba Cloud, when necessary for product registration, licensing, warranty services, or related support.',
                    'Service Providers: Third-party providers of data center, cloud hosting, enterprise software, and communication services that support our business operations.',
                    'Legal and Regulatory Authorities: Relevant authorities when disclosure is required by applicable laws, regulations, court orders, or other valid legal processes.',
                ]),
                'outro' => 'Where applicable, we require third parties handling Personal Data on our behalf to follow appropriate data protection and confidentiality obligations.',
            ],
            [
                'title' => 'Cross-Border Data Transfers',
                'intro' => "Given the global nature of enterprise cloud architectures and technology alliances, Personal Data may be processed or stored in secure jurisdictions outside Indonesia. In such cases, Converion Solution Informatica takes appropriate measures to ensure that the destination country or receiving entity provides a level of data protection equivalent to the standards under Indonesia's Personal Data Protection Law (Law No. 27 of 2022), including through Standard Contractual Clauses (SCCs), where applicable.",
                'cards' => '',
                'items' => '',
                'outro' => '',
            ],
            [
                'title' => 'Security & Data Protection',
                'intro' => "We implement appropriate technical and organizational measures to protect Personal Data against unauthorized access, disclosure, alteration, loss, or misuse.\n\nDepending on the systems and services involved, these measures may include:",
                'cards' => '',
                'items' => implode("\n", [
                    'Encryption: TLS 1.3 for data in transit and AES-256 encryption for stored database records.',
                    'Identity and Access Management: Access controls, role-based permissions (RBAC), and multi-factor authentication (MFA) to restrict access to authorized personnel.',
                ]),
                'outro' => '',
            ],
            [
                'title' => 'Storage & Retention',
                'intro' => 'We retain Personal Data only for as long as necessary to fulfill the purposes for which it was collected, meet business requirements, or comply with applicable legal, tax, and regulatory obligations.',
                'cards' => '',
                'items' => '',
                'outro' => 'Once the required retention period expires, data records will be securely deleted or anonymized using NIST-compliant data sanitization standards.',
            ],
            [
                'title' => 'Policy Modifications',
                'intro' => 'Converion Solution Informatica may update this Privacy Policy from time to time to reflect changes in our business operations, technology, or applicable laws and regulations.',
                'cards' => '',
                'items' => '',
                'outro' => 'Any significant changes will be communicated through our Website or other appropriate channels at least 30 days before taking effect. We encourage you to review this page periodically to stay informed about how we handle your Personal Data.',
            ],
            [
                'title' => 'Your Legal Rights & Choices',
                'intro' => 'Subject to applicable data protection laws, you may have the right to:',
                'cards' => '',
                'items' => implode("\n", [
                    'Access: Request access to your Personal Data held by us.',
                    'Rectification: Request corrections to incomplete or inaccurate information.',
                    'Erasure: Request the deletion of your Personal Data where legally applicable.',
                    'Data Portability: Request a copy of your Personal Data in a commonly used and structured format, where applicable.',
                    'Withdraw Consent: Withdraw your consent to data processing where processing is based on your consent.',
                ]),
                'outro' => 'To submit a request or exercise your applicable rights, please contact our Data Governance desk at legal@computradetech.com.',
            ],
            [
                'title' => 'Social Media & Third-Party Services',
                'intro' => 'Our Website may include links, social media features, or integrations from third-party platforms such as LinkedIn, YouTube, X, and Instagram, as well as external technology partner websites.',
                'cards' => '',
                'items' => '',
                'outro' => "When you interact with these features or visit external websites, those third parties may collect information such as your IP address or browsing activity in accordance with their own privacy policies.\n\nWe encourage you to review the privacy policies of these third-party providers to understand how they collect and use your information.",
            ],
            [
                'title' => 'Contact & Grievance Officer',
                'intro' => 'If you have any questions, concerns, or requests regarding this Privacy Policy or how we process your Personal Data, please contact us through the following details:',
                'cards' => '',
                'items' => implode("\n", [
                    'PT Converion Solution Informatica, Centennial Tower, 12th Floor, Jl. Jend. Gatot Subroto Kav. 24–25, Jakarta 12930, Indonesia',
                    'Phone: +62 21 806 22278',
                ]),
                'outro' => '',
            ],
        ];

        $clausesId = [
            [
                'title' => 'Data Pribadi yang Kami Kumpulkan',
                'intro' => 'Saat mengunjungi Website atau berinteraksi melalui kanal digital kami, kami dapat mengumpulkan atau menerima berbagai jenis informasi (selanjutnya disebut "Data Pribadi"), termasuk:',
                'cards' => json_encode([
                    [
                        'icon' => 'card-identifiable.svg',
                        'title' => 'Informasi Identitas',
                        'description' => 'Nama, alamat email bisnis, nomor WhatsApp atau telepon seluler, nama perusahaan, jabatan, serta informasi mengenai kebutuhan bisnis atau teknologi Anda.',
                    ],
                    [
                        'icon' => 'card-technical.svg',
                        'title' => 'Informasi Teknis',
                        'description' => 'Jenis dan versi browser, sistem operasi, jenis perangkat, alamat IP, serta URL halaman yang mengarahkan Anda ke Website kami.',
                    ],
                    [
                        'icon' => 'card-usage.svg',
                        'title' => 'Data Penggunaan',
                        'description' => 'Informasi mengenai aktivitas Anda di Website, seperti halaman yang dikunjungi, durasi sesi, materi yang diunduh, interaksi dengan email, aktivitas klik, dan tautan rujukan.',
                    ],
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                'items' => '',
                'outro' => '',
            ],
            [
                'title' => 'Metode Pengumpulan Data',
                'intro' => 'Kami mengumpulkan Data Pribadi melalui beberapa metode, bergantung pada bagaimana Anda berinteraksi dengan kami:',
                'cards' => '',
                'items' => implode("\n", [
                    'Pemberian Data Secara Langsung: Informasi yang Anda berikan saat mengajukan permintaan demo produk, mengunduh whitepaper, mendaftar webinar, berlangganan informasi teknologi, atau menghubungi tim kami.',
                    'Cookie dan Teknologi Otomatis: Informasi yang dikumpulkan melalui cookie, tools analitik, dan teknologi serupa untuk mengingat preferensi Anda, memahami penggunaan Website, serta memantau performa dan stabilitas sistem.',
                    'Sumber Pihak Ketiga: Informasi yang diterima dari partner bisnis, penyedia teknologi, dan penyedia layanan yang telah memperoleh otorisasi, termasuk platform analitik dan mitra teknologi, sepanjang diizinkan oleh hukum yang berlaku.',
                ]),
                'outro' => '',
            ],
            [
                'title' => 'Tujuan Pemrosesan Data',
                'intro' => 'Kami memproses Data Pribadi untuk memenuhi kebutuhan operasional dan kepentingan bisnis yang sah, sesuai dengan ketentuan perlindungan data yang berlaku, termasuk untuk:',
                'cards' => '',
                'items' => implode("\n", [
                    'Konsultasi Bisnis: Menanggapi pertanyaan dan permintaan proposal (RFP), menyiapkan daftar kebutuhan perangkat keras dan perangkat lunak (BOM) yang disesuaikan dengan kebutuhan bisnis, serta menindaklanjuti permintaan melalui WhatsApp atau telepon.',
                    'Keamanan dan Pencegahan Penipuan: Menjaga keamanan jaringan dan sistem Converion, melakukan audit log infrastruktur, mengantisipasi ancaman siber, serta memverifikasi kredensial partner bisnis.',
                    'Informasi dan Insight Teknologi: Mendistribusikan informasi pembaruan produk, undangan seminar teknis, dan buletin kerentanan keamanan, dengan menyediakan opsi untuk berhenti berlangganan.',
                    'Kepatuhan terhadap Regulasi: Memenuhi kewajiban berdasarkan peraturan perundang-undangan di Indonesia, persyaratan pelaporan pajak, standar tata kelola perusahaan, serta permintaan resmi dari pemerintah atau otoritas yang berwenang.',
                ]),
                'outro' => '',
            ],
            [
                'title' => 'Pengungkapan & Pembagian Data',
                'intro' => 'Kami tidak menjual atau memperjualbelikan Data Pribadi Anda. Namun, dalam menjalankan operasional bisnis, menyediakan layanan, atau memenuhi kewajiban hukum, kami dapat membagikan informasi yang relevan kepada pihak ketiga tepercaya, termasuk:',
                'cards' => '',
                'items' => implode("\n", [
                    'Afiliasi Perusahaan (CTI Group): Anak perusahaan, kantor cabang regional, dan entitas internal dalam grup perusahaan untuk mendukung koordinasi dan operasional perusahaan.',
                    'Mitra Teknologi Resmi: Produsen perangkat keras dan perangkat lunak (Original Equipment Manufacturers/OEM), seperti Lenovo, NetApp, Supermicro, Penguin Solutions, dan Alibaba Cloud, apabila diperlukan untuk registrasi produk, lisensi, layanan garansi, atau dukungan terkait.',
                    'Penyedia Infrastruktur dan Layanan: Penyedia pusat data terkelola, layanan cloud hosting yang aman, sistem ERP, dan layanan komunikasi yang mendukung operasional bisnis kami.',
                    'Otoritas Hukum dan Penegak Hukum: Pihak berwenang apabila pengungkapan data diwajibkan berdasarkan peraturan perundang-undangan, putusan pengadilan, atau proses hukum yang sah.',
                ]),
                'outro' => 'Apabila diperlukan, kami mewajibkan pihak ketiga yang memproses Data Pribadi atas nama kami untuk mematuhi kewajiban perlindungan data dan kerahasiaan yang sesuai.',
            ],
            [
                'title' => 'Transfer Data Lintas Negara',
                'intro' => 'Seiring dengan cakupan global arsitektur cloud dan kemitraan teknologi kami, Data Pribadi dapat diproses atau disimpan di negara lain di luar Indonesia.',
                'cards' => '',
                'items' => '',
                'outro' => 'Dalam hal terjadi transfer data lintas negara, Converion Solution Informatica mengambil langkah yang diperlukan untuk memastikan bahwa negara tujuan atau entitas penerima memberikan tingkat perlindungan data yang setara dengan standar berdasarkan Undang-Undang Pelindungan Data Pribadi Indonesia (UU No. 27 Tahun 2022), termasuk melalui penerapan Standard Contractual Clauses (SCCs) apabila diperlukan.',
            ],
            [
                'title' => 'Keamanan & Perlindungan Data',
                'intro' => "Kami menerapkan langkah-langkah keamanan teknis dan organisasional secara berlapis untuk mengurangi risiko penyadapan, kehilangan, perubahan, atau akses tidak sah terhadap Data Pribadi.\n\nLangkah-langkah tersebut dapat mencakup:",
                'cards' => '',
                'items' => implode("\n", [
                    'Enkripsi: Penggunaan protokol TLS 1.3 untuk melindungi data selama proses transmisi dan algoritma enkripsi AES-256 untuk data yang tersimpan dalam database.',
                    'Tata Kelola Identitas dan Akses: Penerapan kontrol akses berbasis peran (Role-Based Access Control/RBAC) dan autentikasi multifaktor (Multi-Factor Authentication/MFA) menggunakan hardware token untuk membatasi akses hanya kepada personel yang berwenang.',
                ]),
                'outro' => '',
            ],
            [
                'title' => 'Penyimpanan & Retensi Data',
                'intro' => 'Data Pribadi disimpan hanya selama diperlukan untuk memenuhi tujuan pengumpulannya, kebutuhan operasional dan bisnis, atau kewajiban penyimpanan berdasarkan ketentuan hukum, perpajakan, audit, dan penyelesaian sengketa yang berlaku.',
                'cards' => '',
                'items' => '',
                'outro' => 'Setelah masa penyimpanan berakhir, data akan dihapus secara aman atau dianonimkan sesuai dengan kebijakan dan ketentuan yang berlaku, menggunakan standar sanitasi data yang mengacu pada NIST.',
            ],
            [
                'title' => 'Perubahan Kebijakan',
                'intro' => 'PT Converion Solution Informatica berhak memperbarui Kebijakan Privasi ini secara berkala untuk menyesuaikan dengan perkembangan kemitraan teknologi, perubahan operasional bisnis, atau ketentuan hukum yang berlaku.',
                'cards' => '',
                'items' => '',
                'outro' => 'Setiap perubahan penting akan diumumkan melalui banner pemberitahuan di halaman utama Website setidaknya 30 hari sebelum mulai berlaku. Kami menyarankan Anda untuk meninjau halaman ini secara berkala agar tetap mengetahui bagaimana kami mengelola Data Pribadi Anda.',
            ],
            [
                'title' => 'Hak & Pilihan Anda',
                'intro' => 'Sesuai dengan ketentuan perlindungan data yang berlaku, Anda memiliki hak untuk:',
                'cards' => '',
                'items' => implode("\n", [
                    'Hak Akses: Meminta akses terhadap Data Pribadi Anda yang kami simpan.',
                    'Hak Koreksi: Meminta perbaikan atas informasi yang tidak lengkap atau tidak akurat.',
                    'Hak Penghapusan: Meminta penghapusan Data Pribadi sesuai ketentuan hukum yang berlaku.',
                    'Hak Portabilitas Data: Meminta salinan Data Pribadi dalam format terstruktur dan umum digunakan, sepanjang dimungkinkan oleh ketentuan yang berlaku.',
                    'Hak Menarik Persetujuan: Menarik kembali persetujuan pemrosesan data apabila pemrosesan tersebut didasarkan pada persetujuan Anda.',
                ]),
                'outro' => 'Untuk mengajukan permintaan atau menggunakan hak-hak tersebut, silakan hubungi tim Data Governance kami melalui legal@computradetech.com.',
            ],
            [
                'title' => 'Media Sosial & Layanan Pihak Ketiga',
                'intro' => 'Website kami dapat memuat tautan, fitur media sosial, atau integrasi dari platform pihak ketiga seperti LinkedIn, YouTube, X, dan Instagram, serta website eksternal milik mitra teknologi.',
                'cards' => '',
                'items' => '',
                'outro' => "Saat Anda berinteraksi dengan fitur tersebut atau mengunjungi website eksternal, pihak ketiga dapat mengumpulkan informasi seperti alamat IP atau aktivitas penelusuran Anda sesuai dengan kebijakan privasi masing-masing.\n\nKami menyarankan Anda untuk membaca kebijakan privasi penyedia pihak ketiga tersebut guna memahami bagaimana mereka mengumpulkan dan menggunakan informasi Anda.",
            ],
            [
                'title' => 'Kontak & Petugas Pengaduan',
                'intro' => 'Jika Anda memiliki pertanyaan, kekhawatiran, atau permintaan terkait Kebijakan Privasi ini maupun pemrosesan Data Pribadi, silakan hubungi kami melalui informasi berikut:',
                'cards' => '',
                'items' => implode("\n", [
                    'PT Converion Solution Informatica, Centennial Tower, Lantai 12, Jl. Jend. Gatot Subroto Kav. 24–25, Jakarta 12930, Indonesia',
                    'Telepon: +62 21 806 22278',
                ]),
                'outro' => '',
            ],
        ];

        return [$clausesEn, $clausesId];
    }

    protected function syncFooterMenuLink(): void
    {
        if (! class_exists(NavMenu::class) || ! class_exists(NavMenuItem::class) || ! Schema::hasTable('csi_nav_menus')) {
            return;
        }

        $otherMenus = NavMenu::where('location', 'footer_other')->pluck('id');
        if ($otherMenus->isEmpty()) {
            return;
        }

        NavMenuItem::whereIn('menu_id', $otherMenus)
            ->where(function ($q) {
                $q->where('title', 'like', '%Privacy%')
                    ->orWhereRaw('LOWER(url) LIKE ?', ['%privacy%']);
            })
            ->get()
            ->each(function (NavMenuItem $item) {
                $trans = is_array($item->translations) ? $item->translations : [];
                $trans['id']['title'] = $trans['id']['title'] ?? 'Kebijakan Privasi';
                $trans['id']['url'] = '/kebijakan-privasi';

                $item->update([
                    'url' => '/privacy-policy',
                    'translations' => $trans,
                ]);
            });
    }
}
