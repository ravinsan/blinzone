@extends('layouts.app')

@section('content')
@php
    $fieldClassName = 'mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100';
@endphp

<section class="relative isolate overflow-hidden bg-gradient-to-br from-blue-50 via-white to-indigo-50 px-4 py-12 sm:px-6 sm:py-16">
    <div aria-hidden="true" class="absolute -right-24 -top-24 -z-10 h-80 w-80 rounded-full bg-blue-100/70 blur-3xl"></div>

    <div class="mx-auto max-w-6xl">
        <div class="mx-auto mb-9 max-w-2xl text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white/80 px-4 py-2 text-xs font-bold uppercase tracking-[0.16em] text-blue-700 shadow-sm">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Industrial Partner Registration
            </span>
            <h1 class="mt-5 text-3xl font-black tracking-tight text-[lab(11_5.92_-30.18)] sm:text-5xl">
                Bring your expertise
                <span class="block text-[lab(61_59.09_70.31)]">to factory projects</span>
            </h1>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-6 text-slate-600 sm:text-base">
                Register your industrial business to connect with companies
                planning factory construction, setup, and ongoing facility work.
            </p>
        </div>

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
            <form
                data-vendor-form
                class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-[0_24px_80px_rgba(30,64,175,0.12)] sm:p-8"
            >
                <div class="mb-7 flex items-start gap-4 border-b border-slate-100 pb-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
                        <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M16 13v.01M16 16v.01M16 19v.01" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-950">Vendor registration</h2>
                        <p class="mt-1 text-sm leading-5 text-slate-500">
                            Fields marked with <span class="text-rose-600">*</span> are required.
                        </p>
                    </div>
                </div>

                <div class="grid gap-x-5 gap-y-5 sm:grid-cols-2">
                    <label class="text-sm font-semibold text-slate-700">
                        Business name <span class="text-rose-600">*</span>
                        <input
                            name="business_name"
                            type="text"
                            autocomplete="organization"
                            required
                            maxlength="255"
                            placeholder="e.g. Gour City"
                            class="{{ $fieldClassName }}"
                        >
                    </label>

                    <label class="text-sm font-semibold text-slate-700">
                        Owner name <span class="text-rose-600">*</span>
                        <input
                            name="owner_name"
                            type="text"
                            autocomplete="name"
                            required
                            maxlength="255"
                            placeholder="Your full name"
                            class="{{ $fieldClassName }}"
                        >
                    </label>

                    <label class="text-sm font-semibold text-slate-700">
                        Mobile number <span class="text-rose-600">*</span>
                        <input
                            name="phone"
                            type="tel"
                            autocomplete="tel"
                            inputmode="tel"
                            required
                            maxlength="30"
                            placeholder="e.g. 7011556425"
                            class="{{ $fieldClassName }}"
                        >
                    </label>

                    <label class="text-sm font-semibold text-slate-700">
                        Email address <span class="text-rose-600">*</span>
                        <input
                            name="email"
                            type="email"
                            autocomplete="email"
                            required
                            maxlength="255"
                            placeholder="you@example.com"
                            class="{{ $fieldClassName }}"
                        >
                    </label>

                    <div class="sm:col-span-2">
                        <h3 class="text-base font-bold text-slate-900">
                            Business / service address
                        </h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Enter the location where your business or team operates.
                        </p>
                    </div>

                    <label class="text-sm font-semibold text-slate-700">
                        Address line 1 <span class="text-rose-600">*</span>
                        <input
                            name="address_1"
                            type="text"
                            autocomplete="address-line1"
                            required
                            maxlength="255"
                            placeholder="Building, street or locality"
                            class="{{ $fieldClassName }}"
                        >
                    </label>

                    <label class="text-sm font-semibold text-slate-700">
                        Address line 2 <span class="text-rose-600">*</span>
                        <input
                            name="address_2"
                            type="text"
                            autocomplete="address-line2"
                            required
                            maxlength="255"
                            placeholder="Apartment, floor or area"
                            class="{{ $fieldClassName }}"
                        >
                    </label>

                    <label class="text-sm font-semibold text-slate-700">
                        Sector <span class="text-rose-600">*</span>
                        <input
                            name="sector"
                            type="text"
                            required
                            maxlength="100"
                            placeholder="Enter sector"
                            class="{{ $fieldClassName }}"
                        >
                    </label>

                    <label class="text-sm font-semibold text-slate-700">
                        Landmark <span class="text-rose-600">*</span>
                        <input
                            name="landmark"
                            type="text"
                            required
                            maxlength="255"
                            placeholder="Nearby landmark"
                            class="{{ $fieldClassName }}"
                        >
                    </label>

                    <label class="text-sm font-semibold text-slate-700">
                        State / UT <span class="text-rose-600">*</span>
                        <select name="state_id" required disabled class="{{ $fieldClassName }}">
                            <option value="">Loading states...</option>
                        </select>
                    </label>

                    <label class="text-sm font-semibold text-slate-700">
                        City <span class="text-rose-600">*</span>
                        <select name="city_id" required disabled class="{{ $fieldClassName }}">
                            <option value="">Choose a state first</option>
                        </select>
                    </label>

                    <label class="text-sm font-semibold text-slate-700 sm:col-span-2">
                        Industrial services and capabilities
                        <textarea
                            name="description"
                            rows="3"
                            placeholder="Describe your factory, construction, or industrial services"
                            class="{{ $fieldClassName }} resize-y"
                        ></textarea>
                    </label>

                    <label class="text-sm font-semibold text-slate-700">
                        Business logo
                        <input
                            name="logo"
                            type="file"
                            accept="image/*"
                            class="{{ $fieldClassName }} file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-blue-700"
                        >
                    </label>
                </div>

                <p data-location-error role="alert" class="hidden mt-5 rounded-xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-800"></p>
                <p data-form-error role="alert" class="hidden mt-5 rounded-xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-800"></p>

                <button
                    type="submit"
                    class="mt-7 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[lab(10_7.05_-29.47)] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-700/20 transition hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 disabled:cursor-not-allowed disabled:opacity-60 cursor-pointer"
                >
                    <span data-submit-label>Register as an industrial partner</span>
                    <svg data-submit-arrow aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </form>

            <aside class="rounded-3xl bg-slate-950 p-6 text-white shadow-xl sm:p-7">
                <span class="inline-flex rounded-full bg-white/10 px-3 py-1.5 text-xs font-bold text-blue-200">
                    Work with Blinzone
                </span>
                <h2 class="mt-5 text-2xl font-extrabold leading-tight">
                    Connect with factory project opportunities.
                </h2>
                <p class="mt-3 text-sm leading-6 text-slate-300">
                    Tell us about your industrial capabilities. Our team will
                    review your registration and contact you about the next steps.
                </p>
                <ul class="mt-7 space-y-4">
                    @foreach([
                        'Connect with factory owners and project teams',
                        'Present your industrial services and capabilities',
                        'Discuss suitable project opportunities',
                    ] as $item)
                        <li class="flex items-start gap-3 text-sm">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-400/15 text-emerald-300">
                                <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor">
                                    <path d="m4 10 4 4 8-8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="text-slate-200">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-8 border-t border-white/10 pt-5 text-xs leading-5 text-slate-400">
                    Register your business to discuss construction, installation,
                    maintenance, and other factory-related work.
                </div>
            </aside>
        </div>
    </div>
</section>

<div id="vendor-success-dialog" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
    <div
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="vendor-success-title"
        aria-describedby="vendor-success-message"
        class="w-full max-w-md rounded-3xl bg-white p-7 text-center shadow-2xl sm:p-9"
    >
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
            <svg aria-hidden="true" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="m5 12 4 4L19 6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
        <h2 id="vendor-success-title" class="mt-5 text-2xl font-extrabold text-slate-950">
            Registration submitted!
        </h2>
        <p id="vendor-success-message" class="mt-3 text-sm leading-6 text-slate-600">
            Thank you for registering with Blinzone. Our team will review
            your details and contact you shortly.
        </p>
        <button
            type="button"
            data-dialog-ok
            class="mt-7 inline-flex min-w-36 items-center justify-center rounded-xl bg-blue-700 px-6 py-3 text-sm font-bold text-white transition hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 cursor-pointer"
        >
            Continue
        </button>
    </div>
</div>
@endsection
