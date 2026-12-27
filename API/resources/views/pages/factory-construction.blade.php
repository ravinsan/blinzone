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
                        navy: '#001B44',
                        'navy-light': '#0A2E66',
                        'brand-blue': '#0056B3',
                        'slate-bg': '#F8FAFC',
                        'border-light': '#E2E8F0',
                        'accent-green': '#10B981',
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
        /* Subtle Architectural Blueprint Grid */
        .blueprint-bg {
            background-color: #F8FAFC;
            background-image:
                linear-gradient(to right, rgba(0, 27, 68, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0, 27, 68, 0.04) 1px, transparent 1px);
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
            <!-- Left: BLINZONE Official Logo -->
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
         2. HERO SECTION (7/12 CONTENT + 5/12 FORM)
    =========================================== -->
    <section class="blueprint-bg relative border-b border-border-light py-10 lg:py-14">
        <!-- Subtle top glow -->
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-blue-50/70 via-transparent to-white"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                <!-- LEFT COLUMN (7/12) -->
                <div class="lg:col-span-7 lg:pt-2">
                    <!-- Eyebrow Badge -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-200/80 text-brand-blue text-xs font-bold tracking-wider uppercase mb-5">
                        <span class="w-2 h-2 rounded-full bg-accent-green animate-pulse"></span>
                        <span>PAN-INDIA TURNKEY EPC PARTNER</span>
                    </div>

                    <!-- Bold H1 -->
                    <h1 class="text-3xl sm:text-5xl lg:text-[48px] font-extrabold text-navy tracking-tight leading-[1.12] mb-4">
                        Factory Construction &amp; <span class="text-brand-blue">Industrial Shed Experts</span>
                    </h1>

                    <!-- Crisp 2-Line Lead -->
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mb-6">
                        End-to-end civil foundations, PEB steel structures, industrial roofing, HT/LT electrical panels, boiler piping, and heavy machinery commissioning—delivered under one accountable contract across India.
                    </p>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap items-center gap-3.5 mb-7">
                        <a href="https://wa.me/917011556425?text=Hello%20Blinzone%2C%20I%20would%20like%20to%20discuss%20a%20Factory%20Construction%20project." target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-xl bg-accent-green hover:bg-emerald-600 text-white font-semibold text-sm sm:text-base shadow-sm transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 1.856.001 3.598.723 4.907 2.034 1.31 1.311 2.031 3.054 2.03 4.908-.001 3.825-3.113 6.938-6.937 6.938z"/>
                            </svg>
                            <span>Chat on WhatsApp</span>
                        </a>
                        <a href="#what-we-build"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white border border-slate-300 hover:border-navy text-navy font-semibold text-sm sm:text-base shadow-sm transition">
                            <span>Explore Scope</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                    </div>

                    <!-- 2x2 Stat Badges Strip -->
                    <div class="grid grid-cols-2 gap-3 sm:gap-3.5 max-w-xl mb-6">
                        <div class="bg-white rounded-xl p-3.5 border border-border-light shadow-sm flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg sm:text-xl font-extrabold text-navy leading-tight">12+</p>
                                <p class="text-xs text-slate-500 font-medium">Industrial Verticals</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl p-3.5 border border-border-light shadow-sm flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-accent-green flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg sm:text-xl font-extrabold text-navy leading-tight">100%</p>
                                <p class="text-xs text-slate-500 font-medium">On-Time Handover</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl p-3.5 border border-border-light shadow-sm flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg sm:text-xl font-extrabold text-navy leading-tight">Pan-India</p>
                                <p class="text-xs text-slate-500 font-medium">Site Execution</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl p-3.5 border border-border-light shadow-sm flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-50 text-navy flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg sm:text-xl font-extrabold text-navy leading-tight">IS &amp; IBR</p>
                                <p class="text-xs text-slate-500 font-medium">Compliant Standards</p>
                            </div>
                        </div>
                    </div>

                    <!-- Clean Geometric Blueprint Visual Card (Inline SVG, zero broken images) -->
                    <div class="hidden sm:block max-w-xl bg-navy rounded-2xl p-5 border border-navy-light shadow-md overflow-hidden relative">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[11px] font-bold uppercase tracking-widest text-blue-300">Architectural Blueprint Overview</span>
                            <span class="text-[11px] font-semibold text-emerald-400">● EPC Turnkey Ready</span>
                        </div>
                        <svg viewBox="0 0 560 110" class="w-full h-auto" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Grid lines -->
                            <path d="M0 95H560" stroke="#334E7B" stroke-width="1.5"/>
                            <!-- PEB Shed Structure -->
                            <path d="M40 95V45L170 18L300 45V95" stroke="#60A5FA" stroke-width="2" fill="rgba(59,130,246,0.12)"/>
                            <path d="M75 95V38M110 95V31M145 95V24M170 95V18M195 95V24M230 95V31M265 95V38" stroke="#3B82F6" stroke-width="1" stroke-dasharray="3 3"/>
                            <!-- Side Mezzanine / Office Block -->
                            <rect x="300" y="52" width="120" height="43" stroke="#93C5FD" stroke-width="2" fill="rgba(147,197,253,0.1)"/>
                            <rect x="315" y="64" width="22" height="14" stroke="#60A5FA" stroke-width="1.5"/>
                            <rect x="349" y="64" width="22" height="14" stroke="#60A5FA" stroke-width="1.5"/>
                            <rect x="383" y="64" width="22" height="14" stroke="#60A5FA" stroke-width="1.5"/>
                            <!-- Boiler Chimney -->
                            <rect x="445" y="20" width="14" height="75" stroke="#10B981" stroke-width="2" fill="rgba(16,185,129,0.15)"/>
                            <path d="M420 95V62H495V95" stroke="#10B981" stroke-width="2" fill="rgba(16,185,129,0.1)"/>
                            <!-- Dimension Labels -->
                            <text x="140" y="108" fill="#94A3B8" font-size="9" font-family="Plus Jakarta Sans, sans-serif">CLEAR-SPAN PEB BAY</text>
                            <text x="328" y="108" fill="#94A3B8" font-size="9" font-family="Plus Jakarta Sans, sans-serif">ADMIN &amp; RCC</text>
                            <text x="435" y="108" fill="#34D399" font-size="9" font-family="Plus Jakarta Sans, sans-serif">UTILITIES</text>
                        </svg>
                    </div>
                </div>

                <!-- RIGHT COLUMN (5/12): ENQUIRY FORM CARD -->
                <div class="lg:col-span-5 scroll-mt-20">
                    <div id="enquiry-form">
                        @include('partials.consultation-form', ['serviceId' => 20262])
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================
         3. WHAT WE BUILD & DELIVER (8 SCOPE CARDS)
    =========================================== -->
    <section id="what-we-build" class="py-12 lg:py-16 bg-white scroll-mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">Comprehensive EPC Scope</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">What We Build &amp; Deliver</h2>
                <p class="text-slate-600 text-base leading-relaxed">From raw industrial land development to utility commissioning, our specialized engineering teams execute every discipline under one unified schedule.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
                <!-- 1 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">1. Civil &amp; RCC Foundation Work</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Heavy-duty foundations engineered for dynamic machine loads, high-bay racks, and heavy commercial freight movement.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Soil testing, excavation &amp; RCC footings</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>VDF/Tremix &amp; FM2 laser-screed floors</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Boundary walls, roads &amp; storm drains</span></li>
                    </ul>
                </article>

                <!-- 2 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-navy flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">2. PEB &amp; Steel Structure Fabrication</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Wide clear-span Pre-Engineered Buildings fabricated off-site for rapid erection, crane integration, and future expansion.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Built-up H-beam columns &amp; rafters</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>EOT crane girders &amp; mezzanine floors</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Pipe racks, walkways &amp; steel platforms</span></li>
                    </ul>
                </article>

                <!-- 3 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">3. Industrial Roofing &amp; Tin Sheds</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Weather-tight, thermal-efficient roofing and side cladding built for heavy monsoons, wind loads, and heat resistance.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>PPGI/PPGL 0.50mm galvalume sheets</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>PUF / Rockwool insulated sandwich panels</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Skylights, turbo ventilators &amp; gutters</span></li>
                    </ul>
                </article>

                <!-- 4 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">4. Industrial Electrical &amp; HT/LT Panels</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Safe, reliable high-load power distribution engineered for heavy manufacturing plants with surge and load protection.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>HT/LT substations &amp; transformer yards</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>CPRI PCC, MCC &amp; APFC panels</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Cable trays, earthing &amp; LED high-bays</span></li>
                    </ul>
                </article>

                <!-- 5 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">5. Boiler Installation &amp; Steam Piping</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">IBR-compliant boiler room execution, thermal heaters, and insulated high-pressure steam distribution networks.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Steam &amp; thermic fluid boiler erection</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>IBR steam lines &amp; aluminum cladding</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Chimneys, PRV stations &amp; traps</span></li>
                    </ul>
                </article>

                <!-- 6 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">6. HVAC, Exhaust &amp; Ventilation</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Engineered airflow and temperature regulation to enhance worker comfort, safety, and sensitive production output.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>HVLS fans &amp; industrial air washers</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>GI ducting &amp; dust extraction blowers</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Cleanroom AHUs &amp; chilled water lines</span></li>
                    </ul>
                </article>

                <!-- 7 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">7. Machinery Erection &amp; Commissioning</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Precision mechanical rigging, foundation grouting, alignment, and utility tie-ins for rapid production startup.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Heavy crane unloading &amp; shifting</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Precision leveling &amp; anchor grouting</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Compressed air &amp; hydraulic hook-ups</span></li>
                    </ul>
                </article>

                <!-- 8 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">8. Firefighting &amp; Statutory Compliance</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Complete life-safety systems designed to meet state Fire Department, Factory Inspectorate, and Pollution Control norms.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Hydrant ring &amp; sprinkler networks</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Fire pump rooms &amp; alarm panels</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>NOC documentation &amp; safety audits</span></li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- ==========================================
         4. INDUSTRIES WE SERVE (3x2 GRID)
    =========================================== -->
    <section class="py-12 lg:py-16 bg-slate-bg border-y border-border-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">Sector Expertise</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">Industries We Serve</h2>
                <p class="text-slate-600 text-base leading-relaxed">Engineered structures tailored to the specific load, hygiene, ventilation, and compliance standards of your sector.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Automotive &amp; Auto Components</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Heavy crane-supported bays for stamping presses, CNC machining, paint shops, and automated assembly lines.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Pharma &amp; Chemical Plants</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">GMP-compliant manufacturing blocks with HVAC cleanrooms, epoxy flooring, and SS utility piping.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">FMCG &amp; Food Processing</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Hygienic PUF-insulated facilities with wash-down drains, cold storage chambers, and FSSAI-aligned layouts.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Warehousing &amp; Logistics Parks</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Clear-span steel warehouses featuring FM2 laser-screed floors, dock levelers, and NFPA fire sprinklers.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Textile &amp; Garment Units</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">High-humidity controlled sheds with wide column spacing for looms, dyeing lines, and bale storage.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Heavy Engineering &amp; Steel</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">High-headroom fabrication yards equipped for heavy gantry cranes, HT substations, and foundry ventilation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         5. 5-STAGE TURNKEY EXECUTION PROCESS
    =========================================== -->
    <section class="py-12 lg:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">Structured Delivery</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">5-Stage Turnkey Execution Process</h2>
                <p class="text-slate-600 text-base leading-relaxed">A predictable, milestone-driven workflow designed to keep your factory project strictly on budget and ahead of schedule.</p>
            </div>

            <div class="relative">
                <!-- Horizontal connector line on desktop -->
                <div class="hidden lg:block absolute top-6 left-10 right-10 h-0.5 bg-slate-200"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                    <!-- 01 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">01</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Consultation &amp; Site Survey</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Plot inspection, soil bearing capacity (SBC) review, local bylaws, and production workflow scoping.</p>
                    </div>
                    <!-- 02 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">02</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Engineering Design &amp; BOQ</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">GA drawings, STAAD.Pro structural calculations, MEP layouts, and a locked itemized BOQ.</p>
                    </div>
                    <!-- 03 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">03</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Fabrication &amp; Civil Work</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Parallel on-site foundation concreting and off-site PEB steel member fabrication to save weeks.</p>
                    </div>
                    <!-- 04 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">04</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">MEP, Utilities &amp; Machinery</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Roofing, electrical panels, fire lines, steam piping, HVAC, and machine grouting integration.</p>
                    </div>
                    <!-- 05 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-accent-green text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">05</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Testing, Audit &amp; Handover</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Load testing, hydro-testing, statutory safety audit, as-built drawings, and smooth commissioning.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         6. WHY CHOOSE BLINZONE (DEEP NAVY SECTION)
    =========================================== -->
    <section class="py-12 lg:py-16 bg-navy text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-300 mb-2">Enterprise Advantage</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-2.5">Why Choose Blinzone</h2>
                <p class="text-slate-300 text-base leading-relaxed">Trusted by industrial promoters, plant heads, and procurement teams who value engineering precision and zero hidden surprises.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">01</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Single-Point Accountability</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">One unified team manages civil, PEB steel, electrical, boilers, and fire safety—eliminating contractor delays.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">02</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Fixed Transparent BOQ</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Every material grade, tonnage, and rate is itemized upfront before mobilization with milestone-linked billing.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">03</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">In-House Engineering Team</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Qualified structural, civil, electrical, and mechanical engineers oversee daily QA/QC checks on site.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">04</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Quality &amp; Safety Standards</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Strict adherence to IS, IBR, and NBC norms with mandatory PPE protocols and third-party material testing.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">05</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Pan-India Mobilization</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Rapid deployment across Delhi NCR, UP, Haryana, Gujarat, Maharashtra, Rajasthan, and South India hubs.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">06</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Post-Handover AMC Support</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Dedicated ongoing support for annual maintenance contracts, roof waterproofing, boiler upkeep, and expansions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         7. TECHNICAL SPECIFICATIONS TABLE
    =========================================== -->
    <section class="py-12 lg:py-16 bg-slate-bg border-b border-border-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">Engineering Benchmarks</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">Technical Specifications</h2>
                <p class="text-slate-600 text-base leading-relaxed">Standard industrial material grades and regulatory design codes followed across our turnkey EPC projects.</p>
            </div>

            <div class="bg-white rounded-2xl border border-border-light shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[640px]">
                        <thead>
                            <tr class="bg-brand-blue text-white text-xs uppercase tracking-wider">
                                <th class="py-4 px-6 font-bold">Component / System</th>
                                <th class="py-4 px-6 font-bold">Material / Execution Standard</th>
                                <!-- <th class="py-4 px-6 font-bold">Design Code / Certification</th> -->
                            </tr>
                        </thead>
                        <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                            <tr class="bg-white hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Structural Steel</td>
                                <td class="py-4 px-6">Built-up welded H-sections, columns, rafters &amp; crane girders</td>
                                <!-- <td class="py-4 px-6 font-medium text-slate-600">IS 2062 Gr E250 / E350</td> -->
                            </tr>
                            <tr class="bg-slate-bg/70 hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Roofing &amp; Cladding</td>
                                <td class="py-4 px-6">High-tensile color-coated sheets or insulated PUF sandwich panels</td>
                                <!-- <td class="py-4 px-6 font-medium text-slate-600">PPGI / PPGL ASTM A653 / 0.50mm</td> -->
                            </tr>
                            <tr class="bg-white hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">RCC &amp; Flooring</td>
                                <td class="py-4 px-6">Heavy-duty industrial slab with hardener topping &amp; expansion joints</td>
                                <!-- <td class="py-4 px-6 font-medium text-slate-600">M25 / M30 FM2 Laser Screed</td> -->
                            </tr>
                            <tr class="bg-slate-bg/70 hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Electrical Systems</td>
                                <td class="py-4 px-6">CPRI PCC/MCC/APFC panels, FRLS armoured cables &amp; earthing</td>
                                <!-- <td class="py-4 px-6 font-medium text-slate-600">IS 732 / IEC 61439 HT/LT</td> -->
                            </tr>
                            <tr class="bg-white hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Boiler &amp; Steam Piping</td>
                                <td class="py-4 px-6">Seamless MS steam headers, PRV stations &amp; thermal insulation</td>
                                <!-- <td class="py-4 px-6 font-medium text-slate-600">IBR 1950 Certified</td> -->
                            </tr>
                            <tr class="bg-slate-bg/70 hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Fire &amp; Safety</td>
                                <td class="py-4 px-6">Hydrant ring, sprinklers, fire pump rooms &amp; addressable alarms</td>
                                <!-- <td class="py-4 px-6 font-medium text-slate-600">NBC Part-4 / NFPA</td> -->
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
                    <button type="button" class="faq-btn w-full px-6 py-4.5 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">What is the approximate cost per sq. ft. for factory construction?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">A standard PEB factory shed (civil foundation, steel frame, roofing, and flooring) typically costs ₹1,100 to ₹1,650 per sq. ft. Full turnkey plants including HT/LT electrical panels, firefighting, office blocks, and utilities generally range between ₹1,700 and ₹2,600+ per sq. ft. We issue a detailed BOQ quotation tailored to your exact span, crane load, and site conditions.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">What is the typical construction timeline?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">A 10,000–25,000 sq. ft. PEB industrial shed is typically completed within 3 to 5 months from foundation excavation to handover. Larger multi-bay units (50,000+ sq. ft.) or RCC multi-story plants with heavy utility setups generally take 6 to 12 months.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">Do you help with statutory approvals like Factory License and Fire NOC?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Yes. We provide complete GA drawings, structural stability certificates, fire safety layouts, and technical documentation aligned with state industrial authority norms (UPSIDA, HSIIDC, GIDC, MIDC) to facilitate smooth Factory License and Fire NOC approvals.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">Should I choose PEB or conventional RCC construction?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">PEB is ideal for wide clear-span manufacturing halls and warehouses due to faster erection, lower foundation loads, and easy future expansion. Conventional RCC works best for multi-story factories, cleanroom pharma blocks, or heavy chemical plants.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">Is Blinzone available Pan-India?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Yes, we execute factory construction and industrial EPC projects across India, including Delhi NCR, Uttar Pradesh, Haryana, Rajasthan, Uttarakhand, Gujarat, Maharashtra, Madhya Pradesh, Karnataka, Tamil Nadu, and Telangana.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">What structural warranties do you provide?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">All executed works carry a 12-month defect liability period covering workmanship, alignment, and roof leak-proofing, backed by manufacturer warranties of 1 to 10 years on roofing sheets, PUF panels, and electrical equipment.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 7 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">Can you integrate boiler installation and heavy machinery setup?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Yes. Alongside constructing the building shell, we handle IBR boiler installation, steam piping, compressed air networks, heavy crane rigging, precision foundation grouting, and electrical hook-ups so your plant is ready for trial runs.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 8 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">How are payment milestones structured?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Payments are tied strictly to verifiable physical progress milestones—typically a mobilization/design advance followed by stage-wise RA bills upon completion of foundation work, steel fabrication/erection, roofing, MEP installation, and final handover.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         9. MINIMALIST FOOTER (STRICTLY 2 COLUMNS)
    =========================================== -->
    <footer class="bg-navy text-white">
        <!-- Top CTA Strip -->
        <div class="border-b border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-blue-300 mb-1.5">Here to help</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Planning factory construction or facility work?</h2>
                </div>
                <a href="#enquiry-form" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white hover:bg-slate-100 text-navy font-bold text-sm shadow-sm transition whitespace-nowrap">
                    <span>Contact our team →</span>
                </a>
            </div>
        </div>

        <!-- Main Footer Body: Strictly 2 Columns -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-16">
                <!-- Column 1: Logo, Description & 4 Social Icons -->
                <div class="max-w-md">
                    <div class="inline-block bg-white px-3 py-1.5 rounded-md mb-5">
                        <img src="https://blinzone.com/logo/blinzone-logo.png" alt="Blinzone Services" class="h-8 w-auto object-contain">
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed mb-6">
                        Turnkey factory construction, PEB steel fabrication, electrical systems, boiler setup, and industrial facility engineering across India.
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

                <!-- Column 2: Get in Touch -->
                <div class="md:justify-self-end">
                    <h3 class="text-base font-bold text-white mb-4">Get in touch</h3>
                    <div class="space-y-3 text-sm text-slate-300">
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Email</span>
                            <a href="mailto:info@blinzone.com" class="hover:text-white transition">info@blinzone.com</a>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Call Us</span>
                            <a href="tel:+917011556425" class="hover:text-white transition">+91 70115 56425</a>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">WhatsApp</span>
                            <a href="https://wa.me/917011556425" target="_blank" rel="noopener noreferrer" class="hover:text-white transition">7011556425</a>
                        </div>
                        <div class="pt-1">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Address</span>
                            <p class="leading-relaxed">Greater Noida West, Gautam Budha Nagar, UP - 201009</p>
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
    <a href="https://wa.me/917011556425?text=Hello%20Blinzone%2C%20I%20have%20a%20Factory%20Construction%20enquiry."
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

            // 2. Form Validation & Feedback Toast
            const form = document.getElementById('project-form');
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
                const city = document.getElementById('city').value.trim();
                const projectType = document.getElementById('projectType').value;
                const userAnswer = parseInt(captchaInput.value, 10);

                if (!fullName || !email || !mobile || !state || !city || !projectType) {
                    showFeedback('Please fill in all required fields marked with *.', false);
                    return;
                }
                if (isNaN(userAnswer) || userAnswer !== expectedAnswer) {
                    showFeedback('Incorrect captcha answer. Please try again.', false);
                    generateCaptcha();
                    return;
                }

                showFeedback('Thank you! Your project enquiry has been received. Our EPC team will contact you within 24 hours.', true);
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