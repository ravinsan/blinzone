@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl space-y-8 px-4 pb-12 pt-8 sm:px-6 sm:pb-14 sm:pt-10 lg:px-8">
    <div class="text-center space-y-3">
        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
            Get in Touch
        </span>
        <h1 class="text-4xl font-extrabold text-[lab(11_5.92_-30.18)] sm:text-5xl">
            Discuss Your Factory Project
        </h1>
        <p class="text-sm text-zinc-500 max-w-lg mx-auto">
            Tell us what you are building, installing, or maintaining. Our team can help you discuss the next step.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        {{-- Contact Info Card --}}
        <div class="rounded-3xl border border-zinc-200 bg-zinc-50 p-8 space-y-6">
            <h2 class="text-xl font-bold text-[lab(11_5.92_-30.18)]">Contact Information</h2>
            <div class="space-y-4 text-sm text-zinc-600">
                <div>
                    <p class="font-semibold text-[lab(11_5.92_-30.18)]">Support Email</p>
                    <a href="mailto:{{ config('blinzone.contact.email') }}" class="text-blue-600 hover:underline">
                        {{ config('blinzone.contact.email') }}
                    </a>
                </div>
                <div>
                    <p class="font-semibold text-[lab(11_5.92_-30.18)]">Phone Hotline</p>
                    <a href="tel:{{ config('blinzone.contact.phone') }}" class="text-blue-600 hover:underline">
                        {{ config('blinzone.contact.phone') }}
                    </a>
                </div>
                <div>
                    <p class="font-semibold text-[lab(11_5.92_-30.18)]">Address</p>
                    <p>{{ config('blinzone.contact.address') }}</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-5 border border-zinc-200/80 text-xs text-zinc-500 space-y-1">
                <p class="font-bold text-zinc-800">Project enquiries</p>
                <p>Share your factory or facility requirements with our team.</p>
            </div>
        </div>

        {{-- Form Card --}}
        @include('partials.consultation-form', ['services' => $enquiryServices])
    </div>
</div>
@endsection
