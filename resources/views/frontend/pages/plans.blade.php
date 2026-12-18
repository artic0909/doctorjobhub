@extends('frontend.layouts.app')

@section('title', 'Subscription Plans & Recruitment Credits | DrJobHub')
@section('meta_description', 'Compare monthly and yearly hospital subscription plans, pay-per-job posting, and recruitment credit packs on DrJobHub.')

@section('content')
    <section class="border-b border-[#d7e5f5] bg-gradient-to-r from-[#eaf3fc] via-[#f5f9ff] to-[#eef6fd] py-12 text-center">
        <div class="mx-auto max-w-[900px] px-4 sm:px-6 lg:px-8">
            <span class="hero-animate inline-block rounded-md bg-[#e4f6ee] px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#0e8a4e]">
                Subscription &amp; Payment Module
            </span>
            <h1 class="hero-animate-delay-1 mt-3 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-4xl">
                Transparent Recruitment Plans
            </h1>
            <p class="hero-animate-delay-2 mt-2.5 text-sm text-[#4a6385] sm:text-base">
                Start with 1 free doctor CV/contact unlock, post pay-per-job vacancies, or save with monthly and yearly hospital subscription plans.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8">
        <div class="reveal-section grid grid-cols-1 gap-6 md:grid-cols-3">
            {{-- Pay-Per-Job --}}
            <article class="flex flex-col justify-between rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
                <div>
                    <h2 class="text-xl font-extrabold text-[#0f2d59]">Pay-Per-Job</h2>
                    <p class="mt-1 text-xs text-[#526a8a]">Ideal for clinics &amp; single-role hiring</p>
                    <p class="mt-5 text-3xl font-extrabold text-[#0f2d59]">₹999 <span class="text-sm font-medium text-[#647b99]">/ job post</span></p>
                    <ul class="mt-6 space-y-3 text-sm text-[#2c4465]">
                        <li>&#10003; 1 Admin-Approved Job Vacancy</li>
                        <li>&#10003; 1 Free Doctor CV / Contact Unlock</li>
                        <li>&#10003; Email, SMS &amp; In-App Candidate Alerts</li>
                        <li>&#10003; Online Payment Gateway &amp; Receipt</li>
                    </ul>
                </div>
                <a href="{{ route('hospital.register') }}" class="mt-8 inline-flex w-full justify-center rounded-lg border-[1.5px] border-[#0b5ed7] px-5 py-2.5 text-sm font-bold text-[#0b5ed7] transition hover:bg-[#eef5fc]">
                    Choose Pay-Per-Job
                </a>
            </article>

            {{-- Monthly Subscription --}}
            <article class="flex flex-col justify-between rounded-2xl border-2 border-[#0b5ed7] bg-white p-6 shadow-[0_14px_34px_rgba(11,94,215,0.14)] transition-all duration-300 hover:-translate-y-1">
                <div>
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-extrabold text-[#0f2d59]">Monthly Plan</h2>
                        <span class="rounded-md bg-[#e8f3fd] px-2.5 py-0.5 text-xs font-bold text-[#0b5ed7]">Most Popular</span>
                    </div>
                    <p class="mt-1 text-xs text-[#526a8a]">Best for active multi-speciality hospitals</p>
                    <p class="mt-5 text-3xl font-extrabold text-[#0b5ed7]">₹4,999 <span class="text-sm font-medium text-[#647b99]">/ month</span></p>
                    <ul class="mt-6 space-y-3 text-sm text-[#2c4465]">
                        <li>&#10003; Up to 10 Active Job Vacancies</li>
                        <li>&#10003; 25 Recruitment Credits (CV Unlocks)</li>
                        <li>&#10003; Shortlist &amp; Contact Doctors Directly</li>
                        <li>&#10003; Hospital Directory Listing</li>
                        <li>&#10003; Auto-Renewal Management</li>
                    </ul>
                </div>
                <a href="{{ route('hospital.register') }}" class="mt-8 inline-flex w-full justify-center rounded-lg bg-gradient-to-r from-[#0b5ed7] to-[#084298] px-5 py-2.5 text-sm font-bold text-white shadow-md transition hover:scale-[1.01]">
                    Start Monthly Plan
                </a>
            </article>

            {{-- Yearly Subscription --}}
            <article class="flex flex-col justify-between rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
                <div>
                    <h2 class="text-xl font-extrabold text-[#0f2d59]">Yearly Enterprise</h2>
                    <p class="mt-1 text-xs text-[#526a8a]">Maximum value for hospital chains</p>
                    <p class="mt-5 text-3xl font-extrabold text-[#0e8a4e]">₹44,999 <span class="text-sm font-medium text-[#647b99]">/ year</span></p>
                    <ul class="mt-6 space-y-3 text-sm text-[#2c4465]">
                        <li>&#10003; Unlimited Job Postings</li>
                        <li>&#10003; 300+ Annual Recruitment Credits</li>
                        <li>&#10003; Featured Hospital Advertisement Banner</li>
                        <li>&#10003; Priority KYC &amp; Dedicated Support</li>
                    </ul>
                </div>
                <a href="{{ route('contact') }}" class="mt-8 inline-flex w-full justify-center rounded-lg border-[1.5px] border-[#0e8a4e] px-5 py-2.5 text-sm font-bold text-[#0e8a4e] transition hover:bg-[#e8f7ef]">
                    Contact Sales Team
                </a>
            </article>
        </div>
    </section>
@endsection
