@extends('frontend.layouts.app')

@section('title', 'About Us | DrJobHub – Healthcare Recruitment Platform')
@section('meta_description', 'Learn about DrJobHub, India\'s dedicated healthcare recruitment platform connecting KYC-verified doctors with accredited hospitals.')

@section('content')
    {{-- Page Header --}}
    <section class="border-b border-[#d7e5f5] bg-gradient-to-r from-[#eaf3fc] via-[#f5f9ff] to-[#eef6fd] py-10 sm:py-14">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="hero-animate text-xs font-bold uppercase tracking-wider text-[#0e8a4e]">About DrJobHub</p>
            <h1 class="hero-animate-delay-1 mt-2 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-4xl lg:text-[2.65rem]">
                Connecting Verified Doctors with Leading Hospitals Across India
            </h1>
            <p class="hero-animate-delay-2 mt-3 max-w-3xl text-sm leading-relaxed text-[#4a6385] sm:text-base">
                DrJobHub.co.in was built exclusively for India’s medical ecosystem — replacing unverified generic job boards with a trusted, KYC-checked recruitment platform for doctors, clinics, and multi-speciality hospitals.
            </p>
        </div>
    </section>

    {{-- Mission, Vision & Trust --}}
    <section class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8">
        <div class="reveal-section grid grid-cols-1 gap-6 md:grid-cols-3">
            <article class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs transition hover:-translate-y-1 hover:shadow-md">
                <span class="icon-3d-badge animate-float-gentle inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#3b82f6] to-[#0b5ed7] text-white" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
                <h2 class="mt-4 text-lg font-extrabold text-[#0f2d59]">Our Mission</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#466082]">
                    To make medical recruitment fast, transparent, and reliable — helping doctors find rewarding clinical roles and enabling hospitals to hire qualified specialists without delays.
                </p>
            </article>

            <article class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs transition hover:-translate-y-1 hover:shadow-md">
                <span class="icon-3d-badge animate-float-delay-1 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#34d399] to-[#0e8a4e] text-white" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
                <h2 class="mt-4 text-lg font-extrabold text-[#0f2d59]">Verified Trust</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#466082]">
                    Every doctor and hospital undergoes KYC verification, and our admin team reviews job vacancies before publication so both sides connect with complete confidence.
                </p>
            </article>

            <article class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs transition hover:-translate-y-1 hover:shadow-md">
                <span class="icon-3d-badge animate-float-delay-2 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#38bdf8] to-[#0284c7] text-white" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                </span>
                <h2 class="mt-4 text-lg font-extrabold text-[#0f2d59]">Pan-India Reach</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#466082]">
                    Search and recruit across major Indian states, metro cities, and tier-2/3 healthcare hubs by speciality, qualification (MBBS, MD, MS, DNB, DM/MCh), and experience.
                </p>
            </article>
        </div>

        {{-- How Quality & Verification Works --}}
        <div class="reveal-section mt-10 rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs sm:p-8">
            <h2 class="text-xl font-extrabold text-[#0f2d59] sm:text-2xl">How DrJobHub Ensures Quality &amp; Security</h2>
            <p class="mt-1.5 text-sm text-[#4a6385]">A structured 4-stage workflow managed through dedicated Doctor, Hospital, and Admin portals.</p>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-4">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#0b5ed7] text-xs font-bold text-white">1</span>
                    <h3 class="mt-3 text-sm font-extrabold text-[#0f2d59]">OTP &amp; KYC Onboarding</h3>
                    <p class="mt-1 text-xs leading-relaxed text-[#526a8a]">Doctors register via Mobile OTP and submit medical credentials; hospitals submit facility KYC documents.</p>
                </div>
                <div class="rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-4">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#0b5ed7] text-xs font-bold text-white">2</span>
                    <h3 class="mt-3 text-sm font-extrabold text-[#0f2d59]">Admin Verification</h3>
                    <p class="mt-1 text-xs leading-relaxed text-[#526a8a]">Our admin team verifies KYC records and manually approves every hospital vacancy before it goes live.</p>
                </div>
                <div class="rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-4">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#0e8a4e] text-xs font-bold text-white">3</span>
                    <h3 class="mt-3 text-sm font-extrabold text-[#0f2d59]">Real-Time Alerts</h3>
                    <p class="mt-1 text-xs leading-relaxed text-[#526a8a]">Matching doctors receive instant Email, SMS, and in-app notifications for newly approved vacancies.</p>
                </div>
                <div class="rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-4">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#0e8a4e] text-xs font-bold text-white">4</span>
                    <h3 class="mt-3 text-sm font-extrabold text-[#0f2d59]">Direct CV &amp; Hiring</h3>
                    <p class="mt-1 text-xs leading-relaxed text-[#526a8a]">Hospitals shortlist candidates, use their 1 free unlock or recruitment credits to view PDF CVs, and hire directly.</p>
                </div>
            </div>
        </div>

        {{-- Dual Value Breakdown --}}
        <div class="reveal-section mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-[#d7e5f5] bg-gradient-to-b from-white to-[#eef7f2] p-6 shadow-xs">
                <span class="rounded-md bg-[#e8f7ef] px-2.5 py-1 text-xs font-bold text-[#0e8a4e]">For Doctors</span>
                <h2 class="mt-3 text-xl font-extrabold text-[#0f2d59]">Built for Medical Careers</h2>
                <ul class="mt-4 space-y-2.5 text-sm font-medium text-[#2c4465]">
                    <li>&#10003; Free doctor profile creation with Mobile OTP</li>
                    <li>&#10003; Build online CV or upload CV in PDF format</li>
                    <li>&#10003; Search jobs by state, city, department &amp; experience</li>
                    <li>&#10003; Track application progress &amp; receive instant alerts</li>
                </ul>
                <a href="{{ route('doctor.register') }}" class="btn-sheen mt-6 inline-flex items-center rounded-lg bg-[#0e8a4e] px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#0a6e3d]">
                    Register as Doctor &rarr;
                </a>
            </div>

            <div class="rounded-2xl border border-[#d7e5f5] bg-gradient-to-b from-white to-[#eef5fc] p-6 shadow-xs">
                <span class="rounded-md bg-[#e8f3fd] px-2.5 py-1 text-xs font-bold text-[#0b5ed7]">For Hospitals</span>
                <h2 class="mt-3 text-xl font-extrabold text-[#0f2d59]">Built for Healthcare Recruiters</h2>
                <ul class="mt-4 space-y-2.5 text-sm font-medium text-[#2c4465]">
                    <li>&#10003; Verified hospital profile &amp; featured directory ads</li>
                    <li>&#10003; Post, edit, and manage vacancies with ease</li>
                    <li>&#10003; Filter doctor database by location &amp; availability</li>
                    <li>&#10003; 1 free CV/contact unlock + flexible credit plans</li>
                </ul>
                <a href="{{ route('hospital.register') }}" class="btn-sheen mt-6 inline-flex items-center rounded-lg bg-[#0b5ed7] px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#084298]">
                    Register Hospital &rarr;
                </a>
            </div>
        </div>
    </section>
@endsection
