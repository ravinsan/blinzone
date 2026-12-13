@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-blue-50/70 via-white to-white">
    <section class="mx-auto flex min-h-[440px] max-w-4xl flex-col items-center justify-center px-4 py-16 text-center sm:min-h-[500px] sm:px-6 sm:py-20 lg:px-8">
        <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-xs font-bold uppercase tracking-[0.2em] text-orange-700">
            <span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span>
            Coming Soon
        </span>

        <h1 class="mt-5 text-3xl font-black tracking-tight text-indigo-950 sm:text-4xl lg:text-5xl">
            {{ config('blinzone.name') }} Blog
        </h1>

        <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-zinc-600 sm:text-base">
            Our industrial knowledge hub is coming soon. We will be sharing practical
            guides, planning checklists, and technical insights on factory construction,
            PEB structures, steel fabrication, industrial electrical systems, piping, and
            plant maintenance.
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a
                href="{{ route('services.index') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-[lab(10_7.05_-29.47)] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[lab(62_57.35_71.1)]"
            >
                Explore Industrial Services
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
            <a
                href="{{ route('faq') }}"
                class="inline-flex items-center rounded-lg border border-blue-200 bg-white px-5 py-2.5 text-sm font-semibold text-indigo-950 transition hover:bg-blue-50"
            >
                Read FAQs
            </a>
            <a
                href="{{ route('contact') }}"
                class="inline-flex items-center rounded-lg border border-blue-200 bg-white px-5 py-2.5 text-sm font-semibold text-indigo-950 transition hover:bg-blue-50"
            >
                Contact Support
            </a>
        </div>
    </section>
</div>
@endsection
