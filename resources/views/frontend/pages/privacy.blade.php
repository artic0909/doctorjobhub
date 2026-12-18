@extends('frontend.layouts.app')

@section('title', 'Privacy Policy | DrJobHub')
@section('meta_description', 'Read DrJobHub\'s Privacy Policy explaining how we collect, verify, and protect doctor CVs, KYC documents, and hospital account data.')

@section('content')
    <section class="mx-auto max-w-[900px] px-4 py-12 sm:px-6 lg:px-8">
        <div class="hero-animate rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs sm:p-10">
            <p class="text-xs font-bold uppercase tracking-wider text-[#0b5ed7]">Legal Documentation</p>
            <h1 class="mt-2 text-3xl font-extrabold text-[#0f2d59]">Privacy Policy</h1>
            <p class="mt-2 text-xs text-[#647b99]">Last updated: {{ date('F Y') }}</p>

            <div class="mt-6 space-y-6 text-sm leading-relaxed text-[#3b5577]">
                <div>
                    <h2 class="text-base font-bold text-[#0f2d59]">1. Information We Collect</h2>
                    <p class="mt-1.5">We collect account registration details (name, email, mobile number via OTP), medical qualifications, speciality, PDF CVs, hospital details, and KYC verification documents submitted voluntarily on DrJobHub.</p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-[#0f2d59]">2. How We Use Your Data</h2>
                    <p class="mt-1.5">Your information is used strictly to verify profiles, connect qualified doctors with accredited hospitals, deliver job alerts (in-app, email, and SMS), and process recruitment subscriptions and credit transactions.</p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-[#0f2d59]">3. Data Protection &amp; Access Control</h2>
                    <p class="mt-1.5">Doctor contact details and PDF CVs are protected and only accessible to KYC-verified hospitals through authorized unlocks or direct job applications.</p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-[#0f2d59]">4. Contact</h2>
                    <p class="mt-1.5">For privacy or data removal requests, email <a href="mailto:admin@drjobhub.com" class="font-semibold text-[#0b5ed7] hover:underline">admin@drjobhub.com</a>.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
