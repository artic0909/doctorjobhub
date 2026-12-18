@extends('frontend.layouts.app')

@section('title', 'DrJobHub – Connecting Doctors with Hospitals | Medical Jobs & Healthcare Recruitment')
@section('meta_description', 'DrJobHub connects KYC-verified doctors with hospitals across India. Search medical jobs by speciality, state, city, qualification, and experience, or post vacancies and unlock your first doctor CV free.')
@section('meta_keywords', 'DrJobHub, doctor jobs India, hospital vacancies, medical recruitment platform, find doctors, hospital directory, MBBS jobs, MD DNB vacancies, cardiology jobs, hire doctors India')

@push('structured_data')
    @verbatim
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "Organization",
                "@id": "https://drjobhub.co.in/#organization",
                "name": "DrJobHub",
                "url": "https://drjobhub.co.in",
                "email": "admin@drjobhub.com",
                "description": "Healthcare recruitment platform connecting verified doctors with accredited hospitals across India."
            },
            {
                "@type": "WebSite",
                "@id": "https://drjobhub.co.in/#website",
                "url": "https://drjobhub.co.in",
                "name": "DrJobHub",
                "publisher": { "@id": "https://drjobhub.co.in/#organization" },
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": "https://drjobhub.co.in/?speciality={speciality}&location={location}",
                    "query-input": "required name=speciality"
                }
            },
            {
                "@type": "ItemList",
                "name": "Latest Medical Vacancies on DrJobHub",
                "itemListElement": [
                    {
                        "@type": "ListItem",
                        "position": 1,
                        "item": {
                            "@type": "JobPosting",
                            "title": "Consultant Cardiologist",
                            "description": "MD / DNB Cardiology specialist with 3–7 years experience at Apollo Multispeciality Hospital, Mumbai.",
                            "hiringOrganization": { "@type": "Organization", "name": "Apollo Multispeciality Hospital" },
                            "jobLocation": {
                                "@type": "Place",
                                "address": { "@type": "PostalAddress", "addressLocality": "Mumbai", "addressRegion": "Maharashtra", "addressCountry": "IN" }
                            },
                            "employmentType": "FULL_TIME"
                        }
                    },
                    {
                        "@type": "ListItem",
                        "position": 2,
                        "item": {
                            "@type": "JobPosting",
                            "title": "Senior Paediatrician",
                            "description": "MD Paediatrics specialist with 5+ years experience at City Care Hospital, Delhi NCR.",
                            "hiringOrganization": { "@type": "Organization", "name": "City Care Hospital" },
                            "jobLocation": {
                                "@type": "Place",
                                "address": { "@type": "PostalAddress", "addressLocality": "New Delhi", "addressRegion": "Delhi NCR", "addressCountry": "IN" }
                            },
                            "employmentType": "FULL_TIME"
                        }
                    }
                ]
            },
            {
                "@type": "FAQPage",
                "mainEntity": [
                    {
                        "@type": "Question",
                        "name": "How can doctors register and upload their CV on DrJobHub?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Doctors register using Mobile OTP verification, select their qualification and speciality, submit KYC details, and either build an online CV or upload a PDF CV."
                        }
                    },
                    {
                        "@type": "Question",
                        "name": "How does DrJobHub verify hospitals and job postings?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Every hospital undergoes KYC verification and our admin team approves job postings before they are published."
                        }
                    },
                    {
                        "@type": "Question",
                        "name": "Do hospitals get a free CV or contact unlock?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Yes. Verified hospitals receive one free doctor CV and contact unlock when they join DrJobHub."
                        }
                    },
                    {
                        "@type": "Question",
                        "name": "What subscription plans are available for hospitals?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Hospitals can choose Pay-Per-Job posting, monthly or yearly subscription plans, recruitment credit packs, and featured hospital listings."
                        }
                    }
                ]
            }
        ]
    }
    </script>
    @endverbatim
@endpush

@section('content')
    {{-- ======================================================
         1. HERO SECTION (Exact Mockup Composition + Animations)
    ======================================================= --}}
    <section class="relative overflow-hidden bg-[#eaf3fc] lg:min-h-[540px] xl:min-h-[590px] flex items-center" aria-labelledby="hero-heading">
        {{-- Full Mockup-Matched Background Image --}}
        <img src="{{ asset('images/hero-doctor-banner.jpg') }}"
             alt="Smiling Indian female doctor in front of a modern multi-speciality hospital"
             class="pointer-events-none absolute inset-0 h-full w-full object-cover object-top sm:object-[80%_top] lg:object-right-top"
             width="1600" height="900" fetchpriority="high">

        {{-- Scrim only on mobile/tablet so desktop shows full bright hospital & doctor unobstructed --}}
        <div class="pointer-events-none absolute inset-0 bg-white/80 sm:bg-gradient-to-r sm:from-white/90 sm:via-white/55 sm:to-transparent lg:bg-none" aria-hidden="true"></div>

        {{-- Floating Handwritten Accent (Top Right like mockup) --}}
        <div class="pointer-events-none absolute right-6 top-6 hidden select-none xl:right-12 xl:top-9 lg:block animate-float-slow" aria-hidden="true">
            <p class="font-[Caveat,cursive] -rotate-6 text-[34px] font-bold leading-[0.9] text-[#0f2d59]">
                Better Healthcare<br>
                <span class="pl-5 text-[#0f2d59]">Together</span>
            </p>
            <svg class="mt-0.5 ml-3 h-3 w-36 text-[#0e8a4e]" viewBox="0 0 150 14" fill="none">
                <path d="M2 10C45 3 105 2 148 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="relative mx-auto w-full max-w-[1280px] px-4 pb-20 pt-10 sm:px-6 lg:px-8 lg:pb-24 lg:pt-12">
            <div class="max-w-[610px]">
                <h1 id="hero-heading" class="hero-animate text-[2.25rem] font-extrabold leading-[1.1] tracking-tight text-[#0f2d59] sm:text-[3rem] lg:text-[3.45rem]">
                    Connecting<br>
                    Doctors with <span class="text-[#0e8a4e]">Hospitals</span>
                </h1>

                <p class="hero-animate-delay-1 mt-3.5 max-w-[500px] text-[15.5px] leading-relaxed text-[#2c4465] sm:text-[17px]">
                    Discover career opportunities. Find the right medical talent.
                    Build a better healthcare future.
                </p>

                {{-- Two Prominent Side-by-Side Role CTA Cards (Matching Mockup) --}}
                <div class="hero-animate-delay-2 mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    {{-- I am a Doctor --}}
                    <article id="register-doctor" class="group flex items-center gap-3.5 rounded-2xl border border-[#cde0f5] bg-white/95 p-4 shadow-[0_12px_28px_rgba(15,45,89,0.08)] backdrop-blur-xs transition-all duration-300 hover:-translate-y-1 hover:border-[#0e8a4e]/50 hover:shadow-[0_18px_36px_rgba(14,138,78,0.16)]">
                        <img src="{{ asset('images/card-doctor.jpg') }}"
                             alt="Indian male doctor portrait"
                             class="h-20 w-16 shrink-0 rounded-xl object-cover object-top shadow-xs transition-transform duration-300 group-hover:scale-105"
                             width="64" height="80">
                        <div class="min-w-0 flex-1">
                            <h2 class="text-[16px] font-extrabold text-[#0f2d59]">I am a Doctor</h2>
                            <p class="mt-0.5 text-[12px] leading-snug text-[#4d6687]">Find medical jobs matching your qualification.</p>
                            <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#latest-vacancies' }}"
                               class="mt-2.5 inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-[#0e8a4e] to-[#0a6e3d] px-4 py-1.5 text-[12px] font-bold text-white shadow-sm transition-all hover:shadow-md">
                                Register as Doctor <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>

                    {{-- I represent a Hospital --}}
                    <article id="register-hospital" class="group flex items-center gap-3.5 rounded-2xl border border-[#cde0f5] bg-white/95 p-4 shadow-[0_12px_28px_rgba(15,45,89,0.08)] backdrop-blur-xs transition-all duration-300 hover:-translate-y-1 hover:border-[#0b5ed7]/50 hover:shadow-[0_18px_36px_rgba(11,94,215,0.16)]">
                        {{-- 3D Hospital Icon --}}
                        <div class="icon-3d-badge flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#e7f2ff] to-[#cfe5ff]">
                            <svg class="h-10 w-10" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <defs>
                                    <linearGradient id="hosp3d" x1="10" y1="8" x2="38" y2="42" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#3b82f6"/>
                                        <stop offset="1" stop-color="#0b5ed7"/>
                                    </linearGradient>
                                </defs>
                                <rect x="12" y="9" width="24" height="31" rx="3" fill="url(#hosp3d)"/>
                                <rect x="5" y="19" width="7" height="21" rx="1.5" fill="#60a5fa"/>
                                <rect x="36" y="19" width="7" height="21" rx="1.5" fill="#1d4ed8"/>
                                <rect x="18" y="13" width="12" height="10" rx="2" fill="white"/>
                                <path d="M24 15v6M21 18h6" stroke="#0b5ed7" stroke-width="2.2" stroke-linecap="round"/>
                                <rect x="16" y="26" width="4" height="4" rx="0.8" fill="#dbeafe"/>
                                <rect x="28" y="26" width="4" height="4" rx="0.8" fill="#dbeafe"/>
                                <rect x="21" y="33" width="6" height="7" rx="1" fill="#eff6ff"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 class="text-[16px] font-extrabold text-[#0f2d59]">I represent a Hospital</h2>
                            <p class="mt-0.5 text-[12px] leading-snug text-[#4d6687]">Post vacancies and connect with qualified doctors.</p>
                            <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#hospital-ads' }}"
                               class="mt-2.5 inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-[#0b5ed7] to-[#084298] px-4 py-1.5 text-[12px] font-bold text-white shadow-sm transition-all hover:shadow-md">
                                Register Hospital <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================
         2. FLOATING SEARCH MEDICAL JOBS BAR (Mockup Style)
    ======================================================= --}}
    <section id="job-search" class="relative z-20 -mt-10 px-4 sm:px-6 lg:px-8" aria-label="Search medical jobs">
        <div class="mx-auto max-w-[1160px] rounded-2xl border border-[#cde0f5] bg-white p-4 shadow-[0_16px_42px_rgba(15,45,89,0.12)] sm:p-5">
            <form action="{{ route('home') }}#latest-vacancies" method="GET" role="search" aria-label="Search medical jobs">
                <div class="mb-3 flex items-center gap-2">
                    <svg class="h-5 w-5 text-[#0b5ed7]" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z"/>
                    </svg>
                    <h2 class="text-[16px] font-extrabold text-[#0f2d59]">Search Medical Jobs</h2>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-3">
                        <label for="search-speciality" class="sr-only">Select Speciality</label>
                        <select id="search-speciality" name="speciality"
                                class="w-full rounded-xl border border-[#d4e3f3] bg-[#f8fbff] px-3.5 py-3 text-sm font-medium text-[#1e3a5f] transition focus:border-[#0b5ed7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0b5ed7]/20">
                            <option value="">Select Speciality</option>
                            <option value="general-medicine" @selected(request('speciality') === 'general-medicine')>General Medicine</option>
                            <option value="cardiology" @selected(request('speciality') === 'cardiology')>Cardiology</option>
                            <option value="surgery" @selected(request('speciality') === 'surgery')>Surgery</option>
                            <option value="orthopaedics" @selected(request('speciality') === 'orthopaedics')>Orthopaedics</option>
                            <option value="gynaecology" @selected(request('speciality') === 'gynaecology')>Gynaecology</option>
                            <option value="radiology" @selected(request('speciality') === 'radiology')>Radiology</option>
                            <option value="paediatrics" @selected(request('speciality') === 'paediatrics')>Paediatrics</option>
                            <option value="neurology" @selected(request('speciality') === 'neurology')>Neurology</option>
                        </select>
                    </div>

                    <div class="lg:col-span-3">
                        <label for="search-location" class="sr-only">Select Location</label>
                        <select id="search-location" name="location"
                                class="w-full rounded-xl border border-[#d4e3f3] bg-[#f8fbff] px-3.5 py-3 text-sm font-medium text-[#1e3a5f] transition focus:border-[#0b5ed7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0b5ed7]/20">
                            <option value="">Select Location</option>
                            <option value="mumbai" @selected(request('location') === 'mumbai')>Mumbai, Maharashtra</option>
                            <option value="delhi-ncr" @selected(request('location') === 'delhi-ncr')>Delhi NCR</option>
                            <option value="bengaluru" @selected(request('location') === 'bengaluru')>Bengaluru, Karnataka</option>
                            <option value="kolkata" @selected(request('location') === 'kolkata')>Kolkata, West Bengal</option>
                            <option value="hyderabad" @selected(request('location') === 'hyderabad')>Hyderabad, Telangana</option>
                            <option value="chennai" @selected(request('location') === 'chennai')>Chennai, Tamil Nadu</option>
                            <option value="pune" @selected(request('location') === 'pune')>Pune, Maharashtra</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="search-qualification" class="sr-only">Select Qualification</label>
                        <select id="search-qualification" name="qualification"
                                class="w-full rounded-xl border border-[#d4e3f3] bg-[#f8fbff] px-3.5 py-3 text-sm font-medium text-[#1e3a5f] transition focus:border-[#0b5ed7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0b5ed7]/20">
                            <option value="">Select Qualification</option>
                            <option value="mbbs" @selected(request('qualification') === 'mbbs')>MBBS</option>
                            <option value="md" @selected(request('qualification') === 'md')>MD</option>
                            <option value="ms" @selected(request('qualification') === 'ms')>MS</option>
                            <option value="dnb" @selected(request('qualification') === 'dnb')>DNB</option>
                            <option value="dm" @selected(request('qualification') === 'dm')>DM / MCh</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="search-experience" class="sr-only">Experience</label>
                        <select id="search-experience" name="experience"
                                class="w-full rounded-xl border border-[#d4e3f3] bg-[#f8fbff] px-3.5 py-3 text-sm font-medium text-[#1e3a5f] transition focus:border-[#0b5ed7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0b5ed7]/20">
                            <option value="">Experience</option>
                            <option value="0-2" @selected(request('experience') === '0-2')>0–2 yrs</option>
                            <option value="2-5" @selected(request('experience') === '2-5')>2–5 yrs</option>
                            <option value="5-10" @selected(request('experience') === '5-10')>5–10 yrs</option>
                            <option value="10+" @selected(request('experience') === '10+')>10+ yrs</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-2">
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#0b5ed7] to-[#084298] px-5 py-3 text-sm font-bold text-white shadow-[0_6px_16px_rgba(11,94,215,0.3)] transition-all hover:scale-[1.02] hover:shadow-[0_10px_22px_rgba(11,94,215,0.36)]">
                            Find Jobs <span aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- ======================================================
         3. 6-BENEFIT HIGHLIGHTS STRIP (3D Glossy Icons)
    ======================================================= --}}
    <section class="reveal-section mx-auto mt-7 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-label="Platform highlights">
        <div class="grid grid-cols-1 divide-y divide-[#dce8f5] rounded-2xl border border-[#dce8f5] bg-gradient-to-r from-[#eef6fe] via-white to-[#eef6fe] shadow-sm lg:grid-cols-2 lg:divide-x lg:divide-y-0">
            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-3 sm:p-5">
                <div class="group flex items-center gap-3">
                    <span class="icon-3d-badge flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#3b82f6] to-[#0b5ed7] text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <p class="text-[13px] font-bold leading-tight text-[#0f2d59]">Free Profile<br>Creation</p>
                </div>
                <div class="group flex items-center gap-3">
                    <span class="icon-3d-badge flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#38bdf8] to-[#0284c7] text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </span>
                    <p class="text-[13px] font-bold leading-tight text-[#0f2d59]">Job Alerts<br>Instant Updates</p>
                </div>
                <div class="group flex items-center gap-3">
                    <span class="icon-3d-badge flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#34d399] to-[#0e8a4e] text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </span>
                    <p class="text-[13px] font-bold leading-tight text-[#0f2d59]">Application<br>Tracking</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-3 sm:p-5">
                <div class="group flex items-center gap-3">
                    <span class="icon-3d-badge flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#60a5fa] to-[#1d4ed8] text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </span>
                    <p class="text-[13px] font-bold leading-tight text-[#0f2d59]">Hospital Registration<br>&amp; Profile Mgmt</p>
                </div>
                <div class="group flex items-center gap-3">
                    <span class="icon-3d-badge flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#10b981] to-[#047857] text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <p class="text-[13px] font-bold leading-tight text-[#0f2d59]">Post Vacancies<br>Easily</p>
                </div>
                <div class="group flex items-center gap-3">
                    <span class="icon-3d-badge flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#3b82f6] to-[#0f2d59] text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z"/></svg>
                    </span>
                    <p class="text-[13px] font-bold leading-tight text-[#0f2d59]">Find Qualified<br>Doctors</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================
         4. 3-COLUMN VALUE GRID: For Doctors | Popular Specialities (3D Icons) | For Hospitals
    ======================================================= --}}
    <section class="reveal-section mx-auto mt-8 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-label="Doctor services, popular specialities, and hospital services">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- FOR DOCTORS --}}
            <article id="for-doctors" class="flex flex-col justify-between overflow-hidden rounded-2xl border border-[#d7e5f5] bg-gradient-to-b from-white to-[#eef6fd] p-6 shadow-[0_10px_28px_rgba(15,45,89,0.06)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(11,94,215,0.12)] lg:col-span-3">
                <div>
                    <h2 class="text-[21px] font-extrabold text-[#0f2d59]">For Doctors</h2>
                    <ul class="mt-4 space-y-2.5 text-[14px] font-semibold text-[#2c4465]">
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Create your CV</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Explore top hospitals</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Get job alerts</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Track applications</li>
                    </ul>
                </div>

                <div class="mt-6 flex items-end justify-between gap-2">
                    <a href="#latest-vacancies" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#0b5ed7] to-[#084298] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:scale-105">
                        Explore Jobs <span aria-hidden="true">&rarr;</span>
                    </a>
                    <img src="{{ asset('images/card-doctor.jpg') }}"
                         alt="Smiling Indian male doctor"
                         class="h-24 w-24 rounded-2xl object-cover object-top shadow-md ring-2 ring-white"
                         width="96" height="96" loading="lazy">
                </div>
            </article>

            {{-- POPULAR SPECIALITIES (3D Glossy Icons) --}}
            <article id="specialities" class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_10px_28px_rgba(15,45,89,0.06)] lg:col-span-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-[21px] font-extrabold text-[#0f2d59]">Popular Specialities</h2>
                    <a href="#browse-directory" class="inline-flex items-center gap-1 text-sm font-bold text-[#0b5ed7] hover:text-[#084298]">
                        View All <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                @php
                    $specialities = [
                        ['name' => 'General Medicine', 'slug' => 'general-medicine', 'grad' => 'from-[#60a5fa] to-[#0b5ed7]', 'icon' => 'stethoscope'],
                        ['name' => 'Cardiology', 'slug' => 'cardiology', 'grad' => 'from-[#fb7185] to-[#dc2626]', 'icon' => 'heart'],
                        ['name' => 'Surgery', 'slug' => 'surgery', 'grad' => 'from-[#34d399] to-[#0e8a4e]', 'icon' => 'scalpel'],
                        ['name' => 'Orthopaedics', 'slug' => 'orthopaedics', 'grad' => 'from-[#38bdf8] to-[#1d4ed8]', 'icon' => 'bone'],
                        ['name' => 'Gynaecology', 'slug' => 'gynaecology', 'grad' => 'from-[#c084fc] to-[#7c3aed]', 'icon' => 'care'],
                        ['name' => 'Radiology', 'slug' => 'radiology', 'grad' => 'from-[#22d3ee] to-[#0284c7]', 'icon' => 'scan'],
                        ['name' => 'Paediatrics', 'slug' => 'paediatrics', 'grad' => 'from-[#fbbf24] to-[#d97706]', 'icon' => 'child'],
                        ['name' => 'Neurology', 'slug' => 'neurology', 'grad' => 'from-[#f59e0b] to-[#b45309]', 'icon' => 'brain'],
                    ];
                @endphp

                <div class="mt-5 grid grid-cols-2 gap-3.5 sm:grid-cols-4">
                    @foreach ($specialities as $spec)
                        <a href="{{ route('home', ['speciality' => $spec['slug']]) }}#latest-vacancies"
                           class="group flex flex-col items-center justify-center rounded-2xl border border-[#e3edf7] bg-[#f8fbff] p-3.5 text-center transition-all duration-300 hover:-translate-y-1 hover:border-[#0b5ed7]/40 hover:bg-white hover:shadow-[0_12px_24px_rgba(11,94,215,0.1)]">
                            <span class="icon-3d-badge flex h-13 w-13 items-center justify-center rounded-2xl bg-gradient-to-br {{ $spec['grad'] }} text-white">
                                @switch($spec['icon'])
                                    @case('stethoscope')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 4v5a6 6 0 0012 0V4M9 4H6m12 0h-3m-3 11v2a4 4 0 008 0v-2m0 0a2 2 0 10-4 0 2 2 0 004 0z"/></svg>
                                        @break
                                    @case('heart')
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                        @break
                                    @case('scalpel')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                        @break
                                    @case('bone')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 16.5l9-9M6.5 14a2.5 2.5 0 102.5 2.5M17.5 10A2.5 2.5 0 1015 7.5"/></svg>
                                        @break
                                    @case('care')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 100-8 4 4 0 000 8zm0 2c-4.418 0-8 2.015-8 4.5V20h16v-1.5c0-2.485-3.582-4.5-8-4.5z"/></svg>
                                        @break
                                    @case('scan')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2m10 0h2a1 1 0 011 1v2m0 10v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2M8 12h8m-4-4v8"/></svg>
                                        @break
                                    @case('child')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><circle cx="9.5" cy="10.5" r="1" fill="currentColor"/><circle cx="14.5" cy="10.5" r="1" fill="currentColor"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 14.5a3.5 3.5 0 005 0"/></svg>
                                        @break
                                    @default
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3a6 6 0 00-4 10.472V16a1 1 0 001 1h6a1 1 0 001-1v-2.528A6 6 0 0012 3z"/></svg>
                                @endswitch
                            </span>
                            <span class="mt-2.5 text-[12.5px] font-bold leading-tight text-[#0f2d59]">{{ $spec['name'] }}</span>
                        </a>
                    @endforeach
                </div>
            </article>

            {{-- FOR HOSPITALS --}}
            <article id="for-hospitals" class="flex flex-col justify-between overflow-hidden rounded-2xl border border-[#d7e5f5] bg-gradient-to-b from-white to-[#eef6fd] p-6 shadow-[0_10px_28px_rgba(15,45,89,0.06)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(11,94,215,0.12)] lg:col-span-3">
                <div>
                    <h2 class="text-[21px] font-extrabold text-[#0f2d59]">For Hospitals</h2>
                    <ul class="mt-4 space-y-2.5 text-[14px] font-semibold text-[#2c4465]">
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Create your profile</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Post vacancies</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Search doctors</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Manage recruitment</li>
                    </ul>
                </div>

                <div class="mt-6 flex items-end justify-between gap-2">
                    <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#hospital-ads' }}" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#0b5ed7] to-[#084298] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:scale-105">
                        Post a Vacancy <span aria-hidden="true">&rarr;</span>
                    </a>
                    <img src="{{ asset('images/card-hospital.jpg') }}"
                         alt="Modern multi-speciality hospital exterior"
                         class="h-24 w-24 rounded-2xl object-cover shadow-md ring-2 ring-white"
                         width="96" height="96" loading="lazy">
                </div>
            </article>
        </div>
    </section>

    {{-- ======================================================
         5. HOSPITAL ADVERTISEMENTS SPOTLIGHT (PDF Req #5)
    ======================================================= --}}
    <section id="hospital-ads" class="reveal-section mx-auto mt-10 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-labelledby="hospital-ads-heading">
        <div class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_10px_28px_rgba(15,45,89,0.06)]">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <h2 id="hospital-ads-heading" class="text-[20px] font-extrabold text-[#0f2d59]">Featured Hospital Advertisements</h2>
                    <span class="rounded-full bg-[#eef5fc] px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide text-[#0b5ed7]">Sponsored</span>
                </div>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : 'mailto:admin@drjobhub.com' }}" class="text-sm font-bold text-[#0b5ed7] hover:underline">
                    Advertise Your Hospital &rarr;
                </a>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['name' => 'Apollo Multispeciality', 'city' => 'Mumbai • NABH Accredited', 'desc' => 'Hiring Cardiologists & ICU Specialists'],
                    ['name' => 'City Care Super Speciality', 'city' => 'Delhi NCR • 350+ Beds', 'desc' => 'Openings in Paediatrics & OB-GYN'],
                    ['name' => 'Medanta Care Centre', 'city' => 'Bengaluru • Tertiary Care', 'desc' => 'Emergency & Neurology Consultants'],
                ] as $ad)
                    <a href="#latest-vacancies" class="group flex flex-col justify-between rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-4 transition-all duration-300 hover:-translate-y-1 hover:border-[#0b5ed7]/40 hover:bg-white hover:shadow-md">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="rounded-full bg-[#e8f3fd] px-2.5 py-0.5 text-[10px] font-bold text-[#0b5ed7]">Featured Ad</span>
                                <span class="text-[11px] font-bold text-[#0e8a4e]">&#10003; Verified</span>
                            </div>
                            <h3 class="mt-2.5 text-[15px] font-bold text-[#0f2d59] group-hover:text-[#0b5ed7]">{{ $ad['name'] }}</h3>
                            <p class="mt-0.5 text-xs text-[#526a8a]">{{ $ad['city'] }}</p>
                            <p class="mt-2 text-xs font-semibold text-[#1e3a5f]">{{ $ad['desc'] }}</p>
                        </div>
                        <span class="mt-3 text-xs font-bold text-[#0b5ed7]">View openings &rarr;</span>
                    </a>
                @endforeach

                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : 'mailto:admin@drjobhub.com' }}" class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#bfd7f2] bg-[#f8fbff] p-4 text-center transition-all hover:border-[#0b5ed7] hover:bg-white">
                    <span class="text-sm font-extrabold text-[#0f2d59]">Promote Your Hospital</span>
                    <span class="mt-1 text-xs text-[#526a8a]">Feature your hospital banner to reach verified doctors</span>
                    <span class="mt-3 rounded-full bg-[#0b5ed7] px-4 py-1.5 text-xs font-bold text-white">Book Ad Space</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ======================================================
         6. BOTTOM 3-COLUMN ROW (Latest Vacancies | How DrJobHub Works | Why Choose Us)
    ======================================================= --}}
    <section class="reveal-section mx-auto mt-8 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-label="Latest vacancies, workflow, and advantages">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- LATEST VACANCIES --}}
            <article id="latest-vacancies" class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_10px_28px_rgba(15,45,89,0.06)] lg:col-span-5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="flex items-center gap-2 text-[20px] font-extrabold text-[#0f2d59]">
                        <span class="icon-3d-badge flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#3b82f6] to-[#0b5ed7] text-white" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        Latest Vacancies
                    </h2>
                    <a href="{{ Route::has('jobs.index') ? route('jobs.index') : url('/jobs') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#0b5ed7] hover:underline">
                        View All Jobs <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                @php
                    $vacancies = [
                        ['title' => 'Consultant Cardiologist', 'hospital' => 'Apollo Multispeciality Hospital', 'location' => 'Mumbai, Maharashtra', 'qual' => 'MD / DNB Cardiology', 'exp' => '3–7 yrs'],
                        ['title' => 'Senior Paediatrician', 'hospital' => 'City Care Hospital', 'location' => 'Delhi NCR', 'qual' => 'MD Paediatrics', 'exp' => '5+ yrs'],
                        ['title' => 'Emergency Medicine Officer', 'hospital' => 'Medanta Care Centre', 'location' => 'Bengaluru, Karnataka', 'qual' => 'MBBS / DNB EM', 'exp' => '2–5 yrs'],
                    ];
                @endphp

                <div class="mt-4 space-y-3">
                    @foreach ($vacancies as $job)
                        <div class="flex flex-col gap-3 rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-3.5 transition-all hover:border-[#0b5ed7]/40 hover:bg-white hover:shadow-sm sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <h3 class="text-[14.5px] font-bold text-[#0f2d59]">{{ $job['title'] }}</h3>
                                <p class="mt-0.5 text-[12px] font-medium text-[#4a6385]">
                                    {{ $job['hospital'] }} <span class="text-[#9bb2ce]">|</span> {{ $job['location'] }}
                                </p>
                                <p class="mt-1 text-[11px] font-semibold text-[#526a8a]">
                                    {{ $job['qual'] }} &bull; {{ $job['exp'] }}
                                </p>
                            </div>
                            <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}"
                               class="inline-flex shrink-0 items-center justify-center rounded-full bg-gradient-to-r from-[#0e8a4e] to-[#0a6e3d] px-4 py-1.5 text-xs font-bold text-white shadow-sm transition hover:scale-105">
                                Apply Now
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex justify-end">
                    <a href="{{ Route::has('jobs.index') ? route('jobs.index') : url('/jobs') }}" class="inline-flex items-center gap-1 rounded-full border border-[#0b5ed7] px-4 py-1.5 text-xs font-bold text-[#0b5ed7] transition hover:bg-[#0b5ed7] hover:text-white">
                        View All Jobs &rarr;
                    </a>
                </div>
            </article>

            {{-- HOW DRJOBHUB WORKS --}}
            <article id="how-it-works" class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_10px_28px_rgba(15,45,89,0.06)] lg:col-span-4">
                <h2 class="flex items-center gap-2 text-[20px] font-extrabold text-[#0f2d59]">
                    <span class="icon-3d-badge flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#34d399] to-[#0e8a4e] text-white" aria-hidden="true">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </span>
                    How DrJobHub Works?
                </h2>

                <div class="mt-4 grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                    <div class="rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-3.5">
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('images/card-doctor.jpg') }}" alt="" class="h-8 w-8 rounded-full object-cover object-top" width="32" height="32" loading="lazy">
                            <h3 class="text-[13.5px] font-extrabold text-[#0f2d59]">For Doctors</h3>
                        </div>
                        <ol class="mt-3 space-y-2 text-[12px] font-semibold text-[#3b5577]">
                            <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0b5ed7] text-[10px] font-bold text-white">1</span>Create Profile</li>
                            <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0b5ed7] text-[10px] font-bold text-white">2</span>Upload PDF CV</li>
                            <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0e8a4e] text-[10px] font-bold text-white">3</span>Apply for Jobs</li>
                        </ol>
                    </div>

                    <div class="rounded-xl border border-[#e3edf7] bg-[#f8fbff] p-3.5">
                        <div class="flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#e6f1fc] text-[#0b5ed7]" aria-hidden="true">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                            </span>
                            <h3 class="text-[13.5px] font-extrabold text-[#0f2d59]">For Hospitals</h3>
                        </div>
                        <ol class="mt-3 space-y-2 text-[12px] font-semibold text-[#3b5577]">
                            <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0b5ed7] text-[10px] font-bold text-white">1</span>Register &amp; KYC</li>
                            <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0b5ed7] text-[10px] font-bold text-white">2</span>Post Vacancy</li>
                            <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0e8a4e] text-[10px] font-bold text-white">3</span>Hire the Best</li>
                        </ol>
                    </div>
                </div>
            </article>

            {{-- WHY CHOOSE DRJOBHUB (With 3D Shield Badge) --}}
            <article id="why-choose" class="flex flex-col justify-between rounded-2xl border border-[#d7e5f5] bg-gradient-to-br from-white to-[#eef6fd] p-6 shadow-[0_10px_28px_rgba(15,45,89,0.06)] lg:col-span-3">
                <div>
                    <h2 class="text-[20px] font-extrabold text-[#0f2d59]">Why Choose DrJobHub?</h2>
                    <ul class="mt-4 space-y-2.5 text-[13.5px] font-semibold text-[#2c4465]">
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Trusted &amp; Verified Profiles</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Simple &amp; Fast Recruitment</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Secure &amp; Transparent Process</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Partner in Better Healthcare</li>
                    </ul>
                </div>

                <div class="mt-5 flex justify-end" aria-hidden="true">
                    <span class="icon-3d-badge flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-[#0b5ed7] via-[#0d7490] to-[#0e8a4e] text-white">
                        <svg class="h-9 w-9" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </span>
                </div>
            </article>
        </div>
    </section>

    {{-- ======================================================
         7. FIND QUALIFIED DOCTORS + 1 FREE CV UNLOCK (PDF Req #6)
    ======================================================= --}}
    <section id="find-doctors" class="reveal-section mx-auto mt-10 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-labelledby="find-doctors-heading">
        <div class="rounded-2xl border border-[#cde0f5] bg-gradient-to-r from-[#0f2d59] via-[#133d7a] to-[#0b5ed7] p-6 text-white shadow-[0_18px_42px_rgba(15,45,89,0.18)] sm:p-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="max-w-xl">
                    <span class="inline-block rounded-full bg-emerald-400/20 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-emerald-300">
                        For Hospitals • 1 Free CV Unlock
                    </span>
                    <h2 id="find-doctors-heading" class="mt-2.5 text-2xl font-extrabold sm:text-[26px]">Find Qualified Doctors Directly</h2>
                    <p class="mt-1 text-sm text-sky-100/90">Filter KYC-verified doctor CVs by speciality, location, and availability. Unlock your first candidate contact free.</p>
                </div>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
                   class="inline-flex shrink-0 items-center justify-center rounded-full bg-[#0e8a4e] px-5 py-2.5 text-sm font-bold text-white shadow-md transition hover:scale-105 hover:bg-[#0a6e3d]">
                    Claim 1 Free CV Unlock &rarr;
                </a>
            </div>

            <div class="mt-6 overflow-x-auto rounded-xl border border-white/15 bg-white text-[#0f2d59]">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-[#f4f8fd] text-xs font-bold uppercase tracking-wider text-[#526a8a]">
                        <tr>
                            <th scope="col" class="px-5 py-3">Doctor Role</th>
                            <th scope="col" class="px-5 py-3">Qualification</th>
                            <th scope="col" class="px-5 py-3">Experience</th>
                            <th scope="col" class="px-5 py-3">Location</th>
                            <th scope="col" class="px-5 py-3">Availability</th>
                            <th scope="col" class="px-5 py-3 text-right">CV</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr class="hover:bg-[#f8fbff]">
                            <td class="whitespace-nowrap px-5 py-3.5 font-bold">Senior Cardiologist</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-[#4a6385]">MBBS, MD, DM</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-[#4a6385]">9 yrs</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-[#4a6385]">Mumbai</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs font-bold text-[#0e8a4e]">Immediate</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right"><a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="text-xs font-bold text-[#0b5ed7] hover:underline">Unlock CV</a></td>
                        </tr>
                        <tr class="hover:bg-[#f8fbff]">
                            <td class="whitespace-nowrap px-5 py-3.5 font-bold">Consultant Gynaecologist</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-[#4a6385]">MBBS, MS (OB-GYN)</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-[#4a6385]">6 yrs</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-[#4a6385]">Delhi NCR</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold text-[#526a8a]">30 days notice</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right"><a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="text-xs font-bold text-[#0b5ed7] hover:underline">Unlock CV</a></td>
                        </tr>
                        <tr class="hover:bg-[#f8fbff]">
                            <td class="whitespace-nowrap px-5 py-3.5 font-bold">Diagnostic Radiologist</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-[#4a6385]">MBBS, MD Radiology</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-[#4a6385]">5 yrs</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-[#4a6385]">Bengaluru</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs font-bold text-[#0e8a4e]">Available now</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right"><a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="text-xs font-bold text-[#0b5ed7] hover:underline">Unlock CV</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- ======================================================
         8. SUBSCRIPTION PLANS (PDF Section E)
    ======================================================= --}}
    <section id="pricing-plans" class="reveal-section mx-auto mt-10 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-labelledby="pricing-heading">
        <div class="text-center max-w-2xl mx-auto">
            <h2 id="pricing-heading" class="text-2xl font-extrabold text-[#0f2d59] sm:text-[28px]">Hospital Recruitment Plans</h2>
            <p class="mt-1.5 text-sm text-[#4e6787]">Pay-per-job posting, monthly or yearly subscriptions, and recruitment credit packs.</p>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-3">
            <article class="flex flex-col justify-between rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
                <div>
                    <h3 class="text-lg font-extrabold text-[#0f2d59]">Pay-Per-Job</h3>
                    <p class="mt-1 text-xs text-[#526a8a]">For clinics &amp; occasional hiring</p>
                    <ul class="mt-5 space-y-2.5 text-sm text-[#2c4465]">
                        <li>&#10003; Single verified job post</li>
                        <li>&#10003; 1 free doctor CV / contact unlock</li>
                        <li>&#10003; Online payment gateway</li>
                    </ul>
                </div>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="mt-6 inline-flex w-full justify-center rounded-full border-[1.5px] border-[#0b5ed7] px-5 py-2.5 text-sm font-bold text-[#0b5ed7] transition hover:bg-[#eef5fc]">Get Started</a>
            </article>

            <article class="flex flex-col justify-between rounded-2xl border-2 border-[#0b5ed7] bg-white p-6 shadow-[0_14px_34px_rgba(11,94,215,0.14)] transition-all duration-300 hover:-translate-y-1">
                <div>
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-extrabold text-[#0f2d59]">Monthly Plan</h3>
                        <span class="rounded-full bg-[#e8f3fd] px-2.5 py-0.5 text-[11px] font-bold text-[#0b5ed7]">Popular</span>
                    </div>
                    <p class="mt-1 text-xs text-[#526a8a]">For active multi-speciality hospitals</p>
                    <ul class="mt-5 space-y-2.5 text-sm text-[#2c4465]">
                        <li>&#10003; Multiple active vacancies</li>
                        <li>&#10003; Monthly recruitment credits</li>
                        <li>&#10003; Shortlist &amp; contact candidates</li>
                        <li>&#10003; Hospital directory spotlight</li>
                    </ul>
                </div>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="mt-6 inline-flex w-full justify-center rounded-full bg-gradient-to-r from-[#0b5ed7] to-[#084298] px-5 py-2.5 text-sm font-bold text-white shadow-md transition hover:scale-[1.02]">Start Monthly Plan</a>
            </article>

            <article class="flex flex-col justify-between rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
                <div>
                    <h3 class="text-lg font-extrabold text-[#0f2d59]">Yearly Plan</h3>
                    <p class="mt-1 text-xs text-[#526a8a]">For hospital groups &amp; chains</p>
                    <ul class="mt-5 space-y-2.5 text-sm text-[#2c4465]">
                        <li>&#10003; Bulk job posting &amp; credits</li>
                        <li>&#10003; Featured hospital advertisement</li>
                        <li>&#10003; Easy renewal management</li>
                        <li>&#10003; Priority support</li>
                    </ul>
                </div>
                <a href="#contact-footer" class="mt-6 inline-flex w-full justify-center rounded-full border-[1.5px] border-[#0e8a4e] px-5 py-2.5 text-sm font-bold text-[#0e8a4e] transition hover:bg-[#e8f7ef]">Contact Sales</a>
            </article>
        </div>
    </section>

    {{-- ======================================================
         9. SEO DIRECTORY (Jobs by State, City, Department, Qualification)
    ======================================================= --}}
    <section id="browse-directory" class="reveal-section mx-auto mt-10 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-labelledby="directory-heading">
        <div class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-sm sm:p-8">
            <h2 id="directory-heading" class="text-xl font-extrabold text-[#0f2d59]">Browse Hospital Jobs by Location &amp; Department</h2>
            <div class="mt-5 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <h3 class="border-b border-[#e5effa] pb-2 text-xs font-bold uppercase tracking-wider text-[#0b5ed7]">Top Cities</h3>
                    <ul class="mt-3 space-y-1.5 text-sm text-[#2c4465]">
                        @foreach (['Mumbai', 'Delhi NCR', 'Bengaluru', 'Hyderabad', 'Chennai', 'Kolkata', 'Pune', 'Ahmedabad'] as $city)
                            <li><a href="{{ route('home', ['location' => \Illuminate\Support\Str::slug($city)]) }}#latest-vacancies" class="hover:text-[#0b5ed7] hover:underline">{{ $city }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="border-b border-[#e5effa] pb-2 text-xs font-bold uppercase tracking-wider text-[#0e8a4e]">Top States</h3>
                    <ul class="mt-3 space-y-1.5 text-sm text-[#2c4465]">
                        @foreach (['Maharashtra', 'Karnataka', 'Tamil Nadu', 'West Bengal', 'Gujarat', 'Telangana', 'Uttar Pradesh', 'Rajasthan'] as $state)
                            <li><a href="{{ route('home', ['location' => \Illuminate\Support\Str::slug($state)]) }}#latest-vacancies" class="hover:text-[#0e8a4e] hover:underline">{{ $state }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="border-b border-[#e5effa] pb-2 text-xs font-bold uppercase tracking-wider text-[#0f2d59]">Departments</h3>
                    <ul class="mt-3 space-y-1.5 text-sm text-[#2c4465]">
                        @foreach (['Cardiology', 'Paediatrics', 'Radiology', 'Orthopaedics', 'Gynaecology', 'Neurology', 'General Medicine', 'General Surgery'] as $dept)
                            <li><a href="{{ route('home', ['speciality' => \Illuminate\Support\Str::slug($dept)]) }}#latest-vacancies" class="hover:text-[#0b5ed7] hover:underline">{{ $dept }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="border-b border-[#e5effa] pb-2 text-xs font-bold uppercase tracking-wider text-[#0f2d59]">By Qualification</h3>
                    <ul class="mt-3 space-y-1.5 text-sm text-[#2c4465]">
                        @foreach (['MBBS Jobs' => 'mbbs', 'MD Jobs' => 'md', 'MS Jobs' => 'ms', 'DNB Vacancies' => 'dnb', 'DM / MCh' => 'dm'] as $label => $slug)
                            <li><a href="{{ route('home', ['qualification' => $slug]) }}#latest-vacancies" class="hover:text-[#0b5ed7] hover:underline">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================
         10. FAQ ACCORDION (with FAQPage JSON-LD)
    ======================================================= --}}
    <section id="faq" class="reveal-section mx-auto mt-10 max-w-[900px] px-4 pb-12 sm:px-6 lg:px-8" aria-labelledby="faq-heading">
        <h2 id="faq-heading" class="text-center text-2xl font-extrabold text-[#0f2d59]">Frequently Asked Questions</h2>

        @php
            $faqs = [
                ['q' => 'How can doctors register and upload their CV on DrJobHub?', 'a' => 'Doctors register using Mobile OTP verification, select their qualification and speciality, submit KYC details, and either build an online CV or upload a PDF CV.'],
                ['q' => 'How does DrJobHub verify hospitals and job postings?', 'a' => 'Every hospital undergoes KYC verification and our admin team approves job postings before they are published.'],
                ['q' => 'Do hospitals get a free CV or contact unlock?', 'a' => 'Yes. Verified hospitals receive one free doctor CV and contact unlock when they join DrJobHub.'],
                ['q' => 'What subscription plans are available for hospitals?', 'a' => 'Hospitals can choose Pay-Per-Job posting, monthly or yearly subscription plans, recruitment credit packs, and featured hospital listings.'],
            ];
        @endphp

        <div class="mt-6 space-y-3">
            @foreach ($faqs as $index => $faq)
                <div class="overflow-hidden rounded-2xl border border-[#d7e5f5] bg-white shadow-xs">
                    <button type="button"
                            data-faq-toggle="faq-answer-{{ $index }}"
                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-bold text-[#0f2d59] hover:bg-[#f7fbff] focus:outline-none">
                        <span>{{ $faq['q'] }}</span>
                        <span data-faq-icon class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#eef5fc] text-[#0b5ed7] transition-transform {{ $index === 0 ? 'rotate-45' : '' }}" aria-hidden="true">+</span>
                    </button>
                    <div id="faq-answer-{{ $index }}" class="{{ $index === 0 ? '' : 'hidden' }} border-t border-[#ebf2fa] px-5 py-4 text-sm leading-relaxed text-[#466082]">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            document.querySelectorAll('[data-faq-toggle]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const targetId = button.getAttribute('data-faq-toggle');
                    const panel = document.getElementById(targetId);
                    const icon = button.querySelector('[data-faq-icon]');
                    if (!panel) return;

                    const isExpanded = button.getAttribute('aria-expanded') === 'true';
                    button.setAttribute('aria-expanded', String(!isExpanded));
                    panel.classList.toggle('hidden', isExpanded);
                    icon?.classList.toggle('rotate-45', !isExpanded);
                });
            });
        })();
    </script>
@endpush
