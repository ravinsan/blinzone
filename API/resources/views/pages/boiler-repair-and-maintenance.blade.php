<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ !empty($seo['title']) ? $seo['title'] : 'Blinzone' }}</title>

    <meta name="description" content="{{ $seo['description'] ?? '' }}">
    <meta name="keywords" content="{{ $seo['keywords'] ?? '' }}">
    <meta name="robots" content="{{ !empty($seo['noIndex']) ? 'noindex, nofollow' : 'index, follow' }}">

    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">

    {{-- AI Search Metadata --}}
    <link rel="ard" href="https://blinzone.com/.well-known/ard.json" type="application/ai-catalog+json">

    <meta name="agent:endpoint" content="https://blinzone.com/.well-known/search?q={query}">
    <meta name="agent:method" content="GET">
    <meta name="agent:instructions" content="Search Blinzone industrial services, factory construction categories, steel fabrication, boiler installation, repair and maintenance offerings using the q parameter.">
    <meta name="agent:documentation" content="https://blinzone.com/docs/api">

    {{-- Open Graph Metadata --}}
    <meta property="og:title" content="{{ $seo['title'] ?? 'Blinzone' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? '' }}">
    <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
    <meta property="og:site_name" content="Blinzone">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $seo['image'] ?? 'https://blinzone.com/images/blinzone-og.jpg' }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $seo['title'] ?? 'Blinzone Industrial Services' }}">

    {{-- Twitter Card Metadata --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'Blinzone' }}">
    <meta name="twitter:description" content="{{ $seo['description'] ?? '' }}">
    <meta name="twitter:image" content="{{ $seo['image'] ?? 'https://blinzone.com/images/blinzone-og.jpg' }}">
    <meta name="twitter:creator" content="@blinzone">

    {{-- Favicons --}}
    <link rel="icon" href="https://blinzone.com/favicon.ico" sizes="any">
    <link rel="shortcut icon" href="https://blinzone.com/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="https://blinzone.com/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://blinzone.com/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="https://blinzone.com/favicon/apple-touch-icon.png">
    <link rel="manifest" href="https://blinzone.com/favicon/site.webmanifest">


    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    colors: {
                        navy: '#0B1E3D',
                        'navy-light': '#142F5C',
                        'brand-blue': '#1D4ED8',
                        'brand-blue-hover': '#2563EB',
                        'slate-bg': '#F8FAFC',
                        'border-light': '#E2E8F0',
                        'accent-green': '#16A34A',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #FFFFFF;
            color: #0F172A;
            -webkit-font-smoothing: antialiased;
        }
        /* Subtle Engineering Grid Background */
        .engineering-bg {
            background-color: #F8FAFC;
            background-image:
                linear-gradient(to right, rgba(11, 30, 61, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(11, 30, 61, 0.04) 1px, transparent 1px);
            background-size: 32px 32px;
        }
        /* Smooth FAQ Accordion */
        .faq-content {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.3s ease-out;
        }
        .faq-item[data-open="true"] .faq-content {
            grid-template-rows: 1fr;
        }
        .faq-item[data-open="true"] .faq-chevron {
            transform: rotate(180deg);
        }
        .faq-chevron {
            transition: transform 0.25s ease;
        }
    </style>
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-W5DBK22W"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    </script>
</head>
<body class="overflow-x-hidden">

    <!-- ==========================================
         1. MINIMALIST STICKY HEADER (NO NAV LINKS)
    =========================================== -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-border-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <!-- Left: Official Blinzone Logo -->
            <a href="#" class="flex items-center shrink-0 focus:outline-none">
                <img src="https://blinzone.com/logo/blinzone-logo.png" alt="Blinzone Services" class="h-9 w-auto object-contain">
            </a>

            <!-- Right: Phone Pill & CTA Button -->
            <div class="flex items-center gap-2.5 sm:gap-3.5">
                <a href="tel:+917011556425" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-bg border border-border-light text-navy font-semibold text-sm hover:border-brand-blue/40 hover:bg-blue-50/50 transition">
                    <span class="w-6 h-6 rounded-full bg-navy text-white inline-flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </span>
                    <span>+91 70115 56425</span>
                </a>
                <a href="#enquiry-form" class="inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-full bg-navy hover:bg-navy-light text-white font-semibold text-xs sm:text-sm shadow-sm transition whitespace-nowrap">
                    Get Free Quote
                </a>
            </div>
        </div>
    </header>

    <!-- ==========================================
         2. SPLIT HERO SECTION (7/12 CONTENT + 5/12 FORM)
    =========================================== -->
    <section class="engineering-bg relative border-b border-border-light py-10 lg:py-14">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-blue-50/70 via-transparent to-white"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                <!-- LEFT COLUMN (7/12) -->
                <div class="lg:col-span-7 lg:pt-2">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-200/80 text-brand-blue text-xs font-bold tracking-wider uppercase mb-5">
                        <span class="w-2 h-2 rounded-full bg-accent-green animate-pulse"></span>
                        <span>IBR-Certified Industrial Boiler Services • Pan-India</span>
                    </div>

                    <!-- Headline -->
                    <h1 class="text-3xl sm:text-5xl lg:text-[46px] font-extrabold text-navy tracking-tight leading-[1.12] mb-4">
                        Industrial Boiler Repair, <span class="text-brand-blue">Overhauling &amp; Maintenance</span>
                    </h1>

                    <!-- Detailed Value Proposition -->
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mb-6">
                        Minimize plant downtime with rapid emergency breakdown repair, precision retubing, burner combustion tuning, IBR hydro-test &amp; inspection prep, and comprehensive Annual Maintenance Contracts (AMC) executed by experienced industrial boiler engineers across India.
                    </p>

                    <!-- Action Buttons: WhatsApp + Call -->
                    <div class="flex flex-wrap items-center gap-3.5 mb-7">
                        <a href="https://wa.me/917011556425?text=Hello%20Blinzone%2C%20I%20need%20help%20with%20Industrial%20Boiler%20Repair%20%26%20Maintenance." target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-xl bg-accent-green hover:bg-green-700 text-white font-semibold text-sm sm:text-base shadow-sm transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 1.856.001 3.598.723 4.907 2.034 1.31 1.311 2.031 3.054 2.03 4.908-.001 3.825-3.113 6.938-6.937 6.938z"/>
                            </svg>
                            <span>Chat on WhatsApp</span>
                        </a>
                        <a href="tel:+917011556425"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white border border-slate-300 hover:border-navy text-navy font-semibold text-sm sm:text-base shadow-sm transition">
                            <svg class="w-4 h-4 text-brand-blue" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>Call +91 70115 56425</span>
                        </a>
                    </div>

                    <!-- 4 Trust Stat Badges -->
                    <div class="grid grid-cols-2 gap-3 sm:gap-3.5 max-w-xl mb-6">
                        <div class="bg-white rounded-xl p-3.5 border border-border-light shadow-sm flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg sm:text-xl font-extrabold text-navy leading-tight">24/7</p>
                                <p class="text-xs text-slate-500 font-medium">Emergency Support</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl p-3.5 border border-border-light shadow-sm flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-accent-green flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg sm:text-xl font-extrabold text-navy leading-tight">IBR</p>
                                <p class="text-xs text-slate-500 font-medium">Compliant Work</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl p-3.5 border border-border-light shadow-sm flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg sm:text-xl font-extrabold text-navy leading-tight">500+</p>
                                <p class="text-xs text-slate-500 font-medium">Boilers Serviced</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl p-3.5 border border-border-light shadow-sm flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-50 text-navy flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg sm:text-xl font-extrabold text-navy leading-tight">Pan-India</p>
                                <p class="text-xs text-slate-500 font-medium">Service Network</p>
                            </div>
                        </div>
                    </div>

                    <!-- Inline SVG Boiler Schematic Card -->
                    <div class="hidden sm:block max-w-xl bg-navy rounded-2xl p-5 border border-navy-light shadow-md overflow-hidden relative">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[11px] font-bold uppercase tracking-widest text-blue-300">Steam Boiler &amp; Pressure Line Schematic</span>
                            <span class="text-[11px] font-semibold text-emerald-400">● IBR 1950 Aligned</span>
                        </div>
                        <svg viewBox="0 0 560 110" class="w-full h-auto" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Base line -->
                            <path d="M0 95H560" stroke="#334E7B" stroke-width="1.5"/>
                            <!-- Boiler Drum -->
                            <rect x="85" y="34" width="210" height="52" rx="18" stroke="#60A5FA" stroke-width="2" fill="rgba(59,130,246,0.14)"/>
                            <!-- Internal Fire Tubes -->
                            <line x1="108" y1="50" x2="272" y2="50" stroke="#93C5FD" stroke-width="1.5" stroke-dasharray="4 3"/>
                            <line x1="108" y1="60" x2="272" y2="60" stroke="#93C5FD" stroke-width="1.5" stroke-dasharray="4 3"/>
                            <line x1="108" y1="70" x2="272" y2="70" stroke="#93C5FD" stroke-width="1.5" stroke-dasharray="4 3"/>
                            <!-- Burner Assembly -->
                            <rect x="35" y="48" width="50" height="24" rx="4" stroke="#FBBF24" stroke-width="2" fill="rgba(251,191,36,0.15)"/>
                            <path d="M35 60H18" stroke="#FBBF24" stroke-width="2"/>
                            <!-- Steam Header & Safety Valve -->
                            <path d="M190 34V18H360V42" stroke="#10B981" stroke-width="2"/>
                            <circle cx="190" cy="18" r="4" fill="#10B981"/>
                            <circle cx="250" cy="24" r="5" stroke="#60A5FA" stroke-width="1.8" fill="#0B1E3D"/>
                            <!-- Chimney Stack -->
                            <rect x="395" y="16" width="18" height="79" stroke="#93C5FD" stroke-width="2" fill="rgba(147,197,253,0.1)"/>
                            <path d="M295 62H395" stroke="#60A5FA" stroke-width="2"/>
                            <!-- Feed Water Pump -->
                            <rect x="445" y="64" width="60" height="31" rx="4" stroke="#10B981" stroke-width="2" fill="rgba(16,185,129,0.12)"/>
                            <path d="M445 79H295" stroke="#10B981" stroke-width="1.5" stroke-dasharray="3 3"/>
                            <!-- Labels -->
                            <text x="35" y="108" fill="#FBBF24" font-size="9" font-family="Plus Jakarta Sans, sans-serif">BURNER</text>
                            <text x="148" y="108" fill="#94A3B8" font-size="9" font-family="Plus Jakarta Sans, sans-serif">BOILER SHELL &amp; TUBES</text>
                            <text x="382" y="108" fill="#94A3B8" font-size="9" font-family="Plus Jakarta Sans, sans-serif">FLUE STACK</text>
                            <text x="452" y="108" fill="#34D399" font-size="9" font-family="Plus Jakarta Sans, sans-serif">PUMP</text>
                        </svg>
                    </div>
                </div>

                <!-- RIGHT COLUMN (5/12): ENQUIRY FORM CARD -->
                <div class="lg:col-span-5 scroll-mt-20">
                    <div id="enquiry-form">
                        @include('partials.consultation-form', ['serviceId' => 20263])
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================
         3. COMPREHENSIVE SERVICES SCOPE (8 CARDS)
    =========================================== -->
    <section id="services-scope" class="py-12 lg:py-16 bg-white scroll-mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">End-to-End Boiler Engineering</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">Comprehensive Boiler Services Scope</h2>
                <p class="text-slate-600 text-base leading-relaxed">From urgent pressure-part repairs to preventive Annual Maintenance Contracts, our engineers keep your steam and thermal systems operating safely at peak efficiency.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
                <!-- 1 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">1. Emergency Boiler Breakdown Repair</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Rapid on-site troubleshooting and fault rectification to restore steam generation and cut costly plant shutdown hours.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Pressure-part leak &amp; crack welding</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Control panel &amp; electrical fault fixes</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Rapid 24/7 mobilization support</span></li>
                    </ul>
                </article>

                <!-- 2 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">2. Boiler Retubing &amp; Coil Replacement</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Precision removal of corroded or bulged boiler tubes and replacement with certified seamless pressure tubes.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Fire-tube &amp; water-tube expansion</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Thermic fluid coil fabrication</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Tube-sheet weld build-up &amp; testing</span></li>
                    </ul>
                </article>

                <!-- 3 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">3. Burner Installation, Repair &amp; Tuning</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Complete calibration of oil, gas, and dual-fuel burners to optimize combustion efficiency and reduce fuel bills.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Air-fuel ratio &amp; flue gas tuning</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Nozzle, electrode &amp; photocell swap</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Sequence controller diagnostics</span></li>
                    </ul>
                </article>

                <!-- 4 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-accent-green flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">4. IBR Inspection, Hydro-Test &amp; Prep</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Thorough pre-inspection preparation and pressure testing to achieve smooth annual statutory boiler renewals.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>1.5x hydraulic pressure testing</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Ultrasonic thickness (UT) gauging</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>IBR inspector liaison &amp; records</span></li>
                    </ul>
                </article>

                <!-- 5 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-navy flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">5. Accessories, Valves &amp; Pumps Repair</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Overhauling, lapping, and calibration of critical boiler mountings and feed-water systems for leak-free safety.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Safety valve lapping &amp; set-point test</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Multistage feed pump overhauling</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Mobrey, level gauge &amp; PRV servicing</span></li>
                    </ul>
                </article>

                <!-- 6 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">6. Refractory, Castable &amp; Insulation</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">High-temperature lining repair and thermal cladding to eliminate heat loss, hot spots, and shell degradation.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>High-alumina brick &amp; castable work</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Burner quarl &amp; baffle wall rebuild</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Mineral wool &amp; aluminum cladding</span></li>
                    </ul>
                </article>

                <!-- 7 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">7. Descaling &amp; Water Treatment</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Targeted chemical cleaning and feed-water optimization to restore heat-transfer efficiency and prevent scaling.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Acid/alkali circulation descaling</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Soot brushing &amp; flue-pass cleaning</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>TDS, pH &amp; hardness control guidance</span></li>
                    </ul>
                </article>

                <!-- 8 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">8. Annual Maintenance Contracts (AMC)</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Structured preventive maintenance programs tailored to your boiler capacity, duty cycle, and fuel type.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Monthly &amp; quarterly health audits</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Priority breakdown dispatch SLA</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Scheduled annual overhaul planning</span></li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- ==========================================
         4. TYPES OF BOILERS WE SERVICE (6 CARDS)
    =========================================== -->
    <section class="py-12 lg:py-16 bg-slate-bg border-y border-border-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">Equipment Compatibility</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">Types of Boilers We Service</h2>
                <p class="text-slate-600 text-base leading-relaxed">Specialized repair, overhauling, and AMC capability across all major industrial steam boilers and thermal heating systems.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Fire-Tube / Smoke-Tube Boilers</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">3-pass and 4-pass shell-type steam boilers including retubing, tube-sheet repair, furnace door refractory, and burner servicing.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Water-Tube Boilers</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">High-pressure drum boilers, membrane wall tube replacement, superheater &amp; economizer coil repairs, and drum internals inspection.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Thermic Fluid Heaters</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Heating coil flushing, hot-oil circulation pump overhauling, expansion tank servicing, and coil leakage welding.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Biomass / Husk / Coal-Fired Boilers</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Traveling grate &amp; FBC nozzle maintenance, APH/MDC repair, refractory patching, ash handling, and ID/FD fan balancing.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Oil &amp; Gas-Fired Boilers</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">PNG, LPG, FO, and HSD boiler tuning, gas train leak checks, safety interlock calibration, and low-NOx efficiency upgrades.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Waste Heat Recovery Boilers (WHRB)</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Finned-tube bank descaling, flue damper maintenance, expansion bellows replacement, and thermal insulation restoration.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         5. 5-STAGE MAINTENANCE & REPAIR PROCESS
    =========================================== -->
    <section class="py-12 lg:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">Structured Workflow</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">5-Stage Maintenance &amp; Repair Process</h2>
                <p class="text-slate-600 text-base leading-relaxed">A disciplined, safety-first execution methodology designed to restore reliable steam supply with minimal downtime.</p>
            </div>

            <div class="relative">
                <!-- Connector line on desktop -->
                <div class="hidden lg:block absolute top-6 left-10 right-10 h-0.5 bg-slate-200"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                    <!-- 01 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">01</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Fault Diagnosis &amp; Site Inspection</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Visual inspection, pressure-part check, electrical diagnostics, and root-cause failure assessment.</p>
                    </div>
                    <!-- 02 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">02</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Transparent Estimate &amp; Parts Sourcing</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Itemized scope, material specifications, genuine spare parts sourcing, and shutdown timeline approval.</p>
                    </div>
                    <!-- 03 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">03</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Shutdown, Repair &amp; Retubing</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Safe LOTO isolation, cooling, welding, retubing, valve overhauling, and refractory repairs.</p>
                    </div>
                    <!-- 04 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">04</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Hydro-Test, Pressure &amp; Safety Audit</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Hydraulic testing at 1.5x working pressure, safety valve checks, and leak verification.</p>
                    </div>
                    <!-- 05 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-accent-green text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">05</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Firing, Tuning &amp; Handover</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Controlled steam raising, burner combustion tuning, safety interlock check, and service report handover.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         6. WHY CHOOSE BLINZONE (CORPORATE NAVY)
    =========================================== -->
    <section class="py-12 lg:py-16 bg-navy text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-300 mb-2">Industrial Reliability</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-2.5">Why Choose Blinzone</h2>
                <p class="text-slate-300 text-base leading-relaxed">Partner with a boiler maintenance team trusted by plant heads and utility engineers for safety, speed, and accountability.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">01</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">IBR-Aligned Workmanship</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Certified welding procedures, material traceability, and strict adherence to Indian Boiler Regulations (IBR 1950).</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">02</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Rapid Breakdown Response</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Fast engineer dispatch for critical steam outages across industrial belts to minimize production losses.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">03</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Genuine Spare Parts &amp; Valves</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Verified seamless tubes, gaskets, safety valves, burners, and feed-pump spares supplied with test certificates.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">04</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Zero-Compromise Safety Standards</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Mandatory LOTO, confined-space protocols, PPE compliance, and hot-work permits on every shutdown job.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">05</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Fuel-Efficiency Optimization</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Precision burner tuning, descaling, and insulation upgrades designed to lower your monthly fuel consumption.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">06</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Single-Point Pan-India Coordination</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">One dedicated point of contact for diagnostics, spares, shutdown execution, and multi-site AMC reporting.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         7. TECHNICAL STANDARDS & SAFETY BENCHMARKS
    =========================================== -->
    <section class="py-12 lg:py-16 bg-slate-bg border-b border-border-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">Compliance &amp; Quality</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">Technical Standards &amp; Safety Benchmarks</h2>
                <p class="text-slate-600 text-base leading-relaxed">Every boiler repair, retubing, and pressure-testing job follows recognized Indian and international engineering codes.</p>
            </div>

            <div class="bg-white rounded-2xl border border-border-light shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[540px]">
                        <thead>
                            <tr class="bg-brand-blue text-white text-xs uppercase tracking-wider">
                                <th class="w-1/3 py-4 px-6 font-bold">Parameter / System</th>
                                <th class="w-2/3 py-4 px-6 font-bold">Specification / Execution Practice</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                            <tr class="bg-white hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Regulatory Compliance</td>
                                <td class="py-4 px-6">Steam boiler repair, pressure-part welding &amp; annual inspection prep</td>
                            </tr>
                            <tr class="bg-slate-bg/70 hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Pressure Vessel Material</td>
                                <td class="py-4 px-6">Boiler-quality steel plates for shell patches, headers &amp; tube sheets</td>
                            </tr>
                            <tr class="bg-white hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Boiler Tubes</td>
                                <td class="py-4 px-6">Seamless carbon-steel fire &amp; water tubes with MTC traceability</td>
                            </tr>
                            <tr class="bg-slate-bg/70 hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Hydro-Testing Protocol</td>
                                <td class="py-4 px-6">Hydraulic pressure test verifying zero seepage across tubes &amp; welds</td>
                            </tr>
                            <tr class="bg-white hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Refractory Grade</td>
                                <td class="py-4 px-6">Abrasion-resistant furnace lining, burner quarl &amp; insulation casting</td>
                            </tr>
                            <tr class="bg-slate-bg/70 hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Combustion Efficiency</td>
                                <td class="py-4 px-6">Excess air, O₂/CO₂ analysis, stack temperature &amp; draft optimization</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         8. FREQUENTLY ASKED QUESTIONS (8 ITEMS)
    =========================================== -->
    <section class="py-12 lg:py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">Common B2B Queries</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight">Frequently Asked Questions</h2>
            </div>

            <div class="space-y-3" id="faq-container">
                <!-- FAQ 1 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="true">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">What is your response time for emergency boiler breakdowns?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">For urgent breakdowns in Delhi NCR (Ghaziabad, Noida, Greater Noida, Faridabad, Gurugram) and nearby industrial hubs, our technical team initiates remote triage immediately and targets same-day or next-morning on-site dispatch. For other pan-India locations, mobilization is scheduled within 24–48 hours.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">What do your Boiler AMC plans cover and how are they priced?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">AMC plans cover scheduled preventive visits (monthly or quarterly), burner tuning, safety valve and mounting checks, control panel diagnostics, priority breakdown calls, and annual overhaul support. Pricing depends on boiler capacity (TPH), fuel type, operating hours, and whether consumables/spares are included.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">Do you support IBR hydro-testing and annual inspection renewals?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Yes. We handle complete pre-inspection readiness including internal cleaning, descaling, valve lapping, ultrasonic thickness (UT) checks, and 1.5x working pressure hydraulic testing, along with coordination during the official IBR inspector visit.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">How long does boiler retubing or coil replacement take?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Partial tube replacement can often be completed in 2 to 4 days, while full fire-tube retubing or thermic fluid coil replacement typically takes 7 to 14 days depending on boiler size, tube availability, and hydro-testing schedules.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">How can burner tuning and maintenance improve fuel efficiency?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Optimizing the air-to-fuel ratio, cleaning soot-fouled fire tubes, repairing damaged refractory/insulation, and fixing steam trap leaks typically reduces fuel consumption by 5% to 12% while lowering flue-gas stack temperatures.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">Do you supply genuine boiler spare parts and mountings?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Yes. We supply certified seamless boiler tubes (SA 192 / SA 210 / BS 3059), safety valves, globe valves, Mobrey level switches, boiler feed pump spares, burner nozzles, sequence controllers, and high-temperature gaskets.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 7 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">What safety protocols are followed during boiler shutdown work?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Our crews follow strict industrial safety standards including Lockout/Tagout (LOTO) isolation, depressurization and cooldown verification, confined-space entry permits, gas testing where required, PPE compliance, and fire-watch supervision during welding.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 8 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">Which regions do you cover for boiler repair and AMC?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">We actively serve Ghaziabad, Noida, Greater Noida, Faridabad, Gurugram, and the entire Delhi NCR region, alongside pan-India coverage across major industrial corridors in Uttar Pradesh, Haryana, Rajasthan, Uttarakhand, Gujarat, Maharashtra, Punjab, and South India.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         9. MINIMALIST FOOTER (STRICTLY 2 COLUMNS, NO ADDRESS)
    =========================================== -->
    <footer class="bg-navy text-white">
        <!-- Top CTA Strip -->
        <div class="border-b border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-blue-300 mb-1.5">24/7 Boiler Engineering Desk</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Need urgent boiler repair, retubing, or AMC support?</h2>
                </div>
                <a href="#enquiry-form" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white hover:bg-slate-100 text-navy font-bold text-sm shadow-sm transition whitespace-nowrap">
                    <span>Contact our team →</span>
                </a>
            </div>
        </div>

        <!-- Main Footer Body: Strictly 2 Columns -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-16">
                <!-- Column 1: Logo in White Badge, Tagline & Social Icons -->
                <div class="max-w-md">
                    <div class="inline-block bg-white px-3 py-1.5 rounded-md mb-5">
                        <img src="https://blinzone.com/logo/blinzone-logo.png" alt="Blinzone Services" class="h-8 w-auto object-contain">
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed mb-6">
                        IBR-aligned industrial boiler repair, overhauling, retubing, burner tuning, hydro-testing, and Annual Maintenance Contracts delivered through our pan-India service network.
                    </p>
                    <div class="flex items-center gap-3">
                        <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-full bg-white/10 hover:bg-brand-blue flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
                        </a>
                        <a href="#" aria-label="X" class="w-9 h-9 rounded-full bg-white/10 hover:bg-brand-blue flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full bg-white/10 hover:bg-brand-blue flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" aria-label="LinkedIn" class="w-9 h-9 rounded-full bg-white/10 hover:bg-brand-blue flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Contact Details (NO Street Address) -->
                <div class="md:justify-self-end">
                    <h3 class="text-base font-bold text-white mb-4">Contact Details</h3>
                    <div class="space-y-3 text-sm text-slate-300">
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Call</span>
                            <a href="tel:+917011556425" class="hover:text-white transition">+91 70115 56425</a>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">WhatsApp</span>
                            <a href="https://wa.me/917011556425" target="_blank" rel="noopener noreferrer" class="hover:text-white transition">7011556425</a>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Email</span>
                            <a href="mailto:info@blinzone.com" class="hover:text-white transition">info@blinzone.com</a>
                        </div>
                        <div class="pt-1">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                Pan-India Online Service Network
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright Bar -->
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>© 2026 Blinzone. All rights reserved.</p>
                <div class="flex items-center gap-5">
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ==========================================
         10. FLOATING WHATSAPP BUTTON
    =========================================== -->
    <a href="https://wa.me/917011556425?text=Hello%20Blinzone%2C%20I%20have%20a%20Boiler%20Repair%20%26%20Maintenance%20enquiry."
       target="_blank" rel="noopener noreferrer"
       class="fixed bottom-5 right-5 z-50 inline-flex items-center gap-2.5 bg-white hover:bg-emerald-50 border border-slate-200 rounded-full pl-2 pr-4 py-2 shadow-xl shadow-navy/10 transition group">
        <span class="w-9 h-9 rounded-full bg-accent-green text-white flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 1.856.001 3.598.723 4.907 2.034 1.31 1.311 2.031 3.054 2.03 4.908-.001 3.825-3.113 6.938-6.937 6.938z"/>
            </svg>
        </span>
        <span class="text-left leading-tight">
            <span class="block text-xs font-bold text-navy">WhatsApp</span>
            <span class="block text-[11px] font-medium text-slate-500">+91 70115 56425</span>
        </span>
    </a>

    <!-- ==========================================
         JAVASCRIPT: CAPTCHA, FORM & FAQ ACCORDION
    =========================================== -->
    <script>
        (function () {
            // 1. Dynamic Math Captcha
            let expectedAnswer = 0;
            const captchaLabel = document.getElementById('captcha-question');
            const captchaInput = document.getElementById('captchaInput');
            const refreshBtn = document.getElementById('refresh-captcha');

            function generateCaptcha() {
                const a = Math.floor(Math.random() * 9) + 2;
                const b = Math.floor(Math.random() * 9) + 1;
                expectedAnswer = a + b;
                captchaLabel.textContent = `Captcha: ${a} + ${b} = ?`;
                captchaInput.value = '';
            }

            refreshBtn.addEventListener('click', generateCaptcha);
            generateCaptcha();

            // 2. Client-Side Validation & Confirmation Banner
            const form = document.getElementById('boiler-form');
            const feedback = document.getElementById('form-feedback');

            function showFeedback(message, isSuccess) {
                feedback.textContent = message;
                feedback.className = isSuccess
                    ? 'mb-4 rounded-xl p-3.5 text-sm font-medium border bg-emerald-50 border-emerald-200 text-emerald-800'
                    : 'mb-4 rounded-xl p-3.5 text-sm font-medium border bg-rose-50 border-rose-200 text-rose-700';
                feedback.classList.remove('hidden');
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const fullName = document.getElementById('fullName').value.trim();
                const email = document.getElementById('email').value.trim();
                const mobile = document.getElementById('mobile').value.trim();
                const state = document.getElementById('state').value;
                const serviceType = document.getElementById('serviceType').value;
                const userAnswer = parseInt(captchaInput.value, 10);

                if (!fullName || !email || !mobile || !state || !serviceType) {
                    showFeedback('Please fill in all required fields marked with *.', false);
                    return;
                }
                if (isNaN(userAnswer) || userAnswer !== expectedAnswer) {
                    showFeedback('Incorrect captcha answer. Please try again.', false);
                    generateCaptcha();
                    return;
                }

                showFeedback('Thank you! Your boiler service request has been submitted. Our engineering team will reach out shortly.', true);
                form.reset();
                generateCaptcha();
            });

            // 3. Smooth FAQ Accordion
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                const btn = item.querySelector('.faq-btn');
                btn.addEventListener('click', () => {
                    const isOpen = item.getAttribute('data-open') === 'true';
                    faqItems.forEach(other => other.setAttribute('data-open', 'false'));
                    item.setAttribute('data-open', isOpen ? 'false' : 'true');
                });
            });
        })();
    </script>
</body>
</html>