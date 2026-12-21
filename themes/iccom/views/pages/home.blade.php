@extends('iccom::layouts.app')

@section('title', setting('site_name', 'iCCom') . ' - ' . setting('site_tagline', 'Indonesia Cloud Community'))

@section('content')
    <div x-data="{ showModal: false }">
    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center position-relative">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0" data-aos="fade-right">
                    <h1 class="display-3 fw-bold mb-2">{{ $page->getBlockValue('hero_title', 'iCCom') }}</h1>
                    <h2 class="h3 fw-bold mb-4">{{ $page->getBlockValue('hero_subtitle', 'Indonesia Cloud Community') }}</h2>
                    <p class="lead text-muted mb-4">
                        {{ $page->getBlockValue('hero_description', 'Join us to level up your skills in becoming cloud engineer, and take a step forward to improve the development of cloud in Indonesia.') }}
                    </p>
                    <a href="#about" class="btn btn-primary btn-cta rounded-pill px-4 py-2">ABOUT US</a>
                </div>
                <div class="col-lg-7 position-relative" data-aos="fade-left" data-aos-delay="200">
                    @if($page->getBlockValue('hero_image'))
                        <img src="{{ asset('storage/' . $page->getBlockValue('hero_image')) }}"
                             alt="Community Illustration" class="img-fluid hero-img"
                             fetchpriority="high">
                    @else
                        <img src="{{ asset('themes/iccom/assets/front-right-hero-img.webp') }}"
                             srcset="{{ asset('themes/iccom/assets/front-right-hero-img-400w.webp') }} 400w,
                                    {{ asset('themes/iccom/assets/front-right-hero-img-600w.webp') }} 600w,
                                    {{ asset('themes/iccom/assets/front-right-hero-img-800w.webp') }} 800w,
                                    {{ asset('themes/iccom/assets/front-right-hero-img.webp') }} 1772w"
                             sizes="(max-width: 576px) 100vw, (max-width: 768px) 90vw, (max-width: 992px) 58vw, 58vw"
                             alt="Community Illustration" class="img-fluid hero-img"
                             fetchpriority="high" width="1772" height="1319">
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Who Are We Section -->
    <section class="who-we-are position-relative" id="about">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0" data-aos="fade-right">
                    @if($page->getBlockValue('who_are_we_image'))
                        <img src="{{ asset('storage/' . $page->getBlockValue('who_are_we_image')) }}"
                             alt="Who Are We" class="img-fluid" loading="lazy">
                    @else
                        <img src="{{ asset('themes/iccom/assets/section-2-front-left-img.webp') }}"
                             srcset="{{ asset('themes/iccom/assets/section-2-front-left-img-400w.webp') }} 400w,
                                    {{ asset('themes/iccom/assets/section-2-front-left-img-800w.webp') }} 800w,
                                    {{ asset('themes/iccom/assets/section-2-front-left-img.webp') }} 998w"
                             sizes="(max-width: 576px) 100vw, (max-width: 992px) 50vw, 42vw"
                             alt="Who Are We" class="img-fluid"
                             loading="lazy" width="998" height="798">
                    @endif
                </div>
                <div class="col-lg-7 text-white" data-aos="fade-left" data-aos-delay="200">
                    <h2 class="fw-bold mb-4">{{ $page->getBlockValue('who_are_we_title', 'Who Are We?') }}</h2>
                    <div class="mb-3">
                        {!! $page->getBlockValue('who_are_we_description') !!}
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Arrow Divider -->
        <div class="custom-shape-divider-bottom">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                preserveAspectRatio="none">
                <polygon points="0,0 1200,0 600,120" class="shape-fill"></polygon>
            </svg>
        </div>
    </section>

    <!-- Our Missions Section -->
    <section class="core-values position-relative py-5">
        <div class="container mt-5 pt-5">
            <h2 class="fw-bold mb-5" data-aos="fade-up">{{ $page->getBlockValue('iccom_core_value_title', 'Our Missions') }}</h2>
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
                    @php
                        $missionsBlock = $page->getBlock('iccom_core_value_loop');
                        $missions = $missionsBlock ? $missionsBlock->localizedValue() : [];
                        if (!is_array($missions)) $missions = [];
                    @endphp
                    @foreach($missions as $mission)
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0 me-3">
                            @if(!empty($mission['core_image']))
                                <img src="{{ asset('storage/' . $mission['core_image']) }}" alt="{{ $mission['core_title'] ?? '' }}" width="48" height="48" style="object-fit: cover; border-radius: 50%;">
                            @else
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <span class="material-symbols-outlined text-primary">cloud</span>
                                </div>
                            @endif
                        </div>
                        <div>
                            <h5 class="fw-bold">{{ $mission['core_title'] ?? '' }}</h5>
                            <p class="text-muted">{{ $mission['core_description'] ?? '' }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    @if($page->getBlockValue('missions_image'))
                        <img src="{{ asset('storage/' . $page->getBlockValue('missions_image')) }}"
                             alt="Our Missions" class="img-fluid" loading="lazy">
                    @else
                        <img src="{{ asset('themes/iccom/assets/iCCom-Core-Value-section-3-front-right-img.webp') }}"
                             srcset="{{ asset('themes/iccom/assets/iCCom-Core-Value-section-3-front-right-img-400w.webp') }} 400w,
                                    {{ asset('themes/iccom/assets/iCCom-Core-Value-section-3-front-right-img-800w.webp') }} 800w,
                                    {{ asset('themes/iccom/assets/iCCom-Core-Value-section-3-front-right-img.webp') }} 1250w"
                             sizes="(max-width: 576px) 100vw, (max-width: 992px) 50vw, 50vw"
                             alt="Our Missions" class="img-fluid"
                             loading="lazy" width="1250" height="758">
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section text-white text-center py-5">
        <div class="container py-4" data-aos="zoom-in">
            <h2 class="display-4 fw-bold"><span class="counter" data-target="{{ $page->getBlockValue('counter_member', 50000) }}">0</span>+</h2>
            <h3 class="fw-bold">{{ $page->getBlockValue('counter_title', 'Have Joined to Be a Part of iCCom') }}</h3>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section py-5 position-relative">
        <div class="container py-5">
            <h2 class="text-center fw-bold mb-5" data-aos="fade-up">{{ $page->getBlockValue('testimonal_title') }}</h2>
            <!-- Testimonial Swiper -->
            <div class="position-relative px-4 px-md-5" data-aos="fade-up" data-aos-delay="100">
                <div class="swiper testimonial-swiper pb-5" style="padding: 20px;">
                    <div class="swiper-wrapper">
                        @forelse($testimonials as $testimonial)
                        <div class="swiper-slide h-auto">
                            <div class="testimonial-card text-center p-4 rounded shadow-sm bg-white h-100 border mx-2">
                                <div class="quote-icon mb-3"><span>"</span></div>
                                @if($testimonial->getMeta('photo'))
                                    <img src="{{ asset('storage/' . $testimonial->getMeta('photo')) }}" class="user-img-circle mx-auto mb-3" alt="{{ $testimonial->title }}" width="175" height="175" loading="lazy">
                                @elseif($testimonial->featured_image)
                                    <img src="{{ asset('storage/' . $testimonial->featured_image) }}" class="user-img-circle mx-auto mb-3" alt="{{ $testimonial->title }}" width="175" height="175" loading="lazy">
                                @else
                                    <img src="https://i.pravatar.cc/175?u={{ $testimonial->id }}" class="user-img-circle mx-auto mb-3" alt="{{ $testimonial->title }}" width="175" height="175" loading="lazy">
                                @endif
                                <h5 class="fw-bold mb-0">{{ $testimonial->title }}</h5>
                                <small class="text-muted">{{ $testimonial->getMeta('position') ?? 'Member' }}</small>
                                <p class="mt-3 text-muted small">"{{ $testimonial->getMeta('review') ?? $testimonial->excerpt ?? Str::limit(strip_tags($testimonial->content), 100) }}"</p>
                            </div>
                        </div>
                        @empty
                        <!-- Fallback Static Items if no data -->
                         <div class="swiper-slide h-auto">
                            <div class="testimonial-card text-center p-4 rounded shadow-sm bg-white h-100 border mx-2">
                                <div class="quote-icon mb-3"><span>“</span></div>
                                <img src="https://i.pravatar.cc/300?img=33" class="user-img-circle mx-auto mb-3"
                                    alt="Budi Santoso">
                                <h5 class="fw-bold mb-0">Budi Santoso</h5>
                                <small class="text-muted">Cloud Architect</small>
                                <p class="mt-3 text-muted small">"Bergabung dengan iCCom membuka wawasan baru tentang
                                    teknologi cloud terkini. Komunitasnya sangat suportif!"</p>
                            </div>
                        </div>
                         <div class="swiper-slide h-auto">
                            <div class="testimonial-card text-center p-4 rounded shadow-sm bg-white h-100 border mx-2">
                                <div class="quote-icon mb-3"><span>“</span></div>
                                <img src="https://i.pravatar.cc/300?img=44" class="user-img-circle mx-auto mb-3"
                                    alt="Siti Rahma">
                                <h5 class="fw-bold mb-0">Siti Rahma</h5>
                                <small class="text-muted">DevOps Specialist</small>
                                <p class="mt-3 text-muted small">"Event-event yang diadakan sangat relevan dengan
                                    industri. Saya bertemu banyak mentor hebat di sini."</p>
                            </div>
                        </div>
                        @endforelse
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
                <!-- Navigation Buttons -->
                <div class="swiper-button-prev testimonial-prev"></div>
                <div class="swiper-button-next testimonial-next"></div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="grow-section text-white text-center py-5">
        <div class="container py-5" data-aos="fade-up">
            <h2 class="fw-bold mb-4">{{ $page->getBlockValue('talent_referral_title', 'Join us for FREE!') }}</h2>
            <div class="row justify-content-center">
                <div class="col-md-8 lead">
                    {!! nl2br(e($page->getBlockValue('talent_referral_description', "Enjoy all of our exclusive community activities!"))) !!}
                    <div class="mt-4">
                        <a href="#membership-form" class="text-white fw-bold fs-4 text-decoration-none">#UNITED@CLOUD</a>
                    </div>
                    <button type="button" @click="showModal = true" class="btn btn-warning btn-cta rounded-pill px-5 py-2 fw-bold text-white shadow mt-4">Upload Your CV Here</button>
                </div>
            </div>

        </div>
    </section>

    <!-- Partners Section -->
    <section class="partners-section py-5">
        <div class="container py-5 text-center">
            <h2 class="fw-bold mb-5" data-aos="fade-up">{{ $page->getBlockValue('our_partners_title', 'Our Partners') }}</h2>

            <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3 px-md-4" data-aos="fade-up" data-aos-delay="100">
                <ul class="nav nav-pills custom-partner-tabs text-start" id="partnerTabs">
                    <li class="nav-item">
                        <button class="nav-link active partner-filter-tab" onclick="filterPartners('corporate')">Corporate<br>Partner</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link partner-filter-tab" onclick="filterPartners('university')">University<br>Partner</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link partner-filter-tab" onclick="filterPartners('community')">Community<br>Partner</button>
                    </li>
                </ul>

                <div class="d-flex gap-3 align-items-center justify-content-center justify-content-md-start wi-100">
                    <div class="partner-prev custom-nav-arrow d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </div>
                    <div class="partner-next custom-nav-arrow d-flex align-items-center justify-content-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </div>
                </div>
            </div>

            <!-- Carousels Container -->
            <div class="position-relative mb-5" style="min-height: 200px;" data-aos="fade-up" data-aos-delay="200">
                <!-- Main Partner Swiper (Content populated by JS) -->
                <div id="partnerSwiper" class="swiper partner-swiper">
                    <div class="swiper-wrapper" id="partnerSwiperWrapper">
                        <!-- Slides will be injected here -->
                    </div>
                </div>

                <div class="mt-5">
                    <a href="mailto:committee@idcloudcommunity.org" class="btn btn-warning btn-cta rounded-pill px-5 text-white fw-bold">Be Our Partner Today!</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Membership Form Section -->
    <section class="membership-section py-5 text-white position-relative" id="membership-form">
        <div class="container py-5 position-relative" style="z-index: 2;">
            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="fw-bold">{{ $page->getBlockValue('membership_form_title', 'Join iCCom Membership') }}</h2>
                <p class="mb-2 text-white-50">{!! nl2br(e($page->getBlockValue('membership_form_description', 'Sign up for free and take part in social and educational activities designed with you in mind. Discover new insights at our events, learn from member-written articles, and connect with people who share the same passion for cloud.'))) !!}</p>
                <h4 class="fw-bold">{{ $page->getBlockValue('membership_form_tagline', "Let's #UnitedatCloud") }}</h4>
            </div>

            <div class="card p-4 p-md-5 rounded-4 border-0 text-dark mx-auto shadow-lg" style="max-width: 1000px;" data-aos="fade-up" data-aos-delay="100">
                @php
                    $membershipForm = function_exists('get_assigned_form') ? get_assigned_form('membership_form') : null;
                @endphp

                @if ($membershipForm)
                    @include('iccom::partials.bootstrap-form', [
                        'form' => $membershipForm,
                        'variant' => 'flushed',
                    ])
                @else
                    <div class="alert alert-warning mb-0">
                        Membership form is not assigned yet. Please configure it in Admin → Forms → Theme Slots.
                    </div>
                @endif
            </div>
        </div>
    </section>
    
    <!-- Modal (Moved to bottom of content to ensure proper stacking and scope) -->
    <div x-show="showModal" style="display: none; z-index: 1055;" class="custom-modal-overlay w-100 h-100" aria-modal="true" role="dialog">
        <div class="h-100 w-100 d-flex align-items-center justify-content-center">
            <!-- Backdrop -->
            <div class="position-absolute w-100 h-100" 
                 style="background-color: rgba(0,0,0,0.5); backdrop-filter: blur(5px);"
                 x-show="showModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="showModal = false"></div>
            
            <!-- Modal Content Wrapper -->
            <div class="position-relative" 
                 style="max-width: 1000px; width: 90%; z-index: 1060;"
                 x-show="showModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95">
                
                <!-- Close Button (Outside) -->
                <button type="button" class="btn-close position-absolute" 
                        style="top: -15px; right: -10px; z-index: 1070; background-color: red; color: white; border-radius: 50%; opacity: 1; padding: 0.75rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);" 
                        @click="showModal = false" aria-label="Close"></button>

                <!-- Modal Body -->
                <div class="bg-white text-dark rounded-4 shadow-lg p-4 p-md-5" 
                     style="max-height: 90vh; overflow-y: auto;">
                    
                    <div class="text-start">
                        @php
                            $talentForm = (function_exists('get_assigned_form') ? get_assigned_form('talent_referral_form') : null)
                                ?? \App\Models\Form::where('slug', 'talent-referral')->where('is_active', true)->with('fields')->first();
                        @endphp
                        
                        @if($talentForm)
                            <div class="custom-form-styles">
                                {!! $talentForm->renderForm() !!}
                            </div>
                        @else
                            <div class="alert alert-warning">Form 'talent-referral' not found. Please create a form with this slug.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Scoped styles for the modal form to match theme or ensure visibility */
        .custom-form-styles .form-group {
            margin-bottom: 3rem !important; /* mb-5 equivalent */
        }
        .custom-form-styles label {
            font-weight: bold;
            font-size: 0.875rem; /* small */
            margin-bottom: 0.5rem;
        }
        /* Mimic .form-control-flushed */
        .custom-form-styles .form-control, 
        .custom-form-styles .form-select {
            border: none;
            border-bottom: 1px solid #ddd;
            border-radius: 0;
            padding-left: 0;
            padding-right: 0;
            background-color: transparent;
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }
        .custom-form-styles .form-control:focus,
        .custom-form-styles .form-select:focus {
            box-shadow: none;
            border-bottom-color: #29abe2; /* Primary Blue from theme */
        }
        
        .custom-form-styles .btn-primary {
            background-color: #ffc107; /* Warning color from theme */
            border-color: #ffc107;
            color: #fff;
            font-weight: bold;
            width: 100%;
            border-radius: 50rem; /* pill */
            padding: 0.75rem 2rem;
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important; /* shadow-sm/lg equiv */
            margin-top: 1rem;
        }
        .custom-form-styles .btn-primary:hover {
            background-color: #e0a800;
            border-color: #d39e00;
            transform: translateY(-2px);
            transition: all 0.2s;
        }
        /* Use fixed positioning for the modal container to overlay everything */
        .custom-modal-overlay {
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            bottom: 0;
        }
    </style>
    </div>
@endsection

@push('scripts')
<script>
    // Include specific JS for Home if needed, e.g. the Partner Filter logic from index.html
    // I will copy the Partner Logic here since it's specific to this page.
    
    // Dynamic Partner Filter Logic
    const partnerData = {
        corporate: [],
        university: [],
        community: []
    };

    @if(isset($partners) && count($partners) > 0)
        @foreach($partners as $partner)
            @php
                $matchedCategories = [];
                $terms = $partner->relationLoaded('terms') ? $partner->terms : $partner->terms()->get();

                foreach ($terms as $term) {
                    $termValue = strtolower(($term->slug ?? '') . ' ' . ($term->name ?? ''));
                    if (str_contains($termValue, 'university')) {
                        $matchedCategories[] = 'university';
                    } elseif (str_contains($termValue, 'community')) {
                        $matchedCategories[] = 'community';
                    } elseif (str_contains($termValue, 'corporate')) {
                        $matchedCategories[] = 'corporate';
                    }
                }

                if (empty($matchedCategories)) {
                    $pType = strtolower((string) ($partner->getMeta('partner_type') ?? $partner->getMeta('category') ?? $partner->getMeta('type') ?? 'corporate'));
                    if (str_contains($pType, 'university')) {
                        $matchedCategories[] = 'university';
                    } elseif (str_contains($pType, 'community')) {
                        $matchedCategories[] = 'community';
                    } else {
                        $matchedCategories[] = 'corporate';
                    }
                }

                $matchedCategories = array_values(array_unique($matchedCategories));

                // Image handling
                $metaLogo = $partner->getMeta('logo');
                if ($metaLogo) {
                    $imgUrl = resolve_block_asset($metaLogo);
                } elseif ($partner->featured_image) {
                    $imgUrl = resolve_block_asset($partner->featured_image);
                } else {
                    $imgUrl = 'https://dummyimage.com/150x150/d9d9d9/555555.png?text=' . urlencode($partner->title);
                }
            @endphp
            @foreach($matchedCategories as $category)
                partnerData['{{ $category }}'].push({
                    name: @json($partner->title),
                    img: @json($imgUrl)
                });
            @endforeach
        @endforeach
    @else
        // Fallback Static Data
        partnerData.corporate = [
            { name: 'Google', img: 'https://dummyimage.com/150x150/d9d9d9/555555.png?text=Google' },
            { name: 'Microsoft', img: 'https://dummyimage.com/150x150/d9d9d9/555555.png?text=Microsoft' },
            { name: 'Amazon', img: 'https://dummyimage.com/150x150/d9d9d9/555555.png?text=Amazon' },
            { name: 'IBM', img: 'https://dummyimage.com/150x150/d9d9d9/555555.png?text=IBM' },
            { name: 'Oracle', img: 'https://dummyimage.com/150x150/d9d9d9/555555.png?text=Oracle' },
            { name: 'Intel', img: 'https://dummyimage.com/150x150/d9d9d9/555555.png?text=Intel' },
            { name: 'Cisco', img: 'https://dummyimage.com/150x150/d9d9d9/555555.png?text=Cisco' },
        ];
        partnerData.university = [
            { name: 'UI', img: 'https://dummyimage.com/150x150/cfe2ff/084298.png?text=UI' },
            { name: 'ITB', img: 'https://dummyimage.com/150x150/cfe2ff/084298.png?text=ITB' },
            { name: 'UGM', img: 'https://dummyimage.com/150x150/cfe2ff/084298.png?text=UGM' },
            { name: 'ITS', img: 'https://dummyimage.com/150x150/cfe2ff/084298.png?text=ITS' },
            { name: 'Binus', img: 'https://dummyimage.com/150x150/cfe2ff/084298.png?text=Binus' },
        ];
        partnerData.community = [
            { name: 'Docker', img: 'https://dummyimage.com/150x150/fff3cd/664d03.png?text=Docker' },
            { name: 'K8s', img: 'https://dummyimage.com/150x150/fff3cd/664d03.png?text=K8s' },
            { name: 'AWS UG', img: 'https://dummyimage.com/150x150/fff3cd/664d03.png?text=AWS%20UG' },
            { name: 'Google Cloud', img: 'https://dummyimage.com/150x150/fff3cd/664d03.png?text=Google%20Cloud' },
            { name: 'PyID', img: 'https://dummyimage.com/150x150/fff3cd/664d03.png?text=PyID' },
        ];
    @endif

    let partnerSwiperInstance = null;

    function initPartnerSwiper() {
        if (partnerSwiperInstance) {
            partnerSwiperInstance.destroy(true, true);
            partnerSwiperInstance = null;
        }

        partnerSwiperInstance = new Swiper("#partnerSwiper", {
            slidesPerView: 2,
            spaceBetween: 20,
            loop: true,
            observer: true,
            observeParents: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".partner-next",
                prevEl: ".partner-prev",
            },
            breakpoints: {
                640: { slidesPerView: 3, spaceBetween: 20 },
                768: { slidesPerView: 4, spaceBetween: 30 },
                1024: { slidesPerView: 5, spaceBetween: 40 },
            },
        });
    }

    function filterPartners(category) {
        // Update Tabs
        const tabMap = { 'corporate': 0, 'university': 1, 'community': 2 };
        const tabs = document.querySelectorAll('.partner-filter-tab');
        tabs.forEach(t => t.classList.remove('active'));
        if (tabs[tabMap[category]]) tabs[tabMap[category]].classList.add('active');

        // Render Slides
        const wrapper = document.getElementById('partnerSwiperWrapper');
        if (wrapper) {
            let data = partnerData[category] || [];
            // Duplicate data to satisfy Swiper Loop requirements (needs > slidesPerView)
            while (data.length > 0 && data.length < 12) {
                data = [...data, ...data];
            }

            wrapper.innerHTML = data.map(item => `
                <div class="swiper-slide text-center">
                    <div class="col-12" style="padding: 10px;">
                        <img src="${item.img}" class="partner-circle" alt="${item.name}">
                    </div>
                </div>
            `).join('');

            // Re-init Swiper
            initPartnerSwiper();
        }
    }

    // Init Default
    document.addEventListener('DOMContentLoaded', () => {
        filterPartners('corporate');
        
        // Ensure counters animate if this page is loaded
        const counters = document.querySelectorAll('.counter');
        const speed = 200; 

        if(counters.length > 0) {
            // Observer logic is in app.blade.php layout? 
            // Better to copy the Counter logic here specifically or ensure the layout script covers it.
            // The layout script has "Main Script" section which copied standard behaviors.
            // Let's create specific observer here to be sure.
            
            const animateCounters = () => {
                counters.forEach(counter => {
                    const updateCount = () => {
                        const target = +counter.getAttribute('data-target');
                        const count = +counter.innerText.replace(/,/g, ''); 
                        const inc = target / speed;
                        if (count < target) {
                            counter.innerText = Math.ceil(count + inc).toLocaleString('en-US');
                            setTimeout(updateCount, 15);
                        } else {
                            counter.innerText = target.toLocaleString('en-US');
                        }
                    };
                    updateCount();
                });
            }

            let observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounters();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            document.querySelectorAll('.stats-section').forEach(section => {
                observer.observe(section);
            });
        }
        
         // Testimonials Swiper
        new Swiper(".testimonial-swiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".testimonial-next",
                prevEl: ".testimonial-prev",
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
            },
        });
    });
</script>
@endpush

@push('livewire-styles')
    @livewireStyles
@endpush

@push('livewire-scripts')
    @livewireScripts
@endpush
