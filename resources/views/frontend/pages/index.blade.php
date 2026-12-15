@extends('frontend.layouts.app')

@section('title', 'DrJobHub – Connecting Doctors with Hospitals | Medical Jobs, Hospital Directory & Healthcare Recruitment')
@section('meta_description', 'DrJobHub is India\'s trusted healthcare recruitment platform. Doctors can search verified hospital jobs by state, city, speciality, and qualification. Hospitals can post vacancies, search doctor CVs, and get 1 free contact unlock.')
@section('meta_keywords', 'DrJobHub, doctor jobs India, hospital jobs, medical recruitment platform, find doctors, hospital directory, MBBS jobs, MD DNB vacancies, cardiology jobs, hire doctors India, healthcare jobs by city')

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
                "description": "India's dedicated healthcare recruitment platform connecting KYC-verified doctors with accredited hospitals."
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
                            "description": "MD / DNB Cardiology specialist with 3–7 years of clinical experience needed at Apollo Multispeciality Hospital, Mumbai.",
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
                            "description": "MD Paediatrics specialist with 5+ years experience required at City Care Hospital, Delhi NCR.",
                            "hiringOrganization": { "@type": "Organization", "name": "City Care Hospital" },
                            "jobLocation": {
                                "@type": "Place",
                                "address": { "@type": "PostalAddress", "addressLocality": "New Delhi", "addressRegion": "Delhi NCR", "addressCountry": "IN" }
                            },
                            "employmentType": "FULL_TIME"
                        }
                    },
                    {
                        "@type": "ListItem",
                        "position": 3,
                        "item": {
                            "@type": "JobPosting",
                            "title": "Emergency Medicine Officer (EMO)",
                            "description": "MBBS / DNB Emergency Medicine doctor with 2–5 years ICU and trauma care experience at Medanta Care Centre, Bengaluru.",
                            "hiringOrganization": { "@type": "Organization", "name": "Medanta Care Centre" },
                            "jobLocation": {
                                "@type": "Place",
                                "address": { "@type": "PostalAddress", "addressLocality": "Bengaluru", "addressRegion": "Karnataka", "addressCountry": "IN" }
                            },
                            "employmentType": "FULL_TIME"
                        }
                    },
                    {
                        "@type": "ListItem",
                        "position": 4,
                        "item": {
                            "@type": "JobPosting",
                            "title": "Consultant Radiologist",
                            "description": "MD / DMRD Radiology specialist proficient in MRI, CT, and Ultrasound reporting at Sunrise Diagnostics & Hospital, Kolkata.",
                            "hiringOrganization": { "@type": "Organization", "name": "Sunrise Diagnostics & Hospital" },
                            "jobLocation": {
                                "@type": "Place",
                                "address": { "@type": "PostalAddress", "addressLocality": "Kolkata", "addressRegion": "West Bengal", "addressCountry": "IN" }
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
                            "text": "Doctors can register quickly using Mobile OTP verification, select their qualification and speciality, submit basic KYC details, and either create an online CV or upload a PDF CV for instant applications."
                        }
                    },
                    {
                        "@type": "Question",
                        "name": "How does DrJobHub verify hospitals and job postings?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Every hospital completes KYC verification during onboarding. Our admin team reviews and approves job postings before they go live to ensure doctors only see genuine, trusted medical vacancies."
                        }
                    },
                    {
                        "@type": "Question",
                        "name": "Do hospitals get a free CV or contact unlock?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Yes. Newly registered verified hospitals receive one free doctor CV and contact unlock so they can experience the quality of candidates before choosing a subscription or recruitment credit plan."
                        }
                    },
                    {
                        "@type": "Question",
                        "name": "What subscription and job posting plans are available for hospitals?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "DrJobHub supports flexible Pay-Per-Job posting, monthly and yearly hospital subscription plans, recruitment credit packs, and featured hospital advertisement options with online payment integration."
                        }
                    },
                    {
                        "@type": "Question",
                        "name": "Can I search hospital jobs by state, city, and medical department?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Yes. You can filter medical vacancies by speciality or department, state, city, qualification (MBBS, MD, MS, DNB, DM/MCh), and years of experience, and also subscribe to email, SMS, and in-app job alerts."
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
         1. HERO SECTION
    ======================================================= --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-[#eaf3fc] via-[#f5f9ff] to-[#dff0fb] pb-16 pt-10 sm:pt-12 lg:pb-24 lg:pt-14" aria-labelledby="hero-heading">
        <div class="pointer-events-none absolute -top-24 -left-24 h-80 w-80 rounded-full bg-[#0b5ed7]/8 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute top-10 right-0 h-[420px] w-[520px] rounded-full bg-gradient-to-bl from-[#b8dcfa]/60 via-[#d8eefb]/40 to-transparent blur-2xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-8">
                {{-- Left Column --}}
                <div class="lg:col-span-7">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-[#c9dff7] bg-white/85 px-3.5 py-1.5 text-xs font-semibold text-[#0b5ed7] shadow-sm backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-[#0e8a4e] animate-pulse"></span>
                        India’s Trusted Healthcare Recruitment Platform
                    </div>

                    <h1 id="hero-heading" class="text-[2.25rem] font-extrabold leading-[1.12] tracking-tight text-[#0f2d59] sm:text-[3rem] lg:text-[3.4rem]">
                        Connecting<br class="hidden sm:inline">
                        Doctors with <span class="text-[#0e8a4e]">Hospitals</span>
                    </h1>

                    <p class="mt-4 max-w-[540px] text-[15.5px] leading-relaxed text-[#385073] sm:text-[17px]">
                        Discover verified career opportunities across India. Hire qualified medical talent with KYC-verified profiles and faster recruitment.
                    </p>

                    {{-- Dual Role Cards: Doctor & Hospital --}}
                    <div class="mt-7 grid max-w-[600px] grid-cols-1 gap-4 sm:grid-cols-2">
                        <article id="register-doctor" class="group flex items-center gap-3.5 rounded-2xl border border-[#cfe2f6] bg-white/95 p-4 shadow-[0_8px_24px_rgba(15,45,89,0.06)] transition-all duration-200 hover:-translate-y-0.5 hover:border-[#0e8a4e]/40 hover:shadow-[0_12px_28px_rgba(14,138,78,0.12)]">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#e7f7ef] to-[#d4f0e2] text-[#0e8a4e]">
                                <svg class="h-10 w-10" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <circle cx="24" cy="14" r="7" fill="#0e8a4e" fill-opacity="0.18" stroke="#0e8a4e" stroke-width="2.2"/>
                                    <path d="M12 40c0-6.627 5.373-12 12-12s12 5.373 12 12" fill="#ffffff" stroke="#0f2d59" stroke-width="2.2" stroke-linecap="round"/>
                                    <path d="M18 28v5a4 4 0 004 4h4a4 4 0 004-4v-3" stroke="#0b5ed7" stroke-width="2.2" stroke-linecap="round"/>
                                    <circle cx="30" cy="30" r="2.2" fill="#0b5ed7"/>
                                    <path d="M24 28v6" stroke="#0e8a4e" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h2 class="text-[16px] font-bold text-[#0f2d59]">I am a Doctor</h2>
                                <p class="mt-0.5 text-[12.5px] leading-snug text-[#4e6787]">Mobile OTP signup, upload CV &amp; apply instantly.</p>
                                <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#job-search' }}"
                                   class="mt-2.5 inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#0e8a4e] to-[#0b7542] px-4 py-1.5 text-[12.5px] font-semibold text-white shadow-sm transition-all hover:from-[#0a6e3d] hover:to-[#085c33]">
                                    Register as Doctor <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>

                        <article id="register-hospital" class="group flex items-center gap-3.5 rounded-2xl border border-[#cfe2f6] bg-white/95 p-4 shadow-[0_8px_24px_rgba(15,45,89,0.06)] transition-all duration-200 hover:-translate-y-0.5 hover:border-[#0b5ed7]/40 hover:shadow-[0_12px_28px_rgba(11,94,215,0.12)]">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#e7f1fd] to-[#d4e7fc] text-[#0b5ed7]">
                                <svg class="h-10 w-10" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <rect x="11" y="10" width="26" height="30" rx="2.5" fill="#ffffff" stroke="#0b5ed7" stroke-width="2.2"/>
                                    <rect x="5" y="20" width="6" height="20" rx="1.5" fill="#dcebfb" stroke="#0b5ed7" stroke-width="1.8"/>
                                    <rect x="37" y="20" width="6" height="20" rx="1.5" fill="#dcebfb" stroke="#0b5ed7" stroke-width="1.8"/>
                                    <path d="M24 15v8M20 19h8" stroke="#0e8a4e" stroke-width="2.6" stroke-linecap="round"/>
                                    <rect x="17" y="27" width="4" height="4" rx="0.8" fill="#9cc5f2"/>
                                    <rect x="27" y="27" width="4" height="4" rx="0.8" fill="#9cc5f2"/>
                                    <rect x="21" y="34" width="6" height="6" rx="1" fill="#0b5ed7"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h2 class="text-[16px] font-bold text-[#0f2d59]">I represent a Hospital</h2>
                                <p class="mt-0.5 text-[12.5px] leading-snug text-[#4e6787]">Post vacancies &amp; get 1 free CV unlock.</p>
                                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#for-hospitals' }}"
                                   class="mt-2.5 inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#0b5ed7] to-[#0a4fb6] px-4 py-1.5 text-[12.5px] font-semibold text-white shadow-sm transition-all hover:from-[#084298] hover:to-[#073a86]">
                                    Register Hospital <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    </div>

                    {{-- Quick Popular Searches --}}
                    <div class="mt-5 flex flex-wrap items-center gap-2 text-xs">
                        <span class="font-semibold text-[#526a8a]">Trending:</span>
                        @foreach ([
                            ['label' => 'Cardiology', 'param' => ['speciality' => 'cardiology']],
                            ['label' => 'Paediatrics', 'param' => ['speciality' => 'paediatrics']],
                            ['label' => 'Radiology', 'param' => ['speciality' => 'radiology']],
                            ['label' => 'Mumbai', 'param' => ['location' => 'mumbai']],
                            ['label' => 'Delhi NCR', 'param' => ['location' => 'delhi-ncr']],
                            ['label' => 'MBBS', 'param' => ['qualification' => 'mbbs']],
                        ] as $chip)
                            <a href="{{ route('home', $chip['param']) }}#latest-vacancies"
                               class="rounded-full border border-[#d2e2f4] bg-white/80 px-3 py-1 font-medium text-[#1e3a5f] transition hover:border-[#0b5ed7] hover:bg-white hover:text-[#0b5ed7]">
                                {{ $chip['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Right Column: Showcase Artwork --}}
                <div class="relative flex flex-col items-center justify-center lg:col-span-5">
                    <div class="mb-2 self-end pr-2 -rotate-6 select-none sm:pr-6" aria-hidden="true">
                        <p class="font-[Caveat,cursive] text-[30px] font-bold leading-[0.92] text-[#0f2d59]/90 sm:text-[36px]">
                            Better Healthcare<br>
                            <span class="pl-4 text-[#0e8a4e]">Together</span>
                        </p>
                    </div>

                    <div class="relative w-full max-w-[440px]">
                        @if (file_exists(public_path('images/hero-doctor.jpg')))
                            <img src="{{ asset('images/hero-doctor.jpg') }}"
                                 alt="Qualified Indian doctor standing in front of a modern multi-speciality hospital"
                                 class="h-auto w-full rounded-3xl object-cover shadow-[0_20px_50px_rgba(15,45,89,0.14)] ring-4 ring-white/80"
                                 width="560" height="400" fetchpriority="high">
                        @else
                            <div class="relative overflow-hidden rounded-3xl border border-white/80 bg-gradient-to-br from-[#d7ebfb] via-[#eaf4fd] to-[#ffffff] p-6 shadow-[0_20px_50px_rgba(15,45,89,0.12)]">
                                <svg class="h-auto w-full" viewBox="0 0 420 280" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Modern multi-speciality hospital and doctor illustration">
                                    <defs>
                                        <linearGradient id="skyGrad" x1="0" y1="0" x2="0" y2="280" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#cfe6fb"/>
                                            <stop offset="1" stop-color="#f6fbff"/>
                                        </linearGradient>
                                        <linearGradient id="glassGrad" x1="0" y1="0" x2="1" y2="1">
                                            <stop stop-color="#0b5ed7" stop-opacity="0.24"/>
                                            <stop offset="1" stop-color="#60a5fa" stop-opacity="0.1"/>
                                        </linearGradient>
                                    </defs>
                                    <rect width="420" height="280" rx="20" fill="url(#skyGrad)"/>
                                    <ellipse cx="82" cy="54" rx="34" ry="14" fill="white" fill-opacity="0.8"/>
                                    <ellipse cx="106" cy="48" rx="22" ry="12" fill="white" fill-opacity="0.85"/>
                                    <ellipse cx="340" cy="64" rx="30" ry="11" fill="white" fill-opacity="0.75"/>
                                    <rect x="64" y="88" width="196" height="156" rx="10" fill="white" stroke="#c3dbf3" stroke-width="2"/>
                                    <rect x="132" y="62" width="60" height="28" rx="6" fill="#0b5ed7"/>
                                    <path d="M162 69v14M155 76h14" stroke="white" stroke-width="3.2" stroke-linecap="round"/>
                                    <rect x="82" y="108" width="32" height="22" rx="4" fill="url(#glassGrad)"/>
                                    <rect x="124" y="108" width="32" height="22" rx="4" fill="url(#glassGrad)"/>
                                    <rect x="166" y="108" width="32" height="22" rx="4" fill="url(#glassGrad)"/>
                                    <rect x="208" y="108" width="32" height="22" rx="4" fill="url(#glassGrad)"/>
                                    <rect x="82" y="142" width="32" height="22" rx="4" fill="url(#glassGrad)"/>
                                    <rect x="124" y="142" width="32" height="22" rx="4" fill="url(#glassGrad)"/>
                                    <rect x="166" y="142" width="32" height="22" rx="4" fill="url(#glassGrad)"/>
                                    <rect x="208" y="142" width="32" height="22" rx="4" fill="url(#glassGrad)"/>
                                    <rect x="82" y="176" width="32" height="22" rx="4" fill="url(#glassGrad)"/>
                                    <rect x="208" y="176" width="32" height="22" rx="4" fill="url(#glassGrad)"/>
                                    <rect x="134" y="192" width="56" height="52" rx="6" fill="#e6f1fc" stroke="#0b5ed7" stroke-width="1.5"/>
                                    <line x1="162" y1="192" x2="162" y2="244" stroke="#0b5ed7" stroke-width="1.5"/>
                                    <rect x="260" y="130" width="96" height="114" rx="8" fill="#f5faff" stroke="#c3dbf3" stroke-width="2"/>
                                    <rect x="276" y="148" width="28" height="20" rx="3" fill="url(#glassGrad)"/>
                                    <rect x="314" y="148" width="28" height="20" rx="3" fill="url(#glassGrad)"/>
                                    <rect x="276" y="180" width="28" height="20" rx="3" fill="url(#glassGrad)"/>
                                    <rect x="314" y="180" width="28" height="20" rx="3" fill="url(#glassGrad)"/>
                                    <circle cx="48" cy="230" r="18" fill="#0e8a4e" fill-opacity="0.75"/>
                                    <circle cx="372" cy="232" r="16" fill="#0e8a4e" fill-opacity="0.7"/>
                                    <rect x="20" y="242" width="380" height="10" rx="5" fill="#d0e5f9"/>
                                    <circle cx="308" cy="108" r="46" fill="white" stroke="#0e8a4e" stroke-width="3"/>
                                    <circle cx="308" cy="94" r="14" fill="#e6f6ee" stroke="#0e8a4e" stroke-width="2.5"/>
                                    <path d="M282 134c3-14 14-22 26-22s23 8 26 22" fill="#e7f1fd" stroke="#0f2d59" stroke-width="2.5" stroke-linecap="round"/>
                                    <path d="M298 114v12a6 6 0 0012 0v-6" stroke="#0b5ed7" stroke-width="2.4" stroke-linecap="round"/>
                                    <circle cx="310" cy="118" r="2.6" fill="#0b5ed7"/>
                                </svg>

                                <div class="mt-4 flex items-center justify-between gap-3 rounded-2xl border border-[#dceaf8] bg-white px-4 py-3 shadow-sm">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#e8f7ef] text-[#0e8a4e]">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <p class="text-[13px] font-bold text-[#0f2d59]">KYC Verified Network</p>
                                            <p class="text-[11.5px] text-[#526a8a]">Email, SMS &amp; In-App Job Alerts</p>
                                        </div>
                                    </div>
                                    <span class="rounded-full bg-[#eef5fc] px-2.5 py-1 text-[11px] font-bold text-[#0b5ed7]">Pan-India</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================
         2. FLOATING ADVANCED JOB SEARCH BAR
    ======================================================= --}}
    <section id="job-search" class="relative z-20 -mt-9 px-4 sm:px-6 lg:px-8" aria-label="Search medical jobs">
        <div class="mx-auto max-w-[1140px] rounded-2xl border border-[#cfe1f5] bg-white p-4 shadow-[0_14px_40px_rgba(15,45,89,0.1)] sm:p-5">
            <form action="{{ route('home') }}#latest-vacancies" method="GET" role="search" aria-label="Medical job search form">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-[#0b5ed7]" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z"/>
                        </svg>
                        <h2 class="text-[16px] font-bold text-[#0f2d59]">Search Medical Jobs</h2>
                    </div>
                    <span class="text-xs font-medium text-[#5a7394]">Filter by Department, State/City, Qualification &amp; Experience</span>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-3">
                        <label for="search-speciality" class="sr-only">Select Speciality</label>
                        <select id="search-speciality" name="speciality"
                                class="w-full rounded-xl border border-[#d4e3f3] bg-[#f8fbff] px-3.5 py-3 text-sm font-medium text-[#1e3a5f] transition focus:border-[#0b5ed7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0b5ed7]/20">
                            <option value="">Select Speciality / Dept.</option>
                            <option value="general-medicine" @selected(request('speciality') === 'general-medicine')>General Medicine</option>
                            <option value="cardiology" @selected(request('speciality') === 'cardiology')>Cardiology</option>
                            <option value="surgery" @selected(request('speciality') === 'surgery')>General Surgery</option>
                            <option value="orthopaedics" @selected(request('speciality') === 'orthopaedics')>Orthopaedics</option>
                            <option value="gynaecology" @selected(request('speciality') === 'gynaecology')>Obstetrics &amp; Gynaecology</option>
                            <option value="radiology" @selected(request('speciality') === 'radiology')>Radiology</option>
                            <option value="paediatrics" @selected(request('speciality') === 'paediatrics')>Paediatrics</option>
                            <option value="neurology" @selected(request('speciality') === 'neurology')>Neurology</option>
                            <option value="emergency" @selected(request('speciality') === 'emergency')>Emergency Medicine</option>
                            <option value="anaesthesia" @selected(request('speciality') === 'anaesthesia')>Anaesthesiology</option>
                        </select>
                    </div>

                    <div class="lg:col-span-3">
                        <label for="search-location" class="sr-only">Select State or City</label>
                        <select id="search-location" name="location"
                                class="w-full rounded-xl border border-[#d4e3f3] bg-[#f8fbff] px-3.5 py-3 text-sm font-medium text-[#1e3a5f] transition focus:border-[#0b5ed7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0b5ed7]/20">
                            <option value="">Select State / City</option>
                            <option value="mumbai" @selected(request('location') === 'mumbai')>Mumbai, Maharashtra</option>
                            <option value="pune" @selected(request('location') === 'pune')>Pune, Maharashtra</option>
                            <option value="delhi-ncr" @selected(request('location') === 'delhi-ncr')>Delhi NCR</option>
                            <option value="bengaluru" @selected(request('location') === 'bengaluru')>Bengaluru, Karnataka</option>
                            <option value="kolkata" @selected(request('location') === 'kolkata')>Kolkata, West Bengal</option>
                            <option value="hyderabad" @selected(request('location') === 'hyderabad')>Hyderabad, Telangana</option>
                            <option value="chennai" @selected(request('location') === 'chennai')>Chennai, Tamil Nadu</option>
                            <option value="ahmedabad" @selected(request('location') === 'ahmedabad')>Ahmedabad, Gujarat</option>
                            <option value="jaipur" @selected(request('location') === 'jaipur')>Jaipur, Rajasthan</option>
                            <option value="lucknow" @selected(request('location') === 'lucknow')>Lucknow, Uttar Pradesh</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="search-qualification" class="sr-only">Select Qualification</label>
                        <select id="search-qualification" name="qualification"
                                class="w-full rounded-xl border border-[#d4e3f3] bg-[#f8fbff] px-3.5 py-3 text-sm font-medium text-[#1e3a5f] transition focus:border-[#0b5ed7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0b5ed7]/20">
                            <option value="">Qualification</option>
                            <option value="mbbs" @selected(request('qualification') === 'mbbs')>MBBS</option>
                            <option value="md" @selected(request('qualification') === 'md')>MD</option>
                            <option value="ms" @selected(request('qualification') === 'ms')>MS</option>
                            <option value="dnb" @selected(request('qualification') === 'dnb')>DNB</option>
                            <option value="dm" @selected(request('qualification') === 'dm')>DM / MCh</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="search-experience" class="sr-only">Select Experience</label>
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
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#0b5ed7] to-[#0a4fb6] px-5 py-3 text-sm font-bold text-white shadow-[0_6px_16px_rgba(11,94,215,0.28)] transition-all hover:from-[#084298] hover:to-[#073a86] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0b5ed7] focus-visible:ring-offset-2">
                            Find Jobs <span aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- ======================================================
         3. PLATFORM HIGHLIGHTS STRIP + KEY STATS
    ======================================================= --}}
    <section class="mx-auto mt-7 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-label="Platform highlights">
        <div class="grid grid-cols-1 divide-y divide-[#dce8f5] rounded-2xl border border-[#dce8f5] bg-gradient-to-r from-[#edf5fd] via-white to-[#edf5fd] shadow-sm lg:grid-cols-2 lg:divide-x lg:divide-y-0">
            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-3 sm:p-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#dcebfb] text-[#0b5ed7]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <p class="text-[13px] font-semibold leading-tight text-[#0f2d59]">Free Profile &amp;<br>PDF CV Upload</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#dcebfb] text-[#0b5ed7]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </span>
                    <p class="text-[13px] font-semibold leading-tight text-[#0f2d59]">Email, SMS &amp;<br>In-App Alerts</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#dcebfb] text-[#0b5ed7]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </span>
                    <p class="text-[13px] font-semibold leading-tight text-[#0f2d59]">Application<br>Tracking</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-3 sm:p-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#dff4ea] text-[#0e8a4e]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </span>
                    <p class="text-[13px] font-semibold leading-tight text-[#0f2d59]">KYC Verified<br>Hospital Profile</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#dff4ea] text-[#0e8a4e]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <p class="text-[13px] font-semibold leading-tight text-[#0f2d59]">1 Free CV /<br>Contact Unlock</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#dff4ea] text-[#0e8a4e]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z"/></svg>
                    </span>
                    <p class="text-[13px] font-semibold leading-tight text-[#0f2d59]">Shortlist &amp; Hire<br>Doctors Fast</p>
                </div>
            </div>
        </div>

        {{-- Trust Stats Strip --}}
        <div class="mt-5 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            <div class="rounded-2xl border border-[#dce8f5] bg-white px-5 py-4 text-center shadow-sm">
                <p class="text-2xl font-extrabold text-[#0b5ed7] sm:text-3xl">10,000+</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-[#526a8a]">Registered Doctors</p>
            </div>
            <div class="rounded-2xl border border-[#dce8f5] bg-white px-5 py-4 text-center shadow-sm">
                <p class="text-2xl font-extrabold text-[#0e8a4e] sm:text-3xl">850+</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-[#526a8a]">Verified Hospitals</p>
            </div>
            <div class="rounded-2xl border border-[#dce8f5] bg-white px-5 py-4 text-center shadow-sm">
                <p class="text-2xl font-extrabold text-[#0b5ed7] sm:text-3xl">2,400+</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-[#526a8a]">Active Vacancies</p>
            </div>
            <div class="rounded-2xl border border-[#dce8f5] bg-white px-5 py-4 text-center shadow-sm">
                <p class="text-2xl font-extrabold text-[#0e8a4e] sm:text-3xl">28+</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-[#526a8a]">States &amp; UTs Covered</p>
            </div>
        </div>
    </section>

    {{-- ======================================================
         4. FOR DOCTORS | POPULAR SPECIALITIES | FOR HOSPITALS
    ======================================================= --}}
    <section class="mx-auto mt-10 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-label="Doctor services, popular specialities, and hospital services">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- FOR DOCTORS --}}
            <article id="for-doctors" class="flex flex-col justify-between overflow-hidden rounded-2xl border border-[#d7e5f5] bg-gradient-to-b from-white to-[#f1f7fd] p-6 shadow-[0_8px_24px_rgba(15,45,89,0.06)] lg:col-span-3">
                <div>
                    <h2 class="text-[20px] font-extrabold text-[#0f2d59]">For Doctors</h2>
                    <ul class="mt-4 space-y-2.5 text-[14px] font-medium text-[#2c4465]">
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Mobile OTP registration</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Create CV or upload PDF</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Get instant job alerts</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Track application status</li>
                    </ul>
                </div>

                <div class="mt-6 flex items-end justify-between gap-2">
                    <a href="#latest-vacancies" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#0b5ed7] to-[#0a4fb6] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:from-[#084298] hover:to-[#073a86]">
                        Explore Jobs <span aria-hidden="true">&rarr;</span>
                    </a>
                    @if (file_exists(public_path('images/card-doctor.jpg')))
                        <img src="{{ asset('images/card-doctor.jpg') }}" alt="Smiling Indian doctor" class="h-24 w-24 rounded-xl object-cover shadow-sm" width="96" height="96" loading="lazy">
                    @else
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-[#e6f1fc] text-[#0b5ed7]" aria-hidden="true">
                            <svg class="h-12 w-12" viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="14" r="7" fill="#0b5ed7" fill-opacity="0.18" stroke="#0b5ed7" stroke-width="2.2"/>
                                <path d="M12 40c0-6.6 5.4-12 12-12s12 5.4 12 12" fill="white" stroke="#0f2d59" stroke-width="2.2" stroke-linecap="round"/>
                                <path d="M18 28v5a4 4 0 004 4h4a4 4 0 004-4v-3" stroke="#0e8a4e" stroke-width="2.2" stroke-linecap="round"/>
                            </svg>
                        </div>
                    @endif
                </div>
            </article>

            {{-- POPULAR SPECIALITIES --}}
            <article id="specialities" class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_8px_24px_rgba(15,45,89,0.06)] lg:col-span-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-[20px] font-extrabold text-[#0f2d59]">Popular Specialities</h2>
                    <a href="#browse-directory" class="inline-flex items-center gap-1 text-sm font-semibold text-[#0b5ed7] transition-colors hover:text-[#084298]">
                        View All <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                @php
                    $specialities = [
                        ['name' => 'General Medicine', 'count' => '420+ Jobs', 'slug' => 'general-medicine', 'bg' => 'bg-[#e8f3fd]', 'color' => 'text-[#0b5ed7]', 'icon' => 'stethoscope'],
                        ['name' => 'Cardiology', 'count' => '185+ Jobs', 'slug' => 'cardiology', 'bg' => 'bg-[#fdeced]', 'color' => 'text-[#dc2626]', 'icon' => 'heart'],
                        ['name' => 'Surgery', 'count' => '290+ Jobs', 'slug' => 'surgery', 'bg' => 'bg-[#e7f7ef]', 'color' => 'text-[#0e8a4e]', 'icon' => 'scalpel'],
                        ['name' => 'Orthopaedics', 'count' => '210+ Jobs', 'slug' => 'orthopaedics', 'bg' => 'bg-[#e8f1fd]', 'color' => 'text-[#1d4ed8]', 'icon' => 'bone'],
                        ['name' => 'Gynaecology', 'count' => '310+ Jobs', 'slug' => 'gynaecology', 'bg' => 'bg-[#f3ebfd]', 'color' => 'text-[#7c3aed]', 'icon' => 'care'],
                        ['name' => 'Radiology', 'count' => '240+ Jobs', 'slug' => 'radiology', 'bg' => 'bg-[#e6f5fb]', 'color' => 'text-[#0284c7]', 'icon' => 'scan'],
                        ['name' => 'Paediatrics', 'count' => '265+ Jobs', 'slug' => 'paediatrics', 'bg' => 'bg-[#fef3e6]', 'color' => 'text-[#d97706]', 'icon' => 'child'],
                        ['name' => 'Neurology', 'count' => '130+ Jobs', 'slug' => 'neurology', 'bg' => 'bg-[#fef6e4]', 'color' => 'text-[#ca8a04]', 'icon' => 'brain'],
                    ];
                @endphp

                <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($specialities as $spec)
                        <a href="{{ route('home', ['speciality' => $spec['slug']]) }}#latest-vacancies"
                           class="group flex flex-col items-center justify-center rounded-xl border border-[#e3edf7] bg-[#f9fcff] p-3.5 text-center transition-all duration-200 hover:-translate-y-0.5 hover:border-[#0b5ed7]/40 hover:bg-white hover:shadow-[0_8px_18px_rgba(11,94,215,0.08)]">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full {{ $spec['bg'] }} {{ $spec['color'] }} transition-transform duration-200 group-hover:scale-110">
                                @switch($spec['icon'])
                                    @case('stethoscope')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 4v5a6 6 0 0012 0V4M9 4H6m12 0h-3m-3 11v2a4 4 0 008 0v-2m0 0a2 2 0 10-4 0 2 2 0 004 0z"/></svg>
                                        @break
                                    @case('heart')
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                        @break
                                    @case('scalpel')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                        @break
                                    @case('bone')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 16.5l9-9M6.5 14a2.5 2.5 0 102.5 2.5M17.5 10A2.5 2.5 0 1015 7.5"/></svg>
                                        @break
                                    @case('care')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 100-8 4 4 0 000 8zm0 2c-4.418 0-8 2.015-8 4.5V20h16v-1.5c0-2.485-3.582-4.5-8-4.5z"/></svg>
                                        @break
                                    @case('scan')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2m10 0h2a1 1 0 011 1v2m0 10v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2M8 12h8m-4-4v8"/></svg>
                                        @break
                                    @case('child')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><circle cx="9.5" cy="10.5" r="1" fill="currentColor"/><circle cx="14.5" cy="10.5" r="1" fill="currentColor"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 14.5a3.5 3.5 0 005 0"/></svg>
                                        @break
                                    @default
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3a6 6 0 00-4 10.472V16a1 1 0 001 1h6a1 1 0 001-1v-2.528A6 6 0 0012 3z"/></svg>
                                @endswitch
                            </span>
                            <span class="mt-2.5 text-[12.5px] font-bold leading-tight text-[#0f2d59]">{{ $spec['name'] }}</span>
                            <span class="mt-0.5 text-[11px] font-medium text-[#5f7899]">{{ $spec['count'] }}</span>
                        </a>
                    @endforeach
                </div>
            </article>

            {{-- FOR HOSPITALS --}}
            <article id="for-hospitals" class="flex flex-col justify-between overflow-hidden rounded-2xl border border-[#d7e5f5] bg-gradient-to-b from-white to-[#f1f7fd] p-6 shadow-[0_8px_24px_rgba(15,45,89,0.06)] lg:col-span-3">
                <div>
                    <h2 class="text-[20px] font-extrabold text-[#0f2d59]">For Hospitals</h2>
                    <ul class="mt-4 space-y-2.5 text-[14px] font-medium text-[#2c4465]">
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Post &amp; manage vacancies</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Search &amp; download CVs</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>1 free contact unlock</li>
                        <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Promote hospital brand</li>
                    </ul>
                </div>

                <div class="mt-6 flex items-end justify-between gap-2">
                    <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#0b5ed7] to-[#0a4fb6] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:from-[#084298] hover:to-[#073a86]">
                        Post a Vacancy <span aria-hidden="true">&rarr;</span>
                    </a>
                    @if (file_exists(public_path('images/card-hospital.jpg')))
                        <img src="{{ asset('images/card-hospital.jpg') }}" alt="Modern multi-speciality hospital building" class="h-24 w-24 rounded-xl object-cover shadow-sm" width="96" height="96" loading="lazy">
                    @else
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-[#e6f1fc] text-[#0b5ed7]" aria-hidden="true">
                            <svg class="h-12 w-12" viewBox="0 0 48 48" fill="none">
                                <rect x="10" y="9" width="28" height="31" rx="2.5" fill="white" stroke="#0b5ed7" stroke-width="2.2"/>
                                <path d="M24 15v8M20 19h8" stroke="#0e8a4e" stroke-width="2.6" stroke-linecap="round"/>
                                <rect x="16" y="27" width="4" height="4" rx="0.8" fill="#9cc5f2"/>
                                <rect x="28" y="27" width="4" height="4" rx="0.8" fill="#9cc5f2"/>
                                <rect x="21" y="34" width="6" height="6" rx="1" fill="#0b5ed7"/>
                            </svg>
                        </div>
                    @endif
                </div>
            </article>
        </div>
    </section>

    {{-- ======================================================
         5. FEATURED HOSPITALS (HOSPITAL ADVERTISEMENT SPOTLIGHT)
         Directly maps to PDF Req #5: "Advertisement of hospitals"
    ======================================================= --}}
    <section id="featured-hospitals" class="mx-auto mt-12 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-labelledby="featured-hospitals-heading">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#e8f3fd] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#0b5ed7]">
                    Sponsored &amp; Verified
                </span>
                <h2 id="featured-hospitals-heading" class="mt-2 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-[28px]">
                    Featured Hospitals Hiring Now
                </h2>
                <p class="mt-1 text-sm text-[#4e6787]">Explore leading accredited hospitals actively recruiting doctors and specialists.</p>
            </div>
            <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
               class="inline-flex items-center gap-1.5 text-sm font-bold text-[#0b5ed7] hover:text-[#084298]">
                Advertise Your Hospital <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        @php
            $featuredHospitals = [
                ['name' => 'Apollo Multispeciality Hospital', 'location' => 'Mumbai, Maharashtra', 'type' => 'NABH Accredited • 500+ Beds', 'roles' => '12 Open Roles', 'tag' => 'Cardiology, ICU, Surgery', 'accent' => 'from-[#0b5ed7] to-[#1e40af]'],
                ['name' => 'City Care Super Speciality', 'location' => 'New Delhi, Delhi NCR', 'type' => 'Multi-Speciality • 350+ Beds', 'roles' => '8 Open Roles', 'tag' => 'Paediatrics, OB-GYN', 'accent' => 'from-[#0e8a4e] to-[#0b7542]'],
                ['name' => 'Medanta Care Centre', 'location' => 'Bengaluru, Karnataka', 'type' => 'Tertiary Care • 400+ Beds', 'roles' => '15 Open Roles', 'tag' => 'Emergency, Neurology', 'accent' => 'from-[#0284c7] to-[#0b5ed7]'],
                ['name' => 'Sunrise Diagnostics & Hospital', 'location' => 'Kolkata, West Bengal', 'type' => 'NABH Accredited • 220+ Beds', 'roles' => '6 Open Roles', 'tag' => 'Radiology, Orthopaedics', 'accent' => 'from-[#0f2d59] to-[#1e4d8c]'],
            ];
        @endphp

        <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($featuredHospitals as $hospital)
                <article class="group flex flex-col justify-between rounded-2xl border border-[#d7e5f5] bg-white p-5 shadow-[0_6px_20px_rgba(15,45,89,0.05)] transition-all duration-200 hover:-translate-y-1 hover:border-[#0b5ed7]/40 hover:shadow-[0_14px_30px_rgba(11,94,215,0.1)]">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br {{ $hospital['accent'] }} text-white shadow-sm">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"/>
                                </svg>
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-full bg-[#e8f7ef] px-2.5 py-1 text-[11px] font-bold text-[#0e8a4e]">
                                &#10003; Verified
                            </span>
                        </div>
                        <h3 class="mt-4 text-[16px] font-bold leading-snug text-[#0f2d59] group-hover:text-[#0b5ed7] transition-colors">
                            {{ $hospital['name'] }}
                        </h3>
                        <p class="mt-1 text-xs font-medium text-[#4a6385]">{{ $hospital['location'] }}</p>
                        <p class="mt-1 text-[11.5px] text-[#6680a1]">{{ $hospital['type'] }}</p>
                        <p class="mt-3 rounded-lg bg-[#f4f8fd] px-2.5 py-1.5 text-[11.5px] font-semibold text-[#1e3a5f]">
                            {{ $hospital['tag'] }}
                        </p>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-[#e8f0f9] pt-3">
                        <span class="text-xs font-bold text-[#0b5ed7]">{{ $hospital['roles'] }}</span>
                        <a href="#latest-vacancies" class="text-xs font-bold text-[#0f2d59] hover:text-[#0e8a4e] transition-colors">
                            View Jobs &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ======================================================
         6. LATEST VACANCIES (2x2 GRID) + HOW IT WORKS + WHY CHOOSE US
    ======================================================= --}}
    <section class="mx-auto mt-12 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-label="Latest medical vacancies and platform guide">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- LATEST VACANCIES --}}
            <article id="latest-vacancies" class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_8px_24px_rgba(15,45,89,0.06)] lg:col-span-8">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="flex items-center gap-2 text-[21px] font-extrabold text-[#0f2d59]">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#e8f3fd] text-[#0b5ed7]" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        Latest Verified Vacancies
                    </h2>
                    <a href="#job-search" class="inline-flex items-center gap-1 text-sm font-bold text-[#0b5ed7] hover:text-[#084298]">
                        View All Jobs <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                @php
                    $vacancies = [
                        [
                            'title' => 'Consultant Cardiologist',
                            'hospital' => 'Apollo Multispeciality Hospital',
                            'location' => 'Mumbai, Maharashtra',
                            'qualification' => 'MD / DNB Cardiology',
                            'experience' => '3–7 yrs',
                            'salary' => '₹2.5L – ₹4L / mo',
                            'type' => 'Full Time',
                        ],
                        [
                            'title' => 'Senior Paediatrician',
                            'hospital' => 'City Care Hospital',
                            'location' => 'New Delhi, Delhi NCR',
                            'qualification' => 'MD Paediatrics',
                            'experience' => '5+ yrs',
                            'salary' => '₹1.8L – ₹2.8L / mo',
                            'type' => 'Full Time',
                        ],
                        [
                            'title' => 'Emergency Medicine Officer',
                            'hospital' => 'Medanta Care Centre',
                            'location' => 'Bengaluru, Karnataka',
                            'qualification' => 'MBBS / DNB EM',
                            'experience' => '2–5 yrs',
                            'salary' => '₹90K – ₹1.4L / mo',
                            'type' => 'Shift / ICU',
                        ],
                        [
                            'title' => 'Consultant Radiologist',
                            'hospital' => 'Sunrise Diagnostics & Hospital',
                            'location' => 'Kolkata, West Bengal',
                            'qualification' => 'MD / DMRD Radiology',
                            'experience' => '3–8 yrs',
                            'salary' => '₹2.2L – ₹3.5L / mo',
                            'type' => 'Full Time',
                        ],
                    ];
                @endphp

                <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($vacancies as $job)
                        <div class="flex flex-col justify-between rounded-xl border border-[#e3edf7] bg-[#f9fcff] p-4 transition-all hover:border-[#0b5ed7]/40 hover:bg-white hover:shadow-md">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="text-[15.5px] font-bold text-[#0f2d59]">{{ $job['title'] }}</h3>
                                    <span class="shrink-0 rounded-full bg-[#e8f3fd] px-2.5 py-0.5 text-[10.5px] font-bold text-[#0b5ed7]">{{ $job['type'] }}</span>
                                </div>
                                <p class="mt-1 text-[12.5px] font-medium text-[#4a6385]">
                                    {{ $job['hospital'] }} <span class="text-[#0e8a4e]" title="KYC Verified">&#10003;</span>
                                </p>
                                <p class="mt-0.5 text-xs text-[#6680a1]">{{ $job['location'] }}</p>

                                <div class="mt-3 flex flex-wrap gap-1.5 text-[11px] font-semibold">
                                    <span class="rounded-md bg-[#edf4fc] px-2 py-1 text-[#1e3a5f]">{{ $job['qualification'] }}</span>
                                    <span class="rounded-md bg-[#e8f6ef] px-2 py-1 text-[#0e8a4e]">{{ $job['experience'] }}</span>
                                    <span class="rounded-md bg-[#f1f5f9] px-2 py-1 text-[#334155]">{{ $job['salary'] }}</span>
                                </div>
                            </div>

                            <div class="mt-4 flex items-center justify-between border-t border-[#e7f0f9] pt-3">
                                <span class="text-[11px] font-medium text-[#647b99]">Admin Approved</span>
                                <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}"
                                   class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#0e8a4e] to-[#0b7542] px-4 py-1.5 text-xs font-bold text-white shadow-sm transition hover:from-[#0a6e3d] hover:to-[#085c33]">
                                    Apply Now
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>

            {{-- RIGHT STACK: HOW IT WORKS + WHY CHOOSE US --}}
            <div class="flex flex-col gap-6 lg:col-span-4">
                <article id="how-it-works" class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_8px_24px_rgba(15,45,89,0.06)]">
                    <h2 class="flex items-center gap-2 text-[19px] font-extrabold text-[#0f2d59]">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#e4f6ee] text-[#0e8a4e]" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </span>
                        How DrJobHub Works?
                    </h2>

                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-2">
                        <div class="rounded-xl border border-[#e3edf7] bg-[#f7fbff] p-3.5">
                            <h3 class="text-[13px] font-bold text-[#0f2d59]">For Doctors</h3>
                            <ol class="mt-2.5 space-y-2 text-[12px] font-medium text-[#3b5577]">
                                <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0b5ed7] text-[10px] font-bold text-white">1</span>OTP Sign Up</li>
                                <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0b5ed7] text-[10px] font-bold text-white">2</span>CV &amp; KYC</li>
                                <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0e8a4e] text-[10px] font-bold text-white">3</span>Apply &amp; Track</li>
                            </ol>
                        </div>

                        <div class="rounded-xl border border-[#e3edf7] bg-[#f7fbff] p-3.5">
                            <h3 class="text-[13px] font-bold text-[#0f2d59]">For Hospitals</h3>
                            <ol class="mt-2.5 space-y-2 text-[12px] font-medium text-[#3b5577]">
                                <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0b5ed7] text-[10px] font-bold text-white">1</span>KYC Verify</li>
                                <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0b5ed7] text-[10px] font-bold text-white">2</span>Post Vacancy</li>
                                <li class="flex items-center gap-2"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0e8a4e] text-[10px] font-bold text-white">3</span>Hire Doctors</li>
                            </ol>
                        </div>
                    </div>
                </article>

                <article id="why-choose" class="flex flex-1 flex-col justify-between rounded-2xl border border-[#d7e5f5] bg-gradient-to-br from-white to-[#eef6fd] p-6 shadow-[0_8px_24px_rgba(15,45,89,0.06)]">
                    <div>
                        <h2 class="text-[19px] font-extrabold text-[#0f2d59]">Why Choose DrJobHub?</h2>
                        <ul class="mt-3.5 space-y-2 text-[13.5px] font-medium text-[#2c4465]">
                            <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>KYC Verified Doctors &amp; Hospitals</li>
                            <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Admin-Approved Job Postings</li>
                            <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Email, SMS &amp; In-App Alerts</li>
                            <li class="flex items-center gap-2.5"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e4f6ee] text-[#0e8a4e]">&#10003;</span>Secure Online Payments</li>
                        </ul>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-[#d9e7f5] pt-3">
                        <span class="text-xs font-semibold text-[#526a8a]">Safe &amp; Transparent</span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#0b5ed7] to-[#0e8a4e] text-white shadow-sm" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- ======================================================
         7. FIND QUALIFIED DOCTORS (FOR HOSPITALS) + 1 FREE CV UNLOCK
         Directly maps to PDF Req #6 & Hospital Dashboard
    ======================================================= --}}
    <section id="find-doctors" class="mx-auto mt-12 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-labelledby="find-doctors-heading">
        <div class="overflow-hidden rounded-3xl border border-[#cfe1f5] bg-gradient-to-br from-[#0f2d59] via-[#133b72] to-[#0b5ed7] p-6 text-white shadow-[0_18px_45px_rgba(15,45,89,0.18)] sm:p-8 lg:p-10">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400/20 px-3 py-1 text-xs font-bold text-emerald-300 ring-1 ring-emerald-300/30">
                        Special Offer for New Hospitals
                    </span>
                    <h2 id="find-doctors-heading" class="mt-3 text-2xl font-extrabold leading-tight sm:text-3xl">
                        Find Qualified Doctors &amp; Unlock Your <span class="text-emerald-300">First CV Free</span>
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-[15px]">
                        Search our KYC-verified doctor database by speciality, state, city, qualification, and availability. Shortlist candidates, view PDF CVs, and contact top medical talent directly.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
                           class="inline-flex items-center gap-2 rounded-full bg-[#0e8a4e] px-6 py-3 text-sm font-bold text-white shadow-lg transition hover:bg-[#0a6e3d]">
                            Claim 1 Free CV Unlock <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="#pricing-plans"
                           class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-6 py-3 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20">
                            View Recruitment Plans
                        </a>
                    </div>
                </div>

                {{-- Anonymized Sample Verified Doctor Cards --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 lg:col-span-7">
                    @foreach ([
                        ['role' => 'Senior Cardiologist', 'qual' => 'MBBS, MD, DM', 'exp' => '9 Yrs Exp', 'city' => 'Mumbai', 'avail' => 'Immediate Joiner'],
                        ['role' => 'Consultant Gynaecologist', 'qual' => 'MBBS, MS (OB-GYN)', 'exp' => '6 Yrs Exp', 'city' => 'Delhi NCR', 'avail' => '30 Days Notice'],
                        ['role' => 'Diagnostic Radiologist', 'qual' => 'MBBS, MD Radiology', 'exp' => '5 Yrs Exp', 'city' => 'Bengaluru', 'avail' => 'Available Now'],
                    ] as $doc)
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-md">
                            <div class="flex items-center justify-between gap-2">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20 text-white" aria-hidden="true">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </span>
                                <span class="rounded-full bg-emerald-400/20 px-2 py-0.5 text-[10.5px] font-bold text-emerald-200">KYC &#10003;</span>
                            </div>
                            <h3 class="mt-3 text-[15px] font-bold text-white">{{ $doc['role'] }}</h3>
                            <p class="mt-1 text-xs font-medium text-sky-200">{{ $doc['qual'] }}</p>
                            <p class="mt-0.5 text-xs text-sky-100/80">{{ $doc['exp'] }} &bull; {{ $doc['city'] }}</p>
                            <div class="mt-3 flex items-center justify-between border-t border-white/15 pt-2.5 text-[11px]">
                                <span class="font-semibold text-emerald-300">{{ $doc['avail'] }}</span>
                                <span class="font-semibold text-white/80">CV Locked</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================
         8. BROWSE JOBS BY STATE, CITY & DEPARTMENT (SEO INTERNAL LINKS)
         Directly maps to PDF Req: "Job search by state, city and department"
    ======================================================= --}}
    <section id="browse-directory" class="mx-auto mt-12 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-labelledby="directory-heading">
        <div class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_8px_24px_rgba(15,45,89,0.06)] sm:p-8">
            <div class="max-w-2xl">
                <h2 id="directory-heading" class="text-2xl font-extrabold tracking-tight text-[#0f2d59]">
                    Browse Hospital Jobs by Location &amp; Department
                </h2>
                <p class="mt-1 text-sm text-[#4e6787]">
                    Quickly discover verified medical vacancies across major Indian states, metro cities, and clinical departments.
                </p>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-8 md:grid-cols-3">
                {{-- By Top Cities --}}
                <div>
                    <h3 class="border-b border-[#e5effa] pb-2 text-sm font-bold uppercase tracking-wider text-[#0b5ed7]">Top Cities</h3>
                    <ul class="mt-3 grid grid-cols-2 gap-y-2 gap-x-3 text-sm text-[#2c4465]">
                        @foreach (['Mumbai', 'Delhi NCR', 'Bengaluru', 'Hyderabad', 'Chennai', 'Kolkata', 'Pune', 'Ahmedabad', 'Jaipur', 'Lucknow'] as $city)
                            <li>
                                <a href="{{ route('home', ['location' => \Illuminate\Support\Str::slug($city)]) }}#latest-vacancies"
                                   class="inline-flex items-center gap-1.5 font-medium hover:text-[#0b5ed7] transition-colors">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#0b5ed7]/60" aria-hidden="true"></span>
                                    {{ $city }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- By Top States --}}
                <div>
                    <h3 class="border-b border-[#e5effa] pb-2 text-sm font-bold uppercase tracking-wider text-[#0e8a4e]">Top States</h3>
                    <ul class="mt-3 grid grid-cols-2 gap-y-2 gap-x-3 text-sm text-[#2c4465]">
                        @foreach (['Maharashtra', 'Karnataka', 'Tamil Nadu', 'West Bengal', 'Gujarat', 'Telangana', 'Uttar Pradesh', 'Rajasthan', 'Kerala', 'Punjab'] as $state)
                            <li>
                                <a href="{{ route('home', ['location' => \Illuminate\Support\Str::slug($state)]) }}#latest-vacancies"
                                   class="inline-flex items-center gap-1.5 font-medium hover:text-[#0e8a4e] transition-colors">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#0e8a4e]/60" aria-hidden="true"></span>
                                    {{ $state }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- By Department --}}
                <div>
                    <h3 class="border-b border-[#e5effa] pb-2 text-sm font-bold uppercase tracking-wider text-[#0f2d59]">Hospital Departments</h3>
                    <ul class="mt-3 grid grid-cols-2 gap-y-2 gap-x-3 text-sm text-[#2c4465]">
                        @foreach (['Cardiology', 'Paediatrics', 'Radiology', 'Orthopaedics', 'Gynaecology', 'Neurology', 'General Medicine', 'General Surgery', 'Anaesthesiology', 'Emergency Care'] as $dept)
                            <li>
                                <a href="{{ route('home', ['speciality' => \Illuminate\Support\Str::slug($dept)]) }}#latest-vacancies"
                                   class="inline-flex items-center gap-1.5 font-medium hover:text-[#0b5ed7] transition-colors">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#0f2d59]/50" aria-hidden="true"></span>
                                    {{ $dept }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================
         9. SUBSCRIPTION PLANS & CREDITS PREVIEW
         Directly maps to PDF Section E: Subscription & Payment Module
    ======================================================= --}}
    <section id="pricing-plans" class="mx-auto mt-12 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-labelledby="pricing-heading">
        <div class="text-center max-w-2xl mx-auto">
            <span class="inline-flex items-center rounded-full bg-[#e4f6ee] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#0e8a4e]">
                Flexible Hospital Recruitment Plans
            </span>
            <h2 id="pricing-heading" class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-[30px]">
                Transparent Plans for Every Hospital
            </h2>
            <p class="mt-2 text-sm text-[#4e6787] sm:text-[15px]">
                Start with 1 free CV unlock, pay per job post, or save more with monthly and yearly subscription plans.
            </p>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
            {{-- Pay-Per-Job --}}
            <article class="flex flex-col justify-between rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-sm transition hover:shadow-md">
                <div>
                    <h3 class="text-lg font-bold text-[#0f2d59]">Pay-Per-Job</h3>
                    <p class="mt-1 text-xs text-[#526a8a]">Ideal for clinics &amp; occasional hiring</p>
                    <p class="mt-4 text-3xl font-extrabold text-[#0f2d59]">Flexible <span class="text-sm font-medium text-[#647b99]">/ vacancy</span></p>
                    <ul class="mt-5 space-y-2.5 text-sm text-[#2c4465]">
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>1 Verified Job Posting</li>
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>1 Free Doctor CV / Contact Unlock</li>
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>Admin Approval &amp; Instant Alerts</li>
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>Online Payment &amp; Invoice</li>
                    </ul>
                </div>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
                   class="mt-6 inline-flex w-full justify-center rounded-full border-[1.5px] border-[#0b5ed7] px-5 py-2.5 text-sm font-bold text-[#0b5ed7] transition hover:bg-[#eef5fc]">
                    Get Started
                </a>
            </article>

            {{-- Monthly Plan (Highlighted) --}}
            <article class="relative flex flex-col justify-between rounded-2xl border-2 border-[#0b5ed7] bg-white p-6 shadow-[0_14px_34px_rgba(11,94,215,0.14)]">
                <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 rounded-full bg-[#0b5ed7] px-4 py-1 text-[11px] font-bold uppercase tracking-wide text-white shadow-sm">
                    Most Popular
                </span>
                <div>
                    <h3 class="text-lg font-bold text-[#0f2d59]">Monthly Hospital Plan</h3>
                    <p class="mt-1 text-xs text-[#526a8a]">Best for active multi-speciality hospitals</p>
                    <p class="mt-4 text-3xl font-extrabold text-[#0b5ed7]">Monthly <span class="text-sm font-medium text-[#647b99]">/ subscription</span></p>
                    <ul class="mt-5 space-y-2.5 text-sm text-[#2c4465]">
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>Multiple Active Job Vacancies</li>
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>Monthly Recruitment Credits</li>
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>Shortlist &amp; Contact Candidates</li>
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>Hospital Directory Spotlight</li>
                    </ul>
                </div>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
                   class="mt-6 inline-flex w-full justify-center rounded-full bg-gradient-to-r from-[#0b5ed7] to-[#0a4fb6] px-5 py-2.5 text-sm font-bold text-white shadow-md transition hover:from-[#084298] hover:to-[#073a86]">
                    Start Monthly Plan
                </a>
            </article>

            {{-- Yearly Plan --}}
            <article class="flex flex-col justify-between rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-sm transition hover:shadow-md">
                <div>
                    <h3 class="text-lg font-bold text-[#0f2d59]">Yearly Enterprise Plan</h3>
                    <p class="mt-1 text-xs text-[#526a8a]">Maximum value for hospital chains</p>
                    <p class="mt-4 text-3xl font-extrabold text-[#0e8a4e]">Annual <span class="text-sm font-medium text-[#647b99]">/ best value</span></p>
                    <ul class="mt-5 space-y-2.5 text-sm text-[#2c4465]">
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>Bulk Job Posting &amp; Credits</li>
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>Featured Hospital Advertisement</li>
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>Easy Subscription Renewal</li>
                        <li class="flex items-center gap-2"><span class="text-[#0e8a4e]">&#10003;</span>Priority Recruitment Support</li>
                    </ul>
                </div>
                <a href="#contact-footer"
                   class="mt-6 inline-flex w-full justify-center rounded-full border-[1.5px] border-[#0e8a4e] px-5 py-2.5 text-sm font-bold text-[#0e8a4e] transition hover:bg-[#e8f7ef]">
                    Contact Sales
                </a>
            </article>
        </div>
    </section>

    {{-- ======================================================
         10. FREQUENTLY ASKED QUESTIONS (WITH FAQPage SCHEMA)
    ======================================================= --}}
    <section id="faq" class="mx-auto mt-12 max-w-[960px] px-4 sm:px-6 lg:px-8" aria-labelledby="faq-heading">
        <div class="text-center">
            <h2 id="faq-heading" class="text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-[28px]">
                Frequently Asked Questions
            </h2>
            <p class="mt-1.5 text-sm text-[#4e6787]">Everything doctors and hospitals need to know about DrJobHub.</p>
        </div>

        @php
            $faqs = [
                [
                    'q' => 'How can doctors register and upload their CV on DrJobHub?',
                    'a' => 'Doctors can register quickly using Mobile OTP verification, select their qualification and speciality, submit basic KYC details, and either create an online CV or upload a PDF CV for instant applications.',
                ],
                [
                    'q' => 'How does DrJobHub verify hospitals and job postings?',
                    'a' => 'Every hospital completes KYC verification during onboarding. Our admin team reviews and approves job postings before they go live to ensure doctors only see genuine, trusted medical vacancies.',
                ],
                [
                    'q' => 'Do hospitals get a free CV or contact unlock?',
                    'a' => 'Yes. Newly registered verified hospitals receive one free doctor CV and contact unlock so they can experience the quality of candidates before choosing a subscription or recruitment credit plan.',
                ],
                [
                    'q' => 'What subscription and job posting plans are available for hospitals?',
                    'a' => 'DrJobHub supports flexible Pay-Per-Job posting, monthly and yearly hospital subscription plans, recruitment credit packs, and featured hospital advertisement options with online payment integration.',
                ],
                [
                    'q' => 'Can I search hospital jobs by state, city, and medical department?',
                    'a' => 'Yes. You can filter medical vacancies by speciality or department, state, city, qualification (MBBS, MD, MS, DNB, DM/MCh), and years of experience, and also subscribe to email, SMS, and in-app job alerts.',
                ],
            ];
        @endphp

        <div class="mt-6 space-y-3">
            @foreach ($faqs as $index => $faq)
                <div class="overflow-hidden rounded-2xl border border-[#d7e5f5] bg-white shadow-sm">
                    <button type="button"
                            data-faq-toggle="faq-answer-{{ $index }}"
                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-bold text-[#0f2d59] transition hover:bg-[#f7fbff] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0b5ed7]">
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

    {{-- ======================================================
         11. FINAL DUAL CTA BANNER
    ======================================================= --}}
    <section class="mx-auto mt-12 max-w-[1280px] px-4 sm:px-6 lg:px-8" aria-labelledby="cta-banner-heading">
        <div class="flex flex-col items-center justify-between gap-6 rounded-3xl bg-gradient-to-r from-[#0e8a4e] via-[#0b7e68] to-[#0b5ed7] px-6 py-10 text-center text-white shadow-[0_16px_40px_rgba(11,94,215,0.2)] sm:px-10 lg:flex-row lg:text-left">
            <div class="max-w-xl">
                <h2 id="cta-banner-heading" class="text-2xl font-extrabold sm:text-3xl">
                    Ready to Build a Better Healthcare Future?
                </h2>
                <p class="mt-2 text-sm text-white/90 sm:text-[15px]">
                    Join DrJobHub today — free profile creation for doctors and fast, verified hiring for hospitals.
                </p>
            </div>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}"
                   class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-bold text-[#0e8a4e] shadow-md transition hover:bg-[#f0fdf4]">
                    Register as Doctor &rarr;
                </a>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
                   class="inline-flex items-center gap-2 rounded-full border-2 border-white/80 bg-transparent px-6 py-3 text-sm font-bold text-white transition hover:bg-white/15">
                    Register Hospital &rarr;
                </a>
            </div>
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
