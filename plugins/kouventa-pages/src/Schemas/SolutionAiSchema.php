<?php

namespace Plugins\KouventaPages\Schemas;

class SolutionAiSchema
{
    /**
     * Get list of admin section tabs for this page.
     */
    public static function getTabs(): array
    {
        return [
            ['id' => 'hero', 'label' => '1. Hero & Subnav', 'icon' => 'home'],
            ['id' => 'dept_cs', 'label' => '2. Customer Service', 'icon' => 'support_agent'],
            ['id' => 'dept_recruitment', 'label' => '3. Recruitment', 'icon' => 'badge'],
            ['id' => 'dept_sales', 'label' => '4. Sales & Marketing', 'icon' => 'campaign'],
            ['id' => 'dept_ops', 'label' => '5. Business Operations', 'icon' => 'account_tree'],
            ['id' => 'dept_finance', 'label' => '6. Finance (2 Cases)', 'icon' => 'payments'],
            ['id' => 'dept_legal', 'label' => '7. Legal & Compliance', 'icon' => 'gavel'],
            ['id' => 'journey', 'label' => '8. Implementation Journey', 'icon' => 'alt_route'],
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
            ];
        }

        return array (
  'hero' => 
  array (
    'subnav' => 
    array (
      'label' => 'Solutions',
      'ai_label' => 'Artificial Intelligence',
      'ce_label' => 'Customer Engagement',
    ),
    'title' => 
    array (
      'prefix' => 'From knowledge to action',
      'main' => 'with AI.',
    ),
    'subtitle' => 'From knowledge retrieval to process automation, Kouventa AI helps businesses turn information into actionable insights and automate business processes with AI-powered autonomous agents.',
    'primary_cta' => 
    array (
      'text' => 'Request a Demo',
      'url' => '/book-demo',
    ),
    'secondary_btn' => 
    array (
      'text' => 'See How It Works',
    ),
  ),
  'departments' => 
  array (
    'cs' => 
    array (
      'id' => 'cs',
      'name' => 'Customer Service',
      'challenges' => 
      array (
        0 => 
        array (
          'text' => 'Customer service agents spend too much time answering the same repetitive questions every day',
        ),
        1 => 
        array (
          'text' => 'Customers expect fast responses, while agents need to handle multiple conversations simultaneously',
        ),
        2 => 
        array (
          'text' => 'Agents have to switch between CRM, ticketing systems, and other business applications to find the right information, slowing down issue resolution',
        ),
      ),
      'solutions' => 
      array (
        0 => 
        array (
          'title' => 'Customer Support Agent',
          'desc' => 'Understand customer questions in context, provide accurate information from your business knowledge, and resolve routine inquiries automatically.',
        ),
        1 => 
        array (
          'title' => 'Ticket Management Agent',
          'desc' => 'Automatically create support tickets from customer conversations, capture the necessary details, and assign them to the right team.',
        ),
      ),
      'impacts' => 
      array (
        0 => 
        array (
          'text' => 'Resolve customer inquiries and issues faster, improving customer experience',
        ),
        1 => 
        array (
          'text' => 'Reduce repetitive work so agents can focus on more complex cases',
        ),
        2 => 
        array (
          'text' => 'Automate routine inquiries and manual ticket management',
        ),
      ),
    ),
    'recruitment' => 
    array (
      'id' => 'recruitment',
      'name' => 'Recruitment',
      'challenges' => 
      array (
        0 => 
        array (
          'text' => 'HR teams spend hours reviewing resumes, matching candidates to job requirements, ranking profiles, and evaluating test and interview results',
        ),
        1 => 
        array (
          'text' => 'Recruiters have to switch between multiple platforms to find candidate information and track the hiring process',
        ),
        2 => 
        array (
          'text' => 'Recruiters spend time on repetitive tasks such as data entry, document generation, interview scheduling, and candidate notifications',
        ),
      ),
      'solutions' => 
      array (
        0 => 
        array (
          'title' => 'Candidate Screening and Sourcing Agent',
          'desc' => 'Source candidates from multiple job portals, then screen and match candidates based on job requirements and qualifications.',
        ),
        1 => 
        array (
          'title' => 'Candidate Communication Agent',
          'desc' => 'Send interview and psychotest invitations, provide recruitment updates, and answer candidate questions throughout the hiring process.',
        ),
        2 => 
        array (
          'title' => 'Candidate Scheduling Agent',
          'desc' => 'Coordinate and schedule interviews and psychotests based on the availability of HR, interviewers, and candidates.',
        ),
        3 => 
        array (
          'title' => 'Recruitment Insight Agent',
          'desc' => 'Analyze candidate profiles based on interview and psychotest results to identify key insights and provide recommendations.',
        ),
      ),
      'impacts' => 
      array (
        0 => 
        array (
          'text' => 'Spend less time screening candidates, and more time hiring the right ones',
        ),
        1 => 
        array (
          'text' => 'Reduce HR workload by automating repetitive manual tasks',
        ),
        2 => 
        array (
          'text' => 'Make hiring decisions with greater confidence using insights from candidate data and evaluation results',
        ),
      ),
    ),
    'sales_marketing' => 
    array (
      'id' => 'sales_marketing',
      'name' => 'Sales & Marketing',
      'challenges' => 
      array (
        0 => 
        array (
          'text' => 'Missed leads from delayed responses, because customers expect quick responses even outside working hours',
        ),
        1 => 
        array (
          'text' => 'Sales teams have to answer repetitive questions while searching through multiple documents and systems to find the right information',
        ),
        2 => 
        array (
          'text' => 'Sales teams have to manually follow up with unresponsive customers, and missed follow-ups can mean missed sales opportunities',
        ),
      ),
      'solutions' => 
      array (
        0 => 
        array (
          'title' => 'Sales Assistant Agent',
          'desc' => 'Understand customer needs, recommend relevant products, answer product and availability questions, and follow up with customers who don\'t respond.',
        ),
        1 => 
        array (
          'title' => 'Order Agent',
          'desc' => 'Create orders, process payments, verify transactions, and confirm purchases.',
        ),
        2 => 
        array (
          'title' => 'Shipment Tracking Agent',
          'desc' => 'Track order and shipment status, provide delivery updates, and answer post-purchase questions.',
        ),
      ),
      'impacts' => 
      array (
        0 => 
        array (
          'text' => 'Enhance Customer Experiences',
          'desc' => 'Instant responses and accurate product, order, and shipment information.',
        ),
        1 => 
        array (
          'text' => 'Increase Sales Productivity',
          'desc' => 'Fewer repetitive inquiries and manual follow-ups, allowing sales teams to focus on higher-value opportunities.',
        ),
        2 => 
        array (
          'text' => 'Improve Customer Conversion & Retention',
          'desc' => 'Proactive follow-ups and seamless support throughout the purchase journey.',
        ),
      ),
    ),
    'operations' => 
    array (
      'id' => 'operations',
      'name' => 'Business Operations',
      'challenges' => 
      array (
        0 => 
        array (
          'text' => 'Internal information is scattered across documents, systems, and sources, making it difficult for employees to find the right policies, SOPs, and business information',
        ),
        1 => 
        array (
          'text' => 'Employees spend valuable time searching for answers when important information needs to be accessed immediately',
        ),
        2 => 
        array (
          'text' => 'Support teams spend too much time answering the same internal questions about policies, procedures, and business information',
        ),
      ),
      'solutions' => 
      array (
        0 => 
        array (
          'title' => 'Knowledge Assistant Agent',
          'desc' => 'Find and explain information from the company\'s internal documents, policies, SOPs, and business knowledge.',
        ),
        1 => 
        array (
          'title' => 'Action Agent',
          'desc' => 'Turn employee requests into actions by connecting with internal systems, submitting requests, and executing routine tasks with the required approvals.',
        ),
      ),
      'impacts' => 
      array (
        0 => 
        array (
          'text' => 'Give employees instant access to the information they need, anytime',
        ),
        1 => 
        array (
          'text' => 'Reduce recurring internal questions and manual searches, reducing repetitive work for support teams',
        ),
        2 => 
        array (
          'text' => 'Help employees spend less time searching for information and more time getting work done',
        ),
      ),
    ),
    'payment_prioritization' => 
    array (
      'id' => 'payment_prioritization',
      'name' => 'Payment Prioritization',
      'challenges' => 
      array (
        0 => 
        array (
          'text' => 'Finance teams spend too much time reviewing invoices, due dates, cash flow, and vendor data before deciding what to pay first',
        ),
        1 => 
        array (
          'text' => 'Finance teams need to analyze multiple data points manually to determine which payments should be prioritized',
        ),
        2 => 
        array (
          'text' => 'Manual payment analysis and validation increase the risk of errors and inconsistent payment decisions',
        ),
      ),
      'solutions' => 
      array (
        0 => 
        array (
          'title' => 'Payment Prioritization Agent',
          'desc' => '',
          'bullets' => 
          array (
            0 => 'Analyze invoices, due dates, cash flow, and vendor data',
            1 => 'Prioritize payments based on business criteria',
            2 => 'Recommend payment batches for approval',
            3 => 'Execute approved payments through ERP',
          ),
        ),
      ),
      'impacts' => 
      array (
        0 => 
        array (
          'text' => 'Enable finance teams to identify payment priorities faster and make timely, data-driven decisions',
        ),
        1 => 
        array (
          'text' => 'Achieve higher operational efficiency by reducing manual analysis and streamlining the payment prioritization process',
        ),
        2 => 
        array (
          'text' => 'Improve validation accuracy by analyzing invoice data consistently and reducing manual errors',
        ),
      ),
    ),
    'bank_reconciliation' => 
    array (
      'id' => 'bank_reconciliation',
      'name' => 'Bank Reconciliation',
      'challenges' => 
      array (
        0 => 
        array (
          'text' => 'Finance teams still rely on manual reconciliation to match bank transactions with invoices and financial records',
        ),
        1 => 
        array (
          'text' => 'Finance teams need to manually identify mismatches, trace transaction details, and determine the root cause to resolve reconciliation issues',
        ),
        2 => 
        array (
          'text' => 'As transaction volumes grow, manual reconciliation becomes harder to manage efficiently and scale',
        ),
      ),
      'solutions' => 
      array (
        0 => 
        array (
          'title' => 'Transaction Matching Agent',
          'desc' => 'Automatically matches bank transactions with invoices, including partial and bulk transactions.',
        ),
        1 => 
        array (
          'title' => 'Reconciliation Analysis Agent',
          'desc' => 'Handles foreign exchange and tax considerations, identifies unmatched transactions and discrepancies, and explains the root causes.',
        ),
        2 => 
        array (
          'title' => 'Clearing Agent',
          'desc' => 'Prepares clearing proposals and executes ERP clearing.',
        ),
        3 => 
        array (
          'title' => 'Audit & Notification Agent',
          'desc' => 'Logs activities and sends relevant notifications to related teams.',
        ),
      ),
      'impacts' => 
      array (
        0 => 
        array (
          'text' => 'Reduce manual finance activities by automating transaction matching and analysis',
        ),
        1 => 
        array (
          'text' => 'Accelerate reconciliation by helping finance teams identify and resolve discrepancies faster with clear root-cause explanations',
        ),
        2 => 
        array (
          'text' => 'Handle higher transaction volumes without increasing manual workload',
        ),
      ),
    ),
    'legal_compliance' => 
    array (
      'id' => 'legal_compliance',
      'name' => 'Legal & Compliance',
      'challenges' => 
      array (
        0 => 
        array (
          'text' => 'Contract reviews take too long, with legal teams manually searching lengthy documents for relevant clauses and terms',
        ),
        1 => 
        array (
          'text' => 'Critical clauses, policies, and regulations are scattered across multiple documents, making it easy to miss what matters',
        ),
        2 => 
        array (
          'text' => 'Growing volumes of contracts and regulations increase the risk of missed compliance requirements and potential issues',
        ),
      ),
      'solutions' => 
      array (
        0 => 
        array (
          'title' => 'Contract Review Agent',
          'desc' => 'Review contracts and identify key clauses, terms, and potential issues.',
        ),
        1 => 
        array (
          'title' => 'Legal Research Agent',
          'desc' => 'Find relevant policies, regulations, and legal information based on the context of the contract.',
        ),
        2 => 
        array (
          'title' => 'Contract Insights Agent',
          'desc' => 'Answer questions and summarize key terms and important information from contracts.',
        ),
      ),
      'impacts' => 
      array (
        0 => 
        array (
          'text' => 'Improve compliance quality by identifying relevant clauses, key terms, and applicable policies while reducing the risk of missed requirements',
        ),
        1 => 
        array (
          'text' => 'Review contracts faster by quickly finding key terms, clauses, and relevant policies, so legal teams spend less time reviewing',
        ),
        2 => 
        array (
          'text' => 'Reduce manual work by automating contract Q&A and summarization, allowing legal teams to focus on higher-value legal activities',
        ),
      ),
    ),
  ),
  'journey' => 
  array (
    'title' => 'Implementation journey',
    'steps' => 
    array (
      0 => 
      array (
        'number' => 1,
        'title' => 'Discover',
        'desc' => 'Our team will map existing business processes, pain points, and requirements to identify where Agentic AI can create value.',
      ),
      1 => 
      array (
        'number' => 2,
        'title' => 'Connect',
        'desc' => 'Connect relevant data sources, applications, and systems required for the agent to perform its tasks.',
      ),
      2 => 
      array (
        'number' => 3,
        'title' => 'Configure',
        'desc' => 'Define workflows, business rules, actions, and guardrails based on your business processes.',
      ),
      3 => 
      array (
        'number' => 4,
        'title' => 'Deploy & Scale',
        'desc' => 'Launch your agent into production, monitor its performance, and expand AI agents across more processes.',
      ),
    ),
  ),
  'cta' => 
  array (
    'title' => 'Start simple. Scale with confidence.',
    'subtitle' => 'Begin with everyday AI for your employees, governed by your organization. Grow into AI agents when you\'re ready.',
    'primary_btn' => 
    array (
      'text' => 'Find your first use case',
      'url' => '#solution-tabs',
    ),
    'secondary_btn' => 
    array (
      'text' => 'Talk to Sales',
      'url' => '#whatsapp',
    ),
  ),
  'seo' => 
  array (
    'meta_title' => 'AI Solutions for Enterprise Teams & Departments',
    'meta_description' => 'Empower finance, HR, legal, sales, IT, and operations with autonomous AI agents that turn knowledge into action and streamline business processes.',
    'keywords' => 'AI solutions, enterprise AI agents, automated workflow, customer service AI, finance AI',
    'canonical_url' => '',
  ),
);
    }
}
