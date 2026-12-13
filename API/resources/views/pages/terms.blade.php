@extends('layouts.app')

@section('content')
@component('partials.legal-layout', [
    'legalTitle' => 'Terms of Service',
    'lastUpdated' => 'Last updated: December 13, 2026 · Agreement between user and ' . config('blinzone.name'),
    'sections' => [
        ['id' => 'acceptance', 'title' => 'Acceptance of Terms'],
        ['id' => 'marketplace', 'title' => 'Intermediary Marketplace Role'],
        ['id' => 'enquiries', 'title' => 'Enquiries & Quotations'],
        ['id' => 'providers', 'title' => 'Service Provider Terms'],
        ['id' => 'conduct-ip', 'title' => 'Acceptable Use & IP'],
        ['id' => 'liability', 'title' => 'Disclaimers & Liability'],
        ['id' => 'law-contact', 'title' => 'Governing Law & Contact'],
    ],
])
<section id="acceptance" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">1. Acceptance of Terms</h2>
    <p class="mt-3 text-sm leading-7 text-zinc-600 sm:text-base">
        By accessing or using the {{ config('blinzone.name') }} website to browse industrial
        services, submit project enquiries, or apply to register as an industrial service
        provider, you agree to be bound by these Terms of Service. If you are using the platform
        on behalf of a company, factory, or organization, you confirm that you have authority to
        accept these terms on its behalf. If you do not agree, please discontinue use of the site.
    </p>
</section>

<section id="marketplace" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">2. Intermediary Marketplace Role</h2>
    <div class="mt-3 space-y-4 text-sm leading-7 text-zinc-600 sm:text-base">
        <p>
            {{ config('blinzone.name') }} acts solely as an online discovery and enquiry
            platform helping businesses connect with independent contractors and industrial
            service providers across categories such as factory construction, fabrication, piping,
            electrical systems, machinery installation, and plant maintenance.
        </p>
        <p>
            {{ config('blinzone.name') }} does not directly manufacture equipment, supply labour,
            execute on-site construction or engineering work, or act as a party to contracts
            between buyers and providers. We do not guarantee that any specific provider is
            available, qualified for a particular site requirement, or will accept a project.
        </p>
    </div>
</section>

<section id="enquiries" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">3. Enquiries, Project Scope &amp; Quotations</h2>
    <div class="mt-3 space-y-4 text-sm leading-7 text-zinc-600 sm:text-base">
        <p>
            Submitting an enquiry on {{ config('blinzone.name') }} is a request for discussion or
            quotation and does not create a binding contract or guarantee pricing, availability, or
            completion timelines. Listed service information is provided for general overview only.
        </p>
        <p>
            All technical specifications, site measurements, engineering drawings, materials,
            commercial pricing, taxes, milestones, payment schedules, changes, and cancellation
            terms must be reviewed and agreed in writing directly between the buyer and the chosen
            service provider before work commences.
        </p>
    </div>
</section>

<section id="providers" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">4. Service Provider Registration &amp; Responsibilities</h2>
    <div class="mt-3 space-y-4 text-sm leading-7 text-zinc-600 sm:text-base">
        <p>
            Contractors and businesses submitting vendor registration details confirm that all
            company information, contact details, service categories, and operating locations are
            accurate and up to date. Submission does not guarantee listing approval or enquiry
            volume. {{ config('blinzone.name') }} reserves the right to review, approve, reject,
            suspend, or remove any listing at its discretion.
        </p>
        <p>
            Independent service providers are solely responsible for their workforce, engineering
            standards, statutory registrations, tax compliance, workplace safety, permits, insurance,
            warranties, and execution of agreed work.
        </p>
    </div>
</section>

<section id="conduct-ip" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">5. Acceptable Use &amp; Intellectual Property</h2>
    <div class="mt-3 space-y-4 text-sm leading-7 text-zinc-600 sm:text-base">
        <p>
            You agree not to submit false, duplicate, misleading, or unsolicited spam enquiries or
            registrations, scrape or copy directory data through automated tools, upload malicious
            or unlawful files, or interfere with platform security and availability.
        </p>
        <p>
            All {{ config('blinzone.name') }} trademarks, logos, website design, and platform
            content remain the property of {{ config('blinzone.name') }} or its licensors. Users
            retain ownership of the project descriptions, specifications, and materials they submit,
            while granting {{ config('blinzone.name') }} a limited right to review and share those
            materials with relevant providers to process their enquiry.
        </p>
    </div>
</section>

<section id="liability" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">6. Disclaimers &amp; Limitation of Liability</h2>
    <div class="mt-3 space-y-4 text-sm leading-7 text-zinc-600 sm:text-base">
        <p>
            The website is provided on an "as available" basis without warranties of any kind
            regarding uninterrupted availability, accuracy of third-party information, or fitness
            for a specific industrial project. Buyers should conduct independent technical and
            commercial due diligence before engaging any provider.
        </p>
        <p>
            To the fullest extent permitted by applicable law, {{ config('blinzone.name') }} shall
            not be liable for indirect, incidental, or consequential damages, project delays, site
            incidents, workmanship defects, or commercial disputes between buyers and providers.
            Nothing in these terms limits rights or liabilities that cannot be excluded under
            applicable law.
        </p>
    </div>
</section>

<section id="law-contact" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">7. Governing Law &amp; Contact</h2>
    <div class="mt-3 space-y-4 text-sm leading-7 text-zinc-600 sm:text-base">
        <p>
            These Terms of Service are governed by the applicable laws of India. We may update
            these terms from time to time by publishing an updated version on this page; continued
            use of the website constitutes acceptance of the revised terms.
        </p>
        <div class="rounded-xl border border-blue-100 bg-blue-50/50 p-4 text-sm text-zinc-700">
            <p class="font-semibold text-indigo-950">Support &amp; Legal Notices</p>
            <p class="mt-1">
                Email:
                <a href="mailto:{{ config('blinzone.contact.email') }}" class="font-semibold text-blue-700 underline underline-offset-2">
                    {{ config('blinzone.contact.email') }}
                </a>
            </p>
            <p class="mt-1">Phone: {{ config('blinzone.contact.phone') }}</p>
            <p class="mt-1">Address: {{ config('blinzone.contact.address') }}</p>
        </div>
    </div>
</section>
@endcomponent
@endsection
