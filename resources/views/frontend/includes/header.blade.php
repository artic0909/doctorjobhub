<header class="sticky top-0 z-50 border-b border-[#d9e7f5] bg-white/95 backdrop-blur-md shadow-[0_2px_12px_rgba(15,45,89,0.05)]">
    <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
        <div class="flex h-[74px] items-center justify-between gap-4">
            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0b5ed7] rounded-lg" aria-label="DrJobHub Home">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-[#eef6ff] to-[#e4f6ee] ring-1 ring-[#d3e4f6] transition-transform duration-200 group-hover:scale-105">
                    <svg class="h-7 w-7" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M20 35C20 35 6 26.2 6 15.2C6 10.1 9.9 6 14.8 6C17.6 6 20 7.4 20 7.4C20 7.4 22.4 6 25.2 6C30.1 6 34 10.1 34 15.2C34 26.2 20 35 20 35Z" stroke="#0b5ed7" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14.5 14.5V19.5C14.5 22.3 16.7 24.5 19.5 24.5C22.3 24.5 24.5 22.3 24.5 19.5V16.5" stroke="#0e8a4e" stroke-width="2.5" stroke-linecap="round"/>
                        <circle cx="24.5" cy="14.5" r="2.2" fill="#0e8a4e"/>
                        <circle cx="14.5" cy="13.5" r="1.4" fill="#0b5ed7"/>
                    </svg>
                </span>
                <span class="flex flex-col leading-none">
                    <span class="text-[24px] font-extrabold tracking-tight">
                        <span class="text-[#0f2d59]">Dr</span><span class="text-[#0b5ed7]">Job</span><span class="text-[#0e8a4e]">Hub</span>
                    </span>
                    <span class="mt-0.5 text-[10.5px] font-medium tracking-wide text-[#526a8a]">Healthcare Recruitment Platform</span>
                </span>
            </a>

            {{-- Primary Navigation (Desktop) --}}
            <nav class="hidden lg:flex items-center gap-1 xl:gap-2" aria-label="Primary navigation">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-1.5 border-b-2 border-[#0b5ed7] px-3 py-2 text-[14.5px] font-semibold text-[#0b5ed7] transition-colors"
                   aria-current="page">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Home
                </a>

                {{-- Find Jobs Dropdown --}}
                <div class="relative">
                    <button type="button"
                            data-dropdown-toggle="nav-find-jobs"
                            aria-expanded="false"
                            aria-haspopup="true"
                            class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-[14.5px] font-semibold text-[#1e3a5f] transition-colors hover:bg-[#eef5fc] hover:text-[#0b5ed7] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0b5ed7]">
                        Find Jobs
                        <svg class="h-4 w-4 text-[#5a7699]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                    <div id="nav-find-jobs"
                         data-dropdown-menu
                         class="hidden absolute left-0 top-full mt-2 w-60 rounded-xl border border-[#d7e5f5] bg-white p-2 shadow-[0_12px_32px_rgba(15,45,89,0.12)]"
                         role="menu">
                        <a href="#job-search" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">
                            <span class="h-2 w-2 rounded-full bg-[#0b5ed7]"></span>
                            Advanced Job Search
                        </a>
                        <a href="#specialities" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">
                            <span class="h-2 w-2 rounded-full bg-[#0e8a4e]"></span>
                            Jobs by Speciality
                        </a>
                        <a href="#latest-vacancies" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">
                            <span class="h-2 w-2 rounded-full bg-[#0b5ed7]"></span>
                            Latest Hospital Vacancies
                        </a>
                        <a href="#job-search" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">
                            <span class="h-2 w-2 rounded-full bg-[#0e8a4e]"></span>
                            Jobs by State &amp; City
                        </a>
                    </div>
                </div>

                {{-- For Hospitals Dropdown --}}
                <div class="relative">
                    <button type="button"
                            data-dropdown-toggle="nav-hospitals"
                            aria-expanded="false"
                            aria-haspopup="true"
                            class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-[14.5px] font-semibold text-[#1e3a5f] transition-colors hover:bg-[#eef5fc] hover:text-[#0b5ed7] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0b5ed7]">
                        For Hospitals
                        <svg class="h-4 w-4 text-[#5a7699]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                    <div id="nav-hospitals"
                         data-dropdown-menu
                         class="hidden absolute left-0 top-full mt-2 w-60 rounded-xl border border-[#d7e5f5] bg-white p-2 shadow-[0_12px_32px_rgba(15,45,89,0.12)]"
                         role="menu">
                        <a href="#for-hospitals" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">
                            <span class="h-2 w-2 rounded-full bg-[#0b5ed7]"></span>
                            Post a Vacancy
                        </a>
                        <a href="#for-hospitals" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">
                            <span class="h-2 w-2 rounded-full bg-[#0e8a4e]"></span>
                            Find Qualified Doctors
                        </a>
                        <a href="#how-it-works" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">
                            <span class="h-2 w-2 rounded-full bg-[#0b5ed7]"></span>
                            How Recruitment Works
                        </a>
                        <a href="#why-choose" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">
                            <span class="h-2 w-2 rounded-full bg-[#0e8a4e]"></span>
                            Subscription Plans
                        </a>
                    </div>
                </div>

                <a href="#why-choose" class="rounded-lg px-3 py-2 text-[14.5px] font-semibold text-[#1e3a5f] transition-colors hover:bg-[#eef5fc] hover:text-[#0b5ed7]">
                    About Us
                </a>
                <a href="#contact-footer" class="rounded-lg px-3 py-2 text-[14.5px] font-semibold text-[#1e3a5f] transition-colors hover:bg-[#eef5fc] hover:text-[#0b5ed7]">
                    Contact Us
                </a>
            </nav>

            {{-- Auth Actions (Desktop) --}}
            <div class="hidden sm:flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-full bg-[#0b5ed7] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-[#084298]">
                        Dashboard
                    </a>
                @else
                    <a href="{{ Route::has('login') ? route('login') : '#register' }}"
                       class="inline-flex items-center justify-center rounded-full border-[1.5px] border-[#0b5ed7] bg-white px-5 py-2 text-sm font-semibold text-[#0b5ed7] transition-all hover:bg-[#eef5fc]">
                        Login
                    </a>

                    <div class="relative">
                        <button type="button"
                                data-dropdown-toggle="nav-register"
                                aria-expanded="false"
                                aria-haspopup="true"
                                class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#0b5ed7] to-[#0a4fb6] px-5 py-2.5 text-sm font-semibold text-white shadow-[0_4px_12px_rgba(11,94,215,0.28)] transition-all hover:from-[#084298] hover:to-[#073a86] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0b5ed7] focus-visible:ring-offset-2">
                            Register
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                        <div id="nav-register"
                             data-dropdown-menu
                             class="hidden absolute right-0 top-full mt-2 w-56 rounded-xl border border-[#d7e5f5] bg-white p-2 shadow-[0_12px_32px_rgba(15,45,89,0.14)]"
                             role="menu">
                            <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}"
                               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-[#0f2d59] hover:bg-[#e9f7ef] hover:text-[#0e8a4e]"
                               role="menuitem">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#e9f7ef] text-[#0e8a4e]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </span>
                                Register as Doctor
                            </a>
                            <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
                               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-[#0f2d59] hover:bg-[#eef5fc] hover:text-[#0b5ed7]"
                               role="menuitem">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#eef5fc] text-[#0b5ed7]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </span>
                                Register Hospital
                            </a>
                        </div>
                    </div>
                @endauth
            </div>

            {{-- Mobile Menu Button --}}
            <button type="button"
                    id="mobile-menu-toggle"
                    aria-controls="mobile-menu"
                    aria-expanded="false"
                    aria-label="Toggle navigation menu"
                    class="inline-flex lg:hidden items-center justify-center rounded-xl border border-[#d7e5f5] bg-[#f4f8fd] p-2.5 text-[#0f2d59] hover:bg-[#e7f1fc] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0b5ed7]">
                <svg id="mobile-icon-open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="mobile-icon-close" class="hidden h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div id="mobile-menu" class="hidden lg:hidden border-t border-[#d9e7f5] bg-white px-4 pb-5 pt-3 shadow-lg">
        <nav class="flex flex-col gap-1" aria-label="Mobile navigation">
            <a href="{{ route('home') }}" class="rounded-lg bg-[#eef5fc] px-3.5 py-2.5 text-sm font-semibold text-[#0b5ed7]">Home</a>
            <a href="#job-search" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">Find Jobs</a>
            <a href="#specialities" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">Popular Specialities</a>
            <a href="#for-hospitals" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">For Hospitals</a>
            <a href="#latest-vacancies" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">Latest Vacancies</a>
            <a href="#how-it-works" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">How It Works</a>
            <a href="#why-choose" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">About Us</a>
            <a href="#contact-footer" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">Contact Us</a>
        </nav>

        <div class="mt-4 grid grid-cols-1 gap-2.5 border-t border-[#e6eff8] pt-4 sm:hidden">
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex justify-center rounded-full bg-[#0b5ed7] px-5 py-2.5 text-sm font-semibold text-white">Dashboard</a>
            @else
                <a href="{{ Route::has('login') ? route('login') : '#register' }}" class="inline-flex justify-center rounded-full border border-[#0b5ed7] px-5 py-2.5 text-sm font-semibold text-[#0b5ed7]">Login</a>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}" class="inline-flex justify-center rounded-full bg-[#0e8a4e] px-5 py-2.5 text-sm font-semibold text-white">Register as Doctor</a>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="inline-flex justify-center rounded-full bg-[#0b5ed7] px-5 py-2.5 text-sm font-semibold text-white">Register Hospital</a>
            @endauth
        </div>
    </div>
</header>
