@extends('layouts.app')

@section('content')
<section aria-labelledby="search-heading" class="mx-auto min-h-[60vh] w-full max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-5xl">
        <p class="text-xs font-bold uppercase tracking-[0.25em] text-blue-700">
            Blinzone
        </p>
        <h1 id="search-heading" class="mt-3 text-3xl font-black tracking-tight text-indigo-950 sm:text-4xl">
            Search factory and industrial work
        </h1>

        <form
            action="{{ route('search') }}"
            role="search"
            toolname="search_industrial_services"
            tooldescription="Search factory construction, fabrication, electrical, piping, machinery, and plant maintenance services on Blinzone."
            class="mt-6 flex gap-2"
        >
            @include('partials.service-search-input', [
                'id' => 'search-page-service-search',
                'initialValue' => $query,
                'inputClass' => 'w-full rounded-lg border border-zinc-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100',
            ])
            <button
                type="submit"
                class="rounded-lg bg-[lab(10_7.05_-29.47)] px-5 py-3 font-semibold text-white transition hover:bg-blue-700 cursor-pointer"
            >
                Search
            </button>
        </form>

        @if($query !== '')
            <section aria-live="polite" class="mt-10">
                <p class="text-sm text-zinc-600">
                    {{ count($results) }} {{ count($results) === 1 ? 'result' : 'results' }}
                    found for
                    <span class="font-semibold text-[lab(11_5.92_-30.18)]">
                        &ldquo;{{ $query }}&rdquo;
                    </span>
                </p>

                @if(count($results) > 0)
                    <ul class="mt-5 grid grid-cols-2 gap-x-4 gap-y-7 sm:grid-cols-3 sm:gap-x-5 lg:grid-cols-4">
                        @foreach($results as $service)
                            <li>
                                @include('partials.service-card', ['service' => $service])
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 rounded-xl bg-zinc-50 p-5 text-sm text-zinc-600">
                        No industrial services found. Try another project or service term.
                    </p>
                @endif
            </section>
        @else
            <p class="mt-8 text-sm text-zinc-600">
                Search for factory construction, setup, equipment, or facility work.
            </p>
        @endif
    </div>
</section>
@endsection
