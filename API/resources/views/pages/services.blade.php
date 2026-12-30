@extends('layouts.app')

@section('content')
<div id="services-top" class="scroll-mt-36">
    <div class="bg-gradient-to-b from-blue-50/60 via-white to-white">
        <section class="mx-auto max-w-7xl px-4 pb-10 pt-8 sm:px-6 sm:pb-12 lg:px-8">
            <nav aria-label="Factory service breadcrumb" class="mb-8 text-sm">
                <ol class="flex items-center gap-2">
                    <li>
                        <a href="{{ route('home') }}" class="text-zinc-500 transition hover:text-blue-700">
                            Home
                        </a>
                    </li>
                    <li aria-hidden="true" class="text-zinc-400">/</li>
                    @if($selectedCategory && $selectedSubcategory)
                        <li>
                            <a href="{{ route('services.index', ['category' => $selectedCategory->slug]) }}" class="text-zinc-500 transition hover:text-blue-700">
                                {{ $selectedCategory->name }}
                            </a>
                        </li>
                        <li aria-hidden="true" class="text-zinc-400">/</li>
                        <li aria-current="page" class="font-semibold text-indigo-950">
                            {{ $selectedSubcategory->name }}
                        </li>
                    @else
                        <li aria-current="page" class="font-semibold text-indigo-950">
                            {{ $selectedCategory->name ?? 'Factory services' }}
                        </li>
                    @endif
                </ol>
            </nav>

            @if(!$selectedCategory)
                <section class="mt-6">
                    <div class="mb-6">
                        <h1 class="text-xl font-bold text-indigo-950 sm:text-2xl">
                            Choose a factory work category
                        </h1>
                        <p class="mt-1 text-sm text-zinc-600">
                            Find providers for factory construction, facility setup, and ongoing industrial work.
                        </p>
                    </div>

                    @if(count($categories) > 0)
                        <ul class="grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4">
                            @foreach($categories as $index => $item)
                                <li>
                                    <a
                                        href="{{ route('services.index', ['category' => $item->slug]) }}"
                                        class="group relative block aspect-[1.25] overflow-hidden rounded-2xl bg-gradient-to-br from-blue-100 to-indigo-200 shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                                    >
                                        @if(!empty($item->image))
                                            <img
                                                src="{{ $item->image }}"
                                                alt=""
                                                loading="{{ $index < 4 ? 'eager' : 'lazy' }}"
                                                class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                            >
                                        @endif
                                        <span aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-indigo-950/85 via-indigo-950/15 to-transparent"></span>
                                        <span class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-2 p-3 text-white sm:p-4">
                                            <span>
                                                <span class="block text-sm font-bold sm:text-base">{{ $item->name }}</span>
                                                <span class="mt-1 block text-xs text-white/80">
                                                    {{ $item->serviceCount }} {{ $item->serviceCount === 1 ? 'service' : 'services' }}
                                                </span>
                                            </span>
                                            <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="rounded-xl bg-zinc-50 p-5 text-sm text-zinc-600">
                            No service categories are available right now.
                        </p>
                    @endif
                </section>
            @elseif($invalidSubcategory)
                <div class="mt-6 rounded-xl bg-zinc-50 p-5">
                    <p class="text-sm text-zinc-600">
                        That subcategory is not available.
                    </p>
                    <a
                        href="{{ route('services.index', ['category' => $selectedCategory->slug]) }}"
                        class="mt-3 inline-flex text-sm font-semibold text-blue-700 hover:text-blue-900"
                    >
                        View all {{ $selectedCategory->name }} factory work
                    </a>
                </div>
            @else
                <section class="mt-6">
                    <div class="rounded-2xl border border-blue-100 bg-gradient-to-r from-blue-50 to-white p-5 sm:p-7">
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-700">
                            {{ $selectedCategory->name }}
                        </p>
                        <div class="mt-2 flex flex-wrap items-end justify-between gap-3">
                            <h1 class="text-2xl font-extrabold tracking-tight text-indigo-950 sm:text-3xl">
                                {{ $selectedSubcategory ? $selectedSubcategory->name : $selectedCategory->name . ' factory work' }}
                            </h1>
                            <a href="{{ route('contact') }}" class="text-sm font-semibold text-blue-700 transition hover:text-blue-900">
                                Need help choosing?
                            </a>
                        </div>
                        @php
                            $activeCategoryDescription = trim((string) ($selectedSubcategory?->description ?: ($selectedCategory->description ?? '')));
                        @endphp
                        <p class="mt-2 text-sm text-zinc-600">
                            {{ $activeCategoryDescription !== '' ? $activeCategoryDescription : 'Explore ' . mb_strtolower($selectedCategory->name) . ' providers for factory construction, facility setup, or ongoing industrial work.' }}
                        </p>
                    </div>

                    <nav aria-label="Filter services by subcategory" class="mt-6 flex flex-wrap gap-2">
                        <a
                            href="{{ route('services.index', ['category' => $selectedCategory->slug]) }}"
                            @if(!$selectedSubcategory) aria-current="page" @endif
                            class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $selectedSubcategory ? 'border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-50' : 'border-blue-600 bg-[lab(10_7.05_-29.47)] text-white' }}"
                        >
                            All
                        </a>

                        @foreach($selectedCategory->subcategories as $subcategory)
                            @php
                                $isSelected = $selectedSubcategory && $selectedSubcategory->id === $subcategory->id;
                            @endphp
                            <a
                                href="{{ route('services.index', ['category' => $selectedCategory->slug, 'subcategory' => $subcategory->slug]) }}"
                                @if($isSelected) aria-current="page" @endif
                                class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $isSelected ? 'border-blue-600 bg-[lab(10_7.05_-29.47)] text-white' : 'border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-50' }}"
                            >
                                {{ $subcategory->name }}
                            </a>
                        @endforeach
                    </nav>

                    <p class="mt-6 text-sm text-zinc-500">
                        {{ count($filteredServices) }} {{ count($filteredServices) === 1 ? 'service' : 'services' }}
                        @if($selectedSubcategory) in {{ $selectedSubcategory->name }} @endif
                    </p>

                    @if(count($filteredServices) > 0)
                        <ul class="mt-5 grid grid-cols-2 gap-x-4 gap-y-7 sm:grid-cols-3 sm:gap-x-5 lg:grid-cols-4">
                            @foreach($filteredServices as $service)
                                <li>
                                    @include('partials.service-card', ['service' => $service])
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-5 rounded-xl bg-zinc-50 p-5 text-sm text-zinc-600">
                            No services are available for this subcategory yet.
                        </p>
                    @endif
                </section>
            @endif
        </section>
    </div>
</div>
@endsection
