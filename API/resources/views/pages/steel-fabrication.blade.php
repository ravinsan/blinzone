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
                        navy: '#0F172A',
                        'navy-light': '#1E293B',
                        'brand-blue': '#1D4ED8',
                        'brand-blue-hover': '#2563EB',
                        'slate-bg': '#F8FAFC',
                        'slate-muted': '#F1F5F9',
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
                linear-gradient(to right, rgba(15, 23, 42, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15, 23, 42, 0.04) 1px, transparent 1px);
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
                    <!-- Eyebrow Badge -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-200/80 text-brand-blue text-xs font-bold tracking-wider uppercase mb-5">
                        <span class="w-2 h-2 rounded-full bg-accent-green animate-pulse"></span>
                        <span>Industrial &amp; Heavy Structural Fabrication</span>
                    </div>

                    <!-- Headline -->
                    <h1 class="text-3xl sm:text-5xl lg:text-[46px] font-extrabold text-navy tracking-tight leading-[1.12] mb-4">
                        Precision <span class="text-brand-blue">Steel &amp; Iron Fabrication</span> Services
                    </h1>

                    <!-- Compelling Value Proposition -->
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mb-6">
                        End-to-end structural steel fabrication, industrial sheds, mezzanine floors, custom MS/SS assemblies, and on-site crane erection engineered for factories, warehouses, and commercial projects across Delhi NCR (Ghaziabad, Noida, Greater Noida, Faridabad, Delhi) and Pan-India.
                    </p>

                    <!-- Action Buttons: WhatsApp + Call -->
                    <div class="flex flex-wrap items-center gap-3.5 mb-7">
                        <a href="https://wa.me/917011556425?text=Hello%20Blinzone%2C%20I%20need%20a%20quote%20for%20Steel%20%26%20Iron%20Fabrication." target="_blank" rel="noopener noreferrer"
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
                            <span>+91 70115 56425</span>
                        </a>
                    </div>

                    <!-- 4 Trust Stat Badges -->
                    <div class="grid grid-cols-2 gap-3 sm:gap-3.5 max-w-xl mb-6">
                        <div class="bg-white rounded-xl p-3.5 border border-border-light shadow-sm flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-accent-green flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-base sm:text-lg font-extrabold text-navy leading-tight">100%</p>
                                <p class="text-xs text-slate-500 font-medium">Quality Tested</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl p-3.5 border border-border-light shadow-sm flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-base sm:text-lg font-extrabold text-navy leading-tight">On-Time</p>
                                <p class="text-xs text-slate-500 font-medium">Delivery</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl p-3.5 border border-border-light shadow-sm flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-base sm:text-lg font-extrabold text-navy leading-tight">500+</p>
                                <p class="text-xs text-slate-500 font-medium">Projects Done</p>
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
                                <p class="text-base sm:text-lg font-extrabold text-navy leading-tight">Pan-India</p>
                                <p class="text-xs text-slate-500 font-medium">Service</p>
                            </div>
                        </div>
                    </div>

                    <!-- Inline SVG Steel Truss / PEB Frame Blueprint Schematic -->
                    <div class="hidden sm:block max-w-xl bg-navy rounded-2xl p-5 border border-navy-light shadow-md overflow-hidden relative">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[11px] font-bold uppercase tracking-widest text-blue-300">Structural Steel Truss &amp; PEB Portal Frame</span>
                            <span class="text-[11px] font-semibold text-emerald-400">● CAD Shop-Drawing Ready</span>
                        </div>
                        <svg viewBox="0 0 560 118" class="w-full h-auto" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Ground Foundation Line -->
                            <path d="M10 98H550" stroke="#475569" stroke-width="1.5"/>
                            <!-- Anchor Base Plates -->
                            <rect x="44" y="92" width="32" height="6" fill="#64748B"/>
                            <rect x="264" y="92" width="32" height="6" fill="#64748B"/>
                            <rect x="484" y="92" width="32" height="6" fill="#64748B"/>
                            <!-- Main Columns -->
                            <rect x="55" y="42" width="10" height="50" stroke="#60A5FA" stroke-width="1.8" fill="rgba(59,130,246,0.2)"/>
                            <rect x="275" y="42" width="10" height="50" stroke="#60A5FA" stroke-width="1.8" fill="rgba(59,130,246,0.2)"/>
                            <rect x="495" y="42" width="10" height="50" stroke="#60A5FA" stroke-width="1.8" fill="rgba(59,130,246,0.2)"/>
                            <!-- Mezzanine Beam -->
                            <line x1="65" y1="68" x2="275" y2="68" stroke="#10B981" stroke-width="2.5"/>
                            <line x1="285" y1="68" x2="495" y2="68" stroke="#10B981" stroke-width="1.5" stroke-dasharray="4 3"/>
                            <!-- Portal Frame Roof Truss -->
                            <path d="M55 42L280 14L505 42" stroke="#60A5FA" stroke-width="2.2"/>
                            <path d="M60 42H500" stroke="#93C5FD" stroke-width="1.5"/>
                            <!-- Diagonal Truss Bracing -->
                            <path d="M110 42L110 35L165 42L165 28L220 42L220 21L280 42L340 21L340 42L395 28L395 42L450 35L450 42" stroke="#93C5FD" stroke-width="1.2"/>
                            <!-- Ridge Highlight -->
                            <circle cx="280" cy="14" r="3.5" fill="#FBBF24"/>
                            <!-- Labels -->
                            <text x="40" y="112" fill="#94A3B8" font-size="9" font-family="Plus Jakarta Sans, sans-serif">I-BEAM COL</text>
                            <text x="128" y="112" fill="#34D399" font-size="9" font-family="Plus Jakarta Sans, sans-serif">MEZZANINE DECK</text>
                            <text x="255" y="112" fill="#60A5FA" font-size="9" font-family="Plus Jakarta Sans, sans-serif">ROOF TRUSS</text>
                            <text x="458" y="112" fill="#94A3B8" font-size="9" font-family="Plus Jakarta Sans, sans-serif">PORTAL BAY</text>
                        </svg>
                    </div>
                </div>

                <!-- RIGHT COLUMN (5/12): ENQUIRY FORM CARD -->
                <div class="lg:col-span-5 scroll-mt-20">
                    <div id="enquiry-form">
                        @include('partials.consultation-form', ['serviceId' => 20261])
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================
         3. END-TO-END SCOPE (8 EQUAL-HEIGHT CARDS)
    =========================================== -->
    <section id="services-scope" class="py-12 lg:py-16 bg-white scroll-mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">End-to-End Fabrication Scope</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">What We Fabricate &amp; Deliver</h2>
                <p class="text-slate-600 text-base leading-relaxed">Complete workshop fabrication and on-site erection capabilities tailored for industrial plants, logistics warehouses, and heavy engineering units.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
                <!-- 1 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">Heavy Structural Steel</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Columns, beams, trusses, and rafters engineered for factories, warehouses, and heavy-duty industrial spans.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Built-up I-beams &amp; box columns</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Long-span roof trusses &amp; rafters</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Base plates &amp; crane gantry girders</span></li>
                    </ul>
                </article>

                <!-- 2 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-accent-green flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">Mezzanine Floors &amp; Platforms</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Multi-tier industrial storage decks and operator walkways built to maximize vertical floor utilization safely.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>High-load deck slab &amp; chequered plates</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Machinery access &amp; maintenance platforms</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Bolted modular expansion-ready designs</span></li>
                    </ul>
                </article>

                <!-- 3 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-navy flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-6 9 6v10a1 1 0 01-1 1H4a1 1 0 01-1-1V10z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">Industrial Sheds &amp; Roofing Frames</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Complete PEB and conventional MS portal frames, purlins, and wind bracings for durable industrial enclosures.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Primary PEB &amp; conventional MS frames</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Z/C purlins, sag rods &amp; tie beams</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Cross wind bracing &amp; canopy extensions</span></li>
                    </ul>
                </article>

                <!-- 4 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">Custom MS &amp; SS Fabrication</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Tailored industrial process assemblies fabricated to exact drawings including hoppers, chutes, tanks, and skids.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Storage tanks, bins, hoppers &amp; chutes</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Heavy equipment skids &amp; base frames</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Machine guards, ducts &amp; conveyor frames</span></li>
                    </ul>
                </article>

                <!-- 5 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">Staircases, Handrails &amp; Catwalks</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Safe vertical and elevated access systems featuring safety cages, ladders, and anti-slip industrial gratings.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>MS/SS fire-escape &amp; spiral staircases</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Monkey ladders with safety cages</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Industrial catwalks &amp; electro-forged gratings</span></li>
                    </ul>
                </article>

                <!-- 6 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">Gates, Grills &amp; Perimeter Fencing</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Heavy-duty sliding factory gates, security grills, and perimeter fencing built for high-traffic industrial campuses.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Motorized &amp; manual sliding gates</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Security window grills &amp; partition cages</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Boundary wall fencing &amp; entry portals</span></li>
                    </ul>
                </article>

                <!-- 7 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">Welding, Cutting &amp; Bending</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Precision shop-floor metalworking using CNC plasma cutting, gas cutting, press bending, and certified welding.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>CNC plasma &amp; oxy-fuel profile cutting</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>MIG, TIG &amp; ARC certified welding</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Sheet shearing, rolling &amp; plate bending</span></li>
                    </ul>
                </article>

                <!-- 8 -->
                <article class="flex flex-col h-full bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md hover:border-brand-blue/30 transition">
                    <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-5 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2">Erection, Retrofitting &amp; Repair</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">Safe on-site crane erection, structural strengthening, bay extensions, and corrosion repair for existing plants.</p>
                    <ul class="mt-auto pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-700 font-medium">
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Crane-assisted alignment &amp; bolting</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Column jacketing &amp; load strengthening</span></li>
                        <li class="flex items-start gap-2"><span class="text-accent-green font-bold">✓</span><span>Rust rectification &amp; re-painting works</span></li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- ==========================================
         4. MATERIALS & STEEL GRADES (6 CARDS)
    =========================================== -->
    <section class="py-12 lg:py-16 bg-slate-bg border-y border-border-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">Raw Material Expertise</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">Materials &amp; Steel Grades We Work With</h2>
                <p class="text-slate-600 text-base leading-relaxed">We source and fabricate with certified structural and industrial-grade metals suited to your load, corrosion, and environmental needs.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Mild Steel (MS) Structural Sections</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">I-beams, H-beams, angles, channels, flats, and plates for factory sheds, mezzanine decks, and heavy frames.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Stainless Steel (SS 304 / SS 316)</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Corrosion-resistant stainless fabrication for food, pharma, chemical processing units, handrails, and tanks.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Hot-Rolled &amp; Cold-Rolled Sheets/Plates</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Precision HR/CR plates for built-up girders, gussets, base plates, hoppers, chutes, and enclosures.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Hollow Sections (RHS, SHS &amp; Pipes)</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Square, rectangular, and circular steel tubes for clean architectural trusses, canopies, gates, and railings.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Galvanized Iron (GI) &amp; Chequered Plates</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Zinc-coated GI components and anti-slip diamond/teardrop chequered plates for outdoor decks and stair treads.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 lg:p-6 border border-border-light shadow-sm hover:shadow-md transition">
                    <h3 class="text-base font-bold text-navy mb-2">Alloy &amp; Abrasion-Resistant Plates</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">High-wear steel liners for material handling chutes, crusher hoppers, cement plants, and heavy mining equipment.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         5. 5-STAGE FABRICATION & ERECTION PROCESS
    =========================================== -->
    <section class="py-12 lg:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">Turnkey Execution</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">5-Stage Fabrication &amp; Erection Process</h2>
                <p class="text-slate-600 text-base leading-relaxed">A structured workflow from shop drawing approval to safe on-site crane erection and final quality handover.</p>
            </div>

            <div class="relative">
                <!-- Connector line on desktop -->
                <div class="hidden lg:block absolute top-6 left-10 right-10 h-0.5 bg-slate-200"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                    <!-- 01 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">01</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Site Visit &amp; Drawing Review</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Measurement survey, structural load discussion, and review of architectural or CAD drawings.</p>
                    </div>
                    <!-- 02 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">02</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Material Selection &amp; Estimation</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Grade specification, BOQ takeoff, transparent per-kg or lump-sum quote, and schedule lock.</p>
                    </div>
                    <!-- 03 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">03</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Workshop Fabrication &amp; Welding</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">CNC cutting, jig fit-up, MIG/TIG/ARC welding, drilling, and dimensional quality verification.</p>
                    </div>
                    <!-- 04 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-navy text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">04</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">Blasting, Priming &amp; Finishing</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Surface preparation, red-oxide or epoxy zinc primer, PU topcoat, or hot-dip galvanizing.</p>
                    </div>
                    <!-- 05 -->
                    <div class="relative bg-slate-bg lg:bg-transparent p-5 lg:p-0 rounded-2xl border border-border-light lg:border-0">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-accent-green text-white font-extrabold text-sm flex items-center justify-center shadow-sm mb-4">05</div>
                        <h3 class="text-base font-bold text-navy mb-1.5">On-Site Erection &amp; Handover</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Safe transport, crane erection, torque bolting, alignment check, touch-up paint, and handover.</p>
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
                <p class="text-xs font-bold uppercase tracking-wider text-blue-300 mb-2">Industrial Trust</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-2.5">Why Choose Blinzone</h2>
                <p class="text-slate-300 text-base leading-relaxed">Engineered steel fabrication backed by certified manpower, transparent costing, and disciplined site execution.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">01</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Certified Welders &amp; Fabricators</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Experienced fitters, riggers, and welders skilled in structural steel, heavy frames, and MS/SS assemblies.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">02</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Precision CAD / Shop Drawings</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Detailed fabrication drawings, cutting plans, and bolt layouts to eliminate costly on-site rework.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">03</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Transparent Per-Kg / Lump-Sum Pricing</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Clear, itemized commercial proposals with zero hidden charges on fabrication, coatings, or erection.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">04</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Strict Safety &amp; Quality Checks</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Dimensional checks, weld visual inspections, coating thickness verification, and full PPE site compliance.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">05</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Rapid Turnaround &amp; On-Site Erection</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">Streamlined workshop scheduling paired with mobile rigging and crane erection crews for faster delivery.</p>
                </div>
                <div class="rounded-2xl p-5 lg:p-6 bg-white/5 border border-white/15 hover:bg-white/10 transition">
                    <span class="text-xs font-extrabold text-emerald-400 tracking-wider">06</span>
                    <h3 class="text-lg font-bold mt-2 mb-2">Single-Point Pan-India Coordination</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">One dedicated project manager handling materials, fabrication, logistics, and final handover nationwide.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         7. TECHNICAL QUALITY & FINISHING BENCHMARKS (2 COLUMNS ONLY)
    =========================================== -->
    <section class="py-12 lg:py-16 bg-slate-bg border-b border-border-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-8 lg:mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-blue mb-2">Quality Assurance</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight mb-2.5">Technical Quality &amp; Finishing Benchmarks</h2>
                <p class="text-slate-600 text-base leading-relaxed">Every fabricated component undergoes strict shop-floor inspection and protective finishing before dispatch to your site.</p>
            </div>

            <div class="bg-white rounded-2xl border border-border-light shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[540px]">
                        <thead>
                            <tr class="bg-brand-blue text-white text-xs uppercase tracking-wider">
                                <th class="w-1/3 py-4 px-6 font-bold">Category / Parameter</th>
                                <th class="w-2/3 py-4 px-6 font-bold">Specifications &amp; Quality Benchmarks</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                            <tr class="bg-white hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Welding Process</td>
                                <td class="py-4 px-6">Certified MIG, TIG &amp; ARC welding with full penetration checks on primary load-bearing joints</td>
                            </tr>
                            <tr class="bg-slate-bg/70 hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Surface Preparation</td>
                                <td class="py-4 px-6">Power-tool wire brushing, degreasing, or abrasive grit/shot blasting prior to primer application</td>
                            </tr>
                            <tr class="bg-white hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Anti-Corrosion Coating</td>
                                <td class="py-4 px-6">Zinc-rich epoxy primer, red-oxide primer, synthetic enamel, PU topcoat, or hot-dip galvanizing</td>
                            </tr>
                            <tr class="bg-slate-bg/70 hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Material Grades</td>
                                <td class="py-4 px-6">Verified Mild Steel (MS), SS 304 / SS 316, GI sheets, hollow sections (RHS/SHS), and HR/CR plates</td>
                            </tr>
                            <tr class="bg-white hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Dimensional Tolerance</td>
                                <td class="py-4 px-6">Precision jig fit-up, plumbness verification, and CNC-cut hole alignment for smooth bolted erection</td>
                            </tr>
                            <tr class="bg-slate-bg/70 hover:bg-blue-50/30 transition">
                                <td class="py-4 px-6 font-bold text-navy">Load &amp; Safety Testing</td>
                                <td class="py-4 px-6">Visual &amp; weld quality checks, high-tensile bolt torque verification, and stability audit at handover</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         8. 8-QUESTION B2B FAQ ACCORDION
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
                        <span class="font-bold text-navy text-sm sm:text-base">How is steel fabrication priced — per kg or lump sum?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">We offer both flexible pricing models. Heavy structural steel and sheds are typically quoted on a per-kg or per-metric-ton basis (fabrication + material + coating + erection), while custom assemblies like staircases, gates, hoppers, and retrofit jobs can be quoted as a fixed lump sum.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">What are the typical fabrication and erection timelines?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Smaller custom fabrication works (gates, platforms, staircases) generally take 7 to 14 days. Medium-to-large industrial sheds and mezzanine floors typically require 3 to 8 weeks from drawing approval to final on-site erection, depending on total tonnage and coating specs.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">Do you provide on-site erection across Delhi NCR &amp; India?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Yes. We regularly execute on-site crane erection and bolting across Ghaziabad, Noida, Greater Noida, Faridabad, Gurugram, and Delhi NCR, as well as major industrial zones across Uttar Pradesh, Haryana, Rajasthan, Uttarakhand, Gujarat, Maharashtra, and Pan-India.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">Can you help with CAD drawings and structural design support?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Yes. If you already have drawings, we can work directly from them. If you only have rough site dimensions or load requirements, our engineering team prepares detailed CAD/shop drawings and BOQ takeoffs for your approval prior to cutting steel.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">What is the difference between MS and SS fabrication for my project?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Mild Steel (MS) is cost-effective, strong, and ideal for heavy structural sheds, mezzanine decks, and machinery frames when paired with proper primer and paint. Stainless Steel (SS 304 / SS 316) offers superior corrosion resistance and hygiene for food, pharma, chemical, and wet-area applications.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">What painting, coating, and galvanizing options do you offer?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Depending on whether the structure is indoor or exposed to harsh weather, we offer red-oxide primer, synthetic enamel, zinc-rich epoxy primer, polyurethane (PU) industrial topcoats, and hot-dip galvanizing for maximum rust protection.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 7 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">Do you provide a warranty on fabrication workmanship?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Yes. We stand behind the structural integrity of our welds, joints, and erection workmanship with a standard warranty defined clearly in the project contract, along with post-handover support for any future expansions or modifications.</p>
                        </div>
                    </div>
                </div>

                <!-- FAQ 8 -->
                <div class="faq-item rounded-2xl border border-border-light bg-white overflow-hidden" data-open="false">
                    <button type="button" class="faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-slate-bg transition">
                        <span class="font-bold text-navy text-sm sm:text-base">What are your standard payment terms for fabrication projects?</span>
                        <svg class="faq-chevron w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-5 text-sm text-slate-600 leading-relaxed">Payments are typically milestone-based: a mobilization advance upon purchase order confirmation for raw material procurement, progressive billing upon workshop completion/dispatch, and the final balance upon successful on-site erection and handover.</p>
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
                    <p class="text-xs font-bold uppercase tracking-widest text-blue-300 mb-1.5">Industrial Fabrication Desk</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Need Heavy Structural Steel Fabrication?</h2>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="#enquiry-form" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-white hover:bg-slate-100 text-navy font-bold text-sm shadow-sm transition whitespace-nowrap">
                        Request Free Estimate
                    </a>
                    <a href="https://wa.me/917011556425?text=Hello%20Blinzone%2C%20I%20need%20an%20estimate%20for%20Steel%20%26%20Iron%20Fabrication." target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-accent-green hover:bg-green-700 text-white font-bold text-sm shadow-sm transition whitespace-nowrap">
                        <span>WhatsApp Us</span>
                    </a>
                </div>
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
                        Precision structural steel fabrication, industrial sheds, mezzanine floors, custom MS/SS assemblies, and on-site crane erection delivered through our Pan-India online service network.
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

                <!-- Column 2: Get in Touch (NO Street Address) -->
                <div class="md:justify-self-end">
                    <h3 class="text-base font-bold text-white mb-4">Get in Touch</h3>
                    <div class="space-y-3 text-sm text-slate-300">
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Email</span>
                            <a href="mailto:info@blinzone.com" class="hover:text-white transition">info@blinzone.com</a>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Call</span>
                            <a href="tel:+917011556425" class="hover:text-white transition">+91 70115 56425</a>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">WhatsApp</span>
                            <a href="https://wa.me/917011556425" target="_blank" rel="noopener noreferrer" class="hover:text-white transition">+91 70115 56425</a>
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
    <a href="https://wa.me/917011556425?text=Hello%20Blinzone%2C%20I%20have%20a%20Steel%20%26%20Iron%20Fabrication%20enquiry."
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
            // Smooth FAQ Accordion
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