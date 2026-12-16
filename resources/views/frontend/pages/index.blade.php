@extends('frontend.layouts.app')

@section('title', 'DrJobHub – Medical Jobs & Hospital Recruitment Platform in India')
@section('meta_description', 'DrJobHub connects KYC-verified doctors with hospitals across India. Search medical jobs by speciality, state, city, qualification, and experience. Hospitals can post jobs, search doctor CVs, and get 1 free contact unlock.')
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
                    },
                    {
                        "@type": "Question",
                        "name": "Can I search hospital jobs by state, city, and department?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Yes. Vacancies can be filtered by state, city, speciality or department, qualification, and years of experience."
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
         1. HERO SECTION (Real Hospital & Doctor Background Image + Dual CTAs)
    ======================================================= --}}
    <section class="relative overflow-hidden border-b border-slate-200 bg-[#edf4fb]" aria-labelledby="hero-heading">
        {{-- Background Image --}}
        <img src="{{ asset('images/hero-bg.jpg') }}"
             alt="Smiling Indian female doctor in front of a modern hospital building"
             class="pointer-events-none absolute inset-0 h-full w-full object-cover object-right md:object-[80%_center]"
             width="1600" height="900" fetchpriority="high">

        {{-- Responsive contrast scrim so headline & CTA cards remain sharp on every screen --}}
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-white/95 via-white/85 to-white/25 lg:from-white/85 lg:via-white/55 lg:to-transparent" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-[1200px] px-4 pb-20 pt-12 sm:px-6 lg:px-8 lg:pb-28 lg:pt-16">
            <div class="max-w-[660px]">
                <p class="inline-block border-l-2 border-[#0f766e] pl-3 text-xs font-semibold uppercase tracking-widest text-[#0f766e]">
                    India’s Healthcare Recruitment Platform
                </p>

                <h1 id="hero-heading" class="mt-3 text-3xl font-extrabold leading-[1.12] tracking-tight text-slate-900 sm:text-4xl lg:text-[3.25rem]">
                    Connecting Doctors with <span class="text-[#0f766e]">Hospitals</span>
                </h1>

                <p class="mt-3.5 max-w-[540px] text-base leading-relaxed text-slate-700 sm:text-[17px]">
                    Discover verified medical vacancies across India or hire qualified doctors faster through KYC-verified profiles and direct CV access.
                </p>

                {{-- Two Prominent Role CTA Cards --}}
                <div class="mt-7 grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                    <article id="register-doctor" class="flex flex-col justify-between rounded-lg border border-slate-200 bg-white/95 p-4 shadow-sm backdrop-blur-xs transition hover:border-[#0f766e]/60">
                        <div>
                            <h2 class="text-[16px] font-bold text-slate-900">I am a Doctor</h2>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">Find medical jobs matching your qualification, speciality, and city.</p>
                        </div>
                        <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#latest-vacancies' }}"
                           class="mt-3.5 inline-flex w-full items-center justify-center rounded-md bg-[#0f766e] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0d625c]">
                            Register as Doctor &rarr;
                        </a>
                    </article>

                    <article id="register-hospital" class="flex flex-col justify-between rounded-lg border border-slate-200 bg-white/95 p-4 shadow-sm backdrop-blur-xs transition hover:border-[#0a4d9c]/60">
                        <div>
                            <h2 class="text-[16px] font-bold text-slate-900">I represent a Hospital</h2>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">Post verified vacancies and unlock your first doctor CV free.</p>
                        </div>
                        <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#hospital-ads' }}"
                           class="mt-3.5 inline-flex w-full items-center justify-center rounded-md bg-[#0a4d9c] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#083d7c]">
                            Register Hospital &rarr;
                        </a>
                    </article>
                </div>

                {{-- Quick Proof Points --}}
                <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium text-slate-700">
                    <span class="inline-flex items-center gap-1.5"><span class="text-[#0f766e]">&#10003;</span> Mobile OTP Sign-up</span>
                    <span class="inline-flex items-center gap-1.5"><span class="text-[#0f766e]">&#10003;</span> KYC Verified Network</span>
                    <span class="inline-flex items-center gap-1.5"><span class="text-[#0f766e]">&#10003;</span> 1 Free Hospital CV Unlock</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================
         2. UNIFIED JOB SEARCH BAR (Anchored at Hero Bottom)
    ======================================================= --}}
    <section id="job-search" class="relative z-10 -mt-9 px-4 sm:px-6 lg:px-8" aria-label="Search medical jobs">
        <div class="mx-auto max-w-[1200px] rounded-lg border border-slate-300 bg-white p-3 shadow-lg sm:p-4">
            <form action="{{ route('home') }}#latest-vacancies" method="GET" role="search" aria-label="Search medical jobs">
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-3">
                        <label for="search-speciality" class="sr-only">Speciality or Department</label>
                        <select id="search-speciality" name="speciality"
                                class="h-11 w-full rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#0a4d9c] focus:outline-none focus:ring-1 focus:ring-[#0a4d9c]">
                            <option value="">Speciality / Department</option>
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
                        <label for="search-location" class="sr-only">State or City</label>
                        <select id="search-location" name="location"
                                class="h-11 w-full rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#0a4d9c] focus:outline-none focus:ring-1 focus:ring-[#0a4d9c]">
                            <option value="">State or City</option>
                            <option value="mumbai" @selected(request('location') === 'mumbai')>Mumbai, Maharashtra</option>
                            <option value="pune" @selected(request('location') === 'pune')>Pune, Maharashtra</option>
                            <option value="delhi-ncr" @selected(request('location') === 'delhi-ncr')>Delhi NCR</option>
                            <option value="bengaluru" @selected(request('location') === 'bengaluru')>Bengaluru, Karnataka</option>
                            <option value="kolkata" @selected(request('location') === 'kolkata')>Kolkata, West Bengal</option>
                            <option value="hyderabad" @selected(request('location') === 'hyderabad')>Hyderabad, Telangana</option>
                            <option value="chennai" @selected(request('location') === 'chennai')>Chennai, Tamil Nadu</option>
                            <option value="ahmedabad" @selected(request('location') === 'ahmedabad')>Ahmedabad, Gujarat</option>
                            <option value="jaipur" @selected(request('location') === 'jaipur')>Jaipur, Rajasthan</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="search-qualification" class="sr-only">Qualification</label>
                        <select id="search-qualification" name="qualification"
                                class="h-11 w-full rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#0a4d9c] focus:outline-none focus:ring-1 focus:ring-[#0a4d9c]">
                            <option value="">Qualification</option>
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
                                class="h-11 w-full rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#0a4d9c] focus:outline-none focus:ring-1 focus:ring-[#0a4d9c]">
                            <option value="">Experience</option>
                            <option value="0-2" @selected(request('experience') === '0-2')>0–2 yrs</option>
                            <option value="2-5" @selected(request('experience') === '2-5')>2–5 yrs</option>
                            <option value="5-10" @selected(request('experience') === '5-10')>5–10 yrs</option>
                            <option value="10+" @selected(request('experience') === '10+')>10+ yrs</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-2">
                        <button type="submit"
                                class="h-11 w-full rounded-md bg-[#0a4d9c] px-5 text-sm font-semibold text-white transition hover:bg-[#083d7c]">
                            Search Jobs
                        </button>
                    </div>
                </div>

                <div class="mt-2.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                    <span class="font-medium text-slate-700">Popular searches:</span>
                    <a href="{{ route('home', ['speciality' => 'cardiology']) }}#latest-vacancies" class="hover:text-[#0a4d9c] hover:underline">Cardiology</a>
                    <a href="{{ route('home', ['speciality' => 'paediatrics']) }}#latest-vacancies" class="hover:text-[#0a4d9c] hover:underline">Paediatrics</a>
                    <a href="{{ route('home', ['speciality' => 'radiology']) }}#latest-vacancies" class="hover:text-[#0a4d9c] hover:underline">Radiology</a>
                    <a href="{{ route('home', ['location' => 'mumbai']) }}#latest-vacancies" class="hover:text-[#0a4d9c] hover:underline">Mumbai</a>
                    <a href="{{ route('home', ['location' => 'delhi-ncr']) }}#latest-vacancies" class="hover:text-[#0a4d9c] hover:underline">Delhi NCR</a>
                    <a href="{{ route('home', ['qualification' => 'mbbs']) }}#latest-vacancies" class="hover:text-[#0a4d9c] hover:underline">MBBS</a>
                </div>
            </form>
        </div>
    </section>

    {{-- ======================================================
         2B. HOSPITAL ADVERTISEMENTS BANNER SPACE (Directly below Hero)
         PDF Req #5: "Advertisement of hospitals"
    ======================================================= --}}
    <section id="hospital-ads" class="border-b border-slate-200 bg-slate-50/70" aria-labelledby="hospital-ads-heading">
        <div class="mx-auto max-w-[1200px] px-4 pb-8 pt-10 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <h2 id="hospital-ads-heading" class="text-sm font-bold uppercase tracking-wider text-slate-900">Hospital Advertisements</h2>
                    <span class="rounded border border-slate-300 bg-white px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-500">Sponsored</span>
                </div>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : 'mailto:admin@drjobhub.com' }}" class="text-xs font-semibold text-[#0a4d9c] hover:underline">
                    Book ad space &rarr;
                </a>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Ad Slot 1 --}}
                <a href="#latest-vacancies" class="group flex flex-col justify-between rounded-lg border border-slate-200 bg-white p-4 transition hover:border-[#0a4d9c]">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-[#0a4d9c]">Featured Ad</span>
                            <span class="text-[11px] font-medium text-[#0f766e]">&#10003; Verified</span>
                        </div>
                        <h3 class="mt-2.5 text-sm font-bold text-slate-900 group-hover:text-[#0a4d9c]">Apollo Multispeciality</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Mumbai &bull; NABH Accredited</p>
                        <p class="mt-2 text-xs font-medium text-slate-700">Hiring Cardiologists &amp; ICU Specialists</p>
                    </div>
                    <span class="mt-3 text-xs font-semibold text-[#0a4d9c]">View openings &rarr;</span>
                </a>

                {{-- Ad Slot 2 --}}
                <a href="#latest-vacancies" class="group flex flex-col justify-between rounded-lg border border-slate-200 bg-white p-4 transition hover:border-[#0a4d9c]">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-[#0a4d9c]">Featured Ad</span>
                            <span class="text-[11px] font-medium text-[#0f766e]">&#10003; Verified</span>
                        </div>
                        <h3 class="mt-2.5 text-sm font-bold text-slate-900 group-hover:text-[#0a4d9c]">City Care Super Speciality</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Delhi NCR &bull; 350+ Beds</p>
                        <p class="mt-2 text-xs font-medium text-slate-700">Urgent openings in Paediatrics &amp; OB-GYN</p>
                    </div>
                    <span class="mt-3 text-xs font-semibold text-[#0a4d9c]">View openings &rarr;</span>
                </a>

                {{-- Ad Slot 3 --}}
                <a href="#latest-vacancies" class="group flex flex-col justify-between rounded-lg border border-slate-200 bg-white p-4 transition hover:border-[#0a4d9c]">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-[#0a4d9c]">Featured Ad</span>
                            <span class="text-[11px] font-medium text-[#0f766e]">&#10003; Verified</span>
                        </div>
                        <h3 class="mt-2.5 text-sm font-bold text-slate-900 group-hover:text-[#0a4d9c]">Medanta Care Centre</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Bengaluru &bull; Tertiary Care</p>
                        <p class="mt-2 text-xs font-medium text-slate-700">Emergency &amp; Neurology Consultants</p>
                    </div>
                    <span class="mt-3 text-xs font-semibold text-[#0a4d9c]">View openings &rarr;</span>
                </a>

                {{-- Open Ad Placement Slot --}}
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : 'mailto:admin@drjobhub.com' }}" class="flex flex-col items-center justify-center rounded-lg border border-dashed border-slate-300 bg-white/70 p-4 text-center transition hover:border-[#0a4d9c] hover:bg-white">
                    <span class="text-xs font-bold text-slate-800">Advertise Your Hospital Here</span>
                    <span class="mt-1 text-[11px] text-slate-500">Reach verified doctors across India with featured banner slots</span>
                    <span class="mt-2.5 rounded-md border border-[#0a4d9c] px-3 py-1 text-xs font-semibold text-[#0a4d9c]">Promote Hospital</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ======================================================
         3. PLATFORM SUMMARY BAR (Crisp Hairline Dividers)
    ======================================================= --}}
    <section class="border-b border-slate-200 bg-white" aria-label="Platform highlights">
        <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-6 divide-slate-200 sm:grid-cols-4 sm:divide-x">
                <div class="sm:pr-6">
                    <p class="text-xl font-bold text-slate-900">OTP + KYC</p>
                    <p class="mt-0.5 text-xs text-slate-500">Verified doctors &amp; hospitals</p>
                </div>
                <div class="sm:px-6">
                    <p class="text-xl font-bold text-slate-900">PDF CV Builder</p>
                    <p class="mt-0.5 text-xs text-slate-500">Upload or build CV online</p>
                </div>
                <div class="sm:px-6">
                    <p class="text-xl font-bold text-slate-900">1 Free Unlock</p>
                    <p class="mt-0.5 text-xs text-slate-500">CV &amp; contact for new hospitals</p>
                </div>
                <div class="sm:pl-6">
                    <p class="text-xl font-bold text-slate-900">Email &amp; SMS</p>
                    <p class="mt-0.5 text-xs text-slate-500">Instant in-app &amp; job alerts</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================
         4. LATEST VACANCIES + SIDEBAR (Real Job Board Layout)
    ======================================================= --}}
    <section id="latest-vacancies" class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8" aria-labelledby="vacancies-heading">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="flex items-end justify-between border-b border-slate-200 pb-4">
                    <div>
                        <h2 id="vacancies-heading" class="text-xl font-bold tracking-tight text-slate-900">Latest medical vacancies</h2>
                        <p class="mt-0.5 text-sm text-slate-500">Admin-approved hospital job postings across India</p>
                    </div>
                    <a href="{{ Route::has('jobs.index') ? route('jobs.index') : url('/jobs') }}" class="inline-flex shrink-0 items-center rounded-md border border-[#0a4d9c] px-3.5 py-1.5 text-xs font-semibold text-[#0a4d9c] transition hover:bg-[#0a4d9c] hover:text-white">
                        View All Jobs &rarr;
                    </a>
                </div>

                @php
                    $vacancies = [
                        ['title' => 'Consultant Cardiologist', 'hospital' => 'Apollo Multispeciality Hospital', 'location' => 'Mumbai, Maharashtra', 'qualification' => 'MD / DNB Cardiology', 'experience' => '3–7 yrs', 'salary' => '₹2.5L – ₹4L / mo', 'type' => 'Full time', 'posted' => '2 days ago'],
                        ['title' => 'Senior Paediatrician', 'hospital' => 'City Care Hospital', 'location' => 'New Delhi, Delhi NCR', 'qualification' => 'MD Paediatrics', 'experience' => '5+ yrs', 'salary' => '₹1.8L – ₹2.8L / mo', 'type' => 'Full time', 'posted' => '3 days ago'],
                        ['title' => 'Emergency Medicine Officer (EMO)', 'hospital' => 'Medanta Care Centre', 'location' => 'Bengaluru, Karnataka', 'qualification' => 'MBBS / DNB EM', 'experience' => '2–5 yrs', 'salary' => '₹90K – ₹1.4L / mo', 'type' => 'Shift / ICU', 'posted' => '4 days ago'],
                        ['title' => 'Consultant Radiologist', 'hospital' => 'Sunrise Diagnostics & Hospital', 'location' => 'Kolkata, West Bengal', 'qualification' => 'MD / DMRD Radiology', 'experience' => '3–8 yrs', 'salary' => '₹2.2L – ₹3.5L / mo', 'type' => 'Full time', 'posted' => '5 days ago'],
                    ];
                @endphp

                <div class="divide-y divide-slate-200 border-b border-slate-200">
                    @foreach ($vacancies as $job)
                        <article class="flex flex-col justify-between gap-4 py-5 transition-colors hover:bg-slate-50/80 sm:flex-row sm:items-center sm:px-2">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1">
                                    <h3 class="text-[16px] font-semibold text-slate-900">
                                        <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}" class="hover:text-[#0a4d9c]">
                                            {{ $job['title'] }}
                                        </a>
                                    </h3>
                                    <span class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-700">{{ $job['type'] }}</span>
                                </div>
                                <p class="mt-1 flex flex-wrap items-center gap-x-2 text-sm text-slate-600">
                                    <span class="font-medium text-slate-800">{{ $job['hospital'] }}</span>
                                    <span class="inline-flex items-center gap-1 text-xs font-medium text-[#0f766e]">&#10003; Verified</span>
                                </p>
                                <dl class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                    <div><dt class="sr-only">Location</dt><dd>{{ $job['location'] }}</dd></div>
                                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                    <div><dt class="sr-only">Qualification</dt><dd>{{ $job['qualification'] }}</dd></div>
                                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                    <div><dt class="sr-only">Experience</dt><dd>{{ $job['experience'] }}</dd></div>
                                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                    <div class="font-semibold text-slate-800"><dt class="sr-only">Salary</dt><dd>{{ $job['salary'] }}</dd></div>
                                </dl>
                            </div>
                            <div class="flex shrink-0 items-center justify-between gap-4 sm:flex-col sm:items-end sm:gap-2">
                                <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}"
                                   class="rounded-md border border-[#0a4d9c] px-4 py-1.5 text-sm font-semibold text-[#0a4d9c] transition hover:bg-[#0a4d9c] hover:text-white">
                                    Apply
                                </a>
                                <span class="text-xs text-slate-400">{{ $job['posted'] }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-5 flex justify-end">
                    <a href="{{ Route::has('jobs.index') ? route('jobs.index') : url('/jobs') }}" class="inline-flex items-center gap-1.5 rounded-md bg-[#0a4d9c] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#083d7c]">
                        View All Jobs &rarr;
                    </a>
                </div>
            </div>

            <aside class="space-y-5 lg:col-span-4">
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#0a4d9c]">For Hospitals</p>
                    <h2 class="mt-1 text-lg font-bold text-slate-900">Post vacancies &amp; unlock 1 free CV</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Manage hospital profiles, post job openings, search doctor CVs, and shortlist candidates from one dashboard.
                    </p>
                    <div class="mt-4 flex flex-col gap-2">
                        <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#pricing-plans' }}"
                           class="w-full rounded-md bg-[#0a4d9c] px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-[#083d7c]">
                            Register Hospital
                        </a>
                        <a href="#find-doctors" class="w-full rounded-md border border-slate-300 bg-white px-4 py-2 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Browse doctor profiles
                        </a>
                    </div>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#0f766e]">For Doctors</p>
                    <h2 class="mt-1 text-base font-bold text-slate-900">Free doctor profile &amp; job alerts</h2>
                    <ul class="mt-3 space-y-2 text-sm text-slate-600">
                        <li class="flex gap-2"><span class="text-[#0f766e]">&#10003;</span>Mobile OTP registration</li>
                        <li class="flex gap-2"><span class="text-[#0f766e]">&#10003;</span>Build CV or upload PDF format</li>
                        <li class="flex gap-2"><span class="text-[#0f766e]">&#10003;</span>Qualification &amp; KYC submission</li>
                        <li class="flex gap-2"><span class="text-[#0f766e]">&#10003;</span>Apply &amp; track applications</li>
                    </ul>
                    <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#job-search' }}" class="mt-4 inline-block text-sm font-semibold text-[#0f766e] hover:underline">
                        Create free profile &rarr;
                    </a>
                </div>
            </aside>
        </div>
    </section>

    {{-- ======================================================
         5. BROWSE BY SPECIALITY
    ======================================================= --}}
    <section id="specialities" class="border-y border-slate-200 bg-slate-50/70" aria-labelledby="specialities-heading">
        <div class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between">
                <div>
                    <h2 id="specialities-heading" class="text-xl font-bold tracking-tight text-slate-900">Browse by speciality</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Medical vacancies across major hospital departments</p>
                </div>
                <a href="#browse-directory" class="text-sm font-medium text-[#0a4d9c] hover:underline">All departments &rarr;</a>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ([
                    ['name' => 'General Medicine', 'slug' => 'general-medicine'],
                    ['name' => 'Cardiology', 'slug' => 'cardiology'],
                    ['name' => 'General Surgery', 'slug' => 'surgery'],
                    ['name' => 'Orthopaedics', 'slug' => 'orthopaedics'],
                    ['name' => 'Obstetrics & Gynaecology', 'slug' => 'gynaecology'],
                    ['name' => 'Radiology', 'slug' => 'radiology'],
                    ['name' => 'Paediatrics', 'slug' => 'paediatrics'],
                    ['name' => 'Neurology', 'slug' => 'neurology'],
                ] as $spec)
                    <a href="{{ route('home', ['speciality' => $spec['slug']]) }}#latest-vacancies"
                       class="group flex items-center justify-between rounded-md border border-slate-200 bg-white px-4 py-3.5 text-sm font-medium text-slate-800 transition hover:border-[#0a4d9c] hover:text-[#0a4d9c]">
                        <span>{{ $spec['name'] }}</span>
                        <span class="text-slate-300 transition-transform group-hover:translate-x-0.5 group-hover:text-[#0a4d9c]" aria-hidden="true">&rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ======================================================
         6. FEATURED HOSPITALS (PDF Req #5: Advertisement of Hospitals)
    ======================================================= --}}
    <section id="featured-hospitals" class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8" aria-labelledby="featured-hospitals-heading">
        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <h2 id="featured-hospitals-heading" class="text-xl font-bold tracking-tight text-slate-900">Featured hospitals hiring now</h2>
                <p class="mt-0.5 text-sm text-slate-500">Sponsored &amp; verified hospital advertisements in the DrJobHub directory</p>
            </div>
            <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="text-sm font-medium text-[#0a4d9c] hover:underline">
                Advertise your hospital &rarr;
            </a>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['initials' => 'AM', 'name' => 'Apollo Multispeciality Hospital', 'location' => 'Mumbai, Maharashtra', 'meta' => 'NABH • 500+ Beds', 'roles' => 'Cardiology, ICU, Surgery'],
                ['initials' => 'CC', 'name' => 'City Care Super Speciality', 'location' => 'New Delhi, Delhi NCR', 'meta' => 'Multi-Speciality • 350+ Beds', 'roles' => 'Paediatrics, OB-GYN'],
                ['initials' => 'MC', 'name' => 'Medanta Care Centre', 'location' => 'Bengaluru, Karnataka', 'meta' => 'Tertiary Care • 400+ Beds', 'roles' => 'Emergency, Neurology'],
                ['initials' => 'SD', 'name' => 'Sunrise Diagnostics & Hospital', 'location' => 'Kolkata, West Bengal', 'meta' => 'NABH • 220+ Beds', 'roles' => 'Radiology, Orthopaedics'],
            ] as $hospital)
                <article class="flex flex-col justify-between rounded-lg border border-slate-200 bg-white p-5 transition hover:border-slate-300">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-slate-200 bg-slate-50 text-xs font-bold text-slate-700">
                                {{ $hospital['initials'] }}
                            </span>
                            <div class="min-w-0">
                                <h3 class="truncate text-sm font-semibold text-slate-900">{{ $hospital['name'] }}</h3>
                                <p class="text-xs text-slate-500">{{ $hospital['location'] }}</p>
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-slate-500">{{ $hospital['meta'] }}</p>
                        <p class="mt-1.5 text-xs font-medium text-slate-700">Hiring: {{ $hospital['roles'] }}</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                        <span class="text-[11px] font-medium text-[#0f766e]">&#10003; Verified</span>
                        <a href="#latest-vacancies" class="text-xs font-semibold text-[#0a4d9c] hover:underline">Open roles &rarr;</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ======================================================
         7. FIND DOCTORS TABLE (PDF Req #6 + 1 Free CV Unlock)
    ======================================================= --}}
    <section id="find-doctors" class="border-y border-slate-200 bg-slate-50/70" aria-labelledby="find-doctors-heading">
        <div class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="max-w-xl">
                    <h2 id="find-doctors-heading" class="text-xl font-bold tracking-tight text-slate-900">Find qualified doctors</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Filter doctor CVs by speciality, location, and availability. Hospitals receive <strong class="font-semibold text-slate-900">one free CV / contact unlock</strong> upon verification.
                    </p>
                </div>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
                   class="inline-flex shrink-0 items-center justify-center rounded-md bg-[#0a4d9c] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#083d7c]">
                    Claim 1 free CV unlock
                </a>
            </div>

            <div class="mt-6 overflow-x-auto rounded-lg border border-slate-200 bg-white">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3">Candidate Role</th>
                            <th scope="col" class="px-5 py-3">Qualification</th>
                            <th scope="col" class="px-5 py-3">Experience</th>
                            <th scope="col" class="px-5 py-3">Location</th>
                            <th scope="col" class="px-5 py-3">Availability</th>
                            <th scope="col" class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <tr class="hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-slate-900">Senior Cardiologist</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">MBBS, MD, DM</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">9 years</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">Mumbai</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs font-medium text-[#0f766e]">Immediate joiner</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right"><a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="text-xs font-semibold text-[#0a4d9c] hover:underline">Unlock CV</a></td>
                        </tr>
                        <tr class="hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-slate-900">Consultant Gynaecologist</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">MBBS, MS (OB-GYN)</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">6 years</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">Delhi NCR</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs font-medium text-slate-600">30 days notice</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right"><a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="text-xs font-semibold text-[#0a4d9c] hover:underline">Unlock CV</a></td>
                        </tr>
                        <tr class="hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-slate-900">Diagnostic Radiologist</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">MBBS, MD Radiology</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">5 years</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">Bengaluru</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs font-medium text-[#0f766e]">Available now</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right"><a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="text-xs font-semibold text-[#0a4d9c] hover:underline">Unlock CV</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- ======================================================
         8. DASHBOARD FEATURES OVERVIEW (PDF Sections C & D)
    ======================================================= --}}
    <section id="dashboards" class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8" aria-labelledby="dashboards-heading">
        <div class="max-w-2xl">
            <h2 id="dashboards-heading" class="text-xl font-bold tracking-tight text-slate-900">Dedicated dashboards for doctors &amp; hospitals</h2>
            <p class="mt-1 text-sm text-slate-600">Purpose-built tools covering every step from registration to hiring.</p>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Doctor Dashboard --}}
            <article class="rounded-lg border border-slate-200 bg-white p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#0f766e]">Doctor Dashboard</p>
                        <h3 class="mt-0.5 text-lg font-bold text-slate-900">Everything for your medical career</h3>
                    </div>
                </div>
                <ul class="mt-4 grid grid-cols-1 gap-x-4 gap-y-2.5 text-sm text-slate-700 sm:grid-cols-2">
                    <li class="flex gap-2"><span class="text-[#0f766e]">&#10003;</span>Mobile OTP registration</li>
                    <li class="flex gap-2"><span class="text-[#0f766e]">&#10003;</span>Create CV or upload PDF</li>
                    <li class="flex gap-2"><span class="text-[#0f766e]">&#10003;</span>Speciality &amp; KYC submission</li>
                    <li class="flex gap-2"><span class="text-[#0f766e]">&#10003;</span>Search by state &amp; city</li>
                    <li class="flex gap-2"><span class="text-[#0f766e]">&#10003;</span>Apply &amp; track applications</li>
                    <li class="flex gap-2"><span class="text-[#0f766e]">&#10003;</span>Email, SMS &amp; in-app alerts</li>
                </ul>
            </article>

            {{-- Hospital Dashboard --}}
            <article class="rounded-lg border border-slate-200 bg-white p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#0a4d9c]">Hospital Dashboard</p>
                        <h3 class="mt-0.5 text-lg font-bold text-slate-900">Complete recruitment management</h3>
                    </div>
                </div>
                <ul class="mt-4 grid grid-cols-1 gap-x-4 gap-y-2.5 text-sm text-slate-700 sm:grid-cols-2">
                    <li class="flex gap-2"><span class="text-[#0a4d9c]">&#10003;</span>KYC verification &amp; profile</li>
                    <li class="flex gap-2"><span class="text-[#0a4d9c]">&#10003;</span>Post, edit &amp; manage jobs</li>
                    <li class="flex gap-2"><span class="text-[#0a4d9c]">&#10003;</span>Search DB &amp; download CVs</li>
                    <li class="flex gap-2"><span class="text-[#0a4d9c]">&#10003;</span>Shortlist &amp; contact doctors</li>
                    <li class="flex gap-2"><span class="text-[#0a4d9c]">&#10003;</span>Filter by location &amp; availability</li>
                    <li class="flex gap-2"><span class="text-[#0a4d9c]">&#10003;</span>Credits, plans &amp; alerts</li>
                </ul>
            </article>
        </div>
    </section>

    {{-- ======================================================
         9. VERIFICATION & ADMIN QUALITY WORKFLOW (PDF Section B)
    ======================================================= --}}
    <section id="verification" class="border-y border-slate-200 bg-slate-50/70" aria-labelledby="verification-heading">
        <div class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8">
            <h2 id="verification-heading" class="text-xl font-bold tracking-tight text-slate-900">How verification &amp; quality control work</h2>
            <p class="mt-1 text-sm text-slate-600">Every account and job posting goes through structured checks before going live.</p>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="border-t-2 border-slate-900 pt-4">
                    <span class="font-mono text-xs font-semibold text-slate-400">01</span>
                    <h3 class="mt-1 text-sm font-bold text-slate-900">Registration &amp; KYC</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">Doctors verify via Mobile OTP and submit credentials; hospitals upload facility KYC details.</p>
                </div>
                <div class="border-t-2 border-[#0a4d9c] pt-4">
                    <span class="font-mono text-xs font-semibold text-slate-400">02</span>
                    <h3 class="mt-1 text-sm font-bold text-slate-900">Admin Review</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">Our admin dashboard verifies KYC records and approves or rejects submitted job postings.</p>
                </div>
                <div class="border-t-2 border-[#0f766e] pt-4">
                    <span class="font-mono text-xs font-semibold text-slate-400">03</span>
                    <h3 class="mt-1 text-sm font-bold text-slate-900">Live Alerts &amp; Discovery</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">Approved vacancies go live in search directories and trigger email, SMS, and in-app alerts.</p>
                </div>
                <div class="border-t-2 border-slate-400 pt-4">
                    <span class="font-mono text-xs font-semibold text-slate-400">04</span>
                    <h3 class="mt-1 text-sm font-bold text-slate-900">Shortlist &amp; Hire</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">Hospitals shortlist matching candidates, unlock PDF CVs using credits, and hire directly.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================
         10. JOB ALERTS SUBSCRIPTION STRIP (PDF: Email/SMS Alerts)
    ======================================================= --}}
    <section id="job-alerts" class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8" aria-labelledby="alerts-heading">
        <div class="rounded-lg border border-slate-200 bg-white p-6 sm:p-8">
            <div class="grid grid-cols-1 items-center gap-6 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <h2 id="alerts-heading" class="text-lg font-bold text-slate-900">Get instant medical job alerts</h2>
                    <p class="mt-1 text-sm text-slate-600">Receive email and SMS updates whenever verified hospitals post roles matching your speciality and city.</p>
                </div>
                <form action="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}" method="GET" class="grid grid-cols-1 gap-2.5 sm:grid-cols-3 lg:col-span-7">
                    <label for="alert-email" class="sr-only">Email address</label>
                    <input id="alert-email" type="email" name="email" placeholder="Your email address" required
                           class="h-10 rounded-md border border-slate-300 px-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#0a4d9c] focus:outline-none focus:ring-1 focus:ring-[#0a4d9c]">
                    <label for="alert-spec" class="sr-only">Preferred speciality</label>
                    <select id="alert-spec" name="speciality"
                            class="h-10 rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-[#0a4d9c] focus:outline-none focus:ring-1 focus:ring-[#0a4d9c]">
                        <option value="">Any Speciality</option>
                        <option value="cardiology">Cardiology</option>
                        <option value="paediatrics">Paediatrics</option>
                        <option value="radiology">Radiology</option>
                        <option value="general-medicine">General Medicine</option>
                        <option value="surgery">General Surgery</option>
                    </select>
                    <button type="submit" class="h-10 rounded-md bg-[#0f766e] px-4 text-sm font-semibold text-white transition hover:bg-[#0d625c]">
                        Enable Alerts
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- ======================================================
         11. HOSPITAL RECRUITMENT PLANS (PDF Section E)
    ======================================================= --}}
    <section id="pricing-plans" class="border-y border-slate-200 bg-slate-50/70" aria-labelledby="pricing-heading">
        <div class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8">
            <div class="max-w-xl">
                <h2 id="pricing-heading" class="text-xl font-bold tracking-tight text-slate-900">Subscription &amp; job posting plans</h2>
                <p class="mt-1 text-sm text-slate-600">Pay-per-job posting, monthly or yearly subscriptions, and recruitment credit management with online payment support.</p>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="flex flex-col justify-between rounded-lg border border-slate-200 bg-white p-6">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Pay-Per-Job</h3>
                        <p class="mt-1 text-sm text-slate-500">For clinics &amp; occasional hiring</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate-600">
                            <li>&#10003; Single approved job post</li>
                            <li>&#10003; 1 free doctor CV / contact unlock</li>
                            <li>&#10003; Online payment gateway</li>
                        </ul>
                    </div>
                    <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
                       class="mt-6 block w-full rounded-md border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-800 hover:bg-slate-50">
                        Get started
                    </a>
                </div>

                <div class="flex flex-col justify-between rounded-lg border border-slate-200 border-t-2 border-t-[#0a4d9c] bg-white p-6">
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-bold text-slate-900">Monthly Plan</h3>
                            <span class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-[#0a4d9c]">Popular</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">For active multi-speciality hospitals</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate-600">
                            <li>&#10003; Multiple active vacancies</li>
                            <li>&#10003; Monthly recruitment credits</li>
                            <li>&#10003; Shortlist &amp; contact candidates</li>
                            <li>&#10003; Hospital directory listing</li>
                        </ul>
                    </div>
                    <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
                       class="mt-6 block w-full rounded-md bg-[#0a4d9c] px-4 py-2 text-center text-sm font-semibold text-white hover:bg-[#083d7c]">
                        Start monthly plan
                    </a>
                </div>

                <div class="flex flex-col justify-between rounded-lg border border-slate-200 bg-white p-6">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Yearly Plan</h3>
                        <p class="mt-1 text-sm text-slate-500">For hospital groups &amp; chains</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate-600">
                            <li>&#10003; Bulk job posting &amp; credits</li>
                            <li>&#10003; Featured hospital advertisement</li>
                            <li>&#10003; Easy renewal management</li>
                            <li>&#10003; Priority support</li>
                        </ul>
                    </div>
                    <a href="#contact-footer"
                       class="mt-6 block w-full rounded-md border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-800 hover:bg-slate-50">
                        Contact sales
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================
         12. PARTNER VOICES (Restrained Editorial Quotes)
    ======================================================= --}}
    <section class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8" aria-labelledby="voices-heading">
        <h2 id="voices-heading" class="text-xl font-bold tracking-tight text-slate-900">Why doctors &amp; hospitals trust DrJobHub</h2>
        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
            <blockquote class="rounded-lg border border-slate-200 bg-white p-6">
                <p class="text-sm leading-relaxed text-slate-700">
                    “Having all vacancies reviewed and hospitals KYC-verified saves time. I uploaded my PDF CV once and tracked every cardiology application cleanly.”
                </p>
                <footer class="mt-4 text-xs font-semibold text-slate-900">
                    Dr. R. Mukherjee <span class="font-normal text-slate-500">&mdash; Consultant Cardiologist, Kolkata</span>
                </footer>
            </blockquote>
            <blockquote class="rounded-lg border border-slate-200 bg-white p-6">
                <p class="text-sm leading-relaxed text-slate-700">
                    “Filtering doctors by city, qualification, and availability made urgent ICU hiring much easier. The free first CV unlock helped us evaluate candidate quality immediately.”
                </p>
                <footer class="mt-4 text-xs font-semibold text-slate-900">
                    HR Recruitment Team <span class="font-normal text-slate-500">&mdash; Multi-Speciality Hospital, Pune</span>
                </footer>
            </blockquote>
        </div>
    </section>



    {{-- ======================================================
         13. FAQ + CLEAN FINAL CTA
    ======================================================= --}}
    <section id="faq" class="mx-auto max-w-[820px] px-4 py-12 sm:px-6 lg:px-8" aria-labelledby="faq-heading">
        <h2 id="faq-heading" class="text-xl font-bold tracking-tight text-slate-900">Frequently asked questions</h2>

        @php
            $faqs = [
                ['q' => 'How can doctors register and upload their CV on DrJobHub?', 'a' => 'Doctors register using Mobile OTP verification, select their qualification and speciality, submit KYC details, and either build an online CV or upload a PDF CV.'],
                ['q' => 'How does DrJobHub verify hospitals and job postings?', 'a' => 'Every hospital undergoes KYC verification and our admin team approves job postings before they are published.'],
                ['q' => 'Do hospitals get a free CV or contact unlock?', 'a' => 'Yes. Verified hospitals receive one free doctor CV and contact unlock when they join DrJobHub.'],
                ['q' => 'What subscription plans are available for hospitals?', 'a' => 'Hospitals can choose Pay-Per-Job posting, monthly or yearly subscription plans, recruitment credit packs, and featured hospital listings.'],
                ['q' => 'Can I search hospital jobs by state, city, and department?', 'a' => 'Yes. Vacancies can be filtered by state, city, speciality or department, qualification, and years of experience.'],
            ];
        @endphp

        <div class="mt-4 divide-y divide-slate-200 border-y border-slate-200">
            @foreach ($faqs as $index => $faq)
                <div>
                    <button type="button"
                            data-faq-toggle="faq-answer-{{ $index }}"
                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            class="flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-medium text-slate-900 hover:text-[#0a4d9c] focus:outline-none">
                        <span>{{ $faq['q'] }}</span>
                        <span data-faq-icon class="shrink-0 font-mono text-lg text-slate-400 transition-transform {{ $index === 0 ? 'rotate-45' : '' }}" aria-hidden="true">+</span>
                    </button>
                    <div id="faq-answer-{{ $index }}" class="{{ $index === 0 ? '' : 'hidden' }} pb-4 text-sm leading-relaxed text-slate-600">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

        <section class="border-t border-slate-200 bg-[#0b1f3a] text-white" aria-labelledby="final-cta-heading">
        <div class="mx-auto flex max-w-[1200px] flex-col items-start justify-between gap-6 px-4 py-12 sm:px-6 lg:flex-row lg:items-center lg:px-8">
            <div>
                <h2 id="final-cta-heading" class="text-2xl font-bold tracking-tight">Start hiring or find your next medical role.</h2>
                <p class="mt-1.5 text-sm text-slate-300">Free profile creation for doctors. First CV unlock free for verified hospitals.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}"
                   class="rounded-md bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-500">
                    Register as Doctor
                </a>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
                   class="rounded-md border border-slate-400/50 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                    Register Hospital
                </a>
            </div>
        </div>
    </section>

    {{-- ======================================================
         14. SEO DIRECTORY (Location, Qualification & Department)
    ======================================================= --}}
    <section id="browse-directory" class="border-t border-slate-200 bg-slate-50/70" aria-labelledby="directory-heading">
        <div class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8">
            <h2 id="directory-heading" class="text-xl font-bold tracking-tight text-slate-900">Browse hospital jobs directory</h2>
            <div class="mt-6 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <h3 class="border-b border-slate-200 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Top Cities</h3>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-700">
                        @foreach (['Mumbai', 'Delhi NCR', 'Bengaluru', 'Hyderabad', 'Chennai', 'Kolkata', 'Pune', 'Ahmedabad'] as $city)
                            <li><a href="{{ route('home', ['location' => \Illuminate\Support\Str::slug($city)]) }}#latest-vacancies" class="hover:text-[#0a4d9c] hover:underline">{{ $city }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="border-b border-slate-200 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Top States</h3>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-700">
                        @foreach (['Maharashtra', 'Karnataka', 'Tamil Nadu', 'West Bengal', 'Gujarat', 'Telangana', 'Uttar Pradesh', 'Rajasthan'] as $state)
                            <li><a href="{{ route('home', ['location' => \Illuminate\Support\Str::slug($state)]) }}#latest-vacancies" class="hover:text-[#0a4d9c] hover:underline">{{ $state }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="border-b border-slate-200 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Departments</h3>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-700">
                        @foreach (['Cardiology', 'Paediatrics', 'Radiology', 'Orthopaedics', 'Gynaecology', 'Neurology', 'General Medicine', 'General Surgery'] as $dept)
                            <li><a href="{{ route('home', ['speciality' => \Illuminate\Support\Str::slug($dept)]) }}#latest-vacancies" class="hover:text-[#0a4d9c] hover:underline">{{ $dept }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="border-b border-slate-200 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">By Qualification</h3>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-700">
                        @foreach (['MBBS Jobs' => 'mbbs', 'MD Jobs' => 'md', 'MS Jobs' => 'ms', 'DNB Vacancies' => 'dnb', 'DM / MCh Super Speciality' => 'dm'] as $label => $slug)
                            <li><a href="{{ route('home', ['qualification' => $slug]) }}#latest-vacancies" class="hover:text-[#0a4d9c] hover:underline">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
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
