<header class="sticky top-0 z-50 border-b border-slate-200 bg-white">
    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
        <div class="flex h-[68px] items-center justify-between gap-6">
            {{-- Brand Logo from public/logo.png --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0a4d9c]" aria-label="DrJobHub Home">
                    <img src="{{ asset('logo.png') }}"
                         alt="DrJobHub.co.in – Connecting Doctors with Hospitals"
                         class="h-11 w-auto object-contain sm:h-12"
                         width="140" height="48">
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-1" aria-label="Primary navigation">
                    <a href="{{ route('home') }}"
                       class="rounded-md px-3 py-2 text-[14px] font-semibold text-[#0a4d9c]"
                       aria-current="page">
                        Home
                    </a>

                    <div class="relative">
                        <button type="button"
                                data-dropdown-toggle="nav-find-jobs"
                                aria-expanded="false"
                                aria-haspopup="true"
                                class="inline-flex items-center gap-1 rounded-md px-3 py-2 text-[14px] font-medium text-slate-700 transition-colors hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0a4d9c]">
                            Find Jobs
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                        <div id="nav-find-jobs"
                             data-dropdown-menu
                             class="hidden absolute left-0 top-full mt-1.5 w-56 rounded-lg border border-slate-200 bg-white py-1.5 shadow-lg"
                             role="menu">
                            <a href="#job-search" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#0a4d9c]" role="menuitem">Search Medical Jobs</a>
                            <a href="#specialities" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#0a4d9c]" role="menuitem">Jobs by Speciality</a>
                            <a href="#latest-vacancies" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#0a4d9c]" role="menuitem">Latest Vacancies</a>
                            <a href="#browse-directory" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#0a4d9c]" role="menuitem">Jobs by State &amp; City</a>
                            <a href="#job-alerts" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#0a4d9c]" role="menuitem">Job Alerts (Email/SMS)</a>
                        </div>
                    </div>

                    <div class="relative">
                        <button type="button"
                                data-dropdown-toggle="nav-hospitals"
                                aria-expanded="false"
                                aria-haspopup="true"
                                class="inline-flex items-center gap-1 rounded-md px-3 py-2 text-[14px] font-medium text-slate-700 transition-colors hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0a4d9c]">
                            For Hospitals
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                        <div id="nav-hospitals"
                             data-dropdown-menu
                             class="hidden absolute left-0 top-full mt-1.5 w-56 rounded-lg border border-slate-200 bg-white py-1.5 shadow-lg"
                             role="menu">
                            <a href="#find-doctors" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#0a4d9c]" role="menuitem">Find Doctors</a>
                            <a href="#featured-hospitals" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#0a4d9c]" role="menuitem">Hospital Directory</a>
                            <a href="#dashboards" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#0a4d9c]" role="menuitem">Hospital Dashboard</a>
                            <a href="#pricing-plans" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#0a4d9c]" role="menuitem">Subscription Plans</a>
                            <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="block px-4 py-2 text-sm font-semibold text-[#0a4d9c] hover:bg-slate-50" role="menuitem">Post a Vacancy</a>
                        </div>
                    </div>

                    <a href="#dashboards" class="rounded-md px-3 py-2 text-[14px] font-medium text-slate-700 transition-colors hover:bg-slate-50 hover:text-slate-900">
                        Features
                    </a>
                    <a href="#pricing-plans" class="rounded-md px-3 py-2 text-[14px] font-medium text-slate-700 transition-colors hover:bg-slate-50 hover:text-slate-900">
                        Pricing
                    </a>
                    <a href="#faq" class="rounded-md px-3 py-2 text-[14px] font-medium text-slate-700 transition-colors hover:bg-slate-50 hover:text-slate-900">
                        FAQ
                    </a>
                </nav>
            </div>

            {{-- Right Actions --}}
            <div class="hidden sm:flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-md bg-[#0a4d9c] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#083d7c]">
                        Dashboard
                    </a>
                @else
                    <a href="{{ Route::has('login') ? route('login') : '#register' }}"
                       class="rounded-md px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-900">
                        Login
                    </a>

                    <div class="relative">
                        <button type="button"
                                data-dropdown-toggle="nav-register"
                                aria-expanded="false"
                                aria-haspopup="true"
                                class="inline-flex items-center gap-1.5 rounded-md bg-[#0a4d9c] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#083d7c] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0a4d9c] focus-visible:ring-offset-2">
                            Register
                            <svg class="h-3.5 w-3.5 opacity-80" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                        <div id="nav-register"
                             data-dropdown-menu
                             class="hidden absolute right-0 top-full mt-1.5 w-56 rounded-lg border border-slate-200 bg-white py-1.5 shadow-lg"
                             role="menu">
                            <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}"
                               class="block px-4 py-2.5 text-sm hover:bg-slate-50"
                               role="menuitem">
                                <span class="block font-semibold text-slate-900">Register as Doctor</span>
                                <span class="block text-xs text-slate-500">OTP signup &amp; PDF CV upload</span>
                            </a>
                            <div class="my-1 border-t border-slate-100"></div>
                            <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}"
                               class="block px-4 py-2.5 text-sm hover:bg-slate-50"
                               role="menuitem">
                                <span class="block font-semibold text-slate-900">Register Hospital</span>
                                <span class="block text-xs text-slate-500">Post jobs &amp; 1 free CV unlock</span>
                            </a>
                        </div>
                    </div>
                @endauth
            </div>

            {{-- Mobile Toggle --}}
            <button type="button"
                    id="mobile-menu-toggle"
                    aria-controls="mobile-menu"
                    aria-expanded="false"
                    aria-label="Toggle navigation menu"
                    class="inline-flex lg:hidden items-center justify-center rounded-md border border-slate-200 p-2 text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0a4d9c]">
                <svg id="mobile-icon-open" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="mobile-icon-close" class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 pb-4 pt-2 shadow-sm">
        <nav class="flex flex-col" aria-label="Mobile navigation">
            <a href="{{ route('home') }}" class="border-b border-slate-100 py-2.5 text-sm font-semibold text-[#0a4d9c]">Home</a>
            <a href="#latest-vacancies" class="border-b border-slate-100 py-2.5 text-sm font-medium text-slate-700">Find Jobs</a>
            <a href="#specialities" class="border-b border-slate-100 py-2.5 text-sm font-medium text-slate-700">Specialities</a>
            <a href="#featured-hospitals" class="border-b border-slate-100 py-2.5 text-sm font-medium text-slate-700">Hospital Directory</a>
            <a href="#find-doctors" class="border-b border-slate-100 py-2.5 text-sm font-medium text-slate-700">Find Doctors</a>
            <a href="#dashboards" class="border-b border-slate-100 py-2.5 text-sm font-medium text-slate-700">Dashboard Features</a>
            <a href="#pricing-plans" class="border-b border-slate-100 py-2.5 text-sm font-medium text-slate-700">Pricing Plans</a>
            <a href="#faq" class="py-2.5 text-sm font-medium text-slate-700">FAQ</a>
        </nav>

        <div class="mt-3 grid grid-cols-1 gap-2 border-t border-slate-200 pt-3 sm:hidden">
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-md bg-[#0a4d9c] px-4 py-2.5 text-center text-sm font-semibold text-white">Dashboard</a>
            @else
                <a href="{{ Route::has('login') ? route('login') : '#register' }}" class="rounded-md border border-slate-300 px-4 py-2 text-center text-sm font-medium text-slate-700">Login</a>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}" class="rounded-md bg-[#0f766e] px-4 py-2 text-center text-sm font-semibold text-white">Register as Doctor</a>
                <a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="rounded-md bg-[#0a4d9c] px-4 py-2 text-center text-sm font-semibold text-white">Register Hospital</a>
            @endauth
        </div>
    </div>
</header>
