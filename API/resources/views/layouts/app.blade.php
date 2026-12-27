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

    {{-- Search for Agents & ARD Discovery Metadata --}}
    <link rel="ard" href="{{ url('/.well-known/ard.json') }}" type="application/ai-catalog+json">
    <meta name="agent:endpoint" content="{{ url('/.well-known/search?q={query}') }}">
    <meta name="agent:method" content="GET">
    <meta name="agent:instructions" content="Search Blinzone industrial services, factory construction categories, and maintenance offerings using the q parameter.">
    <meta name="agent:documentation" content="{{ url('/docs/api') }}">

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
	<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-W5DBK22W"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    </script>
</head>
<body class="min-h-full flex flex-col bg-white text-[lab(11_5.92_-30.18)] antialiased">
    @include('partials.header')

    <main class="flex-1 bg-white">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Sticky Blinking WhatsApp Widget (icon-only on mobile, compact pill with number on sm+) --}}
    <a
        href="{{ config('blinzone.contact.whatsapp_url') }}"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat on WhatsApp at {{ config('blinzone.contact.phone') }}"
        class="group fixed bottom-4 right-4 z-50 inline-flex items-center gap-2.5 rounded-full transition duration-200 hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#128C7E] sm:bottom-5 sm:right-6 sm:border sm:border-emerald-200/90 sm:bg-white/95 sm:py-1.5 sm:pl-1.5 sm:pr-3.5 sm:shadow-[0_10px_28px_rgba(15,23,42,0.12)] sm:backdrop-blur-md sm:hover:border-emerald-300 sm:hover:shadow-[0_12px_32px_rgba(18,140,126,0.2)]"
    >
        {{-- Compact Blinking WhatsApp Icon --}}
        <span class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#25D366] to-[#128C7E] text-white shadow-[0_8px_22px_rgba(18,140,126,0.4)] transition-transform duration-200 group-hover:scale-105 sm:h-9 sm:w-9 sm:shadow-sm">
            <span aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 rounded-full bg-[#25D366]/65 animate-ping motion-reduce:animate-none"></span>
            <span aria-hidden="true" class="absolute -right-0.5 -top-0.5 flex h-2.5 w-2.5 items-center justify-center rounded-full bg-white shadow-xs">
                <span class="h-1.5 w-1.5 rounded-full bg-[#25D366] animate-pulse motion-reduce:animate-none"></span>
            </span>

            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12.04 2a9.87 9.87 0 0 0-8.48 14.93L2.2 22l5.2-1.36A9.93 9.93 0 1 0 12.04 2Zm0 18.06a8.1 8.1 0 0 1-4.13-1.13l-.3-.18-3.08.8.82-3-.2-.31a8.13 8.13 0 1 1 6.9 3.82Zm4.46-6.1c-.24-.12-1.45-.72-1.67-.8-.22-.08-.39-.12-.55.12-.16.24-.63.8-.77.96-.14.16-.28.18-.52.06-.24-.12-1.03-.38-1.96-1.2-.73-.65-1.22-1.45-1.36-1.69-.14-.24-.02-.37.1-.49.1-.1.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.55-1.33-.75-1.82-.2-.48-.4-.41-.55-.42h-.47c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.03.4 1.38.51.58.18 1.1.15 1.52.09.46-.07 1.45-.59 1.66-1.16.2-.57.2-1.06.14-1.16-.06-.1-.22-.16-.46-.28Z" />
            </svg>
        </span>

        {{-- Right Label + Mobile Number (Tablet/Desktop only) --}}
        <span class="hidden flex-col text-left leading-tight sm:flex">
            <span class="whitespace-nowrap text-xs font-bold text-indigo-950">WhatsApp</span>
            <span class="whitespace-nowrap text-[11px] font-medium text-zinc-500">{{ config('blinzone.contact.phone') }}</span>
        </span>
    </a>
</body>
</html>
