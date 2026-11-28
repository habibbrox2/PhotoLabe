<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" prefix="og: https://ogp.me/ns#">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Typography --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="theme-color" content="#f59e0b">

    {{-- Additional SEO Meta --}}
    <meta name="application-name" content="{{ config('app.name', 'PhotoLabe') }}">
    <meta name="msapplication-TileColor" content="#f59e0b">
    <meta name="msapplication-TileImage" content="/mstile-144x144.png">

    {{-- Geo Meta --}}
    <meta name="geo.region" content="US-DC">
    <meta name="geo.placename" content="Design City">
    <meta name="geo.position" content="38.9072;-77.0369">
    <meta name="ICBM" content="38.9072, -77.0369">

    {{-- Business Info --}}
    <meta name="rating" content="general">
    <meta name="revisit-after" content="7 days">
    <meta name="expires" content="never">
    <meta name="language" content="English">
    <meta name="generator" content="Laravel">

    {{-- SEO --}}
    @hasSection('seo')
    @yield('seo')
    @else
    <title>@yield('title', config('app.name', 'PhotoLabe')) - {{ config('app.name', 'PhotoLabe') }}</title>
    <meta name="description" content="@yield('meta_description', 'Professional Photo Editing & Creative Design Services')">
    <meta property="og:title" content="@yield('og_title', config('app.name'))">
    <meta property="og:description" content="@yield('og_description', 'Professional Photo Editing & Creative Design Services')">
    <meta property="og:image" content="@yield('og_image', asset('storage/demo/hero/main.jpg'))">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', config('app.name'))">
    <meta name="twitter:description" content="@yield('meta_description', 'Professional Photo Editing & Creative Design Services')">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Default Organization Schema --}}
    @php
        // Contact details come from Settings → General, so the structured data can
        // never drift from what the footer and contact page show.
        $orgPhone = \App\Models\Setting::get('phone');
        $orgAddress = \App\Models\Setting::get('address');
        $orgEmail = \App\Models\Setting::get('site_email') ?: config('mail.from.address');

        $orgSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('app.name'),
            'url' => config('app.url'),
            'logo' => asset('storage/demo/hero/main.jpg'),
            'description' => 'Professional photo editing and creative design services.',
            'email' => $orgEmail,
            'address' => $orgAddress ? ['@type' => 'PostalAddress', 'streetAddress' => $orgAddress] : null,
            'contactPoint' => $orgPhone ? [
                '@type' => 'ContactPoint',
                'telephone' => $orgPhone,
                'contactType' => 'customer service',
                'availableLanguage' => 'English',
            ] : null,
            'sameAs' => [
                'https://twitter.com/photolabe',
                'https://instagram.com/photolabe',
                'https://linkedin.com/company/photolabe',
                'https://facebook.com/photolabe',
            ],
        ]);
    @endphp
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-surface-50 text-gray-900 antialiased font-sans">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-4 focus:py-2 focus:bg-primary-600 focus:text-white focus:rounded-lg focus:shadow-lg">
        Skip to main content
    </a>

    @include('components.header')

    <x-flash class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" />

    <main id="main" tabindex="-1">
        @yield('content')
    </main>

    @include('components.footer')

    @stack('scripts')
</body>

</html>