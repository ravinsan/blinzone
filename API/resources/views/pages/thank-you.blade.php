@extends('layouts.app')

@section('content')
<section class="flex min-h-[65vh] items-center justify-center bg-gradient-to-b from-blue-50/70 via-white to-white px-4 py-16 sm:px-6">
    <div class="w-full max-w-xl rounded-3xl border border-blue-100 bg-white p-8 text-center shadow-[0_20px_70px_rgba(30,64,175,0.12)] sm:p-12">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
            <svg aria-hidden="true" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="m5 12 4 4L19 6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
        <p class="mt-6 text-xs font-bold uppercase tracking-[0.2em] text-blue-700">
            Project enquiry received
        </p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-indigo-950 sm:text-4xl">
            Thank you for reaching out!
        </h1>
        <p class="mx-auto mt-4 max-w-md text-sm leading-6 text-zinc-600 sm:text-base">
            Your enquiry has been submitted successfully. Our team will review
            your factory or facility requirements and get in touch with you soon.
        </p>
        <a
            href="{{ route('home') }}"
            class="mt-8 inline-flex items-center justify-center rounded-lg bg-[lab(10_7.05_-29.47)] px-6 py-3 text-sm font-bold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
        >
            Go to Home
        </a>
    </div>
</section>
@endsection
