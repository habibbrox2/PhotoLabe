@extends('layouts.app')
@section('title', 'About Us')
@section('content')
@php
    $rawContent = isset($page) && filled($page->content)
        ? $page->content
        : '<p>Our main goal is to provide top-quality retouching services and ensure client satisfaction by delivering the work within the agreed-upon timeframe.</p><h2>Welcome to PhotoLabe</h2><p>Welcome to PhotoLabe, your trusted partner for all your image editing and manipulation needs. We have been providing professional photo retouching services for 12 years, and our team of skilled editors and designers specializes in transforming ordinary images into extraordinary ones that attract customers. PhotoLabe is here to exceed your expectations.</p>';

    // The goal sentence sits in the blue hero; everything from the first <h2>
    // onward becomes the welcome section, so the copy is never duplicated.
    $parts = preg_split('/<h2[^>]*>/i', $rawContent, 2);
    $goalHtml = $parts[0] ?? '';
    $welcomeHtml = isset($parts[1]) ? '<h2>' . $parts[1] : '';

    $qaItems = [
        [
            'icon' => 'camera',
            'title' => 'Production QA',
            'text' => 'Every edit passes a two-stage quality check before delivery — if it is not perfect, it is redone free.',
        ],
        [
            'icon' => 'settings',
            'title' => 'Post Production QA',
            'text' => 'Our post-production QA manager re-checks every edit against your brief and applies corrective revisions before delivery.',
        ],
        [
            'icon' => 'check',
            'title' => 'Pre-Delivery QA',
            'text' => 'Every image is checked against your brief before delivery — then handed over flaw-free.',
        ],
        [
            'icon' => 'pencil',
            'title' => 'Pen Tablet',
            'text' => 'Our high-end retouching workstation delivers pixel-precise masking and texture work that traditional retouching methods struggle to match.',
        ],
        [
            'icon' => 'refresh',
            'title' => 'Unlimited Revision',
            'text' => 'Unlimited revisions until you are completely happy — no charge, no count.',
        ],
        [
            'icon' => 'shield',
            'title' => 'Money Back',
            'text' => 'If you are not delighted with your first edit, it is on us — a hassle-free money-back guarantee for your peace of mind.',
        ],
    ];
@endphp

{{-- Blue hero: wordmark + studio goal --}}
<section class="relative overflow-hidden bg-[#275f84] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
        <div class="text-center">
            <img src="{{ asset('brand/logo-wordmark-tagline.png') }}" alt="PhotoLabe"
                 class="h-20 w-auto mx-auto" width="300" height="75">
        </div>
        <div class="mt-10 max-w-3xl text-lg sm:text-xl lg:text-2xl leading-relaxed text-white/95 [&_p]:m-0">
            {!! $goalHtml !!}
        </div>
    </div>
</section>

{{-- Red explore band --}}
<div class="bg-[#bf0000] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-center">
        <p class="text-lg sm:text-xl font-semibold tracking-wide">Explore About Photo Labe</p>
    </div>
</div>

{{-- Welcome copy --}}
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl text-lg text-gray-700 leading-relaxed [&_h2]:text-3xl [&_h2]:md:text-4xl [&_h2]:font-extrabold [&_h2]:tracking-tight [&_h2]:text-gray-900 [&_h2]:mb-6 [&_p]:mb-5 [&_p]:leading-relaxed">
            {!! $welcomeHtml !!}
        </div>
    </div>
</section>

{{-- 100% Quality Assurance --}}
<section class="py-20 lg:py-24 bg-surface-50/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-white border border-gray-200 shadow-sm text-[#275f84]" aria-hidden="true">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3" />
                </svg>
            </span>
            <h2 class="mt-6 text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">100% Quality Assurance</h2>
        </div>

        <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-12">
            @foreach($qaItems as $item)
            <div class="text-center">
                <span class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-white border border-gray-200 shadow-sm text-[#275f84]" aria-hidden="true">
                    <x-icon :name="$item['icon']" class="w-7 h-7" />
                </span>
                <h3 class="mt-6 text-lg font-bold text-gray-900">{{ $item['title'] }}</h3>
                <p class="mt-3 text-sm text-gray-500 leading-relaxed">{{ $item['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<x-what-makes-us-best />
@endsection
