@php
    $fieldClassName = 'mt-1.5 w-full rounded-lg border border-zinc-200 bg-white px-3 py-2.5 text-sm text-[lab(11_5.92_-30.18)] outline-none transition placeholder:text-zinc-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100';
@endphp

<form
    data-consultation-form
    toolname="submit_project_enquiry"
    tooldescription="Submit an industrial factory project or service enquiry on Blinzone with contact details, site location, and work scope."
    class="rounded-2xl border border-blue-100 bg-white p-5 shadow-[0_16px_45px_rgba(30,64,175,0.08)] sm:p-7"
>
    <div class="mb-5">
        <h3 class="mt-1 text-xl font-bold text-indigo-950">
            Discuss Your Factory Project
        </h3>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <label class="text-sm font-semibold text-[lab(11_5.92_-30.18)]">
            Name
            <input
                type="text"
                name="name"
                autocomplete="name"
                required
                maxlength="255"
                placeholder="Your full name"
                toolparamdescription="Full name of the buyer or industrial project contact"
                class="{{ $fieldClassName }}"
            >
        </label>

        <label class="text-sm font-semibold text-[lab(11_5.92_-30.18)]">
            Email
            <input
                type="email"
                name="email"
                autocomplete="email"
                required
                maxlength="255"
                placeholder="you@example.com"
                toolparamdescription="Business or personal email address for enquiry follow-up"
                class="{{ $fieldClassName }}"
            >
        </label>

        <label class="text-sm font-semibold text-[lab(11_5.92_-30.18)]">
            Mobile number
            <input
                type="tel"
                name="phone"
                autocomplete="tel"
                inputmode="tel"
                minlength="10"
                maxlength="18"
                required
                placeholder="+91 70115 56425"
                toolparamdescription="Contact mobile or landline phone number"
                class="{{ $fieldClassName }}"
            >
        </label>

        @if(!empty($serviceId))
            <input type="hidden" name="service_id" value="{{ $serviceId }}">
        @else
            <label class="text-sm font-semibold text-[lab(11_5.92_-30.18)]">
                Project / service type
                <select name="service_id" required class="{{ $fieldClassName }}">
                    <option value="">Select a service</option>
                    @foreach(($services ?? []) as $svcOption)
                        <option value="{{ $svcOption->id }}">
                            {{ $svcOption->categoryName }} - {{ $svcOption->name }}
                        </option>
                    @endforeach
                </select>
            </label>
        @endif

        <label class="text-sm font-semibold text-[lab(11_5.92_-30.18)]">
            State / UT
            <select name="state_id" required disabled class="{{ $fieldClassName }}">
                <option value="">Loading states...</option>
            </select>
        </label>

        <label class="text-sm font-semibold text-[lab(11_5.92_-30.18)]">
            City
            <select name="city_id" required disabled class="{{ $fieldClassName }}">
                <option value="">Choose a state first</option>
            </select>
        </label>

        <label class="text-sm font-semibold text-[lab(11_5.92_-30.18)] sm:col-span-2">
            Factory / Project Site Address
            <textarea
                name="address"
                autocomplete="street-address"
                rows="2"
                maxlength="255"
                required
                placeholder="Enter the Factory / Project Site Address"
                class="{{ $fieldClassName }} resize-y"
            ></textarea>
        </label>

        <label class="text-sm font-semibold text-[lab(11_5.92_-30.18)]">
            Pincode
            <input
                type="text"
                name="pincode"
                inputmode="numeric"
                pattern="[0-9]{6}"
                minlength="6"
                maxlength="6"
                required
                placeholder="201006"
                class="{{ $fieldClassName }}"
            >
        </label>

        <label class="text-sm font-semibold text-[lab(11_5.92_-30.18)]">
            Captcha: <span data-captcha-label>Loading</span>
            <input
                type="text"
                name="captcha"
                inputmode="numeric"
                pattern="[0-9]+"
                autocomplete="off"
                required
                placeholder="Enter answer"
                class="{{ $fieldClassName }}"
            >
        </label>

        <label class="text-sm font-semibold text-[lab(11_5.92_-30.18)] sm:col-span-2">
            Message
            <textarea
                name="message"
                rows="3"
                required
                placeholder="Describe the factory work or project you need..."
                class="{{ $fieldClassName }} resize-y"
            ></textarea>
        </label>
    </div>

    <p data-location-error role="alert" class="hidden mt-3 text-sm text-red-700"></p>

    <button
        type="submit"
        class="mt-4 w-full rounded-lg bg-[lab(10_7.05_-29.47)] px-5 py-3 text-sm font-bold text-white transition hover:bg-[lab(62_57.35_71.1)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:cursor-not-allowed disabled:opacity-60 cursor-pointer"
    >
        Request project consultation
    </button>

    <p data-form-feedback role="status" class="hidden"></p>
</form>

<div id="enquiry-success-dialog" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-indigo-950/55 p-4 backdrop-blur-sm">
    <div
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="enquiry-success-title"
        aria-describedby="enquiry-success-message"
        class="w-full max-w-md rounded-2xl bg-white p-7 text-center shadow-2xl sm:p-9"
    >
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
            <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="m5 12 4 4L19 6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
        <h2 id="enquiry-success-title" class="mt-5 text-2xl font-extrabold text-indigo-950">
            Request sent successfully!
        </h2>
        <p id="enquiry-success-message" class="mt-2 text-sm leading-6 text-zinc-600">
            Thank you for sharing your project requirements. Our team will get in touch with you soon.
        </p>
        <button
            type="button"
            data-dialog-ok
            class="mt-6 inline-flex min-w-28 items-center justify-center rounded-lg bg-[lab(10_7.05_-29.47)] px-6 py-3 text-sm font-bold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer"
        >
            OK
        </button>
    </div>
</div>
