@extends('layouts.app')

@section('content')
@php
    $shortDescription = trim((string) ($service->shortDescription ?? ''));
    $fullDescription = trim((string) ($service->description ?? ''));
@endphp
<div class="bg-white">
    <section class="bg-gradient-to-b from-blue-50 to-white">
        <div class="mx-auto max-w-7xl px-4 pb-10 pt-8 sm:px-6 sm:pb-12 lg:px-8">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-2 text-sm text-zinc-500">
                    <li>
                        <a href="{{ route('home') }}" class="transition hover:text-blue-700">Home</a>
                    </li>
                    <li aria-hidden="true">/</li>
                    <li>
                        <a href="{{ route('services.index', ['category' => $category->slug]) }}" class="transition hover:text-blue-700">
                            {{ $category->name }}
                        </a>
                    </li>
                    @if(!empty($service->subcategory))
                        <li aria-hidden="true">/</li>
                        <li>
                            <a href="{{ route('services.index', ['category' => $category->slug, 'subcategory' => $service->subcategorySlug]) }}" class="transition hover:text-blue-700">
                                {{ $service->subcategory }}
                            </a>
                        </li>
                    @endif
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-medium text-[lab(11_5.92_-30.18)]">
                        {{ $service->name }}
                    </li>
                </ol>
            </nav>

            <div class="mt-6 grid items-start gap-8 lg:grid-cols-2 lg:gap-10">
                <div>
                    <h1 class="text-3xl font-black tracking-tight text-indigo-950 sm:text-4xl lg:text-5xl">
                        {{ $service->name }}
                    </h1>
                    <p class="mt-4 max-w-xl text-base leading-7 text-zinc-600">
                        {{ $shortDescription !== '' ? $shortDescription : 'Need ' . mb_strtolower($service->name) . ' for your factory or facility? Share your project requirements and discuss next steps with our team.' }}
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a
                            href="{{ $whatsAppUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center rounded-lg border border-emerald-200 bg-white px-5 py-3 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
                        >
                            Chat on WhatsApp
                        </a>
                    </div>
                    <p class="mt-3 text-xs text-zinc-500">
                        Contact us to discuss your factory project requirements.
                    </p>
                </div>

                <div class="relative aspect-[4/3] overflow-hidden rounded-3xl bg-gradient-to-br from-blue-100 to-indigo-200 shadow-xl shadow-blue-950/10">
                    @if(!empty($service->image))
                        <img
                            src="{{ $service->image }}"
                            alt="{{ $service->name }}"
                            loading="eager"
                            class="h-full w-full object-cover"
                        >
                    @endif
                    <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-indigo-950/55 via-transparent to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-7">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-100">
                            Factory &amp; industrial projects
                        </p>
                        <p class="mt-1 text-lg font-bold sm:text-xl">
                            {{ $service->name }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($fullDescription !== '')
        <section aria-labelledby="service-overview-heading" class="mx-auto max-w-7xl px-4 pt-6 pb-2 sm:px-6 sm:pt-8 lg:px-8">
            <div class="rounded-2xl border border-zinc-200/80 bg-zinc-50/50 p-6 sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-700">
                    Service overview
                </p>
                <h2 id="service-overview-heading" class="mt-2 text-xl font-extrabold tracking-tight text-indigo-950 sm:text-2xl">
                    About {{ $service->name }}
                </h2>
                <div class="mt-4 text-sm leading-7 text-zinc-700 sm:text-base">
                    {!! nl2br(e($fullDescription)) !!}
                </div>
            </div>
        </section>
    @endif

    <section aria-labelledby="consultation-section-heading" class="mx-auto max-w-7xl px-4 pt-8 pb-4 sm:px-6 sm:pt-12 sm:pb-6 lg:px-8">
        <div class="grid items-start gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:gap-12">
            <div class="lg:sticky lg:top-40">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-700">
                    Factory project enquiry
                </p>
                <h2 id="consultation-section-heading" class="mt-2 text-2xl font-extrabold tracking-tight text-indigo-950 sm:text-3xl">
                    Let's discuss your project
                </h2>
                <p class="mt-3 text-sm leading-6 text-zinc-600 sm:text-base">
                    Share your contact details, factory location, and project
                    requirements. Our team can help you discuss {{ $service->name }}.
                </p>

                <div class="mt-6 rounded-2xl border border-blue-100 bg-blue-50/70 p-5">
                    <h3 class="font-bold text-indigo-950">
                        Prefer to contact us directly?
                    </h3>
                    <a
                        href="tel:{{ str_replace(' ', '', config('blinzone.contact.phone')) }}"
                        class="mt-3 block text-sm font-semibold text-blue-800 hover:text-blue-900"
                    >
                        Call {{ config('blinzone.contact.phone') }}
                    </a>
                    <a
                        href="{{ config('blinzone.contact.whatsapp_url') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-2 inline-block text-sm font-semibold text-emerald-800 hover:text-emerald-900"
                    >
                        WhatsApp {{ config('blinzone.contact.whatsapp') }}
                    </a>
                </div>
            </div>

            @include('partials.consultation-form', ['serviceId' => $service->id])
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-700">
                Getting started
            </p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-indigo-950 sm:text-3xl">
                A clear next step
            </h2>
            <p class="mt-2 text-sm leading-6 text-zinc-600 sm:text-base">
                Get in touch with your requirements. Our team can answer questions
                and help you understand what comes next.
            </p>
        </div>

        <ol class="mt-7 grid gap-4 sm:grid-cols-3">
            @foreach([
                ['title' => 'Describe the work', 'description' => 'Share your facility needs, work scope, and timeline.'],
                ['title' => 'Discuss requirements', 'description' => 'Review project details and possible next steps.'],
                ['title' => 'Coordinate with providers', 'description' => 'Discuss estimates, schedules, and deliverables.'],
            ] as $index => $step)
                <li class="rounded-2xl border border-blue-100 bg-blue-50/50 p-5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-sm font-bold text-blue-700 shadow-sm">
                        0{{ $index + 1 }}
                    </span>
                    <h3 class="mt-4 font-bold text-[lab(11_5.92_-30.18)]">{{ $step['title'] }}</h3>
                    <p class="mt-1 text-sm leading-6 text-zinc-600">{{ $step['description'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    @if(count($relatedServices) > 0)
        <section class="border-t border-zinc-100 bg-zinc-50/70 pb-10 pt-6 sm:pb-12 sm:pt-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-6 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-700">
                            Explore more
                        </p>
                        <h2 class="mt-2 text-2xl font-extrabold text-indigo-950">
                            More {{ $category->name }} factory work
                        </h2>
                    </div>
                    <a
                        href="{{ route('services.index', ['category' => $category->slug]) }}"
                        class="shrink-0 text-sm font-semibold text-blue-700 transition hover:text-blue-900"
                    >
                        View all
                    </a>
                </div>
                <ul class="grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-5">
                    @foreach($relatedServices as $relatedService)
                        <li>
                            @include('partials.service-card', ['service' => $relatedService])
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
</div>
@endsection
