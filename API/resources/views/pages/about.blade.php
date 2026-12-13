@extends('layouts.app')

@section('content')
<div class="bg-white">
    <section class="border-b border-blue-100 bg-gradient-to-br from-blue-50 via-white to-white">
        <div class="mx-auto max-w-5xl px-4 py-8 text-center sm:px-6 sm:py-12 lg:px-8">
            <span class="inline-flex rounded-full border border-blue-100 bg-white px-3 py-1 text-xs font-semibold text-blue-700 shadow-sm">
                Our Story
            </span>
            <h1 class="mx-auto mt-5 max-w-4xl text-3xl font-black tracking-tight text-indigo-950 sm:text-4xl lg:text-5xl">
                Connecting Businesses with Factory Project Partners
            </h1>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-zinc-600 sm:text-lg">
                Blinzone helps businesses find providers for projects across the
                factory lifecycle, from construction and setup to equipment,
                maintenance, and ongoing facility work.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[0.85fr_1.15fr] lg:gap-8">
            <article class="rounded-3xl bg-blue-800 p-7 text-white shadow-lg shadow-blue-950/10 sm:p-9">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-200">
                    Our Mission
                </p>
                <h2 class="mt-3 text-2xl font-extrabold sm:text-3xl">
                    From factory construction to ongoing operations
                </h2>
                <p class="mt-4 text-sm leading-7 text-blue-50 sm:text-base">
                    We help businesses discover industrial service providers for
                    factory construction, facility setup, equipment installation,
                    repairs, and maintenance. Blinzone gives project owners and
                    providers a place to share requirements and discuss the work.
                </p>
            </article>

            <div>
                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-700">
                        The Blinzone difference
                    </p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-indigo-950 sm:text-3xl">
                        A Practical Way to Find Project Support
                    </h2>
                </div>
                <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                    <li class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-700">
                            01
                        </span>
                        <h3 class="mt-3 font-bold text-[lab(11_5.92_-30.18)]">
                            Factory Work Categories
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-600">
                            Explore services related to construction, facility setup,
                            equipment, and ongoing industrial operations.
                        </p>
                    </li>
                    <li class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-700">
                            02
                        </span>
                        <h3 class="mt-3 font-bold text-[lab(11_5.92_-30.18)]">
                            Discuss Project Scope
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-600">
                            Share your requirements and discuss estimates, timelines, and
                            deliverables with providers before work begins.
                        </p>
                    </li>
                    <li class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm sm:col-span-2 lg:col-span-1">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-700">
                            03
                        </span>
                        <h3 class="mt-3 font-bold text-[lab(11_5.92_-30.18)]">
                            For Businesses and Providers
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-600">
                            Connect businesses planning factory projects with providers
                            offering industrial construction and facility services.
                        </p>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-6 flex flex-col gap-4 rounded-2xl border border-blue-100 bg-blue-50/60 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
            <div>
                <h2 class="text-lg font-bold text-indigo-950">
                    Have questions about a factory project?
                </h2>
                <p class="mt-1 text-sm text-zinc-600">
                    Contact our team to discuss your facility or industrial work.
                </p>
            </div>
            <a
                href="{{ route('contact') }}"
                class="inline-flex w-fit rounded-lg bg-[lab(10_7.05_-29.47)] px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                Contact our team
            </a>
        </div>
    </section>
</div>
@endsection
