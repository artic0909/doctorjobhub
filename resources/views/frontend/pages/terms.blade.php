@extends('frontend.layouts.app')

@section('title', 'Terms & Conditions | DrJobHub')
@section('meta_description', 'Review DrJobHub\'s Terms & Conditions for doctor profiles, hospital job postings, KYC verification, subscriptions, and recruitment credits.')

@section('content')
    <section class="mx-auto max-w-[900px] px-4 py-12 sm:px-6 lg:px-8">
        <div class="hero-animate rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs sm:p-10">
            <p class="text-xs font-bold uppercase tracking-wider text-[#0b5ed7]">Legal Documentation</p>
            <h1 class="mt-2 text-3xl font-extrabold text-[#0f2d59]">Terms &amp; Conditions</h1>
            <p class="mt-2 text-xs text-[#647b99]">Last updated: {{ date('F Y') }}</p>

            <div class="mt-6 space-y-6 text-sm leading-relaxed text-[#3b5577]">
                <div>
                    <h2 class="text-base font-bold text-[#0f2d59]">1. Account Eligibility &amp; KYC Verification</h2>
                    <p class="mt-1.5">Doctors and hospitals must provide accurate registration and KYC details. DrJobHub reserves the right to suspend unverified or misleading accounts.</p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-[#0f2d59]">2. Job Postings &amp; Admin Approval</h2>
                    <p class="mt-1.5">All hospital job vacancies are subject to admin review and approval prior to publication. Spam, fraudulent, or non-medical listings are strictly prohibited.</p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-[#0f2d59]">3. Subscriptions, Credits &amp; Payments</h2>
                    <p class="mt-1.5">Hospital subscription plans (monthly/yearly), pay-per-job postings, and recruitment credit packs are billed through our integrated online payment gateway. Unused credits remain subject to active plan terms.</p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-[#0f2d59]">4. Contact</h2>
                    <p class="mt-1.5">Questions regarding these terms may be sent to <a href="mailto:admin@drjobhub.com" class="font-semibold text-[#0b5ed7] hover:underline">admin@drjobhub.com</a>.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
