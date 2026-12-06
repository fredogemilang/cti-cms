<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageBlock;
use Illuminate\Database\Seeder;

class KouventaPageBlocksSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedHomePage();
        $this->seedAboutPage();
        $this->seedBookDemoPage();
        $this->seedInsightPage();
        $this->seedPricingPage();
        $this->seedProductAiPage();
        $this->seedProductCePage();
        $this->seedSolutionAiPage();
        $this->seedSolutionCePage();

        $this->command?->info('Kouventa PageBlocks seeded successfully for all 9 pages.');
    }

    protected function saveBlock(int $pageId, string $name, string $type, string $label, $enValue, $idValue, int $order): void
    {
        $enEncoded = is_array($enValue) ? json_encode($enValue) : $enValue;
        $idEncoded = is_array($idValue) ? json_encode($idValue) : $idValue;

        PageBlock::updateOrCreate(
            ['page_id' => $pageId, 'name' => $name],
            [
                'type' => $type,
                'label' => $label,
                'value' => $enEncoded,
                'translations' => [
                    'id' => [
                        'value' => $idEncoded,
                    ],
                ],
                'order' => $order,
                'is_active' => true,
            ]
        );
    }

    protected function seedHomePage(): void
    {
        $page = Page::where('slug', 'home')->first();
        if (! $page) return;

        $blocks = [
            [
                'name' => 'hero_title',
                'type' => 'title',
                'label' => 'Hero Main Title',
                'en' => ['prefix' => 'AI adoption,', 'main' => 'done right.'],
                'id' => ['prefix' => 'Adopsi AI', 'main' => 'yang Tepat'],
            ],
            [
                'name' => 'hero_subtitle',
                'type' => 'textarea',
                'label' => 'Hero Subtitle',
                'en' => 'For your customers. For your teams. One enterprise AI platform, your organization’s rules.',
                'id' => "Untuk Pelanggan dan Tim Anda\nMaksimalkan berbagai proses bisnis dengan satu platform AI enterprise yang bekerja sesuai kebijakan perusahaan.",
            ],
            [
                'name' => 'hero_cta',
                'type' => 'button',
                'label' => 'Hero CTA Button',
                'en' => ['text' => 'See how it fits your business', 'url' => '#pick-team', 'target' => '_self'],
                'id' => ['text' => 'Temukan Potensi AI untuk Bisnis', 'url' => '#pick-team', 'target' => '_self'],
            ],
            [
                'name' => 'paths_title',
                'type' => 'title',
                'label' => 'Two Paths Title',
                'en' => ['prefix' => '', 'main' => 'Where do you want to start?'],
                'id' => ['prefix' => '', 'main' => 'Temukan Solusi yang Tepat untuk Bisnis Anda'],
            ],
            [
                'name' => 'path1_badge',
                'type' => 'text',
                'label' => 'Path 1 Badge',
                'en' => 'AI that works',
                'id' => 'AI UNTUK TIM INTERNAL',
            ],
            [
                'name' => 'path1_title',
                'type' => 'title',
                'label' => 'Path 1 Title',
                'en' => ['prefix' => 'Inside your', 'main' => 'organization.'],
                'id' => ['prefix' => 'Optimalkan Pekerjaan', 'main' => 'Tim Anda'],
            ],
            [
                'name' => 'path1_desc',
                'type' => 'textarea',
                'label' => 'Path 1 Description',
                'en' => 'Instant answers from your company knowledge, and agents that take routine tasks off your teams.',
                'id' => 'Akses informasi perusahaan lebih cepat dan otomatisasikan tugas rutin dengan agen AI, agar tim makin produktif dan fokus pada pekerjaan penting.',
            ],
            [
                'name' => 'path1_button',
                'type' => 'button',
                'label' => 'Path 1 Link',
                'en' => ['text' => 'Explore more', 'url' => '/product/ai', 'target' => '_self'],
                'id' => ['text' => 'Kenali Solusinya', 'url' => '/product/ai', 'target' => '_self'],
            ],
            [
                'name' => 'path2_badge',
                'type' => 'text',
                'label' => 'Path 2 Badge',
                'en' => 'AI that engages',
                'id' => 'AI UNTUK PELANGGAN',
            ],
            [
                'name' => 'path2_title',
                'type' => 'title',
                'label' => 'Path 2 Title',
                'en' => ['prefix' => 'With your', 'main' => 'customers.'],
                'id' => ['prefix' => 'Tingkatkan Kualitas', 'main' => 'Interaksi Pelanggan'],
            ],
            [
                'name' => 'path2_desc',
                'type' => 'textarea',
                'label' => 'Path 2 Description',
                'en' => 'Chatbots reply first on WhatsApp, Instagram, Facebook and Live Chat, then hand off to your agents when needed.',
                'id' => 'Otomatiskan respons pelanggan di WhatsApp, Instagram, Facebook, dan Live Chat, serta alihkan percakapan ke tim Anda saat diperlukan.',
            ],
            [
                'name' => 'path2_button',
                'type' => 'button',
                'label' => 'Path 2 Link',
                'en' => ['text' => 'Explore more', 'url' => '/product/customer-engagement', 'target' => '_self'],
                'id' => ['text' => 'Kenali Solusinya', 'url' => '/product/customer-engagement', 'target' => '_self'],
            ],
            [
                'name' => 'industries_title',
                'type' => 'text',
                'label' => 'Industries Section Title',
                'en' => 'Proven across industries.',
                'id' => 'Terbukti di berbagai industri.',
            ],
            [
                'name' => 'teams_title',
                'type' => 'text',
                'label' => 'Teams Section Title',
                'en' => 'Pick your team to see how it works for your organization.',
                'id' => 'Lihat Bagaimana AI Mendukung Setiap Tim',
            ],
            [
                'name' => 'why_title',
                'type' => 'title',
                'label' => 'Why Section Title',
                'en' => ['prefix' => 'Enterprise ready', 'main' => 'from day one.'],
                'id' => ['prefix' => 'Solusi AI Andal', 'main' => 'untuk Kebutuhan Enterprise'],
            ],
            [
                'name' => 'partners_title',
                'type' => 'text',
                'label' => 'Partners Section Title',
                'en' => 'Technology Partners',
                'id' => 'Mitra Teknologi',
            ],
            [
                'name' => 'customers_title',
                'type' => 'text',
                'label' => 'Customers Section Title',
                'en' => 'They trusted us.',
                'id' => 'Dipilih oleh Berbagai Bisnis',
            ],
            [
                'name' => 'results_title',
                'type' => 'text',
                'label' => 'Testimonials Section Title',
                'en' => 'Real results, in their words.',
                'id' => 'Kata Mereka tentang Kouventa',
            ],
            [
                'name' => 'cta_title',
                'type' => 'text',
                'label' => 'Bottom CTA Title',
                'en' => 'Ready to see it work for your business?',
                'id' => 'Maksimalkan Potensi AI untuk Bisnis Anda',
            ],
            [
                'name' => 'cta_subtitle',
                'type' => 'textarea',
                'label' => 'Bottom CTA Subtitle',
                'en' => "Book a demo and we'll walk you through it with your own use case.",
                'id' => 'Jadwalkan demo dan temukan bagaimana Kouventa dapat diterapkan sesuai kebutuhan bisnis Anda.',
            ],
            [
                'name' => 'cta_demo_button',
                'type' => 'button',
                'label' => 'CTA Book Demo Button',
                'en' => ['text' => 'Book a demo', 'url' => '/book-demo', 'target' => '_self'],
                'id' => ['text' => 'Jadwalkan Demo', 'url' => '/book-demo', 'target' => '_self'],
            ],
            [
                'name' => 'cta_pricing_button',
                'type' => 'button',
                'label' => 'CTA See Pricing Button',
                'en' => ['text' => 'See pricing', 'url' => '/pricing', 'target' => '_self'],
                'id' => ['text' => 'Lihat Harga', 'url' => '/pricing/ai', 'target' => '_self'],
            ],
            [
                'name' => 'videos_title',
                'type' => 'text',
                'label' => 'Videos Section Title',
                'en' => 'See Kouventa in action.',
                'id' => 'Kenali Kouventa Lebih Dekat',
            ],
        ];

        foreach ($blocks as $idx => $b) {
            $this->saveBlock($page->id, $b['name'], $b['type'], $b['label'], $b['en'], $b['id'], $idx);
        }
    }

    protected function seedAboutPage(): void
    {
        $page = Page::where('slug', 'about')->first();
        if (! $page) return;

        $blocks = [
            [
                'name' => 'hero_badge',
                'type' => 'text',
                'label' => 'Hero Badge',
                'en' => 'About us',
                'id' => 'TENTANG KAMI',
            ],
            [
                'name' => 'hero_title',
                'type' => 'title',
                'label' => 'Hero Main Title',
                'en' => ['prefix' => 'From business communication', 'main' => 'to enterprise AI.'],
                'id' => ['prefix' => 'Dari Komunikasi Bisnis', 'main' => 'Menuju Enterprise AI'],
            ],
            [
                'name' => 'values_badge',
                'type' => 'text',
                'label' => 'Values Section Badge',
                'en' => 'Our value',
                'id' => 'NILAI KAMI',
            ],
            [
                'name' => 'history_title',
                'type' => 'text',
                'label' => 'History Section Title',
                'en' => 'History',
                'id' => 'Perjalanan Kami',
            ],
        ];

        foreach ($blocks as $idx => $b) {
            $this->saveBlock($page->id, $b['name'], $b['type'], $b['label'], $b['en'], $b['id'], $idx);
        }
    }

    protected function seedBookDemoPage(): void
    {
        $page = Page::where('slug', 'book-demo')->first();
        if (! $page) return;

        $blocks = [
            [
                'name' => 'hero_title',
                'type' => 'title',
                'label' => 'Hero Main Title',
                'en' => ['prefix' => 'Get in touch', 'main' => 'with us.'],
                'id' => ['prefix' => 'Hubungi', 'main' => 'kami.'],
            ],
            [
                'name' => 'hero_badge',
                'type' => 'text',
                'label' => 'Hero Badge / Tagline',
                'en' => 'Enjoy a 30-day free trial',
                'id' => 'Nikmati free trial 30 hari',
            ],
            [
                'name' => 'location_title',
                'type' => 'text',
                'label' => 'Location Label',
                'en' => 'Location',
                'id' => 'Lokasi',
            ],
            [
                'name' => 'location_text',
                'type' => 'textarea',
                'label' => 'Office Address',
                'en' => 'Centennial Tower, 12th Floor, Jl. Jend. Gatot Subroto Kav. 24-25, Jakarta',
                'id' => 'Centennial Tower, Lantai 12, Jl. Jend. Gatot Subroto Kav. 24-25, Jakarta',
            ],
            [
                'name' => 'phone_title',
                'type' => 'text',
                'label' => 'Phone Label',
                'en' => 'Phone',
                'id' => 'Telepon',
            ],
            [
                'name' => 'phone_number',
                'type' => 'text',
                'label' => 'Phone Number',
                'en' => '+62 8118 4968 89',
                'id' => '+62 8118 4968 89',
            ],
            [
                'name' => 'email_title',
                'type' => 'text',
                'label' => 'Email Label',
                'en' => 'Email',
                'id' => 'Email',
            ],
            [
                'name' => 'email_address',
                'type' => 'text',
                'label' => 'Email Address',
                'en' => 'kouventa@helios.id',
                'id' => 'kouventa@helios.id',
            ],
        ];

        foreach ($blocks as $idx => $b) {
            $this->saveBlock($page->id, $b['name'], $b['type'], $b['label'], $b['en'], $b['id'], $idx);
        }
    }

    protected function seedInsightPage(): void
    {
        $page = Page::where('slug', 'blog')->first() ?? Page::where('slug', 'insight')->first();
        if (! $page) return;

        $blocks = [
            [
                'name' => 'hero_badge',
                'type' => 'text',
                'label' => 'Hero Badge',
                'en' => 'Blog',
                'id' => 'Blog',
            ],
            [
                'name' => 'hero_title',
                'type' => 'title',
                'label' => 'Hero Main Title',
                'en' => ['prefix' => 'Explore the newest articles', 'main' => 'in our blog.'],
                'id' => ['prefix' => 'Jelajahi Artikel Terbaru', 'main' => 'di Blog Kami.'],
            ],
        ];

        foreach ($blocks as $idx => $b) {
            $this->saveBlock($page->id, $b['name'], $b['type'], $b['label'], $b['en'], $b['id'], $idx);
        }
    }

    protected function seedPricingPage(): void
    {
        $page = Page::where('slug', 'pricing')->first();
        if (! $page) return;

        $blocks = [
            [
                'name' => 'hero_badge',
                'type' => 'text',
                'label' => 'Hero Badge',
                'en' => 'PRICING',
                'id' => 'HARGA',
            ],
            [
                'name' => 'hero_title',
                'type' => 'title',
                'label' => 'Hero Main Title',
                'en' => ['prefix' => 'Intelligence you control,', 'main' => 'priced as you grow.'],
                'id' => ['prefix' => 'AI yang Anda kendalikan,', 'main' => 'dengan harga sesuai pertumbuhan Anda.'],
            ],
            [
                'name' => 'hero_subtitle',
                'type' => 'textarea',
                'label' => 'Hero Subtitle',
                'en' => 'Two platforms, three tiers each. Start where your team is today, then scale without switching vendors.',
                'id' => 'Dua platform, masing-masing tiga paket. Mulai sesuai kondisi tim Anda sekarang, lalu kembangkan tanpa perlu ganti vendor.',
            ],
            [
                'name' => 'calc_title',
                'type' => 'text',
                'label' => 'Calculator Section Title',
                'en' => 'Estimate your monthly WhatsApp costs.',
                'id' => 'Estimasi biaya bulanan WhatsApp Anda.',
            ],
            [
                'name' => 'calc_subtitle',
                'type' => 'textarea',
                'label' => 'Calculator Section Subtitle',
                'en' => 'Kouventa passes Meta conversation fees at cost with zero markup.',
                'id' => 'Kouventa meneruskan biaya percakapan Meta sesuai tarif resmi tanpa markup.',
            ],
            [
                'name' => 'faq_title',
                'type' => 'text',
                'label' => 'FAQ Section Title',
                'en' => 'Frequently asked questions',
                'id' => 'Pertanyaan yang sering diajukan',
            ],
            [
                'name' => 'cta_title',
                'type' => 'text',
                'label' => 'Custom Setup CTA Title',
                'en' => 'Ready to see how your team would use it?',
                'id' => 'Siap melihat bagaimana tim Anda akan memakainya?',
            ],
            [
                'name' => 'cta_subtitle',
                'type' => 'textarea',
                'label' => 'Custom Setup CTA Subtitle',
                'en' => "Book a working session with our solution team. We'll map your use cases to the right tier and deployment.",
                'id' => 'Jadwalkan sesi kerja dengan tim solusi kami. Kami bantu memetakan use case Anda ke paket dan deployment yang tepat.',
            ],
        ];

        foreach ($blocks as $idx => $b) {
            $this->saveBlock($page->id, $b['name'], $b['type'], $b['label'], $b['en'], $b['id'], $idx);
        }
    }

    protected function seedProductAiPage(): void
    {
        $page = Page::where('slug', 'product/ai')->first();
        if (! $page) return;

        $blocks = [
            [
                'name' => 'hero_title',
                'type' => 'title',
                'label' => 'Hero Main Title',
                'en' => ['prefix' => 'One AI platform is', 'main' => 'all you need.'],
                'id' => ['prefix' => 'Satu platform AI', 'main' => 'sudah cukup.'],
            ],
            [
                'name' => 'hero_subtitle',
                'type' => 'textarea',
                'label' => 'Hero Subtitle',
                'en' => 'Build AI agents with ease and put them to work on what your organization needs, with control you can measure.',
                'id' => 'Bangun AI agent dengan mudah dan gunakan untuk kebutuhan organisasi Anda, dengan kontrol yang terukur.',
            ],
            [
                'name' => 'hero_cta',
                'type' => 'button',
                'label' => 'Hero CTA Button',
                'en' => ['text' => 'Book a demo', 'url' => '/book-demo', 'target' => '_self'],
                'id' => ['text' => 'Jadwalkan demo', 'url' => '/book-demo', 'target' => '_self'],
            ],
            [
                'name' => 'hero_secondary_cta',
                'type' => 'button',
                'label' => 'Hero Secondary Button',
                'en' => ['text' => 'Explore products', 'url' => '#ai-products', 'target' => '_self'],
                'id' => ['text' => 'Jelajahi produk', 'url' => '#ai-products', 'target' => '_self'],
            ],
            [
                'name' => 'challenges_title',
                'type' => 'title',
                'label' => 'Challenges Section Title',
                'en' => ['prefix' => 'Too many AI tools,', 'main' => 'too little control.'],
                'id' => ['prefix' => 'Terlalu banyak tools AI,', 'main' => 'terlalu sedikit kontrol.'],
            ],
            [
                'name' => 'products_title',
                'type' => 'text',
                'label' => 'Products Section Title',
                'en' => 'Four specialized products, one unified platform.',
                'id' => 'Empat produk terspesialisasi, satu platform terpadu.',
            ],
            [
                'name' => 'security_title',
                'type' => 'title',
                'label' => 'Security Section Title',
                'en' => ['prefix' => 'Enterprise AI needs', 'main' => 'enterprise guardrails.'],
                'id' => ['prefix' => 'Enterprise AI butuh', 'main' => 'standar keamanan enterprise.'],
            ],
            [
                'name' => 'security_subtitle',
                'type' => 'textarea',
                'label' => 'Security Section Subtitle',
                'en' => 'Built for data privacy, compliance, and control from the ground up.',
                'id' => 'Dirancang untuk privasi data, kepatuhan, dan kendali sejak awal.',
            ],
            [
                'name' => 'deploy_title',
                'type' => 'title',
                'label' => 'Deploy Section Title',
                'en' => ['prefix' => 'Deploy where your', 'main' => 'data lives.'],
                'id' => ['prefix' => 'Deploy di mana', 'main' => 'data Anda berada.'],
            ],
            [
                'name' => 'bottom_cta_title',
                'type' => 'text',
                'label' => 'Bottom CTA Title',
                'en' => 'Ready to take control of AI in your organization?',
                'id' => 'Siap mengambil kendali AI di organisasi Anda?',
            ],
            [
                'name' => 'bottom_cta_subtitle',
                'type' => 'textarea',
                'label' => 'Bottom CTA Subtitle',
                'en' => 'Book a demo to see how Kouventa unifies AI adoption with enterprise control.',
                'id' => 'Jadwalkan demo untuk melihat bagaimana Kouventa menyatukan adopsi AI dengan kontrol enterprise.',
            ],
        ];

        foreach ($blocks as $idx => $b) {
            $this->saveBlock($page->id, $b['name'], $b['type'], $b['label'], $b['en'], $b['id'], $idx);
        }
    }

    protected function seedProductCePage(): void
    {
        $page = Page::where('slug', 'product/customer-engagement')->first();
        if (! $page) return;

        $blocks = [
            [
                'name' => 'hero_title',
                'type' => 'title',
                'label' => 'Hero Main Title',
                'en' => ['prefix' => 'The smarter way to', 'main' => 'engage customers.'],
                'id' => ['prefix' => 'Cara lebih cerdas untuk', 'main' => 'terhubung dengan pelanggan.'],
            ],
            [
                'name' => 'hero_subtitle',
                'type' => 'textarea',
                'label' => 'Hero Subtitle',
                'en' => 'Reach more customers, respond faster, and keep conversations seamless on WhatsApp and beyond.',
                'id' => 'Jangkau lebih banyak pelanggan, balas lebih cepat, dan jaga percakapan tetap lancar di WhatsApp dan channel lainnya.',
            ],
            [
                'name' => 'hero_cta',
                'type' => 'button',
                'label' => 'Hero CTA Button',
                'en' => ['text' => 'Book a demo', 'url' => '/book-demo', 'target' => '_self'],
                'id' => ['text' => 'Jadwalkan demo', 'url' => '/book-demo', 'target' => '_self'],
            ],
            [
                'name' => 'channels_title',
                'type' => 'title',
                'label' => 'Channels Section Title',
                'en' => ['prefix' => 'Every missed message is a', 'main' => 'missed sale.'],
                'id' => ['prefix' => 'Setiap pesan yang terlewat adalah', 'main' => 'peluang yang hilang.'],
            ],
            [
                'name' => 'features_title',
                'type' => 'title',
                'label' => 'Features Section Title',
                'en' => ['prefix' => 'One platform.', 'main' => 'Zero missed messages.'],
                'id' => ['prefix' => 'Satu platform.', 'main' => 'Nol pesan yang terlewat.'],
            ],
            [
                'name' => 'why_title',
                'type' => 'title',
                'label' => 'Why CE Section Title',
                'en' => ['prefix' => 'Why Kouventa for customer', 'main' => 'engagement'],
                'id' => ['prefix' => 'Kenapa Kouventa untuk customer', 'main' => 'engagement'],
            ],
            [
                'name' => 'bottom_cta_title',
                'type' => 'text',
                'label' => 'Bottom CTA Title',
                'en' => 'Start engaging customers on WhatsApp.',
                'id' => 'Mulai terhubung dengan pelanggan lewat WhatsApp.',
            ],
            [
                'name' => 'bottom_cta_subtitle',
                'type' => 'textarea',
                'label' => 'Bottom CTA Subtitle',
                'en' => 'Connect with our team to set up your WhatsApp Business Platform account, tailored templates, and verified badge.',
                'id' => 'Hubungi tim kami untuk menyiapkan akun WhatsApp Business Platform, template khusus, dan lencana terverifikasi Anda.',
            ],
        ];

        foreach ($blocks as $idx => $b) {
            $this->saveBlock($page->id, $b['name'], $b['type'], $b['label'], $b['en'], $b['id'], $idx);
        }
    }

    protected function seedSolutionAiPage(): void
    {
        $page = Page::where('slug', 'solutions/ai')->first();
        if (! $page) return;

        $blocks = [
            [
                'name' => 'hero_title',
                'type' => 'title',
                'label' => 'Hero Main Title',
                'en' => ['prefix' => 'From knowledge to action', 'main' => 'with AI.'],
                'id' => ['prefix' => 'Dari pengetahuan ke aksi', 'main' => 'dengan AI.'],
            ],
            [
                'name' => 'hero_subtitle',
                'type' => 'textarea',
                'label' => 'Hero Subtitle',
                'en' => 'From knowledge retrieval to process automation, Kouventa AI helps businesses turn information into actionable insights and automate business processes with AI-powered autonomous agents.',
                'id' => 'Dari pencarian pengetahuan hingga otomasi proses, Kouventa AI membantu bisnis mengubah informasi menjadi insight yang bisa ditindaklanjuti dan mengotomasi proses bisnis dengan agent AI yang otonom.',
            ],
            [
                'name' => 'hero_cta',
                'type' => 'button',
                'label' => 'Hero CTA Button',
                'en' => ['text' => 'Request a Demo', 'url' => '/book-demo', 'target' => '_self'],
                'id' => ['text' => 'Minta Demo', 'url' => '/book-demo', 'target' => '_self'],
            ],
            [
                'name' => 'bottom_cta_title',
                'type' => 'text',
                'label' => 'Bottom CTA Title',
                'en' => 'Start simple. Scale with confidence.',
                'id' => 'Mulai dari yang sederhana. Kembangkan dengan yakin.',
            ],
            [
                'name' => 'bottom_cta_subtitle',
                'type' => 'textarea',
                'label' => 'Bottom CTA Subtitle',
                'en' => "Begin with everyday AI for your employees, governed by your organization. Grow into AI agents when you're ready.",
                'id' => 'Mulai dengan AI untuk pekerjaan sehari-hari karyawan, dengan tata kelola dari organisasi Anda. Kembangkan ke agent AI saat Anda siap.',
            ],
        ];

        foreach ($blocks as $idx => $b) {
            $this->saveBlock($page->id, $b['name'], $b['type'], $b['label'], $b['en'], $b['id'], $idx);
        }
    }

    protected function seedSolutionCePage(): void
    {
        $page = Page::where('slug', 'solutions/customer-engagement')->first();
        if (! $page) return;

        $blocks = [
            [
                'name' => 'hero_title',
                'type' => 'title',
                'label' => 'Hero Main Title',
                'en' => ['prefix' => 'Seamless omnichannel', 'main' => 'customer experience.'],
                'id' => ['prefix' => 'Pengalaman pelanggan', 'main' => 'omnichannel yang mulus.'],
            ],
            [
                'name' => 'hero_subtitle',
                'type' => 'textarea',
                'label' => 'Hero Subtitle',
                'en' => 'From marketing campaigns and customer support to operational updates, Kouventa helps businesses connect, respond, and communicate more effectively.',
                'id' => 'Dari kampanye marketing dan customer support hingga update operasional, Kouventa membantu bisnis terhubung, merespons, dan berkomunikasi dengan lebih efektif.',
            ],
            [
                'name' => 'hero_cta',
                'type' => 'button',
                'label' => 'Hero CTA Button',
                'en' => ['text' => 'Request a Demo', 'url' => '/book-demo', 'target' => '_self'],
                'id' => ['text' => 'Minta Demo', 'url' => '/book-demo', 'target' => '_self'],
            ],
            [
                'name' => 'bottom_cta_title',
                'type' => 'text',
                'label' => 'Bottom CTA Title',
                'en' => 'Ready to elevate customer conversations?',
                'id' => 'Siap meningkatkan kualitas percakapan dengan pelanggan?',
            ],
            [
                'name' => 'bottom_cta_subtitle',
                'type' => 'textarea',
                'label' => 'Bottom CTA Subtitle',
                'en' => "Tell us about your team's needs and we'll show you how Kouventa fits.",
                'id' => 'Ceritakan kebutuhan tim Anda, dan kami tunjukkan bagaimana Kouventa bisa membantu.',
            ],
        ];

        foreach ($blocks as $idx => $b) {
            $this->saveBlock($page->id, $b['name'], $b['type'], $b['label'], $b['en'], $b['id'], $idx);
        }
    }
}
