@extends('layouts.app')

@section('content')
@php
    $promises = [
        [
            'english' => 'Work planned around your requirements',
            'hindi' => 'आपकी ज़रूरतों के अनुसार काम की योजना',
        ],
        [
            'english' => 'Clear scope and communication',
            'hindi' => 'काम और बातचीत में स्पष्टता',
        ],
        [
            'english' => 'Support from setup to ongoing work',
            'hindi' => 'सेटअप से नियमित काम तक सहयोग',
        ],
    ];
@endphp

<div class="bg-white text-[lab(11_5.92_-30.18)]">
    @php
        $heroSlides = [
            [
                'image' => asset('hero/peb-factory-construction.jpg'),
                'alt' => 'Pre-Engineered Building steel factory and warehouse construction site in India',
                'shortLabel' => 'PEB Factory',
                'tag' => 'PEB Factory & Warehouse Construction',
            ],
            [
                'image' => asset('hero/steel-fabrication-welding.jpg'),
                'alt' => 'Heavy structural steel fabrication and welding inside an industrial workshop',
                'shortLabel' => 'Fabrication',
                'tag' => 'Structural Steel & Welding Work',
            ],
            [
                'image' => asset('hero/electrical-switchgear-panels.jpg'),
                'alt' => 'Industrial LT/HT electrical switchgear and power distribution control room',
                'shortLabel' => 'Electrical',
                'tag' => 'LT/HT Electrical & Power Systems',
            ],
            [
                'image' => asset('hero/industrial-piping-machinery.jpg'),
                'alt' => 'Stainless steel process piping, boiler, and industrial machinery installation',
                'shortLabel' => 'Piping',
                'tag' => 'Process Piping & Machinery Setup',
            ],
        ];
    @endphp

    {{-- Hero Section --}}
    <section
        data-hero-carousel
        aria-label="Featured Blinzone industrial projects"
        class="relative isolate overflow-hidden border-b border-zinc-200 bg-slate-900"
    >
        {{-- Auto-scrolling Full-Clarity Background Carousel --}}
        <div aria-hidden="true" class="absolute inset-0 -z-10 overflow-hidden">
            <div data-hero-track class="flex h-full w-full will-change-transform transition-transform duration-700 ease-out motion-reduce:transition-none">
                @foreach($heroSlides as $index => $slide)
                    <div data-hero-slide class="relative h-full w-full shrink-0">
                        <img
                            src="{{ $slide['image'] }}"
                            alt="{{ $slide['alt'] }}"
                            loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                            decoding="async"
                            @if($index === 0) fetchpriority="high" @endif
                            class="h-full w-full object-cover object-center"
                        >
                    </div>
                @endforeach
            </div>

            {{-- Subtle bottom gradient only for minimal legibility --}}
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/25 to-transparent"></div>
        </div>

        <div class="relative mx-auto flex min-h-[340px] max-w-7xl flex-col justify-end px-3 pb-4 pt-16 sm:min-h-[420px] sm:px-6 sm:pb-6 sm:pt-24 lg:min-h-[470px] lg:px-8 lg:pt-28">
            <div class="flex flex-col gap-3.5 lg:flex-row lg:items-end lg:justify-between">
                {{-- Ultra-Transparent Brand Glass Card --}}
                <div class="mx-auto w-full max-w-md rounded-2xl border border-white/30 bg-black/15 p-3.5 text-white backdrop-blur-[3px] sm:max-w-lg sm:p-5 lg:mx-0">
                    <p class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-white/90 drop-shadow-[0_1px_2px_rgba(0,0,0,0.65)] sm:text-xs">
                        <span class="h-1.5 w-1.5 rounded-full bg-orange-400"></span>
                        <span><span class="text-orange-400">{{ config('blinzone.name') }}</span> &middot; Industrial Marketplace</span>
                    </p>

                    <h1 class="mt-1.5 text-lg font-bold leading-snug tracking-tight text-white drop-shadow-[0_1px_3px_rgba(0,0,0,0.7)] sm:text-2xl lg:text-[1.75rem]">
                        Factory projects, <span class="text-orange-400">from build to operations.</span>
                    </h1>

                    @if(!empty($categoryNames))
                        <div
                            data-rotating-names
                            data-items="{{ json_encode(array_values($categoryNames), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}"
                            class="mt-2"
                        >
                            <span
                                data-rotating-label
                                class="inline-flex h-7 max-w-full items-center truncate rounded-md border border-white/75 border-l-4 border-l-orange-500 bg-white/80 px-2.5 text-xs font-extrabold tracking-wide text-[lab(10_7.05_-29.47)] shadow-xs backdrop-blur-[2px] transition-all duration-300 ease-out motion-reduce:transition-none sm:h-8 sm:text-sm lg:text-base translate-y-0 opacity-100"
                            >{{ $categoryNames[0] }}</span>
                        </div>
                    @endif

                    <p class="mt-1.5 text-xs leading-5 text-white/95 drop-shadow-[0_1px_2px_rgba(0,0,0,0.65)] sm:text-sm">
                        Connect with industrial contractors for setup, fabrication, equipment installation, and plant work.
                    </p>

                    <div class="mt-3 flex flex-wrap items-center gap-2 sm:mt-3.5">
                        <a
                            href="{{ route('contact') }}"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-white/25 bg-[lab(10_7.05_-29.47)] px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:border-orange-400 hover:bg-orange-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:px-4 sm:text-sm"
                        >
                            Discuss Your Project
                            <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                        <a
                            href="{{ route('services.index') }}"
                            class="inline-flex items-center rounded-lg border border-white/45 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white backdrop-blur-[2px] transition hover:bg-white/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:px-4 sm:text-sm"
                        >
                            Explore Services
                        </a>
                    </div>
                </div>

                {{-- Minimal Transparent Carousel Controls (centered on mobile/tablet, arrows hidden on mobile) --}}
                <div class="flex max-w-full flex-col items-center gap-2 lg:items-end">
                    <span
                        data-hero-caption
                        class="inline-flex max-w-full items-center truncate rounded-full border border-white/30 bg-black/15 px-3 py-1 text-[11px] font-medium text-white drop-shadow-[0_1px_2px_rgba(0,0,0,0.65)] backdrop-blur-[3px] sm:text-xs"
                    >{{ $heroSlides[0]['tag'] }}</span>

                    <div class="flex max-w-full items-center justify-center gap-1 rounded-full border border-white/30 bg-black/15 p-1 backdrop-blur-[3px]">
                        <div class="flex max-w-full flex-nowrap items-center justify-center gap-0.5 overflow-x-auto sm:gap-1" role="tablist" aria-label="Choose project slide">
                            @foreach($heroSlides as $index => $slide)
                                <button
                                    type="button"
                                    role="tab"
                                    data-hero-dot="{{ $index }}"
                                    data-slide-tag="{{ $slide['tag'] }}"
                                    aria-label="Show slide {{ $index + 1 }}: {{ $slide['tag'] }}"
                                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                    class="cursor-pointer whitespace-nowrap rounded-full px-2 py-1 text-[10px] font-medium transition-colors sm:px-2.5 sm:text-xs {{ $index === 0 ? 'bg-[lab(10_7.05_-29.47)] text-white' : 'text-white/90 hover:bg-white/15' }}"
                                >
                                    {{ $slide['shortLabel'] }}
                                </button>
                            @endforeach
                        </div>

                        <div class="hidden items-center gap-1 border-l border-white/25 pl-1.5 sm:flex">
                            <button
                                type="button"
                                data-hero-prev
                                aria-label="Previous project image"
                                class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-white transition hover:bg-white/15"
                            >
                                <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M15 18l-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                            <button
                                type="button"
                                data-hero-next
                                aria-label="Next project image"
                                class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-white transition hover:bg-white/15"
                            >
                                <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M9 18l6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Trust Promise Section --}}
    <section aria-labelledby="trust-promise-heading" class="border-y border-blue-100 bg-blue-50/60">
        <div class="mx-auto grid max-w-7xl gap-5 px-4 py-6 sm:px-6 md:grid-cols-[0.8fr_2fr] md:items-center lg:px-8">
            <div>
                <h2 id="trust-promise-heading" class="text-lg font-extrabold tracking-tight text-indigo-950 sm:text-xl">
                    Factory Projects, Coordinated
                </h2>
                <p class="mt-1 text-sm font-medium text-blue-800">
                    आपका भरोसा, हमारी जिम्मेदारी
                </p>
            </div>

            <ul class="grid gap-2 sm:grid-cols-3 sm:gap-3">
                @foreach($promises as $promise)
                    <li class="flex items-start gap-2.5 rounded-lg bg-white/80 px-3 py-2.5 shadow-sm">
                        <span aria-hidden="true" class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700">
                            ✓
                        </span>
                        <span>
                            <span class="block text-sm font-semibold text-[lab(11_5.92_-30.18)]">
                                {{ $promise['english'] }}
                            </span>
                            <span class="mt-0.5 block text-xs text-zinc-600">
                                {{ $promise['hindi'] }}
                            </span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Service Category Rails --}}
    <section aria-label="Factory and industrial services by category" class="space-y-10 pb-8 pt-8 sm:space-y-12 sm:pb-10 sm:pt-10">
        @forelse($categoryRails as $category)
            <section class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-5 flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-extrabold tracking-tight text-[lab(11_5.92_-30.18)] sm:text-2xl">
                            {{ $category->name }}
                        </h2>
                        @php
                            $categoryDescription = trim((string) ($category->description ?? ''));
                        @endphp
                        <p class="mt-1 text-sm text-zinc-500">
                            {{ $categoryDescription !== '' ? $categoryDescription : 'Explore ' . mb_strtolower($category->name) . ' providers for factory construction, facility setup, and ongoing industrial work.' }}
                        </p>
                    </div>
                    <a
                        href="{{ route('services.index', ['category' => $category->slug]) }}#services-top"
                        aria-label="See all {{ $category->name }} services"
                        class="shrink-0 pb-1 text-sm font-semibold text-blue-700 transition hover:text-blue-900 sm:text-base"
                    >
                        See all
                    </a>
                </div>
                <ul aria-label="{{ $category->name }} factory and industrial services" class="flex snap-x snap-mandatory gap-4 overflow-x-auto pb-4">
                    @foreach($category->services as $service)
                        <li class="w-[calc(50%-8px)] shrink-0 snap-start sm:w-[calc(33.333%-10.67px)] lg:w-[calc(20%-12.8px)]">
                            @include('partials.service-card', ['service' => $service])
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <p class="mx-auto max-w-7xl px-4 text-sm text-zinc-500 sm:px-6 lg:px-8">
                Explore our factory construction and industrial services.
            </p>
        @endforelse
    </section>

    {{-- Explore Factory Services by Category Grid --}}
    <section aria-labelledby="popular-categories-heading" class="bg-blue-50/50 pb-8 pt-14 sm:pb-10 sm:pt-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-[lab(61_59.09_70.31)]">
                    Factory &amp; Industrial Work
                </p>
                <h2 id="popular-categories-heading" class="mt-2 text-2xl font-extrabold tracking-tight text-[lab(11_5.92_-30.18)] sm:text-3xl">
                    Explore Factory Services by Category
                </h2>
                <p class="mt-2 text-sm leading-6 text-zinc-600 sm:text-base">
                    Explore providers for factory construction, facility setup,
                    equipment installation, and ongoing industrial work.
                </p>
            </div>

            <ul class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4">
                @foreach($categories as $category)
                    <li>
                        <a
                            href="{{ route('services.index', ['category' => $category->slug]) }}#services-top"
                            class="group relative block aspect-[1.35] overflow-hidden rounded-xl border border-white bg-gradient-to-br from-blue-100 to-indigo-200 shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            @if(!empty($category->image))
                                <img
                                    src="{{ $category->image }}"
                                    alt=""
                                    loading="lazy"
                                    class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                >
                            @endif
                            <span aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-indigo-950/85 via-indigo-950/15 to-transparent"></span>
                            <span class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-2 p-3 text-left text-white sm:p-4">
                                <span>
                                    <span class="block text-sm font-bold sm:text-base">
                                        {{ $category->name }}
                                    </span>
                                    <span class="mt-1 block text-xs text-white/80">
                                        {{ $category->serviceCount }} {{ $category->serviceCount === 1 ? 'service' : 'services' }}
                                    </span>
                                </span>
                                <svg aria-hidden="true" class="mb-1 h-4 w-4 shrink-0 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Feature Highlights Section --}}
    <section class="border-t border-blue-100 bg-white pb-8 pt-8 sm:pb-10 sm:pt-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[lab(11_5.92_-30.18)]">
                    Why Choose Blinzone
                </h2>
                <p class="mt-2 text-sm text-zinc-500">
                    Find project partners for factory development and the work needed
                    to keep industrial facilities operating.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="rounded-2xl border border-blue-100 bg-white p-8 shadow-[0_10px_35px_rgba(15,23,42,0.04)] transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 mb-5">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[lab(11_5.92_-30.18)]">
                        Find the Right Project Partners
                    </h3>
                    <p class="mt-2 text-sm text-zinc-600 leading-relaxed">
                        Explore industrial contractors and service providers for factory construction, facility setup, installation, and maintenance.
                    </p>
                </div>

                <div class="rounded-2xl border border-blue-100 bg-white p-8 shadow-[0_10px_35px_rgba(15,23,42,0.04)] transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 mb-5">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[lab(11_5.92_-30.18)]">
                        Plan Scope and Costs
                    </h3>
                    <p class="mt-2 text-sm text-zinc-600 leading-relaxed">
                        Share your project requirements and discuss scope, timelines, and pricing directly with prospective providers.
                    </p>
                </div>

                <div class="rounded-2xl border border-blue-100 bg-white p-8 shadow-[0_10px_35px_rgba(15,23,42,0.04)] transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 mb-5">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[lab(11_5.92_-30.18)]">
                        Support Across Factory Work
                    </h3>
                    <p class="mt-2 text-sm text-zinc-600 leading-relaxed">
                        Find partners for new factory projects as well as equipment, facility, repair, and ongoing operational needs.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Working Process Section --}}
    <section aria-labelledby="working-process-heading" class="bg-[lab(10_7.05_-29.47)] pb-14 pt-8 sm:pb-16 sm:pt-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto mb-9 max-w-2xl text-center sm:mb-12">
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-blue-200">
                    From Requirements to Project Plan
                </p>
                <h2 id="working-process-heading" class="mt-2 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                    A Clearer Way to Plan Factory Work
                </h2>
                <p class="mt-2 text-sm leading-6 text-blue-100 sm:text-base">
                    Share your requirements, connect with providers, and discuss the
                    next steps for your factory project.
                </p>
            </div>

            <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <li class="rounded-2xl bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:p-6">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50">
                            <svg aria-hidden="true" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <circle cx="10.5" cy="10.5" r="6.5" stroke-width="2" />
                                <path d="m15.5 15.5 5 5" stroke-linecap="round" stroke-width="2" />
                            </svg>
                        </span>
                        <span class="text-sm font-bold tracking-widest text-blue-700">01</span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-[lab(11_5.92_-30.18)]">
                        Explore Factory Work
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-600">
                        Browse industrial categories, from factory construction and setup to facility maintenance.
                    </p>
                </li>

                <li class="rounded-2xl bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:p-6">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50">
                            <svg aria-hidden="true" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="M8 5H6a2 2 0 0 0-2 2v13h16V7a2 2 0 0 0-2-2h-2" stroke-linejoin="round" stroke-width="2" />
                                <path d="M9 3h6v4H9zM8 12h8M8 16h6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                            </svg>
                        </span>
                        <span class="text-sm font-bold tracking-widest text-blue-700">02</span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-[lab(11_5.92_-30.18)]">
                        Share Your Project Scope
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-600">
                        Describe your facility, required work, location, and project timeline.
                    </p>
                </li>

                <li class="rounded-2xl bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:p-6">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50">
                            <svg aria-hidden="true" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="M21 11.5a8.5 8.5 0 0 1-12.8 7.3L3 20l1.2-4.1A8.5 8.5 0 1 1 21 11.5Z" stroke-linejoin="round" stroke-width="2" />
                                <path d="M8 11.5h.01M12 11.5h.01M16 11.5h.01" stroke-linecap="round" stroke-width="2.5" />
                            </svg>
                        </span>
                        <span class="text-sm font-bold tracking-widest text-blue-700">03</span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-[lab(11_5.92_-30.18)]">
                        Connect with Providers
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-600">
                        Discuss technical requirements, estimates, and next steps with suitable providers.
                    </p>
                </li>

                <li class="rounded-2xl bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:p-6">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50">
                            <svg aria-hidden="true" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="M3 21h18V9l-6 4V9l-6 4V5H5v16m4-8h.01M9 17h.01m5-4h.01m0 4h.01m4-4h.01" stroke-linejoin="round" stroke-width="2" />
                            </svg>
                        </span>
                        <span class="text-sm font-bold tracking-widest text-blue-700">04</span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-[lab(11_5.92_-30.18)]">
                        Plan the Work
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-600">
                        Coordinate the agreed scope, schedule, and delivery details with your selected team.
                    </p>
                </li>
            </ol>
        </div>
    </section>

    {{-- Bottom CTA Section --}}
    <section class="mx-auto max-w-7xl px-4 pb-12 pt-8 sm:px-6 sm:pb-14 sm:pt-10 lg:px-8">
        <div class="mx-auto max-w-4xl space-y-4 rounded-3xl border border-blue-100 bg-gradient-to-br from-blue-50 to-white p-6 text-center sm:p-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[lab(11_5.92_-30.18)]">
                Planning a factory project?
            </h2>
            <p class="text-sm text-zinc-600 max-w-xl mx-auto leading-relaxed">
                Tell us what you are building, installing, or maintaining. Our team
                can help you discuss the right next step.
            </p>
            <div class="pt-1">
                <a
                    href="{{ route('contact') }}"
                    class="inline-flex rounded-xl bg-[lab(10_7.05_-29.47)] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[lab(62_57.35_71.1)] focus-visible:outline-2"
                >
                    Get in Touch
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
