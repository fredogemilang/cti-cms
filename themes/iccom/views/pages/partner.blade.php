@extends('iccom::layouts.app')

@section('title', $page->getMetaTitle())

@section('content')
    <section class="hero-section d-flex align-items-center position-relative py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="display-4 fw-bold mb-4">{{ $page->getBlockValue('hero_title', 'Partner with iCCom') }}</h1>
                    <p class="lead mb-4">{{ $page->getBlockValue('hero_description', "Join forces with Indonesia's largest cloud community. Lets collaborate to nurture talent and drive innovation.") }}</p>
                </div>
                <div class="col-lg-6 text-center" data-aos="fade-left" data-aos-delay="200">
                    @if($page->getBlockValue('hero_image'))
                        <img src="{{ asset('storage/' . $page->getBlockValue('hero_image')) }}" class="img-fluid" style="max-height: 300px;">
                    @else
                        <img src="{{ asset('themes/iccom/assets/strategic-alliance-icon-with-white-bg.png') }}" class="img-fluid" style="max-height: 300px;">
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="partner-form-section py-5 bg-light">
        <div class="container">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden mx-auto" style="max-width: 800px;" data-aos="fade-up">
                <div class="card-header bg-primary text-white p-4 text-center">
                    <h3 class="fw-bold mb-0">{{ $page->getBlockValue('form_title', 'Partnership Inquiry') }}</h3>
                    @if ($page->getBlockValue('form_description'))
                        <p class="mb-0 mt-1 small opacity-75">{!! nl2br(e($page->getBlockValue('form_description'))) !!}</p>
                    @endif
                </div>
                <div class="card-body p-5">
                    @php
                        $partnerForm = function_exists('get_assigned_form') ? get_assigned_form('partner_form') : null;
                    @endphp

                    @if ($partnerForm)
                        @include('iccom::partials.bootstrap-form', [
                            'form' => $partnerForm,
                            'variant' => 'boxed',
                        ])
                    @else
                        <div class="alert alert-warning mb-0">
                            Partnership inquiry form is not assigned yet. Please configure it in Admin → Forms → Theme Slots.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Additional Page Builder Blocks --}}
    @foreach($blocks as $block)
        @if($block->is_active && !in_array($block->name, ['hero_title', 'hero_description', 'hero_image']))
            <section class="block-section py-4" data-block-name="{{ $block->name }}">
                <div class="container">
                    @switch($block->type)
                        @case('text')
                            <p class="fs-5 text-body">{{ $block->localizedValue }}</p>
                            @break
                        @case('textarea')
                            <div class="text-body">{!! nl2br(e($block->localizedValue)) !!}</div>
                            @break
                        @case('wysiwyg')
                            <div class="wysiwyg-content">{!! $block->localizedValue !!}</div>
                            @break
                        @case('media')
                            @if($block->value)
                                <img src="{{ asset('storage/' . $block->value) }}" alt="{{ $block->label }}" class="img-fluid rounded-4">
                            @endif
                            @break
                        @case('gallery')
                            @php $images = $block->getDecodedValue() ?? []; @endphp
                            @if(count($images) > 0)
                                <div class="row g-3">
                                    @foreach($images as $image)
                                        <div class="col-6 col-md-4 col-lg-3">
                                            <img src="{{ asset('storage/' . $image) }}" alt="Gallery" class="img-fluid rounded-3 w-100" style="height: 200px; object-fit: cover;">
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @break
                        @case('repeater')
                            @php $rows = $block->localizedValue(); if (!is_array($rows)) $rows = []; @endphp
                            @if(count($rows) > 0)
                                <div class="row g-4">
                                    @foreach($rows as $row)
                                        <div class="col-md-6 col-lg-4">
                                            <div class="card border-0 shadow-sm h-100 rounded-4">
                                                <div class="card-body">
                                                    @foreach($block->childBlocks as $childBlock)
                                                        @if($childBlock->is_active && isset($row[$childBlock->name]))
                                                            @if($childBlock->type === 'media' && $row[$childBlock->name])
                                                                <img src="{{ asset('storage/' . $row[$childBlock->name]) }}" alt="{{ $childBlock->label }}" class="img-fluid rounded-3 mb-2 w-100" style="height: 160px; object-fit: cover;">
                                                            @else
                                                                <small class="text-muted d-block fw-bold text-uppercase">{{ $childBlock->label }}</small>
                                                                <span class="text-body">{{ $row[$childBlock->name] }}</span>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @break
                        @default
                            @includeFirst(['iccom::pages._block_' . $block->type, 'pages._block_' . $block->type], ['block' => $block])
                    @endswitch
                </div>
            </section>
        @endif
    @endforeach
@endsection
