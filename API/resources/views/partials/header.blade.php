@php
    $headerCategories = $navCategories ?? [];
@endphp

<header class="sticky top-0 z-40 w-full border-b border-zinc-200/80 bg-white/95 shadow-[0_1px_10px_rgba(15,23,42,0.05)] backdrop-blur-md">
    {{-- Row 1: Brand Logo, Phone Number, Vendor Registration & Mobile Hamburger --}}
    <div class="border-b border-zinc-100">
        <div class="mx-auto flex h-13 max-w-7xl items-center justify-between gap-2 px-3 sm:h-14 sm:gap-4 sm:px-6 lg:px-8">
            <a
                href="{{ route('home') }}"
                class="flex shrink-0 items-center"
                aria-label="{{ config('blinzone.name') }} home"
            >
                <img
                    src="{{ asset(ltrim((string) config('blinzone.logo'), '/')) }}"
                    alt="{{ config('blinzone.name') }}"
                    width="1060"
                    height="200"
                    loading="eager"
                    class="h-5 w-auto sm:h-7 lg:h-8"
                >
            </a>

            <div class="flex items-center gap-2 sm:gap-3">
                {{-- Click-to-Call Phone Number (visible on all screen sizes) --}}
                <a
                    href="tel:{{ str_replace(' ', '', config('blinzone.contact.phone')) }}"
                    aria-label="Call Blinzone at {{ config('blinzone.contact.phone') }}"
                    class="inline-flex items-center gap-1.5 rounded-full border border-blue-200/90 bg-blue-50/75 px-2.5 py-1 text-[11px] font-semibold text-indigo-950 transition hover:border-blue-300 hover:bg-blue-100/80 sm:gap-2 sm:px-3.5 sm:py-1.5 sm:text-sm"
                >
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[lab(10_7.05_-29.47)] text-white sm:h-6 sm:w-6">
                        <svg aria-hidden="true" class="h-3 w-3 sm:h-3.5 sm:w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                    </span>
                    <span class="whitespace-nowrap">{{ config('blinzone.contact.phone') }}</span>
                </a>

                {{-- Desktop Vendor Registration CTA --}}
                <a
                    href="{{ route('vendor.registration') }}"
                    class="hidden items-center gap-1.5 rounded-full bg-[lab(10_7.05_-29.47)] px-4 py-1.5 text-xs font-bold text-white shadow-xs transition hover:bg-[lab(62_57.35_71.1)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 lg:inline-flex sm:text-sm"
                >
                    <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18" />
                        <path d="M5 21V7l8-4v18" />
                        <path d="M19 21V11l-6-4" />
                    </svg>
                    <span>Vendor Registration</span>
                </a>

                {{-- Smaller Mobile & Tablet Hamburger Toggle --}}
                <button
                    type="button"
                    data-mobile-menu-toggle
                    aria-expanded="false"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Open navigation menu"
                    class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-zinc-200/80 bg-zinc-50/70 text-indigo-950 transition hover:bg-blue-50 hover:text-blue-700 lg:hidden"
                >
                    <svg data-menu-icon-open aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg data-menu-icon-close aria-hidden="true" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Row 2 (Desktop): Categories + All Services + Search --}}
    <div class="mx-auto hidden h-[42px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:flex lg:px-8">
        <nav
            data-category-nav
            aria-label="Factory and industrial service categories"
            class="relative flex h-[42px] min-w-0 flex-1 flex-nowrap items-center gap-x-6 overflow-hidden text-sm font-semibold text-[lab(11_5.92_-30.18)]"
        >
            @foreach($headerCategories as $index => $category)
                <div
                    data-category-item
                    data-dropdown-scope
                    class="relative shrink-0 {{ $index >= 7 ? 'hidden' : '' }}"
                >
                    <button
                        type="button"
                        data-dropdown-trigger
                        aria-expanded="false"
                        aria-controls="category-subcategories-{{ $index }}"
                        class="flex cursor-pointer items-center gap-1 whitespace-nowrap py-2.5 transition hover:text-blue-600"
                    >
                        {{ $category->name }}
                        <svg data-dropdown-chevron aria-hidden="true" class="h-3.5 w-3.5 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.052Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <ul
                        id="category-subcategories-{{ $index }}"
                        data-dropdown-panel
                        class="hidden absolute left-0 top-full z-30 min-w-56 rounded-xl border border-zinc-200 bg-white py-2 shadow-xl"
                    >
                        @foreach($category->subcategories as $subcategory)
                            <li>
                                <a
                                    href="{{ route('services.index', ['category' => $category->slug, 'subcategory' => $subcategory->slug]) }}"
                                    class="block whitespace-nowrap px-4 py-2 text-sm font-medium text-[lab(11_5.92_-30.18)] transition hover:bg-blue-50 hover:text-blue-700"
                                >
                                    {{ $subcategory->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            @if(count($headerCategories) > 0)
                <div
                    data-more-wrapper
                    data-dropdown-scope
                    class="relative shrink-0 {{ count($headerCategories) <= 7 ? 'hidden' : '' }}"
                >
                    <button
                        type="button"
                        data-dropdown-trigger
                        aria-expanded="false"
                        aria-controls="more-categories-menu"
                        class="flex cursor-pointer items-center gap-1 whitespace-nowrap py-2.5 transition hover:text-blue-600"
                    >
                        More
                        <svg data-dropdown-chevron aria-hidden="true" class="h-3.5 w-3.5 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.052Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <ul
                        id="more-categories-menu"
                        data-dropdown-panel
                        class="hidden absolute right-0 top-full z-30 w-64 rounded-xl border border-zinc-200 bg-white py-2 shadow-xl"
                    >
                        @foreach($headerCategories as $index => $category)
                            <li
                                data-more-item
                                data-dropdown-scope
                                class="px-2 {{ $index < 7 ? 'hidden' : '' }}"
                            >
                                <button
                                    type="button"
                                    data-dropdown-trigger
                                    aria-expanded="false"
                                    aria-controls="more-category-subcategories-{{ $index }}"
                                    class="flex w-full cursor-pointer items-center justify-between rounded-md px-3 py-2 text-left text-sm font-semibold text-[lab(11_5.92_-30.18)] transition hover:bg-blue-50 hover:text-blue-700"
                                >
                                    {{ $category->name }}
                                    <svg aria-hidden="true" class="h-3.5 w-3.5 -rotate-90" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.052Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <ul
                                    id="more-category-subcategories-{{ $index }}"
                                    data-dropdown-panel
                                    class="hidden rounded-md border-t border-zinc-100 bg-zinc-50 py-1"
                                >
                                    @foreach($category->subcategories as $subcategory)
                                        <li>
                                            <a
                                                href="{{ route('services.index', ['category' => $category->slug, 'subcategory' => $subcategory->slug]) }}"
                                                class="block whitespace-nowrap px-4 py-2 text-sm font-medium text-[lab(11_5.92_-30.18)] transition hover:bg-blue-50 hover:text-blue-700"
                                            >
                                                {{ $subcategory->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Hidden measurement row --}}
            <div aria-hidden="true" class="pointer-events-none invisible absolute -left-[9999px] top-0 flex whitespace-nowrap gap-x-6">
                @foreach($headerCategories as $category)
                    <span data-category-measure class="inline-flex items-center gap-1 py-2.5 text-sm font-semibold">
                        {{ $category->name }}
                        <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.052Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                @endforeach
                <span data-more-measure class="inline-flex items-center gap-1 py-2.5 text-sm font-semibold">
                    More
                    <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.052Z" clip-rule="evenodd" />
                    </svg>
                </span>
            </div>
        </nav>

        <div class="flex shrink-0 items-center gap-2">
            <a
                href="{{ route('services.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold text-blue-700 transition hover:bg-blue-50"
            >
                <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                </svg>
                <span>All Services</span>
            </a>

            <details class="group relative shrink-0">
                <summary
                    aria-label="Open search"
                    class="flex h-8 w-8 cursor-pointer list-none items-center justify-center rounded-full text-zinc-600 transition hover:bg-blue-50 hover:text-blue-600 [&::-webkit-details-marker]:hidden"
                >
                    <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="10.8" cy="10.8" r="6.8" stroke-width="1.8" />
                        <path d="m16 16 4.2 4.2" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </summary>

                <form
                    action="{{ route('search') }}"
                    role="search"
                    toolname="quick_search_services"
                    tooldescription="Search Blinzone industrial services by keyword."
                    class="absolute right-0 top-10 z-30 flex w-[min(32rem,calc(100vw-2rem))] gap-2 rounded-xl border border-zinc-200 bg-white p-2.5 shadow-xl"
                >
                    @include('partials.service-search-input', [
                        'id' => 'header-service-search',
                        'initialValue' => '',
                        'inputClass' => 'w-full rounded-lg border border-zinc-200 px-3 py-1.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100',
                    ])
                    <button
                        type="submit"
                        class="cursor-pointer rounded-lg bg-[lab(10_7.05_-29.47)] px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-700"
                    >
                        Search
                    </button>
                </form>
            </details>
        </div>
    </div>

    <script id="blinzone-service-names" type="application/json">{!! json_encode($navServiceNames ?? [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
</header>

{{-- Animated Slide-Over Mobile Sidebar Backdrop (outside backdrop-blur header) --}}
<div
    data-mobile-menu-backdrop
    aria-hidden="true"
    class="pointer-events-none fixed inset-0 z-50 bg-slate-950/40 opacity-0 backdrop-blur-[2px] transition-opacity duration-300 ease-out lg:hidden"
></div>

{{-- Animated Slide-Over Mobile Sidebar (Desktop Collapsed Header Items Only) --}}
<aside
    id="mobile-nav-drawer"
    data-mobile-menu-drawer
    aria-label="Mobile navigation"
    class="fixed inset-y-0 right-0 z-50 flex w-[min(22rem,90vw)] translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300 ease-out motion-reduce:transition-none lg:hidden"
>
    <div class="flex h-13 shrink-0 items-center justify-between border-b border-zinc-100 px-4">
        <a href="{{ route('home') }}" aria-label="{{ config('blinzone.name') }} home">
            <img
                src="{{ asset(ltrim((string) config('blinzone.logo'), '/')) }}"
                alt="{{ config('blinzone.name') }}"
                width="1060"
                height="200"
                class="h-5 w-auto"
            >
        </a>
        <button
            type="button"
            data-mobile-menu-close
            aria-label="Close navigation menu"
            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-zinc-200/80 bg-zinc-50 text-zinc-600 transition hover:bg-zinc-100 hover:text-indigo-950"
        >
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <path d="M18 6 6 18M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="flex-1 space-y-5 overflow-y-auto px-4 py-4">
        {{-- Desktop Row-2 Shortcuts (single-line, never wraps) --}}
        <div class="flex items-center gap-2">
            <a
                href="{{ route('services.index') }}"
                class="flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-xl border border-blue-200/80 bg-blue-50/75 px-3.5 py-2.5 text-xs font-bold text-indigo-950 transition hover:bg-blue-100/80"
            >
                <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-blue-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                </svg>
                <span>All Services</span>
            </a>
            <a
                href="{{ route('search') }}"
                class="flex shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-xs font-bold text-indigo-950 transition hover:border-blue-200 hover:bg-zinc-50"
            >
                <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-zinc-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke-width="1.8" />
                    <path d="m16 16 4.2 4.2" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                <span>Search</span>
            </a>
        </div>

        {{-- Collapsed Industrial Categories --}}
        @if(count($headerCategories) > 0)
            <div>
                <div class="mb-2.5 flex items-center justify-between px-1">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">
                        Service Categories
                    </p>
                    <span class="rounded-full bg-zinc-100 px-2 py-0.5 text-[10px] font-bold text-zinc-500">
                        {{ count($headerCategories) }}
                    </span>
                </div>
                <div class="space-y-2">
                    @foreach($headerCategories as $category)
                        <details class="group overflow-hidden rounded-xl border border-zinc-200/80 bg-white transition open:border-blue-300 open:ring-2 open:ring-blue-100/70">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-2.5 px-3.5 py-2.5 text-[13px] font-bold text-indigo-950 transition hover:bg-blue-50/40 group-open:bg-blue-50/50 [&::-webkit-details-marker]:hidden">
                                <span class="flex min-w-0 items-center gap-2.5">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-orange-600 group-open:bg-[lab(10_7.05_-29.47)] group-open:text-white">
                                        <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 20h20M4 20V8l6 4V8l6 4V4h4v16" />
                                        </svg>
                                    </span>
                                    <span class="truncate">{{ $category->name }}</span>
                                </span>
                                <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-zinc-400 transition-transform duration-200 group-open:rotate-180 group-open:text-blue-700" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.052Z" clip-rule="evenodd" />
                                </svg>
                            </summary>
                            <div class="border-t border-zinc-100 bg-zinc-50/40 px-3 py-2">
                                <ul class="ml-2 space-y-0.5 border-l-2 border-blue-200 pl-2.5">
                                    <li>
                                        <a
                                            href="{{ route('services.index', ['category' => $category->slug]) }}"
                                            class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-xs font-bold text-blue-700 transition hover:bg-blue-50"
                                        >
                                            <span>View all {{ $category->name }}</span>
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    </li>
                                    @foreach($category->subcategories as $subcategory)
                                        <li>
                                            <a
                                                href="{{ route('services.index', ['category' => $category->slug, 'subcategory' => $subcategory->slug]) }}"
                                                class="block rounded-lg px-2.5 py-1.5 text-xs font-medium text-zinc-700 transition hover:bg-white hover:text-blue-700"
                                            >
                                                {{ $subcategory->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Bottom Vendor Registration CTA --}}
    <div class="shrink-0 border-t border-zinc-100 bg-zinc-50/80 p-4">
        <a
            href="{{ route('vendor.registration') }}"
            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[lab(10_7.05_-29.47)] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[lab(62_57.35_71.1)]"
        >
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 21h18" />
                <path d="M5 21V7l8-4v18" />
                <path d="M19 21V11l-6-4" />
            </svg>
            <span>Vendor Registration</span>
        </a>
    </div>
</aside>
