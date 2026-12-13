<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white text-[lab(11_5.92_-30.18)]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2563eb">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = config('blinzone.name', 'Blinzone');
        $metaTitle = $seo['title'] ?? ($siteName . ' - Factory Construction & Industrial Services');
        $metaDesc = $seo['description'] ?? config('blinzone.description');
        $metaKeywords = $seo['keywords'] ?? implode(', ', config('blinzone.keywords', []));
        $metaCanonical = $seo['canonical'] ?? url()->current();
        $metaOgImage = $seo['ogImage'] ?? asset(ltrim((string) config('blinzone.og_image', '/og/og-blinzone.png'), '/'));
        $metaOgType = $seo['ogType'] ?? 'website';
        $noIndex = (bool) ($seo['noIndex'] ?? false);
    @endphp

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    @if(!empty($metaKeywords))
        <meta name="keywords" content="{{ $metaKeywords }}">
    @endif
    <meta name="robots" content="{{ $noIndex ? 'noindex, nofollow' : 'index, follow' }}">
    <link rel="canonical" href="{{ $metaCanonical }}">

    {{-- OpenGraph --}}
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ $metaCanonical }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="{{ $metaOgType }}">
    <meta property="og:image" content="{{ $metaOgImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $metaTitle }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ $metaOgImage }}">
    <meta name="twitter:creator" content="@blinzone">

    {{-- Favicons & Web Manifest --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">

    {{-- Structured Data (JSON-LD) --}}
    @foreach(($seo['jsonLd'] ?? []) as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endforeach

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col bg-white text-[lab(11_5.92_-30.18)] antialiased">
    @include('partials.header')

    <main class="flex-1 bg-white">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
