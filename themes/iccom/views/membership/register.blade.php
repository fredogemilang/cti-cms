@extends('iccom::layouts.app')

@section('title', 'Become a Member - ' . setting('site_name', 'iCCom'))

@section('content')
    <div style="height: 100px;"></div> <!-- Spacer logic from template .spacer css might need to be checked, using inline style for safety -->

    <style>
        .form-control-flushed.is-invalid,
        .form-select.is-invalid {
            border-bottom-color: #EF4444 !important;
        }
    </style>

    @php
        $blockPages = \App\Models\Page::whereIn('slug', ['membership', 'home'])->get()->keyBy('slug');
        $blockSource = $blockPages->get('membership') ?? $blockPages->get('home');
        $membershipForm = function_exists('get_assigned_form') ? get_assigned_form('membership_form') : null;
    @endphp

    <!-- Form Section (Overlapping) -->
    <section class="membership-form-section pb-5 position-relative">
        <div class="container">
            <div class="text-white text-center" data-aos="fade-down">
                <h1 class="display-4 fw-bold mb-3">{{ $blockSource?->getBlockValue('membership_form_title', 'Join iCCom Membership') ?? 'Join iCCom Membership' }}</h1>
                <p class="lead mb-2 text-white-50">{!! nl2br(e($blockSource?->getBlockValue('membership_form_description', 'Sign up for free and take part in social and educational activities designed with you in mind. Discover new insights at our events, learn from member-written articles, and connect with people who share the same passion for cloud.') ?? 'Sign up for free and take part in social and educational activities designed with you in mind. Discover new insights at our events, learn from member-written articles, and connect with people who share the same passion for cloud.')) !!}</p>
                <h2 class="display-5 fw-bold mt-4">{{ $blockSource?->getBlockValue('membership_form_tagline', "Let's #UnitedatCloud") ?? "Let's #UnitedatCloud" }}</h2>
            </div>

            <div class="publish-form-card bg-white rounded-4 p-5 shadow-lg mx-auto mt-5" data-aos="fade-up" data-aos-delay="100">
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
@endsection

@push('livewire-styles')
    @livewireStyles
@endpush

@push('livewire-scripts')
    @livewireScripts
@endpush
