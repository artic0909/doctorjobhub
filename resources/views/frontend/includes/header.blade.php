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
                <a href="{{ route('hospitals.index') }}" class="{{ request()->routeIs('hospitals.*') ? 'nav-link-active' : 'hover:text-tealbrand' }} transition-colors">For Hospitals</a>
                <a href="{{ route('plans.index') }}" class="{{ request()->routeIs('plans.*') ? 'nav-link-active' : 'hover:text-tealbrand' }} transition-colors">Subscription</a>
                <a href="{{ request()->routeIs('home') ? '#advertisements' : route('home') . '#advertisements' }}" class="hover:text-tealbrand transition-colors">Featured Ads</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'nav-link-active' : 'hover:text-tealbrand' }} transition-colors">About Us</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'nav-link-active' : 'hover:text-tealbrand' }} transition-colors">Contact Us</a>
            </nav>

            {{-- Right CTAs (Desktop) --}}
            <div class="hidden sm:flex items-center gap-3 shrink-0">
                @auth
                    <button type="button" onclick="openAdminLoginModal()" class="px-3.5 py-2 text-xs font-bold text-slate-600 hover:text-navy bg-slate-100 hover:bg-slate-200/80 border border-slate-200 rounded-xl transition-all duration-200 inline-flex items-center gap-1.5" title="Admin Portal Login">
                        <i class="fa-solid fa-shield-halved text-tealbrand"></i>
                        <span>Admin</span>
                    </button>
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 text-sm font-bold text-white bg-tealbrand hover:bg-tealbrand-dark shadow-md hover:shadow-lg rounded-xl transition-all duration-200">
                        Dashboard
                    </a>
                @else
                    <button type="button" onclick="openAdminLoginModal()" class="px-3.5 py-2 text-xs font-bold text-slate-600 hover:text-navy bg-slate-100 hover:bg-slate-200/80 border border-slate-200 rounded-xl transition-all duration-200 inline-flex items-center gap-1.5" title="Admin Portal Login">
                        <i class="fa-solid fa-shield-halved text-tealbrand"></i>
                        <span>Admin</span>
                    </button>
                    <button type="button" onclick="openAuthModal('login')" class="px-5 py-2.5 text-sm font-bold text-navy border-2 border-navy/20 hover:border-navy hover:bg-navy/5 rounded-xl transition-all duration-200">
                        Login
                    </button>
                    <button type="button" onclick="openAuthModal('register')" class="px-5 py-2.5 text-sm font-bold text-white bg-tealbrand hover:bg-tealbrand-dark shadow-md hover:shadow-lg rounded-xl transition-all duration-200">
                        Register
                    </button>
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
        <div class="px-2 pb-2 mb-1 border-b border-slate-100 flex items-center justify-between">
            <img src="{{ asset('logo.png') }}" alt="DrJobHub.co.in Logo" class="h-10 w-auto object-contain mix-blend-multiply">
        </div>
        <a href="{{ route('home') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('home') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">Home</a>
        <a href="{{ route('jobs.index') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('jobs.*') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">Find Jobs</a>
        <a href="{{ route('hospitals.index') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('hospitals.*') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">For Hospitals</a>
        <a href="{{ route('plans.index') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('plans.*') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">Subscription</a>
        <a href="{{ request()->routeIs('home') ? '#advertisements' : route('home') . '#advertisements' }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50 font-medium">Featured Ads</a>
        <a href="{{ route('about') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('about') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">About Us</a>
        <a href="{{ route('contact') }}" onclick="closeMobileMenu()" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('contact') ? 'bg-tealbrand/10 text-tealbrand font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">Contact Us</a>

        <div class="pt-3 flex gap-3 border-t border-slate-100">
            @auth
                <a href="{{ route('dashboard') }}" class="flex-1 py-2.5 text-center text-sm font-bold text-white bg-tealbrand rounded-xl">Dashboard</a>
            @else
                <button type="button" onclick="closeMobileMenu(); openAuthModal('login')" class="flex-1 py-2.5 text-sm font-bold text-navy border-2 border-navy/25 rounded-xl">Login</button>
                <button type="button" onclick="closeMobileMenu(); openAuthModal('register')" class="flex-1 py-2.5 text-sm font-bold text-white bg-tealbrand rounded-xl">Register</button>
            @endauth
        </div>
        <button type="button" onclick="closeMobileMenu(); openAdminLoginModal()" class="w-full py-2.5 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-xl flex items-center justify-center gap-2 transition-colors">
            <i class="fa-solid fa-shield-halved text-tealbrand"></i>
            <span>Admin Portal Login</span>
        </button>
    </div>
</header>
