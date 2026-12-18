@extends('frontend.layouts.app')

@section('title', 'About Us | DrJobHub – Healthcare Recruitment Platform')
@section('meta_description', 'Learn about DrJobHub, India\'s trusted healthcare recruitment platform connecting KYC-verified doctors with accredited hospitals.')

@section('content')
    <section class="border-b border-[#d7e5f5] bg-gradient-to-r from-[#eaf3fc] via-[#f5f9ff] to-[#eef6fd] py-12">
        <div class="mx-auto max-w-[1100px] px-4 sm:px-6 lg:px-8">
            <p class="hero-animate text-xs font-bold uppercase tracking-wider text-[#0e8a4e]">About DrJobHub</p>
            <h1 class="hero-animate-delay-1 mt-2 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-4xl">
                Connecting Doctors with Hospitals for Better Healthcare
            </h1>
            <p class="hero-animate-delay-2 mt-3 max-w-2xl text-sm leading-relaxed text-[#4a6385] sm:text-base">
                DrJobHub.co.in is built specifically for India’s medical ecosystem — helping qualified doctors discover verified hospital careers and enabling hospitals to recruit specialists faster.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-[1100px] px-4 py-12 sm:px-6 lg:px-8">
        <div class="reveal-section grid grid-cols-1 gap-8 md:grid-cols-2">
            <div class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs">
                <h2 class="text-xl font-extrabold text-[#0f2d59]">Our Mission</h2>
                <p class="mt-3 text-sm leading-relaxed text-[#466082]">
                    Traditional job boards are noisy and unverified. DrJobHub solves healthcare hiring with mandatory KYC verification for both doctors and hospitals, admin-approved job vacancies, structured CV management, and multi-channel alerts.
                </p>
            </div>
            <div class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs">
                <h2 class="text-xl font-extrabold text-[#0f2d59]">Why Healthcare Teams Trust Us</h2>
                <ul class="mt-3 space-y-2.5 text-sm font-medium text-[#2c4465]">
                    <li>&#10003; Mobile OTP registration &amp; KYC verification</li>
                    <li>&#10003; Manual admin approval for every hospital vacancy</li>
                    <li>&#10003; Direct PDF CV uploads &amp; instant candidate shortlisting</li>
                    <li>&#10003; Transparent pay-per-job and subscription billing</li>
                </ul>
            </div>
        </div>
    </section>
@endsection
