@extends('layouts.app')

@section('content')
<div data-faq-page class="bg-slate-50/70">
    {{-- Page Header --}}
    <header class="border-b border-blue-100 bg-gradient-to-br from-blue-50 via-white to-white">
        <div class="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-10 lg:px-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-3xl">
                    <span class="inline-flex rounded-full border border-blue-100 bg-white px-3 py-1 text-xs font-semibold text-blue-700 shadow-sm">
                        Help &amp; Guidance
                    </span>
                    <h1 class="mt-3 text-2xl font-black tracking-tight text-indigo-950 sm:text-4xl lg:text-[2.65rem]">
                        Frequently Asked Questions
                    </h1>
                    <p class="mt-3 text-sm leading-6 text-zinc-600 sm:text-base sm:leading-7">
                        Answers to common questions about industrial project enquiries, contractor
                        onboarding, scope planning, and using {{ config('blinzone.name') }} in India.
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    <button
                        type="button"
                        data-faq-toggle-all
                        data-expanded="false"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-blue-200 bg-white px-3.5 py-2 text-xs font-semibold text-indigo-950 shadow-xs transition hover:bg-blue-50 sm:text-sm"
                    >
                        Expand all
                    </button>
                    <a
                        href="{{ route('contact') }}"
                        class="inline-flex items-center rounded-lg bg-[lab(10_7.05_-29.47)] px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[lab(62_57.35_71.1)] sm:text-sm"
                    >
                        Ask a Question
                    </a>
                </div>
            </div>

            {{-- Mobile & Tablet Scrollable Quick Jump Pills --}}
            <nav aria-label="FAQ topic categories" class="mt-5 flex gap-2 overflow-x-auto pb-1 lg:hidden">
                @foreach($faqGroups as $group)
                    <a
                        href="#{{ $group['id'] }}"
                        class="shrink-0 whitespace-nowrap rounded-full border border-blue-100 bg-white px-3 py-1.5 text-xs font-semibold text-indigo-950 shadow-xs transition hover:border-blue-300 hover:bg-blue-50"
                    >
                        {{ $group['title'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    {{-- Responsive Content Grid: Sticky Desktop Index + Accordion Sections --}}
    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-6 sm:px-6 sm:py-10 lg:grid-cols-[16.5rem_minmax(0,1fr)] lg:gap-8 lg:px-8">
        <aside class="hidden h-fit rounded-2xl border border-blue-100 bg-white p-5 shadow-sm lg:sticky lg:top-28 lg:block">
            <h2 class="text-sm font-bold text-indigo-950">Topics</h2>
            <nav aria-label="FAQ sections" class="mt-3">
                <ul class="space-y-1">
                    @foreach($faqGroups as $group)
                        <li>
                            <a
                                href="#{{ $group['id'] }}"
                                class="flex items-center justify-between gap-2 rounded-lg px-2.5 py-2 text-sm text-zinc-600 transition hover:bg-blue-50 hover:text-blue-800 focus-visible:bg-blue-50 focus-visible:text-blue-800"
                            >
                                <span class="truncate">{{ $group['title'] }}</span>
                                <span class="shrink-0 rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700">
                                    {{ count($group['items']) }}
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </aside>

        <div class="min-w-0 space-y-8">
            @foreach($faqGroups as $groupIndex => $group)
                <section id="{{ $group['id'] }}" class="scroll-mt-28">
                    <div class="mb-3.5 flex items-center gap-2.5 sm:mb-4 sm:gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[lab(10_7.05_-29.47)] text-xs font-bold text-white sm:h-8 sm:w-8">
                            0{{ $groupIndex + 1 }}
                        </span>
                        <h2 class="text-lg font-extrabold tracking-tight text-indigo-950 sm:text-xl lg:text-2xl">
                            {{ $group['title'] }}
                        </h2>
                    </div>

                    <div class="space-y-2.5 sm:space-y-3">
                        @foreach($group['items'] as $itemIndex => $item)
                            <details
                                data-faq-item
                                @if($groupIndex === 0 && $itemIndex === 0) open @endif
                                class="group rounded-xl border border-blue-100 bg-white shadow-xs transition hover:border-blue-200 sm:rounded-2xl"
                            >
                                <summary class="flex min-h-[48px] cursor-pointer list-none items-center justify-between gap-3 p-3.5 text-left text-sm font-bold text-[lab(11_5.92_-30.18)] sm:gap-4 sm:p-5 sm:text-base [&::-webkit-details-marker]:hidden">
                                    <span>{{ $item['q'] }}</span>
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-700 transition group-open:bg-[lab(10_7.05_-29.47)] group-open:text-white">
                                        <svg aria-hidden="true" class="h-4 w-4 transition-transform duration-200 group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.052Z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </summary>
                                <div class="border-t border-zinc-100 px-3.5 pb-4 pt-3 text-sm leading-6 text-zinc-600 sm:px-5 sm:pb-5 sm:text-base sm:leading-7">
                                    {{ $item['a'] }}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endforeach

            {{-- Support CTA Banner --}}
            <div class="flex flex-col gap-4 rounded-2xl border border-blue-100 bg-blue-50/70 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-7">
                <div>
                    <h2 class="text-base font-bold text-indigo-950 sm:text-lg">
                        Still have a question about your factory project?
                    </h2>
                    <p class="mt-1 text-xs text-zinc-600 sm:text-sm">
                        Share your industrial requirements or reach our team directly for guidance.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <a
                        href="{{ route('contact') }}"
                        class="inline-flex items-center rounded-lg bg-[lab(10_7.05_-29.47)] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[lab(62_57.35_71.1)] sm:px-5 sm:text-sm"
                    >
                        Discuss Your Project
                    </a>
                    <a
                        href="{{ route('services.index') }}"
                        class="inline-flex items-center rounded-lg border border-blue-200 bg-white px-4 py-2.5 text-xs font-semibold text-indigo-950 transition hover:bg-blue-50 sm:px-5 sm:text-sm"
                    >
                        Explore Services
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
