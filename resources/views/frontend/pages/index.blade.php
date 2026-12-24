@extends('frontend.layouts.app')

@section('title', 'DrJobHub.co.in | Connecting Doctors with Hospitals')
@section('meta_description', 'Find your next medical career opportunity on DrJobHub.co.in. Connecting verified doctors, surgeons, and specialists directly with accredited hospitals and clinics across India.')
@section('meta_keywords', 'DrJobHub, doctor jobs India, hospital vacancies, medical recruitment platform, cardiology jobs, orthopedics jobs, MBBS MD DNB jobs, hire doctors')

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
                "description": "India's dedicated healthcare recruitment platform connecting verified doctors with accredited hospitals."
            },
            {
                "@type": "WebSite",
                "@id": "https://drjobhub.co.in/#website",
                "url": "https://drjobhub.co.in",
                "name": "DrJobHub",
                "publisher": { "@id": "https://drjobhub.co.in/#organization" },
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": "https://drjobhub.co.in/jobs?q={q}&location={location}",
                    "query-input": "required name=q"
                }
            },
            {
                "@type": "ItemList",
                "name": "Featured Doctor Jobs on DrJobHub",
                "itemListElement": [
                    {
                        "@type": "ListItem",
                        "position": 1,
                        "item": {
                            "@type": "JobPosting",
                            "title": "Senior Cardiologist",
                            "hiringOrganization": { "@type": "Organization", "name": "Apollo Hospitals" },
                            "jobLocation": { "@type": "Place", "address": { "@type": "PostalAddress", "addressLocality": "Bengaluru", "addressCountry": "IN" } },
                            "employmentType": "FULL_TIME"
                        }
                    },
                    {
                        "@type": "ListItem",
                        "position": 2,
                        "item": {
                            "@type": "JobPosting",
                            "title": "Orthopedic Surgeon",
                            "hiringOrganization": { "@type": "Organization", "name": "Fortis Memorial" },
                            "jobLocation": { "@type": "Place", "address": { "@type": "PostalAddress", "addressLocality": "Gurugram", "addressCountry": "IN" } },
                            "employmentType": "FULL_TIME"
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
    {{-- ==================== HERO SECTION ==================== --}}
    <section id="home" class="relative flex items-center pt-12 sm:pt-16 lg:min-h-[580px] xl:min-h-[640px] lg:pt-14 pb-24 sm:pb-28 overflow-hidden bg-[#eaf7fa]">
        {{-- Hero Background Image --}}
        <img src="{{ asset('images/hero-doctor-banner.jpg') }}"
             alt="Smiling Indian female doctor in front of a modern hospital"
             class="pointer-events-none absolute inset-0 h-full w-full object-cover object-top lg:object-right-top"
             width="1600" height="900" fetchpriority="high">

        {{-- Subtle left readability scrim ONLY on mobile/tablet; completely hidden on desktop so full hero image shows --}}
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-white/90 via-white/60 to-transparent lg:hidden" aria-hidden="true"></div>

        <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl space-y-6 text-left">
                {{-- Pill Badge --}}
                <div class="hero-animate inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/95 border border-tealbrand/30 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-tealbrand animate-pulse"></span>
                    <span class="text-xs font-bold tracking-wider text-tealbrand uppercase">India's #1 Doctor Job Network</span>
                </div>

                {{-- Bold Navy Headline --}}
                <h1 class="hero-animate-delay-1 text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-navy leading-[1.14] tracking-tight">
                    Find Your Next <span class="text-tealbrand">Medical Career</span> Opportunity
                </h1>

                {{-- Subtext --}}
                <p class="hero-animate-delay-2 text-base sm:text-lg text-slate-700 leading-relaxed max-w-xl">
                    Connecting verified doctors, surgeons, and healthcare specialists directly with accredited hospitals and clinics across India—with zero commission and transparent hiring.
                </p>

                {{-- Glassmorphic Interactive Job Search Bar (Spacious 2-row responsive layout: full Searchbar + wide State / City / Specialization / Search) --}}
                <form id="heroSearchForm" onsubmit="handleHeroSearch(event)" class="glass-card rounded-2xl p-3 sm:p-3.5 shadow-glass max-w-2xl" role="search" aria-label="Search medical jobs">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                        {{-- Row 1: Spacious Searchbar --}}
                        <div class="sm:col-span-12 flex items-center gap-2.5 bg-white rounded-xl px-4 py-3 border border-slate-200 focus-within:border-tealbrand focus-within:ring-2 focus-within:ring-tealbrand/15 transition-all">
                            <i class="fa-solid fa-magnifying-glass text-tealbrand"></i>
                            <label for="searchKeyword" class="sr-only">Search keyword, role or hospital</label>
                            <input id="searchKeyword" type="text" placeholder="Search role, specialty, or hospital..." class="w-full text-sm text-navy placeholder-slate-400 focus:outline-none bg-transparent">
                        </div>

                        {{-- Row 2: Wide State Dropdown --}}
                        <div class="sm:col-span-4 lg:col-span-3 flex items-center gap-2 bg-white rounded-xl px-3 py-2.5 border border-slate-200 focus-within:border-tealbrand focus-within:ring-2 focus-within:ring-tealbrand/15 transition-all">
                            <i class="fa-solid fa-map text-tealbrand text-xs shrink-0"></i>
                            <label for="searchState" class="sr-only">State</label>
                            <select id="searchState" class="w-full min-w-0 text-sm text-navy focus:outline-none bg-transparent cursor-pointer">
                                <option value="">All States</option>
                                <option value="Karnataka">Karnataka</option>
                                <option value="Delhi">Delhi NCR</option>
                                <option value="Maharashtra">Maharashtra</option>
                                <option value="Rajasthan">Rajasthan</option>
                                <option value="Uttar Pradesh">Uttar Pradesh</option>
                                <option value="Haryana">Haryana</option>
                            </select>
                        </div>

                        {{-- Row 2: Wide City Dropdown --}}
                        <div class="sm:col-span-4 lg:col-span-3 flex items-center gap-2 bg-white rounded-xl px-3 py-2.5 border border-slate-200 focus-within:border-tealbrand focus-within:ring-2 focus-within:ring-tealbrand/15 transition-all">
                            <i class="fa-solid fa-location-dot text-tealbrand text-xs shrink-0"></i>
                            <label for="searchLocation" class="sr-only">City</label>
                            <select id="searchLocation" class="w-full min-w-0 text-sm text-navy focus:outline-none bg-transparent cursor-pointer">
                                <option value="">All Cities</option>
                                <option value="Bengaluru">Bengaluru</option>
                                <option value="Delhi">Delhi</option>
                                <option value="Mumbai">Mumbai</option>
                                <option value="Jaipur">Jaipur</option>
                                <option value="Lucknow">Lucknow</option>
                                <option value="Gurugram">Gurugram</option>
                            </select>
                        </div>

                        {{-- Row 2: Wide Specialization Dropdown --}}
                        <div class="sm:col-span-4 lg:col-span-4 flex items-center gap-2 bg-white rounded-xl px-3 py-2.5 border border-slate-200 focus-within:border-tealbrand focus-within:ring-2 focus-within:ring-tealbrand/15 transition-all">
                            <i class="fa-solid fa-stethoscope text-tealbrand text-xs shrink-0"></i>
                            <label for="searchSpecialization" class="sr-only">Specialization</label>
                            <select id="searchSpecialization" class="w-full min-w-0 text-sm text-navy focus:outline-none bg-transparent cursor-pointer">
                                <option value="">All Specializations</option>
                                <option value="Cardiology">Cardiology</option>
                                <option value="Orthopedics">Orthopedics</option>
                                <option value="Pediatrics">Pediatrics</option>
                                <option value="ICU Specialist">ICU Specialist</option>
                                <option value="Radiology">Radiology</option>
                                <option value="General Physician">General Physician</option>
                                <option value="Neurology">Neurology</option>
                                <option value="Gynecology">Gynecology</option>
                            </select>
                        </div>

                        {{-- Row 2: Search Button --}}
                        <div class="sm:col-span-12 lg:col-span-2">
                            <button type="submit" class="btn-sheen w-full h-full min-h-[42px] px-4 py-2.5 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <span>Search</span>
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Popular Searches Quick-Filter Pills --}}
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <span class="text-xs font-semibold text-slate-600 mr-1">Popular:</span>
                    <button type="button" onclick="quickFilterSpecialty('Cardiology')" class="px-3 py-1 rounded-full bg-white/90 hover:bg-tealbrand hover:text-white text-xs font-semibold text-navy border border-slate-200/80 transition-all shadow-sm">Cardiology</button>
                    <button type="button" onclick="quickFilterSpecialty('Orthopedics')" class="px-3 py-1 rounded-full bg-white/90 hover:bg-tealbrand hover:text-white text-xs font-semibold text-navy border border-slate-200/80 transition-all shadow-sm">Orthopedics</button>
                    <button type="button" onclick="quickFilterSpecialty('General Physician')" class="px-3 py-1 rounded-full bg-white/90 hover:bg-tealbrand hover:text-white text-xs font-semibold text-navy border border-slate-200/80 transition-all shadow-sm">General Physician</button>
                    <button type="button" onclick="quickFilterSpecialty('Pediatrics')" class="px-3 py-1 rounded-full bg-white/90 hover:bg-tealbrand hover:text-white text-xs font-semibold text-navy border border-slate-200/80 transition-all shadow-sm">Pediatrics</button>
                    <button type="button" onclick="quickFilterSpecialty('ICU Specialist')" class="px-3 py-1 rounded-full bg-white/90 hover:bg-tealbrand hover:text-white text-xs font-semibold text-navy border border-slate-200/80 transition-all shadow-sm">ICU Specialist</button>
                </div>

                {{-- Dual Hero CTAs (Open Auth Modal directly) --}}
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="button" onclick="openAuthModal('register', 'doctor')" class="px-6 py-3 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-sm shadow-md hover:shadow-lg transition-all inline-flex items-center gap-2">
                        <i class="fa-solid fa-user-doctor"></i>
                        <span>Register as Doctor</span>
                    </button>
                    <button type="button" onclick="openAuthModal('register', 'hospital')" class="px-6 py-3 rounded-xl bg-navy hover:bg-navy-light text-white font-bold text-sm shadow-md hover:shadow-lg transition-all inline-flex items-center gap-2">
                        <i class="fa-solid fa-hospital"></i>
                        <span>Register Hospital</span>
                    </button>
                    <button type="button" onclick="openAdvertiseModal()" class="px-5 py-3 rounded-xl bg-white/95 hover:bg-white text-tealbrand border-2 border-tealbrand/30 hover:border-tealbrand font-bold text-sm shadow-sm transition-all inline-flex items-center gap-2">
                        <i class="fa-solid fa-bullhorn"></i>
                        <span>Advertise With Us</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== OVERLAPPING STATS BAR (Outside overflow-hidden so never clipped) ==================== --}}
    <section class="relative z-20 -mt-14 sm:-mt-12 px-4 sm:px-6 lg:px-8 pb-6" aria-label="Platform statistics">
        <div class="max-w-6xl mx-auto">
            <div class="glass-stats rounded-3xl shadow-glass px-5 py-6 sm:py-7 grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-4 lg:divide-x divide-slate-200/80">
                <div class="flex items-center justify-center sm:justify-start lg:justify-center gap-3.5 px-2">
                    <div class="w-12 h-12 rounded-2xl bg-tealbrand/10 text-tealbrand flex items-center justify-center text-2xl shrink-0">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-navy tracking-tight">50,000+</div>
                        <div class="text-xs sm:text-sm font-medium text-slate-500">Verified Doctors</div>
                    </div>
                </div>
                <div class="flex items-center justify-center sm:justify-start lg:justify-center gap-3.5 px-2">
                    <div class="w-12 h-12 rounded-2xl bg-aqua-deep/10 text-aqua-deep flex items-center justify-center text-2xl shrink-0">
                        <i class="fa-solid fa-hospital"></i>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-navy tracking-tight">1,200+</div>
                        <div class="text-xs sm:text-sm font-medium text-slate-500">Hospitals &amp; Clinics</div>
                    </div>
                </div>
                <div class="flex items-center justify-center sm:justify-start lg:justify-center gap-3.5 px-2">
                    <div class="w-12 h-12 rounded-2xl bg-tealbrand/10 text-tealbrand flex items-center justify-center text-2xl shrink-0">
                        <i class="fa-solid fa-stethoscope"></i>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-navy tracking-tight">25+</div>
                        <div class="text-xs sm:text-sm font-medium text-slate-500">Medical Specialities</div>
                    </div>
                </div>
                <div class="flex items-center justify-center sm:justify-start lg:justify-center gap-3.5 px-2">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-tealbrand flex items-center justify-center text-2xl shrink-0">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-navy tracking-tight">98%</div>
                        <div class="text-xs sm:text-sm font-medium text-slate-500">Successful Match Rate</div>
                    </div>
                </div>
            </div>
            <div class="relative z-10 flex justify-center -mt-3.5">
                <div class="bg-white border border-slate-200/90 shadow-sm rounded-full px-5 py-1.5 text-[11px] sm:text-xs font-bold text-navy tracking-wide">
                    Trust &bull; Transparency &bull; Excellence &bull; Innovation
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== BROWSE BY MEDICAL SPECIALTY ==================== --}}
    <section id="specialties" class="reveal-section py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-tealbrand">Explore Roles</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mt-2">Browse by Medical Specialty</h2>
                </div>
                <a href="{{ route('jobs.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-tealbrand hover:text-navy transition-colors">
                    <span>View All Specialties</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach ([
                    ['name' => 'Cardiology', 'count' => '142 Open Positions', 'icon' => 'fa-heart-pulse', 'accent' => 'bg-tealbrand/10 group-hover:bg-tealbrand text-tealbrand group-hover:text-white'],
                    ['name' => 'Neurology', 'count' => '86 Open Positions', 'icon' => 'fa-brain', 'accent' => 'bg-aqua-deep/10 group-hover:bg-aqua-deep text-aqua-deep group-hover:text-white'],
                    ['name' => 'Orthopedics', 'count' => '118 Open Positions', 'icon' => 'fa-bone', 'accent' => 'bg-tealbrand/10 group-hover:bg-tealbrand text-tealbrand group-hover:text-white'],
                    ['name' => 'Pediatrics', 'count' => '94 Open Positions', 'icon' => 'fa-baby', 'accent' => 'bg-aqua-deep/10 group-hover:bg-aqua-deep text-aqua-deep group-hover:text-white'],
                    ['name' => 'Gynecology', 'count' => '110 Open Positions', 'icon' => 'fa-person-pregnant', 'accent' => 'bg-tealbrand/10 group-hover:bg-tealbrand text-tealbrand group-hover:text-white'],
                    ['name' => 'General Surgery', 'count' => '165 Open Positions', 'icon' => 'fa-kit-medical', 'accent' => 'bg-aqua-deep/10 group-hover:bg-aqua-deep text-aqua-deep group-hover:text-white'],
                    ['name' => 'Radiology', 'count' => '78 Open Positions', 'icon' => 'fa-x-ray', 'accent' => 'bg-tealbrand/10 group-hover:bg-tealbrand text-tealbrand group-hover:text-white'],
                    ['name' => 'ICU Specialist', 'label' => 'Emergency & ICU', 'count' => '129 Open Positions', 'icon' => 'fa-truck-medical', 'accent' => 'bg-aqua-deep/10 group-hover:bg-aqua-deep text-aqua-deep group-hover:text-white'],
                ] as $spec)
                    <button type="button" onclick="quickFilterSpecialty('{{ $spec['name'] }}')" class="group text-left bg-[#F8FAFC] hover:bg-white border border-slate-200/70 hover:border-tealbrand/40 rounded-2xl p-5 sm:p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-card-hover">
                        <div class="w-12 h-12 rounded-xl {{ $spec['accent'] }} flex items-center justify-center text-xl mb-4 transition-colors">
                            <i class="fa-solid {{ $spec['icon'] }}"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-navy group-hover:text-tealbrand transition-colors">{{ $spec['label'] ?? $spec['name'] }}</h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ $spec['count'] }}</p>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ==================== FEATURED DOCTOR JOBS ==================== --}}
    <section id="jobs" class="reveal-section py-16 sm:py-20 bg-[#F4F9FA]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-tealbrand">Verified Openings</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mt-2">Featured Doctor Jobs</h2>
                    <p id="resultsCounter" class="text-sm text-slate-500 mt-1.5 font-medium">Showing 6 verified opportunities across India</p>
                </div>

                <div class="flex items-center gap-3 self-start md:self-auto">
                    <button id="resetFiltersBtn" type="button" onclick="clearAllFilters()" class="hidden px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-navy hover:bg-slate-50 transition-colors">
                        <i class="fa-solid fa-rotate-left mr-1.5"></i> Reset Filters
                    </button>
                    <a href="{{ route('jobs.index') }}" class="px-4 py-2 rounded-xl bg-navy hover:bg-navy-light text-white text-xs font-bold transition-colors inline-flex items-center gap-1.5">
                        <span>View All Jobs</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            {{-- Interactive Job Type Filter Tabs --}}
            <div class="flex flex-wrap items-center gap-2 mb-8">
                <button type="button" onclick="setJobTypeFilter('All', this)" class="job-tab px-4 py-2 rounded-xl text-sm font-bold bg-tealbrand text-white shadow-sm transition-all">All</button>
                <button type="button" onclick="setJobTypeFilter('Full-Time', this)" class="job-tab px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-600 hover:text-navy border border-slate-200 transition-all">Full-Time</button>
                <button type="button" onclick="setJobTypeFilter('Locum/Visiting', this)" class="job-tab px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-600 hover:text-navy border border-slate-200 transition-all">Locum/Visiting</button>
                <button type="button" onclick="setJobTypeFilter('Consultant', this)" class="job-tab px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-600 hover:text-navy border border-slate-200 transition-all">Consultant</button>
                <button type="button" onclick="setJobTypeFilter('Resident', this)" class="job-tab px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-600 hover:text-navy border border-slate-200 transition-all">Resident</button>
            </div>

            {{-- Job Cards Grid (Rendered by JS) --}}
            <div id="jobsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>

            {{-- Empty State --}}
            <div id="emptyJobsState" class="hidden text-center py-16 bg-white rounded-3xl border border-slate-200/80">
                <div class="w-16 h-16 rounded-full bg-tealbrand/10 text-tealbrand flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h3 class="text-xl font-bold text-navy">No matching jobs found</h3>
                <p class="text-slate-500 text-sm mt-1 mb-5">Try adjusting your specialty keyword, city, or job type filter.</p>
                <button type="button" onclick="clearAllFilters()" class="px-6 py-2.5 rounded-xl bg-tealbrand text-white font-bold text-sm hover:bg-tealbrand-dark transition-colors">
                    Show All Jobs
                </button>
            </div>
        </div>
    </section>

    {{-- ==================== ADVERTISEMENT & SPONSORED SHOWCASE ==================== --}}
    <section id="advertisements" class="reveal-section py-16 sm:py-20 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-xs font-bold uppercase tracking-wider mb-3">
                        <i class="fa-solid fa-star text-amber-500"></i>
                        <span>Sponsored &bull; Featured Institutions</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight">
                        Featured Hospitals, Medical Colleges &amp; Partners
                    </h2>
                    <p class="text-slate-600 mt-2.5 text-sm sm:text-base leading-relaxed">
                        Discover premier walk-in recruitment drives, NMC-approved faculty openings, fellowship admissions, diagnostic partnerships, and national CME summits across India.
                    </p>
                </div>
                <button type="button" onclick="openAdvertiseModal()" class="self-start lg:self-auto px-6 py-3 rounded-xl bg-navy hover:bg-navy-light text-white font-bold text-sm shadow-md hover:shadow-lg transition-all inline-flex items-center gap-2 shrink-0">
                    <i class="fa-solid fa-bullhorn text-aqua-mid"></i>
                    <span>Advertise With Us</span>
                </button>
            </div>

            {{-- Category Filter Tabs --}}
            <div class="flex flex-wrap items-center gap-2 mb-8">
                <button type="button" onclick="setAdCategoryFilter('All', this)" class="ad-tab px-4 py-2 rounded-xl text-sm font-bold bg-tealbrand text-white shadow-sm transition-all">All</button>
                <button type="button" onclick="setAdCategoryFilter('Hospitals', this)" class="ad-tab px-4 py-2 rounded-xl text-sm font-semibold bg-[#F8FAFC] text-slate-600 hover:text-navy border border-slate-200 transition-all">Hospitals</button>
                <button type="button" onclick="setAdCategoryFilter('Medical Colleges', this)" class="ad-tab px-4 py-2 rounded-xl text-sm font-semibold bg-[#F8FAFC] text-slate-600 hover:text-navy border border-slate-200 transition-all">Medical Colleges</button>
                <button type="button" onclick="setAdCategoryFilter('Diagnostic & Pharma', this)" class="ad-tab px-4 py-2 rounded-xl text-sm font-semibold bg-[#F8FAFC] text-slate-600 hover:text-navy border border-slate-200 transition-all">Diagnostic &amp; Pharma</button>
                <button type="button" onclick="setAdCategoryFilter('Conferences & CME', this)" class="ad-tab px-4 py-2 rounded-xl text-sm font-semibold bg-[#F8FAFC] text-slate-600 hover:text-navy border border-slate-200 transition-all">Conferences &amp; CME</button>
            </div>

            {{-- Spotlight Full-Width Banner Ad --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-navy via-[#124563] to-tealbrand p-6 sm:p-8 lg:p-10 text-white shadow-glass mb-10">
                <div class="pointer-events-none absolute -right-12 -top-12 w-64 h-64 rounded-full bg-white/10 blur-2xl"></div>
                <div class="pointer-events-none absolute right-10 bottom-4 text-white/10 text-8xl font-light select-none">+</div>

                <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                    <div class="lg:col-span-8 space-y-4">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="px-3 py-1 rounded-full bg-amber-400 text-navy text-[11px] font-extrabold uppercase tracking-wider shadow-sm">
                                <i class="fa-solid fa-crown mr-1"></i> Spotlight Ad &bull; Sponsored
                            </span>
                            <span class="px-3 py-1 rounded-full bg-white/15 text-aqua-soft text-xs font-bold border border-white/20">
                                Mega Walk-in Drive
                            </span>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                            Apex Institute of Medical Sciences &amp; Research
                        </h3>
                        <p class="text-sm sm:text-base text-slate-100/90 leading-relaxed max-w-2xl">
                            Walk-in Drive for Senior Consultants, HODs &amp; Medical Faculty &mdash; <strong>120+ Positions Across 18 Departments</strong> at our upcoming 800-bed multi-speciality campuses in <strong>Jaipur &amp; Delhi NCR</strong>.
                        </p>
                        <div class="flex flex-wrap gap-2.5 pt-1">
                            <span class="px-3 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-semibold">
                                <i class="fa-regular fa-calendar text-aqua-soft mr-1.5"></i> 28–30 Dec 2026
                            </span>
                            <span class="px-3 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-semibold">
                                <i class="fa-solid fa-indian-rupee-sign text-aqua-soft mr-1.5"></i> Up to ₹5.5L / mo
                            </span>
                            <span class="px-3 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-semibold">
                                <i class="fa-solid fa-house-medical text-aqua-soft mr-1.5"></i> Campus Accommodation
                            </span>
                        </div>
                    </div>

                    <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col items-stretch sm:items-center lg:items-end justify-end gap-3">
                        <button type="button" onclick="openAdDetailModal(0)" class="px-7 py-3.5 rounded-xl bg-white hover:bg-aqua-soft text-navy font-extrabold text-sm shadow-lg transition-all text-center">
                            View Drive Details <i class="fa-solid fa-arrow-right ml-2"></i>
                        </button>
                        <button type="button" onclick="openAdvertiseModal('Homepage Spotlight Banner')" class="px-7 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/25 font-semibold text-xs transition-all text-center">
                            Book This Spotlight Slot
                        </button>
                    </div>
                </div>
            </div>

            {{-- Sponsored Advertisement Cards Grid --}}
            <div id="adsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12"></div>

            {{-- Promote Your Institution CTA Strip --}}
            <div class="rounded-3xl bg-gradient-to-r from-[#0A1E36] via-navy to-[#006664] p-7 sm:p-10 text-white shadow-glass">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-3">
                        <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-aqua-soft text-[11px] font-bold uppercase tracking-wider">
                            Promote Your Institution
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                            Reach 50,000+ Verified Doctors Across India
                        </h3>
                        <p class="text-sm sm:text-base text-slate-200 max-w-2xl">
                            Whether you are a Hospital, Medical College, Nursing Home, Diagnostic Lab, or Pharma brand—spotlight your recruitment drives, faculty vacancies, admissions, or launches on DrJobHub.co.in.
                        </p>
                    </div>
                    <div class="lg:col-span-5 flex flex-col gap-4">
                        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-2.5 text-xs sm:text-sm font-semibold">
                            <div class="flex items-center gap-2.5 text-aqua-soft">
                                <i class="fa-solid fa-bolt"></i>
                                <span class="text-white">Homepage Banner Spotlight</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-aqua-soft">
                                <i class="fa-solid fa-bullseye"></i>
                                <span class="text-white">Specialty &amp; City Targeted Reach</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-aqua-soft">
                                <i class="fa-solid fa-ranking-star"></i>
                                <span class="text-white">Priority Featured Card Listing</span>
                            </div>
                        </div>
                        <button type="button" onclick="openAdvertiseModal()" class="w-full sm:w-auto self-start px-7 py-3.5 rounded-xl bg-tealbrand hover:bg-tealbrand-light text-white font-bold text-sm shadow-lg transition-all">
                            <i class="fa-solid fa-bullhorn mr-2"></i> Book Ad Space
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== SUBSCRIPTION PLANS SECTION ==================== --}}
    <section id="subscription" class="reveal-section py-16 sm:py-24 bg-[#F4F9FA] border-t border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-tealbrand/30 shadow-sm mb-4">
                    <span class="w-2 h-2 rounded-full bg-tealbrand"></span>
                    <span class="text-xs font-bold tracking-wider text-tealbrand uppercase">Subscription Plans &bull; Transparent Pricing</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight">
                    Flexible Plans for Doctors, Hospitals &amp; Medical Colleges
                </h2>
                <p class="text-slate-600 mt-3 text-sm sm:text-base leading-relaxed">
                    Choose the right plan to accelerate your medical career or scale verified healthcare recruitment across India.
                </p>

                <div class="mt-8 inline-flex items-center gap-1 p-1.5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <button id="billMonthlyBtn" type="button" onclick="setBillingCycle('monthly')" class="px-5 py-2 rounded-xl text-sm font-bold bg-tealbrand text-white shadow-sm transition-all">
                        Monthly
                    </button>
                    <button id="billAnnualBtn" type="button" onclick="setBillingCycle('annual')" class="px-5 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-navy transition-all inline-flex items-center gap-2">
                        <span>Annual</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold uppercase">Save 20%</span>
                    </button>
                </div>
            </div>

            <div id="pricingGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch"></div>

            <div class="mt-10 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-xs sm:text-sm font-semibold text-slate-600">
                <div class="flex items-center gap-2"><i class="fa-solid fa-rotate-left text-tealbrand"></i><span>Cancel anytime</span></div>
                <div class="flex items-center gap-2"><i class="fa-solid fa-file-invoice text-tealbrand"></i><span>GST Invoice included</span></div>
                <div class="flex items-center gap-2"><i class="fa-solid fa-shield-halved text-tealbrand"></i><span>Secure UPI / Card payments</span></div>
            </div>
        </div>
    </section>

    {{-- ==================== HOW IT WORKS / DUAL VALUE SECTION ==================== --}}
    <section id="how-it-works" class="reveal-section py-16 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-widest text-tealbrand">Seamless Connections</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mt-2">Built for Both Doctors &amp; Hospitals</h2>
                <p class="text-slate-600 mt-3 text-base">Streamlining medical recruitment across India with verified credentials and direct communication.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8" id="for-hospitals">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F0FAFB] to-white border border-tealbrand/20 p-8 sm:p-10 shadow-glass">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-tealbrand/10 text-tealbrand text-xs font-bold mb-6">
                        <i class="fa-solid fa-user-doctor"></i>
                        <span>For Doctors &amp; Specialists</span>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-navy mb-4">Advance Your Medical Career Effortlessly</h3>
                    <ul class="space-y-4 mb-8 text-slate-600 text-sm sm:text-base">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-tealbrand mt-1"></i>
                            <span><strong class="text-navy">Create Verified Profile:</strong> Showcase NMC/SMC registration, degrees, and clinical experience securely.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-tealbrand mt-1"></i>
                            <span><strong class="text-navy">Get Matched Directly:</strong> Connect directly with Medical Directors and HR Heads—no middlemen.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-tealbrand mt-1"></i>
                            <span><strong class="text-navy">0% Commission:</strong> Completely free for doctors with transparent salary ranges upfront.</span>
                        </li>
                    </ul>
                    <button type="button" onclick="openAuthModal('register', 'doctor')" class="inline-flex items-center px-7 py-3.5 rounded-xl bg-navy hover:bg-navy-light text-white font-bold text-sm shadow-md transition-all">
                        Create Free Profile <i class="fa-solid fa-arrow-right ml-2"></i>
                    </button>
                </div>

                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-navy to-navy-light text-white p-8 sm:p-10 shadow-glass">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 text-aqua-soft text-xs font-bold mb-6">
                        <i class="fa-solid fa-hospital"></i>
                        <span>For Hospitals &amp; Clinics</span>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-extrabold mb-4">Hire Pre-Screened Doctors Faster</h3>
                    <ul class="space-y-4 mb-8 text-slate-200 text-sm sm:text-base">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-aqua-soft mt-1"></i>
                            <span><strong class="text-white">Post Verified Vacancies:</strong> Publish full-time, consultant, or locum roles in under 2 minutes.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-aqua-soft mt-1"></i>
                            <span><strong class="text-white">Access Pre-Screened Doctors:</strong> Browse 50,000+ KYC-verified MBBS, MD, MS, DM, and MCh profiles.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-aqua-soft mt-1"></i>
                            <span><strong class="text-white">Faster Hiring Turnaround:</strong> Reduce department vacancy downtime by up to 60%.</span>
                        </li>
                    </ul>
                    <button type="button" onclick="openAuthModal('register', 'hospital')" class="inline-flex items-center px-7 py-3.5 rounded-xl bg-tealbrand hover:bg-tealbrand-light text-white font-bold text-sm shadow-md transition-all">
                        Post a Job <i class="fa-solid fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== TRUSTED BY LEADING HOSPITALS STRIP ==================== --}}
    <section class="py-12 bg-[#F8FAFC] border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-7">Trusted by Leading Hospitals &amp; Healthcare Chains Across India</p>
            <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6">
                @foreach (['Apollo Hospitals', 'Fortis Healthcare', 'Max Healthcare', 'Manipal Hospitals', 'Medanta', 'Narayana Health'] as $partner)
                    <div class="px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-navy font-extrabold text-sm sm:text-base tracking-tight shadow-sm">{{ $partner }}</div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ==================== QUICK APPLY MODAL ==================== --}}
    <div id="applyModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-6 sm:p-8 relative">
            <button type="button" onclick="closeApplyModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <span class="inline-block px-3 py-1 rounded-full bg-tealbrand/10 text-tealbrand text-xs font-bold mb-3">Quick Application</span>
            <h3 id="applyJobTitle" class="text-xl sm:text-2xl font-extrabold text-navy">Senior Cardiologist</h3>
            <p id="applyHospitalName" class="text-sm text-slate-500 mb-6">Apollo Hospitals &bull; Bengaluru</p>

            <form onsubmit="handleApplySubmit(event)" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-navy mb-1">Full Name</label>
                        <input type="text" required placeholder="Dr. Your Name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-navy mb-1">Phone Number</label>
                        <input type="tel" required placeholder="+91 98765 43210" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Medical Registration No. (NMC / SMC)</label>
                    <input type="text" required placeholder="e.g. DMC-12345 / RMC-67890" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Brief Note / Availability</label>
                    <textarea rows="3" placeholder="Share your experience or preferred interview time..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand resize-none"></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-sm shadow-md transition-all">
                    Submit Application <i class="fa-solid fa-paper-plane ml-2"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- ==================== AD DETAILS MODAL ==================== --}}
    <div id="adDetailModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-6 sm:p-8 relative max-h-[90vh] overflow-y-auto">
            <button type="button" onclick="closeAdDetailModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-bold uppercase"><i class="fa-solid fa-star mr-1"></i> Sponsored</span>
                <span id="adDetailRibbon" class="px-2.5 py-1 rounded-full bg-tealbrand/10 text-tealbrand text-[11px] font-bold">Walk-in Drive</span>
            </div>
            <h3 id="adDetailTitle" class="text-xl sm:text-2xl font-extrabold text-navy leading-snug">Institution Name</h3>
            <p id="adDetailLocation" class="text-sm text-slate-500 mt-1 mb-4">City, State</p>
            <p id="adDetailDesc" class="text-sm text-slate-600 leading-relaxed mb-4"></p>
            <div id="adDetailHighlights" class="flex flex-wrap gap-2 mb-6"></div>

            <form onsubmit="handleAdEnquirySubmit(event)" class="space-y-3.5 pt-4 border-t border-slate-100">
                <div class="text-xs font-bold uppercase tracking-wider text-navy">Quick Response / Enquiry</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" required placeholder="Your Name / Dr. Name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                    <input type="tel" required placeholder="Phone (+91)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                </div>
                <input type="email" required placeholder="Email Address" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                <textarea rows="2" placeholder="Optional note or specialty interest..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand resize-none"></textarea>
                <button type="submit" class="w-full py-3 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-sm shadow-md transition-all">
                    Send Enquiry <i class="fa-solid fa-paper-plane ml-2"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- ==================== ADVERTISE WITH US MODAL ==================== --}}
    <div id="advertiseModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-6 sm:p-8 relative max-h-[90vh] overflow-y-auto">
            <button type="button" onclick="closeAdvertiseModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tealbrand/10 text-tealbrand text-xs font-bold mb-3">
                <i class="fa-solid fa-bullhorn"></i> Partner With DrJobHub
            </span>
            <h3 class="text-xl sm:text-2xl font-extrabold text-navy">Advertise Your Institution</h3>
            <p class="text-sm text-slate-500 mt-1 mb-5">Showcase your vacancies, admissions, or events to 50,000+ verified doctors.</p>

            <form onsubmit="handleAdvertiseSubmit(event)" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-bold text-navy mb-1">Institution Type</label>
                        <select class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand bg-white">
                            <option value="Hospital">Hospital</option>
                            <option value="Medical College">Medical College</option>
                            <option value="Diagnostic Center">Diagnostic Center</option>
                            <option value="Pharma / Device">Pharma / Device</option>
                            <option value="Conference / CME">Conference / CME</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-navy mb-1">Campaign Duration</label>
                        <select class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand bg-white">
                            <option value="7 Days">7 Days</option>
                            <option value="30 Days" selected>30 Days</option>
                            <option value="Quarterly">Quarterly (90 Days)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Ad Package</label>
                    <select id="adPackageSelect" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand bg-white">
                        <option value="Homepage Spotlight Banner">Homepage Spotlight Banner</option>
                        <option value="Featured Card Listing">Featured Card Listing</option>
                        <option value="Combined Growth Pack">Combined Growth Pack (Best Value)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Institution / Brand Name</label>
                    <input type="text" required placeholder="e.g. City Care Medical College & Hospital" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-bold text-navy mb-1">Contact Email</label>
                        <input type="email" required placeholder="hr@institution.org" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-navy mb-1">Contact Phone</label>
                        <input type="tel" required placeholder="+91 98765 43210" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                    </div>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-sm shadow-md transition-all">
                    Submit Advertisement Request <i class="fa-solid fa-paper-plane ml-2"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- ==================== SUBSCRIPTION CHECKOUT MODAL ==================== --}}
    <div id="subscriptionModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-6 sm:p-8 relative max-h-[90vh] overflow-y-auto">
            <button type="button" onclick="closeSubscriptionModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tealbrand/10 text-tealbrand text-xs font-bold mb-3">
                <i class="fa-solid fa-crown"></i> Subscription Plan
            </span>
            <h3 id="subModalPlanName" class="text-2xl font-extrabold text-navy">Pro Doctor</h3>
            <div class="mt-2 p-3.5 rounded-2xl bg-[#F0FAFB] border border-tealbrand/20 flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-slate-500">Billing Cycle</div>
                    <div id="subModalCycle" class="text-sm font-bold text-navy capitalize">Monthly Billing</div>
                </div>
                <div class="text-right">
                    <div id="subModalPrice" class="text-xl font-extrabold text-tealbrand">₹499</div>
                    <div id="subModalPeriod" class="text-[11px] font-medium text-slate-500">per month</div>
                </div>
            </div>

            <form onsubmit="handleSubscriptionSubmit(event)" class="space-y-3.5 mt-5">
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Full Name / Institution Name</label>
                    <input type="text" required placeholder="e.g. Dr. Ananya Sharma / City Hospital" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-navy mb-1">Email Address</label>
                        <input type="email" required placeholder="name@example.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-navy mb-1">Phone Number</label>
                        <input type="tel" required placeholder="+91 98765 43210" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">GSTIN (Optional for Invoice)</label>
                    <input type="text" placeholder="22AAAAA0000A1Z5" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-sm shadow-md transition-all">
                    Confirm &amp; Proceed <i class="fa-solid fa-arrow-right ml-2"></i>
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const jobsData = [
            { id: 1, title: "Senior Cardiologist", hospital: "Apollo Hospitals", state: "Karnataka", location: "Bengaluru", specialty: "Cardiology", type: "Full-Time", experience: "5–10 Years", salary: "₹3.5L – ₹5.0L / mo", posted: "2 days ago" },
            { id: 2, title: "Orthopedic Surgeon", hospital: "Fortis Memorial", state: "Haryana", location: "Gurugram", specialty: "Orthopedics", type: "Consultant", experience: "4–8 Years", salary: "₹32L – ₹45L / yr", posted: "1 day ago" },
            { id: 3, title: "Pediatric Consultant", hospital: "Manipal Hospital", state: "Rajasthan", location: "Jaipur", specialty: "Pediatrics", type: "Full-Time", experience: "3–7 Years", salary: "₹1.8L – ₹2.8L / mo", posted: "3 days ago" },
            { id: 4, title: "ICU Intensivist", hospital: "Max Healthcare", state: "Delhi", location: "Delhi", specialty: "ICU Specialist", type: "Locum/Visiting", experience: "2–6 Years", salary: "₹1.6L – ₹2.5L / mo", posted: "5 hours ago" },
            { id: 5, title: "Consultant Radiologist", hospital: "Medanta Hospital", state: "Uttar Pradesh", location: "Lucknow", specialty: "Radiology", type: "Consultant", experience: "3–9 Years", salary: "₹2.8L – ₹4.2L / mo", posted: "4 days ago" },
            { id: 6, title: "General Physician", hospital: "Kokilaben Hospital", state: "Maharashtra", location: "Mumbai", specialty: "General Physician", type: "Resident", experience: "1–4 Years", salary: "₹12L – ₹18L / yr", posted: "Just now" }
        ];

        let currentJobType = 'All';
        let currentKeyword = '';
        let currentState = '';
        let currentLocation = '';
        let currentSpecialization = '';
        let savedJobIds = new Set();

        function renderJobs() {
            const grid = document.getElementById('jobsGrid');
            const emptyState = document.getElementById('emptyJobsState');
            const counter = document.getElementById('resultsCounter');
            const resetBtn = document.getElementById('resetFiltersBtn');
            if (!grid) return;

            const filtered = jobsData.filter(job => {
                const matchesType = currentJobType === 'All' || job.type === currentJobType;
                const matchesState = !currentState || job.state.toLowerCase() === currentState.toLowerCase();
                const matchesLoc = !currentLocation || job.location.toLowerCase().includes(currentLocation.toLowerCase());
                const matchesSpec = !currentSpecialization || job.specialty.toLowerCase() === currentSpecialization.toLowerCase();
                const kw = currentKeyword.trim().toLowerCase();
                const matchesKw = !kw ||
                    job.title.toLowerCase().includes(kw) ||
                    job.specialty.toLowerCase().includes(kw) ||
                    job.hospital.toLowerCase().includes(kw);
                return matchesType && matchesState && matchesLoc && matchesSpec && matchesKw;
            });

            resetBtn.classList.toggle('hidden', !(currentJobType !== 'All' || currentKeyword || currentState || currentLocation || currentSpecialization));
            counter.textContent = `Showing ${filtered.length} verified ${filtered.length === 1 ? 'opportunity' : 'opportunities'} across India`;

            if (filtered.length === 0) {
                grid.innerHTML = '';
                emptyState.classList.remove('hidden');
                return;
            }

            emptyState.classList.add('hidden');
            grid.innerHTML = filtered.map(job => {
                const isSaved = savedJobIds.has(job.id);
                return `
                    <article class="bg-white rounded-2xl border border-slate-200/80 p-6 hover:border-tealbrand/40 hover:shadow-card-hover transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-tealbrand/10 text-tealbrand text-[11px] font-bold">
                                        <i class="fa-solid fa-circle-check"></i> Verified Hospital
                                    </span>
                                    <h3 class="text-lg font-extrabold text-navy mt-2 leading-snug">${job.title}</h3>
                                    <p class="text-sm font-semibold text-aqua-deep">${job.hospital}</p>
                                </div>
                                <button type="button" onclick="toggleBookmark(${job.id})" aria-label="Save job" class="w-9 h-9 rounded-xl border ${isSaved ? 'border-tealbrand bg-tealbrand/10 text-tealbrand' : 'border-slate-200 text-slate-400 hover:text-tealbrand'} flex items-center justify-center transition-colors shrink-0">
                                    <i class="${isSaved ? 'fa-solid' : 'fa-regular'} fa-bookmark"></i>
                                </button>
                            </div>
                            <div class="flex flex-wrap gap-2 mb-5">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold"><i class="fa-solid fa-location-dot text-tealbrand mr-1"></i> ${job.location}</span>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold"><i class="fa-solid fa-briefcase text-tealbrand mr-1"></i> ${job.experience}</span>
                                <span class="px-2.5 py-1 rounded-lg bg-aqua-soft/60 text-navy text-xs font-bold">${job.type}</span>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                            <div>
                                <div class="text-sm sm:text-base font-extrabold text-navy">${job.salary}</div>
                                <div class="text-[11px] text-slate-400 font-medium">Posted ${job.posted}</div>
                            </div>
                            <button type="button" onclick="openApplyModal(${job.id})" class="px-4 py-2.5 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-xs sm:text-sm shadow-sm transition-all shrink-0">Apply Now</button>
                        </div>
                    </article>
                `;
            }).join('');
        }

        function handleHeroSearch(e) {
            e.preventDefault();
            currentKeyword = document.getElementById('searchKeyword').value;
            currentState = document.getElementById('searchState').value;
            currentLocation = document.getElementById('searchLocation').value;
            currentSpecialization = document.getElementById('searchSpecialization').value;
            renderJobs();
            document.getElementById('jobs').scrollIntoView({ behavior: 'smooth' });
        }

        function quickFilterSpecialty(specialty) {
            currentKeyword = '';
            currentSpecialization = specialty;
            document.getElementById('searchKeyword').value = '';
            document.getElementById('searchSpecialization').value = specialty;
            renderJobs();
            document.getElementById('jobs').scrollIntoView({ behavior: 'smooth' });
        }

        function setJobTypeFilter(type, btnEl) {
            currentJobType = type;
            document.querySelectorAll('.job-tab').forEach(tab => {
                tab.classList.remove('bg-tealbrand', 'text-white', 'font-bold', 'shadow-sm');
                tab.classList.add('bg-white', 'text-slate-600', 'font-semibold', 'border', 'border-slate-200');
            });
            btnEl.classList.add('bg-tealbrand', 'text-white', 'font-bold', 'shadow-sm');
            btnEl.classList.remove('bg-white', 'text-slate-600', 'font-semibold', 'border', 'border-slate-200');
            renderJobs();
        }

        function clearAllFilters() {
            currentJobType = 'All';
            currentKeyword = '';
            currentState = '';
            currentLocation = '';
            currentSpecialization = '';
            document.getElementById('searchKeyword').value = '';
            document.getElementById('searchState').value = '';
            document.getElementById('searchLocation').value = '';
            document.getElementById('searchSpecialization').value = '';
            const firstTab = document.querySelector('.job-tab');
            if (firstTab) setJobTypeFilter('All', firstTab);
            else renderJobs();
        }

        function toggleBookmark(jobId) {
            if (savedJobIds.has(jobId)) {
                savedJobIds.delete(jobId);
                showToast('Removed from saved jobs', 'fa-bookmark');
            } else {
                savedJobIds.add(jobId);
                showToast('Job saved to your bookmarks!', 'fa-circle-check');
            }
            renderJobs();
        }

        function openApplyModal(jobId) {
            const job = jobsData.find(j => j.id === jobId);
            if (!job) return;
            document.getElementById('applyJobTitle').textContent = job.title;
            document.getElementById('applyHospitalName').textContent = `${job.hospital} • ${job.location} • ${job.salary}`;
            document.getElementById('applyModal').classList.remove('hidden');
        }
        function closeApplyModal() { document.getElementById('applyModal').classList.add('hidden'); }
        function handleApplySubmit(e) {
            e.preventDefault();
            closeApplyModal();
            showToast('Application submitted successfully!', 'fa-paper-plane');
        }

        // Sponsored Ads
        const adsData = [
            { id: 0, category: 'Hospitals', ribbon: 'Mega Walk-in Drive', institution: 'Apex Institute of Medical Sciences & Research', location: 'Jaipur & Delhi NCR', description: 'Walk-in Drive for Senior Consultants, HODs & Medical Faculty — 120+ Positions Across 18 Departments at our upcoming 800-bed multi-speciality campuses.', highlights: ['28–30 Dec 2026', 'Salary up to ₹5.5L/mo', 'Campus Accommodation'], icon: 'fa-hospital', headerGrad: 'from-navy to-tealbrand', ctaText: 'View Drive Details', isSpotlight: true },
            { id: 1, category: 'Hospitals', ribbon: 'Walk-in Drive', institution: 'Fortis Care Super Speciality Hospital', location: 'Jaipur, Rajasthan', description: 'Expanding our 350-bed cardiac & critical care tower. Urgent openings for Interventional Cardiologists, Intensivists & Cardiac Anesthetists.', highlights: ['Salary up to ₹4.5L/mo', 'NABH Accredited', 'Relocation Bonus'], icon: 'fa-heart-pulse', headerGrad: 'from-[#0F2B4C] to-[#1B81A3]', ctaText: 'Enquire Now' },
            { id: 2, category: 'Hospitals', ribbon: 'New Wing', institution: 'Apollo MedCentre', location: 'Bengaluru, Karnataka', description: 'Launching our advanced Robotic Surgery Wing. Inviting applications from GI/Onco Surgeons and announcing 2027 Clinical Fellowship openings.', highlights: ['Robotic Fellowship', '2027 Intake', 'Global Faculty'], icon: 'fa-robot', headerGrad: 'from-[#006664] to-[#00A3A1]', ctaText: 'View Ad' },
            { id: 3, category: 'Medical Colleges', ribbon: 'Hiring Faculty', institution: 'Saraswati Medical College & Hospital', location: 'Lucknow, Uttar Pradesh', description: 'Inviting applications for Professor, Associate Professor & Assistant Professor roles across Anatomy, Medicine, Surgery, and PG/MD departments.', highlights: ['NMC Approved', 'Accommodation Provided', 'Research Grants'], icon: 'fa-graduation-cap', headerGrad: 'from-[#1A3E68] to-[#0D7A7B]', ctaText: 'Enquire Now' },
            { id: 4, category: 'Medical Colleges', ribbon: 'Admissions Open', institution: 'National Institute of Health Sciences', location: 'Pune, Maharashtra', description: 'Announcing 2027 Fellowship & CME programs in Critical Care, Diabetology, and Emergency Medicine designed for practicing physicians.', highlights: ['2027 Fellowship', 'Hybrid Learning', 'CME Credits'], icon: 'fa-book-medical', headerGrad: 'from-[#0E5A75] to-[#007F7D]', ctaText: 'Register' },
            { id: 5, category: 'Diagnostic & Pharma', ribbon: 'Partner Offer', institution: 'MetroLab Diagnostics', location: 'Pan-India (40+ Cities)', description: 'Partner franchise opportunities for doctors & clinics alongside full-time Consultant Pathologist and Senior Radiologist openings.', highlights: ['Franchise Support', 'Consultant Roles', 'NABL Certified'], icon: 'fa-microscope', headerGrad: 'from-[#0F2B4C] to-[#007F7D]', ctaText: 'Enquire Now' },
            { id: 6, category: 'Conferences & CME', ribbon: 'Early Bird', institution: 'IndiaMed Summit 2026', location: 'New Delhi (Bharat Mandapam)', description: 'National Cardiology & Critical Care Conclave featuring live case transmissions, hands-on ICU workshops, and 12 accredited CME credit hours.', highlights: ['12 CME Credits', 'Early Bird 30% Off', 'Live Workshops'], icon: 'fa-users-rectangle', headerGrad: 'from-[#1B81A3] to-[#0F2B4C]', ctaText: 'Register' }
        ];

        let currentAdCategory = 'All';

        function renderAds() {
            const grid = document.getElementById('adsGrid');
            if (!grid) return;
            const filtered = adsData.filter(ad => !ad.isSpotlight && (currentAdCategory === 'All' || ad.category === currentAdCategory));

            grid.innerHTML = filtered.map(ad => `
                <article class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:border-tealbrand/40 hover:shadow-card-hover transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="relative bg-gradient-to-r ${ad.headerGrad} px-5 py-5 text-white">
                            <div class="flex items-start justify-between gap-2 mb-3">
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-navy text-[10px] font-extrabold uppercase tracking-wider">Sponsored</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur-sm text-white text-[10px] font-bold border border-white/25">${ad.ribbon}</span>
                            </div>
                            <div class="flex items-center gap-3.5">
                                <div class="w-11 h-11 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-xl shrink-0"><i class="fa-solid ${ad.icon}"></i></div>
                                <div class="min-w-0">
                                    <div class="text-[11px] font-semibold text-aqua-soft uppercase tracking-wide">${ad.category}</div>
                                    <div class="text-xs text-white/85 truncate"><i class="fa-solid fa-location-dot mr-1"></i>${ad.location}</div>
                                </div>
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-extrabold text-navy group-hover:text-tealbrand transition-colors leading-snug mb-2">${ad.institution}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed mb-4">${ad.description}</p>
                            <div class="flex flex-wrap gap-1.5">
                                ${ad.highlights.map(h => `<span class="px-2.5 py-1 rounded-lg bg-[#F0FAFB] border border-tealbrand/15 text-navy text-[11px] font-semibold">${h}</span>`).join('')}
                            </div>
                        </div>
                    </div>
                    <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-slate-400">Verified Partner</span>
                        <button type="button" onclick="openAdDetailModal(${ad.id})" class="px-4 py-2 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-xs shadow-sm transition-all">${ad.ctaText} <i class="fa-solid fa-arrow-right ml-1"></i></button>
                    </div>
                </article>
            `).join('');
        }

        function setAdCategoryFilter(category, btnEl) {
            currentAdCategory = category;
            document.querySelectorAll('.ad-tab').forEach(tab => {
                tab.classList.remove('bg-tealbrand', 'text-white', 'font-bold', 'shadow-sm');
                tab.classList.add('bg-[#F8FAFC]', 'text-slate-600', 'font-semibold', 'border', 'border-slate-200');
            });
            btnEl.classList.add('bg-tealbrand', 'text-white', 'font-bold', 'shadow-sm');
            btnEl.classList.remove('bg-[#F8FAFC]', 'text-slate-600', 'font-semibold', 'border', 'border-slate-200');
            renderAds();
        }

        function openAdDetailModal(adId) {
            const ad = adsData.find(a => a.id === adId);
            if (!ad) return;
            document.getElementById('adDetailRibbon').textContent = ad.ribbon;
            document.getElementById('adDetailTitle').textContent = ad.institution;
            document.getElementById('adDetailLocation').textContent = `${ad.category} • ${ad.location}`;
            document.getElementById('adDetailDesc').textContent = ad.description;
            document.getElementById('adDetailHighlights').innerHTML = ad.highlights.map(h => `<span class="px-3 py-1 rounded-full bg-tealbrand/10 text-tealbrand text-xs font-bold">${h}</span>`).join('');
            document.getElementById('adDetailModal').classList.remove('hidden');
        }
        function closeAdDetailModal() { document.getElementById('adDetailModal').classList.add('hidden'); }
        function handleAdEnquirySubmit(e) { e.preventDefault(); closeAdDetailModal(); showToast('Enquiry sent to the institution!', 'fa-circle-check'); }

        function openAdvertiseModal(defaultPackage = '') {
            if (defaultPackage) {
                const select = document.getElementById('adPackageSelect');
                if (select) select.value = defaultPackage;
            }
            document.getElementById('advertiseModal').classList.remove('hidden');
        }
        function closeAdvertiseModal() { document.getElementById('advertiseModal').classList.add('hidden'); }
        function handleAdvertiseSubmit(e) { e.preventDefault(); closeAdvertiseModal(); showToast('Ad booking request submitted! Our team will contact you shortly.', 'fa-bullhorn'); }

        // Subscription Plans
        const subscriptionPlans = [
            { id: 'starter', name: 'Starter', audience: 'For individual doctors', monthlyPrice: 0, annualPrice: 0, ctaText: 'Get Started Free', popular: false, icon: 'fa-user-doctor', features: ['Verified doctor profile', 'Browse & apply to 5 jobs/month', 'Basic email job alerts', 'Standard search visibility'] },
            { id: 'pro-doctor', name: 'Pro Doctor', audience: 'For active specialists', monthlyPrice: 499, annualPrice: 399, ctaText: 'Choose Plan', popular: true, icon: 'fa-stethoscope', features: ['Unlimited job applications', 'Priority recruiter visibility', 'CME & conference discounts', 'Direct hospital chat', 'Medical resume builder'] },
            { id: 'hospital-clinic', name: 'Hospital & Clinic', audience: 'For regular hiring', monthlyPrice: 4999, annualPrice: 3999, ctaText: 'Choose Plan', popular: false, icon: 'fa-hospital', features: ['10 active job posts', 'Access 50,000+ verified doctors', 'Featured job boosts', 'Dedicated account manager', 'Built-in applicant tracking'] },
            { id: 'enterprise', name: 'Enterprise / College', audience: 'Hospital chains & advertisers', monthlyPrice: 14999, annualPrice: 11999, ctaText: 'Contact Sales', popular: false, icon: 'fa-building-columns', features: ['Unlimited job posts', 'Homepage spotlight ad placement', 'Bulk recruitment drives', 'Custom branding & API access', 'Priority 24/7 support'] }
        ];

        let billingCycle = 'monthly';
        function formatINR(amount) { return amount === 0 ? '₹0' : '₹' + amount.toLocaleString('en-IN'); }

        function setBillingCycle(cycle) {
            billingCycle = cycle;
            const monthlyBtn = document.getElementById('billMonthlyBtn');
            const annualBtn = document.getElementById('billAnnualBtn');
            if (cycle === 'monthly') {
                monthlyBtn.className = 'px-5 py-2 rounded-xl text-sm font-bold bg-tealbrand text-white shadow-sm transition-all';
                annualBtn.className = 'px-5 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-navy transition-all inline-flex items-center gap-2';
            } else {
                annualBtn.className = 'px-5 py-2 rounded-xl text-sm font-bold bg-tealbrand text-white shadow-sm transition-all inline-flex items-center gap-2';
                monthlyBtn.className = 'px-5 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-navy transition-all';
            }
            renderPricing();
        }

        function renderPricing() {
            const grid = document.getElementById('pricingGrid');
            if (!grid) return;
            grid.innerHTML = subscriptionPlans.map(plan => {
                const price = billingCycle === 'monthly' ? plan.monthlyPrice : plan.annualPrice;
                const priceText = formatINR(price);
                const periodText = price === 0 ? 'Forever Free' : (billingCycle === 'monthly' ? '/ month' : '/ month (billed annually)');
                const cardClasses = plan.popular
                    ? 'relative bg-white rounded-3xl border-2 border-tealbrand shadow-card-hover p-6 sm:p-7 flex flex-col justify-between lg:-translate-y-2 transition-all duration-300'
                    : 'relative bg-white/95 rounded-3xl border border-slate-200/80 shadow-glass hover:border-tealbrand/40 hover:shadow-card-hover hover:-translate-y-1 p-6 sm:p-7 flex flex-col justify-between transition-all duration-300';
                const btnClasses = plan.popular
                    ? 'w-full py-3 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-sm shadow-md transition-all'
                    : 'w-full py-3 rounded-xl bg-navy hover:bg-navy-light text-white font-bold text-sm shadow-sm transition-all';

                return `
                    <article class="${cardClasses}">
                        ${plan.popular ? `<div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-3.5 py-1 rounded-full bg-tealbrand text-white text-[10px] font-extrabold uppercase tracking-wider shadow-md whitespace-nowrap"><i class="fa-solid fa-star text-amber-300 mr-1"></i> Most Popular</div>` : ''}
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-11 h-11 rounded-2xl ${plan.popular ? 'bg-tealbrand text-white' : 'bg-tealbrand/10 text-tealbrand'} flex items-center justify-center text-lg shrink-0"><i class="fa-solid ${plan.icon}"></i></div>
                                <div>
                                    <h3 class="text-lg font-extrabold text-navy leading-tight">${plan.name}</h3>
                                    <p class="text-xs text-slate-500 font-medium">${plan.audience}</p>
                                </div>
                            </div>
                            <div class="pb-5 mb-5 border-b border-slate-100">
                                <div class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight">${priceText}</div>
                                <div class="text-xs font-medium text-slate-500 mt-1">${periodText}</div>
                            </div>
                            <ul class="space-y-3 mb-7 text-sm text-slate-600">
                                ${plan.features.map(f => `<li class="flex items-start gap-2.5"><i class="fa-solid fa-circle-check text-tealbrand mt-0.5 shrink-0"></i><span>${f}</span></li>`).join('')}
                            </ul>
                        </div>
                        <button type="button" onclick="openSubscriptionModal('${plan.id}')" class="${btnClasses}">${plan.ctaText}</button>
                    </article>
                `;
            }).join('');
        }

        function openSubscriptionModal(planId) {
            const plan = subscriptionPlans.find(p => p.id === planId);
            if (!plan) return;
            const price = billingCycle === 'monthly' ? plan.monthlyPrice : plan.annualPrice;
            document.getElementById('subModalPlanName').textContent = plan.name;
            document.getElementById('subModalCycle').textContent = billingCycle === 'monthly' ? 'Monthly Billing' : 'Annual Billing (20% Off)';
            document.getElementById('subModalPrice').textContent = formatINR(price);
            document.getElementById('subModalPeriod').textContent = price === 0 ? 'Forever Free' : 'per month';
            document.getElementById('subscriptionModal').classList.remove('hidden');
        }
        function closeSubscriptionModal() { document.getElementById('subscriptionModal').classList.add('hidden'); }
        function handleSubscriptionSubmit(e) {
            e.preventDefault();
            const planName = document.getElementById('subModalPlanName').textContent;
            closeSubscriptionModal();
            showToast(`Request received for ${planName}! Our team will activate your plan shortly.`, 'fa-crown');
        }

        renderJobs();
        renderAds();
        renderPricing();
    </script>
@endpush
