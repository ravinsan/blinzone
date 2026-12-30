@php
    $factoryWorkAreas = [
        'Factory construction',
        'Facility setup and fit-out',
        'Electrical and power systems',
        'Industrial utilities',
        'Machinery and equipment',
        'Repairs and maintenance',
        'Safety systems',
        'Facility operations',
    ];

    $socialLinks = [
        ['key' => 'facebook', 'name' => 'Facebook', 'href' => config('blinzone.links.facebook')],
        ['key' => 'twitter', 'name' => 'X (Twitter)', 'href' => config('blinzone.links.twitter')],
        ['key' => 'instagram', 'name' => 'Instagram', 'href' => config('blinzone.links.instagram')],
        ['key' => 'linkedin', 'name' => 'LinkedIn', 'href' => config('blinzone.links.linkedin')],
    ];
@endphp

<footer class="bg-[lab(10_7.05_-29.47)] pb-20 text-blue-50">
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-5 border-b border-white/15 py-8 sm:flex-row sm:items-center sm:justify-between sm:py-9">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-200">
                    Here to help
                </p>
                <h2 class="mt-2 text-xl font-bold text-white sm:text-2xl">
                    Planning factory construction or facility work?
                </h2>
                <p class="mt-1 text-sm text-blue-100">
                    Talk to our team about your industrial project requirements.
                </p>
            </div>
            <a
                href="{{ route('contact') }}"
                class="inline-flex w-fit items-center gap-2 rounded-lg bg-white px-5 py-3 text-sm font-semibold text-blue-800 shadow-md shadow-blue-950/10 transition hover:bg-blue-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
            >
                Contact our team
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>

        <div class="grid gap-10 py-10 sm:grid-cols-2 lg:grid-cols-[1.25fr_0.8fr_1.25fr_1fr] lg:gap-8 lg:py-12">
            <div>
                <a
                    href="{{ route('home') }}"
                    aria-label="{{ config('blinzone.name') }} home"
                    class="inline-flex items-center rounded-xl bg-white px-3.5 py-2 shadow-sm transition hover:bg-blue-50"
                >
                    <img
                        src="{{ asset(ltrim((string) config('blinzone.logo'), '/')) }}"
                        alt="{{ config('blinzone.name') }}"
                        width="1060"
                        height="200"
                        class="h-8 w-auto sm:h-9"
                    >
                </a>
                <p class="mt-4 max-w-xs text-sm leading-6 text-blue-100">
                    Find providers for factory construction, facility setup,
                    equipment installation, and ongoing industrial work.
                </p>
                <div class="mt-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-200">
                        Follow us
                    </p>
                    <ul class="mt-3 flex gap-2">
                        @foreach($socialLinks as $social)
                            <li>
                                    <a
                                        href="{{ $social['href'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="{{ $social['name'] }}"
                                        title="{{ $social['name'] }}"
                                        class="flex h-9 w-9 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white transition hover:border-white/50 hover:bg-white/20"
                                    >
                                        @include('partials.social-icon', ['name' => $social['key'], 'class' => 'h-4 w-4'])
                                    </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <nav aria-label="Footer company links">
                <h3 class="text-sm font-bold text-white">Explore</h3>
                <ul class="mt-4 space-y-3 text-sm text-blue-100">
                    <li>
                        <a href="{{ route('home') }}" class="transition hover:text-white focus-visible:text-white">Home</a>
                    </li>
                    <li>
                        <a href="{{ route('services.index') }}" class="transition hover:text-white focus-visible:text-white">All services</a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="transition hover:text-white focus-visible:text-white">About Blinzone</a>
                    </li>
                    <li>
                        <a href="{{ route('faq') }}" class="transition hover:text-white focus-visible:text-white">FAQ</a>
                    </li>
                    <li>
                        <a href="{{ route('blog') }}" class="transition hover:text-white focus-visible:text-white">Blog</a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="transition hover:text-white focus-visible:text-white">Contact support</a>
                    </li>
                </ul>
            </nav>

            <nav aria-label="Factory and industrial work areas">
                <h3 class="text-sm font-bold text-white">
                    <a href="{{ route('services.index') }}" class="transition hover:underline hover:underline-offset-4 focus-visible:underline focus-visible:underline-offset-4">
                        Factory work areas
                    </a>
                </h3>
                <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 text-sm text-blue-100">
                    @foreach($factoryWorkAreas as $area)
                        <li>{{ $area }}</li>
                    @endforeach
                </ul>
            </nav>

            <address class="not-italic">
                <h3 class="text-sm font-bold text-white">Get in touch</h3>
                <ul class="mt-4 space-y-4 text-sm text-blue-100">
                    <li>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-blue-200">Email</span>
                        <a href="mailto:{{ config('blinzone.contact.email') }}" class="mt-1 inline-block transition hover:text-white">
                            {{ config('blinzone.contact.email') }}
                        </a>
                    </li>
                    <li>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-blue-200">Call us</span>
                        <a href="tel:{{ str_replace(' ', '', config('blinzone.contact.phone')) }}" class="mt-1 inline-block transition hover:text-white">
                            {{ config('blinzone.contact.phone') }}
                        </a>
                    </li>
                    <li>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-blue-200">WhatsApp</span>
                        <a
                            href="{{ config('blinzone.contact.whatsapp_url') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-1 inline-block transition hover:text-white"
                        >
                            {{ config('blinzone.contact.whatsapp') }}
                        </a>
                    </li>
                    <li class="leading-5 text-blue-100">
                        {{ config('blinzone.contact.address') }}
                    </li>
                </ul>
            </address>
        </div>

        <div class="flex flex-col gap-4 border-t border-white/15 py-5 text-xs text-blue-100 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; 2026 {{ config('blinzone.name') }}. All rights reserved.</p>
            <nav aria-label="Legal links" class="flex gap-5">
                <a href="{{ route('privacy') }}" class="transition hover:text-white">Privacy policy</a>
                <a href="{{ route('terms') }}" class="transition hover:text-white">Terms of service</a>
            </nav>
        </div>
    </div>
</footer>
