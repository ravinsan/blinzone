<header class="sticky top-0 z-50 w-full border-b border-zinc-200 bg-white/95 backdrop-blur-md">
    <div class="border-b border-zinc-100">
        <div class="mx-auto flex min-h-[52px] max-w-7xl flex-wrap items-center justify-between gap-x-3 gap-y-2 px-3 py-1.5 sm:px-6 lg:px-8">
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
                    class="h-7 w-auto sm:h-9"
                >
            </a>

            <div class="flex flex-wrap items-center justify-end gap-x-3 gap-y-1.5 text-xs sm:gap-x-4 sm:text-sm">
                <a
                    href="{{ route('vendor.registration') }}"
                    class="inline-flex items-center justify-center rounded-full bg-[lab(10_7.05_-29.47)] px-3 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-[lab(62_57.35_71.1)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:px-3.5 sm:text-sm"
                >
                    Vendor Registration
                </a>

                <a
                    href="tel:{{ str_replace(' ', '', config('blinzone.contact.phone')) }}"
                    class="inline-flex items-center gap-1.5 font-medium text-zinc-800 transition hover:text-blue-600"
                >
                    <svg role="img" aria-label="India" class="h-3.5 w-5 shrink-0 rounded-[2px]" viewBox="0 0 24 16">
                        <rect width="24" height="5.33" fill="#FF9933" />
                        <rect y="5.33" width="24" height="5.34" fill="#FFFFFF" />
                        <rect y="10.67" width="24" height="5.33" fill="#138808" />
                        <circle cx="12" cy="8" r="1.7" fill="none" stroke="#000080" stroke-width=".55" />
                        <circle cx="12" cy="8" r=".45" fill="#000080" />
                    </svg>
                    <span class="whitespace-nowrap">{{ config('blinzone.contact.phone') }}</span>
                </a>

                <a
                    href="{{ config('blinzone.contact.whatsapp_url') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Chat on WhatsApp at {{ config('blinzone.contact.whatsapp') }}"
                    class="inline-flex items-center gap-1.5 font-medium text-zinc-800 transition hover:text-emerald-700"
                >
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-white shadow-sm">
                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12.04 2a9.87 9.87 0 0 0-8.48 14.93L2.2 22l5.2-1.36A9.93 9.93 0 1 0 12.04 2Zm0 18.06a8.1 8.1 0 0 1-4.13-1.13l-.3-.18-3.08.8.82-3-.2-.31a8.13 8.13 0 1 1 6.9 3.82Zm4.46-6.1c-.24-.12-1.45-.72-1.67-.8-.22-.08-.39-.12-.55.12-.16.24-.63.8-.77.96-.14.16-.28.18-.52.06-.24-.12-1.03-.38-1.96-1.2-.73-.65-1.22-1.45-1.36-1.69-.14-.24-.02-.37.1-.49.1-.1.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.55-1.33-.75-1.82-.2-.48-.4-.41-.55-.42h-.47c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.03.4 1.38.51.58.18 1.1.15 1.52.09.46-.07 1.45-.59 1.66-1.16.2-.57.2-1.06.14-1.16-.06-.1-.22-.16-.46-.28Z" />
                        </svg>
                    </span>
                    <span class="hidden whitespace-nowrap sm:inline">{{ config('blinzone.contact.whatsapp') }}</span>
                </a>

                @php
                    $headerSocialLinks = [
                        ['key' => 'facebook', 'name' => 'Facebook', 'href' => config('blinzone.links.facebook'), 'classes' => 'bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white'],
                        ['key' => 'twitter', 'name' => 'X (Twitter)', 'href' => config('blinzone.links.twitter'), 'classes' => 'bg-zinc-100 text-zinc-900 hover:bg-zinc-900 hover:text-white'],
                        ['key' => 'linkedin', 'name' => 'LinkedIn', 'href' => config('blinzone.links.linkedin'), 'classes' => 'bg-sky-50 text-sky-700 hover:bg-sky-700 hover:text-white'],
                        ['key' => 'instagram', 'name' => 'Instagram', 'href' => config('blinzone.links.instagram'), 'classes' => 'bg-pink-50 text-pink-600 hover:bg-pink-600 hover:text-white'],
                    ];
                @endphp
                <div class="flex items-center gap-1.5 border-l border-zinc-200 pl-2.5 sm:pl-3">
                    @foreach($headerSocialLinks as $social)
                        <a
                            href="{{ $social['href'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="{{ $social['name'] }}"
                            title="{{ $social['name'] }}"
                            class="flex h-7 w-7 items-center justify-center rounded-full transition {{ $social['classes'] }}"
                        >
                            @include('partials.social-icon', ['name' => $social['key'], 'class' => 'h-3.5 w-3.5'])
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="mx-auto flex min-h-[42px] max-w-7xl items-center justify-between gap-3 px-3 sm:px-6 lg:px-8">
        @php
            $headerCategories = $navCategories ?? [];
        @endphp

        <nav
            data-category-nav
            aria-label="Factory and industrial service categories"
            class="relative flex min-w-0 flex-1 flex-wrap items-center gap-x-4 overflow-visible text-xs font-semibold text-[lab(11_5.92_-30.18)] sm:gap-x-7 sm:text-sm"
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
                        class="flex items-center gap-1 whitespace-nowrap py-2.5 transition hover:text-blue-600 cursor-pointer"
                    >
                        {{ $category->name }}
                        <svg data-dropdown-chevron aria-hidden="true" class="h-3.5 w-3.5 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.052Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <ul
                        id="category-subcategories-{{ $index }}"
                        data-dropdown-panel
                        class="hidden absolute left-0 top-full z-30 min-w-56 rounded-lg border border-zinc-200 bg-white py-2 shadow-xl"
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
                        class="flex items-center gap-1 whitespace-nowrap py-2.5 transition hover:text-blue-600 cursor-pointer"
                    >
                        More
                        <svg data-dropdown-chevron aria-hidden="true" class="h-3.5 w-3.5 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.052Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <ul
                        id="more-categories-menu"
                        data-dropdown-panel
                        class="hidden absolute right-0 top-full z-30 w-64 rounded-lg border border-zinc-200 bg-white py-2 shadow-xl"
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
                                    class="flex w-full items-center justify-between rounded-md px-3 py-2.5 text-left text-sm font-semibold text-[lab(11_5.92_-30.18)] transition hover:bg-blue-50 hover:text-blue-700 cursor-pointer"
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
                                                class="block whitespace-nowrap px-4 py-2.5 text-sm font-medium text-[lab(11_5.92_-30.18)] transition hover:bg-blue-50 hover:text-blue-700"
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

            {{-- Hidden measurement row matching Next.js ResizeObserver logic --}}
            <div aria-hidden="true" class="pointer-events-none invisible absolute -left-[9999px] top-0 flex whitespace-nowrap gap-x-4 sm:gap-x-7">
                @foreach($headerCategories as $category)
                    <span data-category-measure class="inline-flex items-center gap-1 py-2.5 text-xs font-semibold sm:text-sm">
                        {{ $category->name }}
                        <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.052Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                @endforeach
                <span data-more-measure class="inline-flex items-center gap-1 py-2.5 text-xs font-semibold sm:text-sm">
                    More
                    <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.052Z" clip-rule="evenodd" />
                    </svg>
                </span>
            </div>
        </nav>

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
                class="absolute right-0 top-10 z-20 flex w-[min(34rem,calc(100vw-2rem))] gap-2 rounded-xl border border-zinc-200 bg-white p-3 shadow-xl"
            >
                @include('partials.service-search-input', [
                    'id' => 'header-service-search',
                    'initialValue' => '',
                    'inputClass' => 'w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100',
                ])
                <button
                    type="submit"
                    class="rounded-lg bg-[lab(10_7.05_-29.47)] px-3 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 cursor-pointer"
                >
                    Search
                </button>
            </form>
        </details>
    </div>

    <script id="blinzone-service-names" type="application/json">{!! json_encode($navServiceNames ?? [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
</header>
