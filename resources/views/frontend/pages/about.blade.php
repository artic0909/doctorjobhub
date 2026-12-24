@extends('frontend.layouts.app')

@section('title', 'About Us | DrJobHub.co.in – Connecting Doctors with Hospitals')
@section('meta_description', 'Welcome to DrJobHub.co.in, a dedicated online Doctor & Hospital Recruitment Portal connecting qualified doctors with hospitals, clinics, nursing homes, and healthcare organizations across India.')

@section('content')
    {{-- Page Header --}}
    <section class="border-b border-[#d7e5f5] bg-gradient-to-r from-[#eaf3fc] via-[#f5f9ff] to-[#eef6fd] py-10 sm:py-14">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="hero-animate text-xs font-bold uppercase tracking-wider text-[#0e8a4e]">One Platform &bull; Two Connections &bull; Better Healthcare</p>
            <h1 class="hero-animate-delay-1 mt-2 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-4xl lg:text-[2.65rem]">
                Connecting Doctors with Hospitals &ndash; Creating Better Healthcare Opportunities
            </h1>
            <p class="hero-animate-delay-2 mt-3 max-w-3xl text-sm leading-relaxed text-[#4a6385] sm:text-base">
                Welcome to <strong class="font-bold text-[#0f2d59]">DrJobHub.co.in</strong> (Doctor &amp; Hospital Recruitment Portal), a dedicated online platform designed to connect qualified doctors with hospitals, clinics, nursing homes, and healthcare organizations across India.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8">
        {{-- Intro + Mission + Vision --}}
        <div class="reveal-section grid grid-cols-1 gap-6 md:grid-cols-3">
            <article class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs transition hover:-translate-y-1 hover:shadow-md">
                <span class="icon-3d-badge animate-float-gentle inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#3b82f6] to-[#0b5ed7] text-white" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
                <h2 class="mt-4 text-lg font-extrabold text-[#0f2d59]">Two Users, One Destination</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#466082]">
                    We understand that finding the right job can be challenging for doctors, while hospitals often face difficulties in finding the right medical professionals. Our portal brings both together through one simple, reliable, and user-friendly platform.
                </p>
            </article>

            <article class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs transition hover:-translate-y-1 hover:shadow-md">
                <span class="icon-3d-badge animate-float-delay-1 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#34d399] to-[#0e8a4e] text-white" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
                <h2 class="mt-4 text-lg font-extrabold text-[#0f2d59]">Our Mission</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#466082]">
                    Our mission is to make doctor recruitment easier, faster, and more accessible by providing a common platform where doctors can find suitable career opportunities and hospitals can discover skilled medical professionals.
                </p>
            </article>

            <article class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs transition hover:-translate-y-1 hover:shadow-md">
                <span class="icon-3d-badge animate-float-delay-2 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#38bdf8] to-[#0284c7] text-white" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </span>
                <h2 class="mt-4 text-lg font-extrabold text-[#0f2d59]">Our Vision</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#466082]">
                    To become a trusted recruitment platform in India that helps doctors build successful careers and enables hospitals to find the right medical talent.
                </p>
            </article>
        </div>

        {{-- What We Offer (For Doctors & For Hospitals) --}}
        <div class="reveal-section mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-[#d7e5f5] bg-gradient-to-b from-white to-[#eef7f2] p-6 shadow-xs">
                <span class="rounded-md bg-[#e8f7ef] px-2.5 py-1 text-xs font-bold text-[#0e8a4e]">What We Offer &bull; For Doctors</span>
                <h2 class="mt-3 text-xl font-extrabold text-[#0f2d59]">Advance Your Medical Career</h2>
                <ul class="mt-4 space-y-2.5 text-sm font-medium text-[#2c4465]">
                    <li>&#10003; Easy online registration and profile creation.</li>
                    <li>&#10003; Create or upload your professional CV.</li>
                    <li>&#10003; Search for jobs based on speciality and location.</li>
                    <li>&#10003; Apply for suitable hospital vacancies.</li>
                    <li>&#10003; Explore new career opportunities across India.</li>
                </ul>
                <button type="button" onclick="openAuthModal('register', 'doctor')" class="btn-sheen mt-6 inline-flex items-center rounded-lg bg-[#0e8a4e] px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#0a6e3d]">
                    Register as Doctor &rarr;
                </button>
            </div>

            <div class="rounded-2xl border border-[#d7e5f5] bg-gradient-to-b from-white to-[#eef5fc] p-6 shadow-xs">
                <span class="rounded-md bg-[#e8f3fd] px-2.5 py-1 text-xs font-bold text-[#0b5ed7]">What We Offer &bull; For Hospitals</span>
                <h2 class="mt-3 text-xl font-extrabold text-[#0f2d59]">Hire Qualified Medical Talent</h2>
                <ul class="mt-4 space-y-2.5 text-sm font-medium text-[#2c4465]">
                    <li>&#10003; Create a professional hospital profile.</li>
                    <li>&#10003; Post doctor requirements and job vacancies.</li>
                    <li>&#10003; Search for doctors by speciality and experience.</li>
                    <li>&#10003; Review doctor profiles and CVs.</li>
                    <li>&#10003; Manage applications and recruitment requirements.</li>
                </ul>
                <button type="button" onclick="openAuthModal('register', 'hospital')" class="btn-sheen mt-6 inline-flex items-center rounded-lg bg-[#0b5ed7] px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#084298]">
                    Register Hospital &rarr;
                </button>
            </div>
        </div>

        {{-- Why Choose Us & Our Promise --}}
        <div class="reveal-section mt-10 grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs sm:p-8 lg:col-span-7">
                <h2 class="text-xl font-extrabold text-[#0f2d59]">Why Choose Us?</h2>
                <ul class="mt-4 grid grid-cols-1 gap-3 text-sm font-semibold text-[#2c4465] sm:grid-cols-2">
                    <li class="flex items-start gap-2.5 rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-3.5"><span class="text-[#0e8a4e]">&#10003;</span>Simple and easy-to-use platform.</li>
                    <li class="flex items-start gap-2.5 rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-3.5"><span class="text-[#0e8a4e]">&#10003;</span>Opportunities across different medical specialities.</li>
                    <li class="flex items-start gap-2.5 rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-3.5"><span class="text-[#0e8a4e]">&#10003;</span>Convenient doctor and hospital registration.</li>
                    <li class="flex items-start gap-2.5 rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-3.5"><span class="text-[#0e8a4e]">&#10003;</span>Time-saving recruitment process.</li>
                    <li class="flex items-start gap-2.5 rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-3.5 sm:col-span-2"><span class="text-[#0e8a4e]">&#10003;</span>One platform for medical talent and healthcare employers.</li>
                </ul>
            </div>

            <div class="flex flex-col justify-between rounded-2xl border border-[#cde0f5] bg-gradient-to-br from-[#0f2d59] via-[#133d7a] to-[#0b5ed7] p-6 text-white shadow-md sm:p-8 lg:col-span-5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-300">Our Promise</p>
                    <h2 class="mt-2 text-xl font-extrabold leading-snug">
                        We don’t just connect doctors with hospitals; we help build professional relationships that contribute to better healthcare services.
                    </h2>
                </div>
                <p class="mt-6 border-t border-white/15 pt-4 text-sm font-bold text-sky-200">
                    Your Career. Our Connection. Better Healthcare Together.
                </p>
            </div>
        </div>
    </section>
@endsection
