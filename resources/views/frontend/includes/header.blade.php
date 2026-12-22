<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-nav border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            {{-- Left: Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0" aria-label="DrJobHub.co.in Home">
                <img src="{{ asset('logo.png') }}" alt="DrJobHub.co.in Logo" class="h-12 sm:h-14 w-auto object-contain mix-blend-multiply transition-transform duration-300 group-hover:scale-105">
            </a>

            {{-- Center Navigation Links (Desktop) --}}
            <nav class="hidden lg:flex items-center gap-7 text-[15px] font-medium text-slate-700" aria-label="Primary navigation">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'nav-link-active' : 'hover:text-tealbrand' }} transition-colors">Home</a>
                <a href="{{ route('jobs.index') }}" class="{{ request()->routeIs('jobs.*') ? 'nav-link-active' : 'hover:text-tealbrand' }} transition-colors">Find Jobs</a>
                <a href="{{ route('doctors.index') }}" class="{{ request()->routeIs('doctors.*') ? 'nav-link-active' : 'hover:text-tealbrand' }} transition-colors">Find Doctors</a>
                <a href="{{ route('hospitals.index') }}" class="{{ request()->routeIs('hospitals.*') ? 'nav-link-active' : 'hover:text-tealbrand' }} transition-colors">Hospitals</a>
                <a href="{{ route('plans.index') }}" class="{{ request()->routeIs('plans.*') ? 'nav-link-active' : 'hover:text-tealbrand' }} transition-colors">Pricing</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'nav-link-active' : 'hover:text-tealbrand' }} transition-colors">About Us</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'nav-link-active' : 'hover:text-tealbrand' }} transition-colors">Contact Us</a>
            </nav>

            {{-- Right CTAs (Desktop) --}}
            <div class="hidden sm:flex items-center gap-3 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 text-sm font-bold text-white bg-tealbrand hover:bg-tealbrand-dark shadow-md hover:shadow-lg rounded-xl transition-all duration-200">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('doctor.login') }}" class="px-5 py-2.5 text-sm font-bold text-navy border-2 border-navy/20 hover:border-navy hover:bg-navy/5 rounded-xl transition-all duration-200">
                        Login
                    </a>

                    <div class="relative">
                        <button type="button"
                                data-dropdown-toggle="nav-register"
                                aria-expanded="false"
                                aria-haspopup="true"
                                class="px-5 py-2.5 text-sm font-bold text-white bg-tealbrand hover:bg-tealbrand-dark shadow-md hover:shadow-lg rounded-xl transition-all duration-200 inline-flex items-center gap-1.5">
                            <span>Register</span>
                            <i class="fa-solid fa-chevron-down text-[11px] opacity-80"></i>
                        </button>
                        <div id="nav-register"
                             data-dropdown-menu
                             class="hidden absolute right-0 top-full mt-2 w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl"
                             role="menu">
                            <a href="{{ route('doctor.register') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-bold text-navy hover:bg-tealbrand/10 hover:text-tealbrand" role="menuitem">
                                <i class="fa-solid fa-user-doctor mr-1.5 text-tealbrand"></i> Register as Doctor
                                <span class="block text-xs font-normal text-slate-500">Free profile &amp; PDF CV</span>
                            </a>
                            <a href="{{ route('hospital.register') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-bold text-navy hover:bg-aqua-soft/40 hover:text-aqua-deep" role="menuitem">
                                <i class="fa-solid fa-hospital mr-1.5 text-aqua-deep"></i> Register Hospital
                                <span class="block text-xs font-normal text-slate-500">Post jobs &amp; 1 free CV unlock</span>
                            </a>
                        </div>
                    </div>
                @endauth
            </div>

            {{-- Mobile Hamburger Button --}}
            <button id="mobileMenuBtn" type="button" aria-controls="mobileMenu" aria-expanded="false" aria-label="Toggle menu" class="lg:hidden p-2.5 rounded-xl text-navy hover:bg-slate-100 transition-colors">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
        </div>
    </div>

    {{-- Mobile Menu Dropdown --}}
    <div id="mobileMenu" class="hidden lg:hidden bg-white border-t border-slate-100 shadow-lg px-4 pt-3 pb-5 space-y-2">
        <a href="{{ route('home') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('home') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">Home</a>
        <a href="{{ route('jobs.index') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('jobs.*') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">Find Jobs</a>
        <a href="{{ route('doctors.index') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('doctors.*') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">Find Doctors</a>
        <a href="{{ route('hospitals.index') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('hospitals.*') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">Hospitals</a>
        <a href="{{ route('plans.index') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('plans.*') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">Pricing</a>
        <a href="{{ route('about') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('about') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">About Us</a>
        <a href="{{ route('contact') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('contact') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">Contact Us</a>

        <div class="pt-3 flex flex-col gap-2 border-t border-slate-100 sm:hidden">
            @auth
                <a href="{{ route('dashboard') }}" class="w-full py-2.5 text-center text-sm font-bold text-white bg-tealbrand rounded-xl">Dashboard</a>
            @else
                <a href="{{ route('doctor.login') }}" class="w-full py-2.5 text-center text-sm font-bold text-navy border-2 border-navy/25 rounded-xl">Login</a>
                <a href="{{ route('doctor.register') }}" class="w-full py-2.5 text-center text-sm font-bold text-white bg-tealbrand rounded-xl">Register as Doctor</a>
                <a href="{{ route('hospital.register') }}" class="w-full py-2.5 text-center text-sm font-bold text-white bg-navy rounded-xl">Register Hospital</a>
            @endauth
        </div>
    </div>
</header>
