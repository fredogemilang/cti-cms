<?php

namespace Plugins\KouventaPages\Schemas;

class SolutionCeSchema
{
    /**
     * Get list of admin section tabs for this page.
     */
    public static function getTabs(): array
    {
        return [
            ['id' => 'hero', 'label' => '1. Hero & Subnav', 'icon' => 'home'],
            ['id' => 'role_sales', 'label' => '2. Sales & Marketing', 'icon' => 'campaign'],
            ['id' => 'role_cs', 'label' => '3. Customer Service', 'icon' => 'support_agent'],
            ['id' => 'role_ops', 'label' => '4. Operations', 'icon' => 'settings'],
            ['id' => 'cta', 'label' => '5. Bottom CTA', 'icon' => 'call_to_action'],
            ['id' => 'seo', 'label' => '6. SEO & Settings', 'icon' => 'travel_explore'],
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
      'prefix' => 'Seamless omnichannel',
      'main' => 'customer experience.',
    ),
    'subtitle' => 'From marketing campaigns and customer support to operational updates, Kouventa helps businesses connect, respond, and communicate more effectively.',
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
  'roles' => 
  array (
    'sales_marketing' => 
    array (
      'id' => 'sales_marketing',
      'badge' => 'S&M',
      'name' => 'Sales & Marketing',
      'challenges' => 
      array (
        0 => 
        array (
          'text' => 'Limited campaign reach and personalization',
        ),
        1 => 
        array (
          'text' => 'Risk of losing leads due to slow responses',
        ),
        2 => 
        array (
          'text' => 'Customer conversations scattered across multiple channels',
        ),
        3 => 
        array (
          'text' => 'Customers need a fast and secure way to verify their identity without adding friction to the customer experience',
        ),
      ),
      'solutions' => 
      array (
        0 => 
        array (
          'title' => 'WhatsApp Broadcast',
          'desc' => 'Send promotional campaigns, product launches, and seasonal offers to customers at scale.',
        ),
        1 => 
        array (
          'title' => 'Chatbot',
          'desc' => 'Answer product and service inquiries with predefined or AI chatbots, or escalate to a human agent for more complex requests.',
        ),
        2 => 
        array (
          'title' => 'Omnichannel',
          'desc' => 'Manage customer conversations and respond to comments from WhatsApp, Instagram, Facebook, and Live Chat in one platform.',
        ),
        3 => 
        array (
          'title' => 'Authentication',
          'desc' => 'Secure customer logins and transactions with fast, seamless WhatsApp OTP verification.',
        ),
        4 => 
        array (
          'title' => 'WhatsApp Flows',
          'desc' => 'Simplify customer data collection for purchases, loyalty program registration, membership sign-ups, and more.',
        ),
      ),
      'impacts' => 
      array (
        0 => 
        array (
          'title' => 'Reach more customers, more effectively',
          'desc' => '',
        ),
        1 => 
        array (
          'title' => 'Minimize lost leads and enhance customer experience',
          'desc' => '',
        ),
        2 => 
        array (
          'title' => 'More efficient sales and marketing operations',
          'desc' => '',
        ),
        3 => 
        array (
          'title' => 'Improve customer engagement across channels',
          'desc' => '',
        ),
      ),
    ),
    'customer_service' => 
    array (
      'id' => 'customer_service',
      'badge' => 'CS',
      'name' => 'Customer Service',
      'challenges' => 
      array (
        0 => 
        array (
          'text' => 'Customers expect their complaints to be handled quickly, while customer service teams manage multiple issues and requests at the same time',
        ),
        1 => 
        array (
          'text' => 'Customer service teams spend significant time handling repetitive questions, limiting their ability to focus on issues that require human assistance',
        ),
        2 => 
        array (
          'text' => 'Manually creating and recording support tickets can lead to human errors, incomplete information, and miscommunication during issue handling',
        ),
      ),
      'solutions' => 
      array (
        0 => 
        array (
          'title' => 'Omnichannel',
          'desc' => 'Centralize customer complaints from WhatsApp, Instagram, Facebook, and Live Chat in one platform, making it easier to track and respond to every issue.',
        ),
        1 => 
        array (
          'title' => 'Chatbot',
          'desc' => 'Handle common customer complaints instantly with predefined or AI-powered chatbots, while escalating complex issues to human agents when needed.',
        ),
        2 => 
        array (
          'title' => 'Ticket Creation',
          'desc' => 'Create support tickets from customer complaints, reducing manual work and minimizing errors or miscommunication during issue handling.',
        ),
        3 => 
        array (
          'title' => 'CSAT Survey',
          'desc' => 'Automatically collect customer feedback after complaint resolution to measure satisfaction and identify opportunities to improve service quality.',
        ),
      ),
      'impacts' => 
      array (
        0 => 
        array (
          'title' => 'Faster Complaint Resolution',
          'desc' => 'Instant responses and seamless escalation to human agents for more complex issues.',
        ),
        1 => 
        array (
          'title' => 'More Efficient Customer Service Operations',
          'desc' => 'Automate repetitive inquiries and reduce manual ticket creation, so teams can focus on more complex issues.',
        ),
        2 => 
        array (
          'title' => 'Improved Customer Experience',
          'desc' => 'More consistent, responsive support and customer feedback to continuously improve the service experience.',
        ),
      ),
    ),
    'operations' => 
    array (
      'id' => 'operations',
      'badge' => 'OPS',
      'name' => 'Operations',
      'challenges' => 
      array (
        0 => 
        array (
          'text' => 'Sending order, delivery, payment, and appointment updates manually can be time-consuming and may lead to delays, errors, or missed customer notifications',
        ),
        1 => 
        array (
          'text' => 'As transaction volumes grow, manually sending recurring notifications becomes harder to manage consistently and on time',
        ),
      ),
      'solutions' => 
      array (
        0 => 
        array (
          'title' => 'Cross Platform Integrations',
          'desc' => 'Trigger WhatsApp messages from business systems based on operational events, such as order confirmations, delivery updates, payment reminders, and appointment notifications.',
        ),
      ),
      'impacts' => 
      array (
        0 => 
        array (
          'title' => 'Keep Customers Informed at Every Step',
          'desc' => 'Timely notifications triggered by business events.',
        ),
        1 => 
        array (
          'title' => 'Create More Consistent Customer Experiences',
          'desc' => 'Clear, standardized updates across every process.',
        ),
      ),
    ),
  ),
  'cta' => 
  array (
    'title' => 'Ready to improve every customer conversation?',
    'subtitle' => 'Tell us about your team\'s needs and we\'ll show you how Kouventa fits.',
    'primary_btn' => 
    array (
      'text' => 'Request a Demo',
      'url' => '/book-demo',
    ),
    'secondary_btn' => 
    array (
      'text' => 'Talk to Sales',
      'url' => '#whatsapp',
    ),
  ),
  'seo' => 
  array (
    'meta_title' => 'Customer Engagement Solutions by Industry & Use Case',
    'meta_description' => 'Deliver automated marketing campaigns, rapid support resolution, and transactional messaging with Kouventa omnichannel solutions.',
    'keywords' => 'customer engagement solutions, WhatsApp marketing, omnichannel support, automated notifications',
    'canonical_url' => '',
  ),
);
    }
}
