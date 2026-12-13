@extends('layouts.app')

@section('content')
@component('partials.legal-layout', [
    'legalTitle' => 'Privacy Policy',
    'lastUpdated' => 'Last updated: December 13, 2026',
    'sections' => [
        ['id' => 'overview', 'title' => 'Overview & Role'],
        ['id' => 'information', 'title' => 'Information We Collect'],
        ['id' => 'use', 'title' => 'How We Use Your Data'],
        ['id' => 'sharing', 'title' => 'Data Sharing & Project Details'],
        ['id' => 'cookies-security', 'title' => 'Cookies, Security & Retention'],
        ['id' => 'rights', 'title' => 'Your Rights & Contact'],
    ],
])
<section id="overview" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">1. Overview &amp; Platform Role</h2>
    <p class="mt-3 text-sm leading-7 text-zinc-600 sm:text-base">
        {{ config('blinzone.name') }} operates an industrial marketplace and project enquiry
        platform that helps businesses, factories, and buyers in India connect with independent
        industrial service providers and contractors. This Privacy Policy explains how we handle
        information submitted through our website.
    </p>
</section>

<section id="information" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">2. Information We Collect</h2>
    <div class="mt-3 space-y-4 text-sm leading-7 text-zinc-600 sm:text-base">
        <p>
            We collect the information you directly submit when posting an industrial service
            enquiry, contacting our support team, or submitting a vendor registration request.
            Depending on the form you use, this may include your name, phone number, email
            address, business or company details, site state, city, address, pincode, selected
            service category, project specifications, and any supporting files or images you
            provide.
        </p>
        <p>
            Standard web server logs (such as IP address, browser user-agent, request timestamp,
            and requested URL) may also be recorded by our hosting and application infrastructure
            to maintain platform security, troubleshoot errors, and prevent spam or abuse.
        </p>
    </div>
</section>

<section id="use" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">3. How We Use Your Data</h2>
    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm leading-7 text-zinc-600 sm:text-base">
        <li>Recording, reviewing, and responding to factory construction, setup, fabrication, and industrial service enquiries.</li>
        <li>Sharing relevant project requirement details with suitable independent industrial providers or internal coordinators to address your enquiry.</li>
        <li>Reviewing vendor registration applications, verifying submitted business details where required, and managing directory listings.</li>
        <li>Communicating updates regarding your enquiry, vendor listing, or support request.</li>
        <li>Protecting the security and integrity of the platform and complying with applicable laws in India.</li>
    </ul>
</section>

<section id="sharing" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">4. Data Sharing &amp; Project Details</h2>
    <div class="mt-3 space-y-4 text-sm leading-7 text-zinc-600 sm:text-base">
        <p>
            We do not sell your personal information to third-party advertisers. When necessary to
            respond to a project enquiry, relevant contact information, site location, and project
            requirements may be shared with independent service providers or contractors involved
            in discussing or quoting for that request.
        </p>
        <p>
            If you choose to contact us via external channels linked on the website—such as phone,
            email, or WhatsApp—communications through those channels are also subject to the
            privacy practices of those external providers. Please avoid including sensitive trade
            secrets or confidential proprietary designs unless needed to evaluate your enquiry.
        </p>
    </div>
</section>

<section id="cookies-security" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">5. Cookies, Security &amp; Retention</h2>
    <div class="mt-3 space-y-4 text-sm leading-7 text-zinc-600 sm:text-base">
        <p>
            Our website uses essential session cookies and security tokens (such as CSRF protection)
            required for reliable form submission and basic site operation.
        </p>
        <p>
            We take reasonable technical and administrative precautions to protect information
            submitted through {{ config('blinzone.name') }}. However, no method of online
            transmission or electronic storage can be guaranteed completely secure. We retain
            enquiry, vendor, and support records only for as long as needed to handle requests,
            maintain active listings, or satisfy legal and operational requirements.
        </p>
    </div>
</section>

<section id="rights" class="scroll-mt-32 rounded-2xl border border-zinc-100 bg-white p-4 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold text-indigo-950">6. Your Rights &amp; Contact</h2>
    <div class="mt-3 space-y-4 text-sm leading-7 text-zinc-600 sm:text-base">
        <p>
            Subject to identity verification and applicable Indian law, you may contact us to ask
            about, update, or request deletion of personal information you have submitted through
            the platform. We may update this Privacy Policy from time to time by posting the revised
            version on this page.
        </p>
        <div class="rounded-xl border border-blue-100 bg-blue-50/50 p-4 text-sm text-zinc-700">
            <p class="font-semibold text-indigo-950">Privacy &amp; Support Contact</p>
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
