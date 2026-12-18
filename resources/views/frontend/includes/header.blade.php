<header class="sticky top-0 z-50 border-b border-[#d9e7f5] bg-white/95 backdrop-blur-md shadow-[0_2px_14px_rgba(15,45,89,0.06)]">
    <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
        <div class="flex h-[78px] items-center justify-between gap-4">
            {{-- Brand Logo from public/logo.png --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0b5ed7]" aria-label="DrJobHub Home">
                <img src="{{ asset('logo.png') }}"
                     alt="DrJobHub.co.in – Healthcare Recruitment Platform"
                     class="h-13 w-auto object-contain sm:h-14 transition-transform duration-200 hover:scale-[1.02]"
                     width="180" height="56">
            </a>

            {{-- Primary Navigation (Desktop) --}}
            <nav class="hidden lg:flex items-center gap-1 xl:gap-2" aria-label="Primary navigation">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-1.5 border-b-2 border-[#0b5ed7] px-3 py-2 text-[14.5px] font-semibold text-[#0b5ed7]"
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
                         class="hidden absolute left-0 top-full mt-2 w-60 rounded-xl border border-[#d7e5f5] bg-white p-2 shadow-[0_14px_34px_rgba(15,45,89,0.14)]"
                         role="menu">
                        <a href="{{ route('jobs.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">Find Hospital Jobs</a>
                        <a href="{{ route('jobs.index', ['speciality' => 'cardiology']) }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">Jobs by Speciality</a>
                        <a href="{{ route('jobs.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">Latest Vacancies</a>
                        <a href="{{ route('hospitals.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">Hospital Directory</a>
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
                         class="hidden absolute left-0 top-full mt-2 w-60 rounded-xl border border-[#d7e5f5] bg-white p-2 shadow-[0_14px_34px_rgba(15,45,89,0.14)]"
                         role="menu">
                        <a href="{{ route('doctors.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">Find Qualified Doctors</a>
                        <a href="{{ route('hospitals.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">Hospital Directory</a>
                        <a href="{{ route('plans.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-[#1e3a5f] hover:bg-[#eef5fc] hover:text-[#0b5ed7]" role="menuitem">Subscription Plans</a>
                        <a href="{{ route('hospital.register') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-semibold text-[#0b5ed7] hover:bg-[#eef5fc]" role="menuitem">Post a Vacancy</a>
                    </div>
                </div>

                <a href="{{ route('plans.index') }}" class="rounded-lg px-3 py-2 text-[14.5px] font-semibold text-[#1e3a5f] transition-colors hover:bg-[#eef5fc] hover:text-[#0b5ed7]">
                    Pricing
                </a>
                <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 text-[14.5px] font-semibold text-[#1e3a5f] transition-colors hover:bg-[#eef5fc] hover:text-[#0b5ed7]">
                    About Us
                </a>
                <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2 text-[14.5px] font-semibold text-[#1e3a5f] transition-colors hover:bg-[#eef5fc] hover:text-[#0b5ed7]">
                    Contact Us
                </a>
            </nav>

            {{-- Auth Pill Buttons --}}
            <div class="hidden sm:flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-lg bg-gradient-to-r from-[#0b5ed7] to-[#094db3] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:from-[#084298] hover:to-[#06357a]">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('doctor.login') }}"
                       class="inline-flex items-center justify-center rounded-lg border-[1.5px] border-[#0b5ed7] bg-white px-5 py-2 text-sm font-semibold text-[#0b5ed7] transition-all hover:bg-[#eef5fc]">
                        Login
                    </a>

                    <div class="relative">
                        <button type="button"
                                data-dropdown-toggle="nav-register"
                                aria-expanded="false"
                                aria-haspopup="true"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-[#0b5ed7] to-[#094db3] px-5 py-2.5 text-sm font-semibold text-white shadow-[0_4px_14px_rgba(11,94,215,0.28)] transition-all hover:from-[#084298] hover:to-[#06357a] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0b5ed7] focus-visible:ring-offset-2">
                            Register
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                        <div id="nav-register"
                             data-dropdown-menu
                             class="hidden absolute right-0 top-full mt-2 w-56 rounded-xl border border-[#d7e5f5] bg-white p-2 shadow-[0_14px_34px_rgba(15,45,89,0.14)]"
                             role="menu">
                            <a href="{{ route('doctor.register') }}"
                               class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#0f2d59] hover:bg-[#e9f7ef] hover:text-[#0e8a4e]"
                               role="menuitem">
                                Register as Doctor
                                <span class="block text-xs font-normal text-[#526a8a]">Free profile &amp; PDF CV</span>
                            </a>
                            <a href="{{ route('hospital.register') }}"
                               class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#0f2d59] hover:bg-[#eef5fc] hover:text-[#0b5ed7]"
                               role="menuitem">
                                Register Hospital
                                <span class="block text-xs font-normal text-[#526a8a]">Post jobs &amp; 1 free CV unlock</span>
                            </a>
                        </div>
                    </div>
                @endauth
            </div>

            {{-- Mobile Menu Toggle --}}
            <button type="button"
                    id="mobile-menu-toggle"
                    aria-controls="mobile-menu"
                    aria-expanded="false"
                    aria-label="Toggle navigation menu"
                    class="inline-flex lg:hidden items-center justify-center rounded-xl border border-[#d7e5f5] bg-[#f4f8fd] p-2.5 text-[#0f2d59] hover:bg-[#e7f1fc]">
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
            <a href="{{ route('jobs.index') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">Find Jobs</a>
            <a href="{{ route('doctors.index') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">Find Doctors</a>
            <a href="{{ route('hospitals.index') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">Hospital Directory</a>
            <a href="{{ route('plans.index') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">Subscription Plans</a>
            <a href="{{ route('about') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">About Us</a>
            <a href="{{ route('contact') }}" class="rounded-lg px-3.5 py-2.5 text-sm font-semibold text-[#1e3a5f] hover:bg-[#eef5fc]">Contact Us</a>
        </nav>

        <div class="mt-4 grid grid-cols-1 gap-2.5 border-t border-[#e6eff8] pt-4 sm:hidden">
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex justify-center rounded-lg bg-[#0b5ed7] px-5 py-2.5 text-sm font-semibold text-white">Dashboard</a>
            @else
                <a href="{{ route('doctor.login') }}" class="inline-flex justify-center rounded-lg border border-[#0b5ed7] px-5 py-2.5 text-sm font-semibold text-[#0b5ed7]">Login</a>
                <a href="{{ route('doctor.register') }}" class="inline-flex justify-center rounded-lg bg-[#0e8a4e] px-5 py-2.5 text-sm font-semibold text-white">Register as Doctor</a>
                <a href="{{ route('hospital.register') }}" class="inline-flex justify-center rounded-lg bg-[#0b5ed7] px-5 py-2.5 text-sm font-semibold text-white">Register Hospital</a>
            @endauth
        </div>
    </div>
</header>
