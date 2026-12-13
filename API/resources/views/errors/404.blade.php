@php
    $seo = [
        'title' => 'Page Not Found (404) | ' . config('blinzone.name', 'Blinzone'),
        'description' => 'The page you are looking for does not exist or has been moved.',
        'noIndex' => true,
    ];
@endphp

@extends('layouts.app')

@section('content')
<div class="flex min-h-[60vh] flex-col items-center justify-center px-4 text-center bg-white">
    <span class="rounded-full bg-blue-50 px-3.5 py-1 text-xs font-semibold text-blue-700">
        404 Error
    </span>
    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-[lab(11_5.92_-30.18)] sm:text-5xl">
        Page Not Found
    </h1>
    <p class="mt-3 max-w-md text-sm text-zinc-600">
        Sorry, we couldn't find the page you are looking for. It might have been relocated or removed.
    </p>

    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        <a
            href="{{ route('home') }}"
            class="rounded-xl bg-[lab(10_7.05_-29.47)] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
        >
            Back to Homepage
        </a>
        <a
            href="{{ route('contact') }}"
            class="rounded-xl border border-zinc-300 bg-white px-5 py-2.5 text-sm font-semibold text-[lab(11_5.92_-30.18)] transition hover:bg-zinc-50"
        >
            Contact Support
        </a>
    </div>
</div>
@endsection
