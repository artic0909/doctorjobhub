<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- Primary SEO Meta Tags --}}
    <title>@yield('title', 'DrJobHub.co.in | Connecting Doctors with Hospitals')</title>
    <meta name="description" content="@yield('meta_description', 'DrJobHub.co.in is India\'s dedicated healthcare recruitment platform connecting verified doctors with accredited hospitals and clinics.')">
    <meta name="keywords" content="@yield('meta_keywords', 'DrJobHub, doctor jobs India, hospital recruitment, medical vacancies, MBBS jobs, MD DNB vacancies, cardiology jobs, hire doctors')">
    <meta name="author" content="DrJobHub">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="theme-color" content="#007F7D">

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_IN">
    <meta property="og:site_name" content="DrJobHub">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('og_title', 'DrJobHub.co.in – Connecting Doctors with Hospitals')">
    <meta property="og:description" content="@yield('og_description', 'Connecting verified doctors, surgeons, and healthcare specialists directly with accredited hospitals and clinics across India.')">
    <meta property="og:image" content="@yield('og_image', asset('images/hero-bg.jpg'))">
    <meta property="og:image:alt" content="DrJobHub.co.in – Healthcare Recruitment Platform">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'DrJobHub.co.in – Connecting Doctors with Hospitals')">
    <meta name="twitter:description" content="@yield('og_description', 'Connecting verified doctors directly with accredited hospitals and clinics across India.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/hero-bg.jpg'))">

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('icon.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('icon.png') }}">

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    {{-- Font Awesome Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Structured Data (JSON-LD) --}}
    @stack('structured_data')
    @stack('styles')
</head>
<body class="bg-[#F8FAFC] text-slate-800 font-sans antialiased overflow-x-hidden selection:bg-tealbrand/15 selection:text-navy">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-xl focus:bg-tealbrand focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-white focus:shadow-lg">
        Skip to main content
    </a>

    @include('frontend.includes.header')

    <main id="main-content" class="min-h-[60vh]">
        @yield('content')
    </main>

    @include('frontend.includes.footer')

    {{-- ==================== LOGIN / REGISTER MODAL (Exact from Theme) ==================== --}}
    <div id="authModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-6 sm:p-8 relative">
            <button type="button" onclick="closeAuthModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="text-center mb-6">
                <h3 id="authModalTitle" class="text-2xl font-extrabold text-navy">Welcome to DrJobHub</h3>
                <p id="authModalSubtitle" class="text-sm text-slate-500 mt-1">Sign in to access verified opportunities</p>
            </div>

            {{-- Role Switcher --}}
            <div class="grid grid-cols-2 gap-2 p-1 bg-slate-100 rounded-xl mb-6">
                <button id="roleDoctorBtn" type="button" onclick="setAuthRole('doctor')" class="py-2 rounded-lg text-sm font-bold bg-white text-tealbrand shadow-sm transition-all">
                    <i class="fa-solid fa-user-doctor mr-1.5"></i> I'm a Doctor
                </button>
                <button id="roleHospitalBtn" type="button" onclick="setAuthRole('hospital')" class="py-2 rounded-lg text-sm font-semibold text-slate-600 hover:text-navy transition-all">
                    <i class="fa-solid fa-hospital mr-1.5"></i> I'm a Hospital
                </button>
            </div>

            <form onsubmit="handleAuthSubmit(event)" class="space-y-4">
                <div id="nameFieldGroup" class="hidden">
                    <label class="block text-xs font-bold text-navy mb-1">Full Name / Hospital Name</label>
                    <input type="text" placeholder="e.g. Dr. Rajesh Verma" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand focus:ring-2 focus:ring-tealbrand/15">
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Email Address</label>
                    <input type="email" required placeholder="doctor@example.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand focus:ring-2 focus:ring-tealbrand/15">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-bold text-navy">Password</label>
                        <a href="{{ route('portal.forgot-password') }}" class="text-[11px] font-semibold text-tealbrand hover:underline">Forgot password?</a>
                    </div>
                    <input type="password" required placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand focus:ring-2 focus:ring-tealbrand/15">
                </div>
                <button type="submit" id="authSubmitBtn" class="w-full py-3 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-sm shadow-md transition-all">
                    Continue
                </button>
            </form>

            <p class="text-center text-xs text-slate-500 mt-5">
                <span id="authSwitchText">Don't have an account?</span>
                <button type="button" onclick="toggleAuthMode()" id="authSwitchBtn" class="font-bold text-tealbrand hover:underline ml-1">Register</button>
            </p>
        </div>
    </div>

    {{-- ==================== ADMIN LOGIN MODAL (Exact from Theme) ==================== --}}
    <div id="adminLoginModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy-dark/75 backdrop-blur-md">
        <div class="relative w-full max-w-md rounded-3xl overflow-hidden shadow-2xl border border-white/15 bg-gradient-to-br from-[#0A1E36] via-navy to-[#0C4454] text-white">
            <div class="pointer-events-none absolute -top-16 -right-16 w-48 h-48 rounded-full bg-tealbrand/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-16 w-48 h-48 rounded-full bg-aqua-mid/20 blur-3xl"></div>

            <div class="relative p-6 sm:p-8">
                <button type="button" onclick="closeAdminLoginModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white/80 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>

                <div class="text-center mb-6">
                    <div class="inline-block bg-white rounded-2xl px-5 py-2.5 shadow-lg mb-4">
                        <img src="{{ asset('logo.png') }}" alt="DrJobHub.co.in Logo" class="h-12 w-auto object-contain mix-blend-multiply mx-auto">
                    </div>
                    <h3 class="text-2xl font-extrabold tracking-tight">DrJobHub Admin Portal</h3>
                    <p class="text-xs text-slate-300 mt-1">Authorized personnel only &bull; Encrypted session</p>
                </div>

                <div class="mb-5 p-3 rounded-2xl bg-white/10 border border-aqua-mid/30 text-xs flex items-center justify-between gap-2">
                    <div class="leading-relaxed">
                        <div class="font-bold text-aqua-soft"><i class="fa-solid fa-circle-info mr-1"></i> Demo Credentials</div>
                        <div class="text-slate-200 mt-0.5">Email: <code class="text-white font-bold">admin@drjobhub.co.in</code></div>
                        <div class="text-slate-200">Pass: <code class="text-white font-bold">Admin@123</code></div>
                    </div>
                    <button type="button" onclick="fillDemoAdminCreds()" class="px-3 py-1.5 rounded-xl bg-tealbrand hover:bg-tealbrand-light text-white font-bold text-[11px] shrink-0 transition-colors">
                        Auto-Fill
                    </button>
                </div>

                <form onsubmit="handleAdminLogin(event)" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-200 mb-1.5">Admin Email</label>
                        <div class="relative">
                            <i class="fa-solid fa-user-shield absolute left-3.5 top-1/2 -translate-y-1/2 text-aqua-mid text-sm"></i>
                            <input id="adminEmailInput" type="email" required placeholder="admin@drjobhub.co.in" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/10 border border-white/20 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-aqua-mid focus:ring-2 focus:ring-aqua-mid/25">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-200 mb-1.5">Password</label>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-aqua-mid text-sm"></i>
                            <input id="adminPasswordInput" type="password" required placeholder="••••••••" class="w-full pl-10 pr-10 py-2.5 rounded-xl bg-white/10 border border-white/20 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-aqua-mid focus:ring-2 focus:ring-aqua-mid/25">
                            <button type="button" onclick="toggleAdminPasswordVisibility()" aria-label="Toggle password visibility" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-300 hover:text-white transition-colors">
                                <i id="adminPwdEyeIcon" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-200 mb-1.5">Security PIN / 2FA Code <span class="text-slate-400 font-normal">(Optional)</span></label>
                        <div class="relative">
                            <i class="fa-solid fa-key absolute left-3.5 top-1/2 -translate-y-1/2 text-aqua-mid text-sm"></i>
                            <input id="adminPinInput" type="text" maxlength="6" placeholder="e.g. 2026" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/10 border border-white/20 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-aqua-mid focus:ring-2 focus:ring-aqua-mid/25 tracking-widest">
                        </div>
                    </div>

                    <div id="adminLoginError" class="hidden px-3.5 py-2 rounded-xl bg-rose-500/20 border border-rose-400/40 text-rose-200 text-xs font-semibold">
                        <i class="fa-solid fa-triangle-exclamation mr-1.5"></i> Invalid admin credentials. Please check and try again.
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-tealbrand hover:bg-tealbrand-light text-white font-bold text-sm shadow-lg transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Sign In to Dashboard</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ==================== ADMIN DASHBOARD OVERLAY (Exact from Theme) ==================== --}}
    <div id="adminDashboardOverlay" class="hidden fixed inset-0 z-[60] bg-[#F4F9FA] flex flex-col overflow-hidden">
        <header class="bg-navy text-white px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4 shadow-md shrink-0">
            <div class="flex items-center gap-3">
                <div class="bg-white rounded-xl px-2.5 py-1 shadow-sm flex items-center">
                    <img src="{{ asset('logo.png') }}" alt="DrJobHub.co.in Logo" class="h-8 w-auto object-contain mix-blend-multiply">
                </div>
                <div class="leading-tight hidden sm:block">
                    <div class="font-extrabold text-sm tracking-tight text-white">Admin Console</div>
                    <div class="text-[10px] text-slate-300 font-medium">Platform Management</div>
                </div>
            </div>

            <div class="hidden md:flex items-center bg-white/10 border border-white/15 rounded-xl px-3.5 py-1.5 w-72 focus-within:bg-white/15 transition-colors">
                <i class="fa-solid fa-magnifying-glass text-aqua-mid text-xs mr-2.5"></i>
                <input id="adminQuickSearch" type="text" oninput="renderAdminActiveTab()" placeholder="Search jobs, ads, hospitals..." class="bg-transparent text-xs text-white placeholder-slate-300 focus:outline-none w-full">
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2.5 px-3 py-1 rounded-xl bg-white/10 border border-white/15">
                    <div class="w-7 h-7 rounded-full bg-aqua-mid text-navy font-extrabold text-xs flex items-center justify-center">SA</div>
                    <div class="text-left leading-tight">
                        <div class="text-xs font-bold">Super Admin</div>
                        <div class="text-[10px] text-aqua-soft">admin@drjobhub.co.in</div>
                    </div>
                </div>
                <button type="button" onclick="logoutAdmin()" class="px-3.5 py-2 rounded-xl bg-rose-500/20 hover:bg-rose-500 text-rose-100 hover:text-white border border-rose-400/30 text-xs font-bold transition-all inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span class="hidden sm:inline">Logout</span>
                </button>
            </div>
        </header>

        <div class="flex-1 flex flex-col lg:flex-row overflow-hidden">
            <aside class="bg-white border-b lg:border-b-0 lg:border-r border-slate-200 lg:w-64 p-3 lg:p-4 flex lg:flex-col gap-1.5 overflow-x-auto shrink-0">
                <button type="button" onclick="switchAdminTab('overview', this)" class="admin-nav-btn flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-sm font-bold bg-tealbrand text-white shadow-sm whitespace-nowrap transition-all">
                    <i class="fa-solid fa-chart-pie w-4"></i>
                    <span>Overview</span>
                </button>
                <button type="button" onclick="switchAdminTab('jobs', this)" class="admin-nav-btn flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 whitespace-nowrap transition-all">
                    <i class="fa-solid fa-briefcase-medical w-4"></i>
                    <span>Manage Jobs</span>
                </button>
                <button type="button" onclick="switchAdminTab('ads', this)" class="admin-nav-btn flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 whitespace-nowrap transition-all">
                    <i class="fa-solid fa-bullhorn w-4"></i>
                    <span>Advertisements</span>
                </button>
                <button type="button" onclick="switchAdminTab('subscriptions', this)" class="admin-nav-btn flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 whitespace-nowrap transition-all">
                    <i class="fa-solid fa-crown w-4"></i>
                    <span>Subscriptions</span>
                </button>
                <button type="button" onclick="switchAdminTab('directory', this)" class="admin-nav-btn flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 whitespace-nowrap transition-all">
                    <i class="fa-solid fa-hospital-user w-4"></i>
                    <span>Doctors &amp; Hospitals</span>
                </button>
            </aside>

            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 space-y-6">
                <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-slate-500 uppercase">Verified Doctors</span>
                            <div class="w-9 h-9 rounded-xl bg-tealbrand/10 text-tealbrand flex items-center justify-center"><i class="fa-solid fa-user-doctor"></i></div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-navy">50,000+</div>
                        <div class="text-[11px] font-semibold text-emerald-600 mt-1"><i class="fa-solid fa-arrow-trend-up mr-1"></i>+4.2% this month</div>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-slate-500 uppercase">Hospitals &amp; Clinics</span>
                            <div class="w-9 h-9 rounded-xl bg-aqua-deep/10 text-aqua-deep flex items-center justify-center"><i class="fa-solid fa-hospital"></i></div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-navy">1,200+</div>
                        <div class="text-[11px] font-semibold text-emerald-600 mt-1"><i class="fa-solid fa-arrow-trend-up mr-1"></i>+18 newly verified</div>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-slate-500 uppercase">Active Ad Campaigns</span>
                            <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center"><i class="fa-solid fa-bullhorn"></i></div>
                        </div>
                        <div id="adminKpiAds" class="text-2xl sm:text-3xl font-extrabold text-navy">7</div>
                        <div class="text-[11px] font-semibold text-amber-600 mt-1">Hospitals &amp; Colleges</div>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-slate-500 uppercase">Subscription Revenue</span>
                            <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center"><i class="fa-solid fa-indian-rupee-sign"></i></div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-navy">₹8.42L</div>
                        <div class="text-[11px] font-semibold text-emerald-600 mt-1">Monthly recurring</div>
                    </div>
                </div>

                <div id="adminTabContent" class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6"></div>
            </main>
        </div>
    </div>

    {{-- Global Toast Notification --}}
    <div id="toast" class="fixed bottom-6 right-6 z-50 pointer-events-none transition-all duration-300 toast-exit">
        <div class="bg-navy text-white px-5 py-3.5 rounded-2xl shadow-xl flex items-center gap-3 text-sm font-semibold border border-white/10">
            <i id="toastIcon" class="fa-solid fa-circle-check text-aqua-mid text-base"></i>
            <span id="toastMessage">Saved to your bookmarks</span>
        </div>
    </div>

    <script>
        // Mobile Menu Toggle
        (function () {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', function () {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
                });
            }

            // Desktop & click dropdown handling
            const dropdownToggles = document.querySelectorAll('[data-dropdown-toggle]');
            dropdownToggles.forEach(function (toggle) {
                toggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const targetId = toggle.getAttribute('data-dropdown-toggle');
                    const menu = document.getElementById(targetId);
                    if (!menu) return;
                    const willOpen = menu.classList.contains('hidden');

                    document.querySelectorAll('[data-dropdown-menu]').forEach(function (other) {
                        other.classList.add('hidden');
                    });
                    document.querySelectorAll('[data-dropdown-toggle]').forEach(function (btn) {
                        btn.setAttribute('aria-expanded', 'false');
                    });

                    if (willOpen) {
                        menu.classList.remove('hidden');
                        toggle.setAttribute('aria-expanded', 'true');
                    }
                });
            });

            document.addEventListener('click', function () {
                document.querySelectorAll('[data-dropdown-menu]').forEach(function (menu) {
                    menu.classList.add('hidden');
                });
                document.querySelectorAll('[data-dropdown-toggle]').forEach(function (btn) {
                    btn.setAttribute('aria-expanded', 'false');
                });
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('[data-dropdown-menu]').forEach(function (menu) {
                        menu.classList.add('hidden');
                    });
                    document.querySelectorAll('[data-dropdown-toggle]').forEach(function (btn) {
                        btn.setAttribute('aria-expanded', 'false');
                    });
                }
            });

            // Smooth scroll reveal observer for inner pages
            const revealEls = document.querySelectorAll('.reveal-section');
            if ('IntersectionObserver' in window && revealEls.length) {
                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
                revealEls.forEach(function (el) { observer.observe(el); });
            } else {
                revealEls.forEach(function (el) { el.classList.add('is-visible'); });
            }
        })();

        function closeMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            if (mobileMenu) mobileMenu.classList.add('hidden');
            if (mobileMenuBtn) mobileMenuBtn.setAttribute('aria-expanded', 'false');
        }

        let toastTimer;
        function showToast(message, iconClass = 'fa-circle-check') {
            const toast = document.getElementById('toast');
            const msgEl = document.getElementById('toastMessage');
            const iconEl = document.getElementById('toastIcon');
            if (!toast || !msgEl || !iconEl) return;
            msgEl.textContent = message;
            iconEl.className = `fa-solid ${iconClass} text-aqua-mid text-base`;
            toast.classList.remove('toast-exit');
            toast.classList.add('toast-enter');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.remove('toast-enter');
                toast.classList.add('toast-exit');
            }, 2600);
        }

        // Auth Modal Logic
        let authMode = 'login';
        let authRole = 'doctor';

        function openAuthModal(mode = 'login', role = 'doctor') {
            authMode = mode;
            setAuthRole(role);
            updateAuthModalUI();
            document.getElementById('authModal').classList.remove('hidden');
        }
        function closeAuthModal() {
            document.getElementById('authModal').classList.add('hidden');
        }
        function toggleAuthMode() {
            authMode = authMode === 'login' ? 'register' : 'login';
            updateAuthModalUI();
        }
        function setAuthRole(role) {
            authRole = role;
            const docBtn = document.getElementById('roleDoctorBtn');
            const hospBtn = document.getElementById('roleHospitalBtn');
            if (role === 'doctor') {
                docBtn.className = 'py-2 rounded-lg text-sm font-bold bg-white text-tealbrand shadow-sm transition-all';
                hospBtn.className = 'py-2 rounded-lg text-sm font-semibold text-slate-600 hover:text-navy transition-all';
            } else {
                hospBtn.className = 'py-2 rounded-lg text-sm font-bold bg-white text-tealbrand shadow-sm transition-all';
                docBtn.className = 'py-2 rounded-lg text-sm font-semibold text-slate-600 hover:text-navy transition-all';
            }
        }
        function updateAuthModalUI() {
            const title = document.getElementById('authModalTitle');
            const subtitle = document.getElementById('authModalSubtitle');
            const nameGroup = document.getElementById('nameFieldGroup');
            const submitBtn = document.getElementById('authSubmitBtn');
            const switchText = document.getElementById('authSwitchText');
            const switchBtn = document.getElementById('authSwitchBtn');

            if (authMode === 'login') {
                title.textContent = 'Welcome Back';
                subtitle.textContent = 'Sign in to access your DrJobHub account';
                nameGroup.classList.add('hidden');
                submitBtn.textContent = 'Login';
                switchText.textContent = "Don't have an account?";
                switchBtn.textContent = 'Register';
            } else {
                title.textContent = 'Create Your Account';
                subtitle.textContent = "Join India's #1 verified doctor job network";
                nameGroup.classList.remove('hidden');
                submitBtn.textContent = 'Create Free Account';
                switchText.textContent = 'Already have an account?';
                switchBtn.textContent = 'Login';
            }
        }
        function handleAuthSubmit(e) {
            e.preventDefault();
            closeAuthModal();
            showToast(`${authMode === 'login' ? 'Signed in' : 'Registered'} as ${authRole === 'doctor' ? 'Doctor' : 'Hospital'}!`);
        }

        // Admin Login & Console Logic
        let adminActiveTab = 'overview';
        let adminJobs = [
            { id: 1, title: "Senior Cardiologist", hospital: "Apollo Hospitals", location: "Bengaluru", type: "Full-Time", status: "Approved" },
            { id: 2, title: "Orthopedic Surgeon", hospital: "Fortis Memorial", location: "Gurugram", type: "Consultant", status: "Approved" },
            { id: 3, title: "Pediatric Consultant", hospital: "Manipal Hospital", location: "Jaipur", type: "Full-Time", status: "Approved" },
            { id: 4, title: "ICU Intensivist", hospital: "Max Healthcare", location: "Delhi", type: "Locum/Visiting", status: "Approved" },
            { id: 5, title: "Consultant Radiologist", hospital: "Medanta Hospital", location: "Lucknow", type: "Consultant", status: "Approved" },
            { id: 6, title: "General Physician", hospital: "Kokilaben Hospital", location: "Mumbai", type: "Resident", status: "Approved" }
        ];
        let adminAds = [
            { id: 0, institution: 'Apex Institute of Medical Sciences & Research', location: 'Jaipur & Delhi NCR', category: 'Hospitals', status: 'Featured' },
            { id: 1, institution: 'Fortis Care Super Speciality Hospital', location: 'Jaipur, Rajasthan', category: 'Hospitals', status: 'Active' },
            { id: 2, institution: 'Apollo MedCentre', location: 'Bengaluru, Karnataka', category: 'Hospitals', status: 'Active' },
            { id: 3, institution: 'Saraswati Medical College & Hospital', location: 'Lucknow, Uttar Pradesh', category: 'Medical Colleges', status: 'Active' },
            { id: 4, institution: 'National Institute of Health Sciences', location: 'Pune, Maharashtra', category: 'Medical Colleges', status: 'Active' },
            { id: 5, institution: 'MetroLab Diagnostics', location: 'Pan-India (40+ Cities)', category: 'Diagnostic & Pharma', status: 'Active' },
            { id: 6, institution: 'IndiaMed Summit 2026', location: 'New Delhi (Bharat Mandapam)', category: 'Conferences & CME', status: 'Active' }
        ];
        const adminSubscriptions = [
            { id: 'SUB-101', entity: 'Apollo Hospitals', plan: 'Enterprise / College', cycle: 'Annual', amount: '₹11,999/mo', status: 'Active' },
            { id: 'SUB-102', entity: 'Fortis Care Jaipur', plan: 'Hospital & Clinic', cycle: 'Monthly', amount: '₹4,999/mo', status: 'Active' },
            { id: 'SUB-103', entity: 'Dr. Ananya Sharma', plan: 'Pro Doctor', cycle: 'Annual', amount: '₹399/mo', status: 'Active' },
            { id: 'SUB-104', entity: 'Saraswati Medical College', plan: 'Enterprise / College', cycle: 'Monthly', amount: '₹14,999/mo', status: 'Pending Renewal' }
        ];
        const adminDirectory = [
            { id: 'DIR-1', name: 'Dr. Rajesh Verma', role: 'Cardiologist (MD, DM)', city: 'Bengaluru', verified: true },
            { id: 'DIR-2', name: 'Apollo Hospitals', role: 'Multi-Speciality Hospital', city: 'Bengaluru', verified: true },
            { id: 'DIR-3', name: 'Dr. Sneha Kulkarni', role: 'Pediatrician (MBBS, MD)', city: 'Jaipur', verified: true },
            { id: 'DIR-4', name: 'MetroLab Diagnostics', role: 'Diagnostic Partner', city: 'Delhi NCR', verified: false },
            { id: 'DIR-5', name: 'Saraswati Medical College', role: 'Medical College (NMC)', city: 'Lucknow', verified: true }
        ];

        function openAdminLoginModal() {
            document.getElementById('adminLoginError').classList.add('hidden');
            document.getElementById('adminLoginModal').classList.remove('hidden');
        }
        function closeAdminLoginModal() {
            document.getElementById('adminLoginModal').classList.add('hidden');
        }
        function fillDemoAdminCreds() {
            document.getElementById('adminEmailInput').value = 'admin@drjobhub.co.in';
            document.getElementById('adminPasswordInput').value = 'Admin@123';
            document.getElementById('adminPinInput').value = '2026';
            document.getElementById('adminLoginError').classList.add('hidden');
        }
        function toggleAdminPasswordVisibility() {
            const pwdInput = document.getElementById('adminPasswordInput');
            const eyeIcon = document.getElementById('adminPwdEyeIcon');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                eyeIcon.className = 'fa-regular fa-eye-slash';
            } else {
                pwdInput.type = 'password';
                eyeIcon.className = 'fa-regular fa-eye';
            }
        }
        function handleAdminLogin(e) {
            e.preventDefault();
            const email = document.getElementById('adminEmailInput').value.trim().toLowerCase();
            const pwd = document.getElementById('adminPasswordInput').value;
            const errBox = document.getElementById('adminLoginError');

            if (email === 'admin@drjobhub.co.in' && pwd === 'Admin@123') {
                errBox.classList.add('hidden');
                closeAdminLoginModal();
                document.getElementById('adminDashboardOverlay').classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                renderAdminActiveTab();
                showToast('Welcome back, Super Admin!', 'fa-shield-halved');
            } else {
                errBox.classList.remove('hidden');
                showToast('Invalid admin credentials', 'fa-triangle-exclamation');
            }
        }
        function logoutAdmin() {
            document.getElementById('adminDashboardOverlay').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            showToast('Logged out of Admin Portal', 'fa-right-from-bracket');
        }
        function switchAdminTab(tab, btnEl) {
            adminActiveTab = tab;
            document.querySelectorAll('.admin-nav-btn').forEach(btn => {
                btn.className = 'admin-nav-btn flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 whitespace-nowrap transition-all';
            });
            btnEl.className = 'admin-nav-btn flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-sm font-bold bg-tealbrand text-white shadow-sm whitespace-nowrap transition-all';
            renderAdminActiveTab();
        }
        function renderAdminActiveTab() {
            const container = document.getElementById('adminTabContent');
            if (!container) return;
            const q = (document.getElementById('adminQuickSearch')?.value || '').trim().toLowerCase();
            const adKpi = document.getElementById('adminKpiAds');
            if (adKpi) adKpi.textContent = adminAds.length;

            if (adminActiveTab === 'overview') {
                container.innerHTML = `
                    <div class="mb-5"><h3 class="text-xl font-extrabold text-navy">Platform Overview</h3><p class="text-xs text-slate-500 mt-0.5">Recent activity &amp; quick approval queue across DrJobHub.co.in</p></div>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        <div class="rounded-2xl bg-[#F8FAFC] border border-slate-200/80 p-4 space-y-3">
                            <div class="text-xs font-extrabold uppercase tracking-wider text-navy">Recent Platform Activity</div>
                            <div class="flex items-start gap-3 text-sm bg-white p-3 rounded-xl border border-slate-100"><i class="fa-solid fa-hospital text-tealbrand mt-1"></i><div><strong class="text-navy">Apollo Hospitals</strong> posted a new Senior Cardiologist opening in Bengaluru.</div></div>
                            <div class="flex items-start gap-3 text-sm bg-white p-3 rounded-xl border border-slate-100"><i class="fa-solid fa-bullhorn text-amber-500 mt-1"></i><div><strong class="text-navy">Apex Institute of Medical Sciences</strong> spotlight ad is live until 30 Dec 2026.</div></div>
                            <div class="flex items-start gap-3 text-sm bg-white p-3 rounded-xl border border-slate-100"><i class="fa-solid fa-crown text-aqua-deep mt-1"></i><div><strong class="text-navy">Saraswati Medical College</strong> upgraded to Enterprise / College plan.</div></div>
                        </div>
                        <div class="rounded-2xl bg-[#F8FAFC] border border-slate-200/80 p-4 space-y-3">
                            <div class="text-xs font-extrabold uppercase tracking-wider text-navy">Quick Actions</div>
                            <button type="button" onclick="switchAdminTab('jobs', document.querySelectorAll('.admin-nav-btn')[1])" class="w-full text-left flex items-center justify-between bg-white hover:border-tealbrand/40 p-3.5 rounded-xl border border-slate-200 transition-all"><span class="text-sm font-bold text-navy"><i class="fa-solid fa-briefcase-medical text-tealbrand mr-2"></i>Review ${adminJobs.length} Job Postings</span><i class="fa-solid fa-arrow-right text-slate-400"></i></button>
                            <button type="button" onclick="switchAdminTab('ads', document.querySelectorAll('.admin-nav-btn')[2])" class="w-full text-left flex items-center justify-between bg-white hover:border-tealbrand/40 p-3.5 rounded-xl border border-slate-200 transition-all"><span class="text-sm font-bold text-navy"><i class="fa-solid fa-bullhorn text-amber-500 mr-2"></i>Manage ${adminAds.length} Sponsored Ads</span><i class="fa-solid fa-arrow-right text-slate-400"></i></button>
                            <button type="button" onclick="switchAdminTab('directory', document.querySelectorAll('.admin-nav-btn')[4])" class="w-full text-left flex items-center justify-between bg-white hover:border-tealbrand/40 p-3.5 rounded-xl border border-slate-200 transition-all"><span class="text-sm font-bold text-navy"><i class="fa-solid fa-circle-check text-emerald-600 mr-2"></i>Verify Doctors &amp; Hospitals</span><i class="fa-solid fa-arrow-right text-slate-400"></i></button>
                        </div>
                    </div>`;
            } else if (adminActiveTab === 'jobs') {
                const rows = adminJobs.filter(j => !q || j.title.toLowerCase().includes(q) || j.hospital.toLowerCase().includes(q) || j.location.toLowerCase().includes(q));
                container.innerHTML = `<div class="mb-4"><h3 class="text-xl font-extrabold text-navy">Manage Jobs</h3><p class="text-xs text-slate-500">Approve, pause, or remove hospital job listings.</p></div><div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="text-[11px] uppercase text-slate-500 bg-slate-50 border-y border-slate-200"><tr><th class="px-4 py-3">Role &amp; Hospital</th><th class="px-4 py-3">Location</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Actions</th></tr></thead><tbody class="divide-y divide-slate-100">${rows.map(j => `<tr class="hover:bg-slate-50/70"><td class="px-4 py-3"><div class="font-bold text-navy">${j.title}</div><div class="text-xs text-slate-500">${j.hospital}</div></td><td class="px-4 py-3 text-xs font-semibold text-slate-600">${j.location}</td><td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg bg-aqua-soft/60 text-navy text-xs font-bold">${j.type}</span></td><td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full text-xs font-bold ${j.status === 'Approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'}">${j.status}</span></td><td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap"><button type="button" onclick="adminToggleJobStatus(${j.id})" class="px-2.5 py-1.5 rounded-lg bg-tealbrand/10 hover:bg-tealbrand hover:text-white text-tealbrand text-xs font-bold transition-colors">${j.status === 'Approved' ? 'Pause' : 'Approve'}</button><button type="button" onclick="adminDeleteJob(${j.id})" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-500 hover:text-white text-rose-600 text-xs font-bold transition-colors">Delete</button></td></tr>`).join('')}</tbody></table></div>`;
            } else if (adminActiveTab === 'ads') {
                const rows = adminAds.filter(a => !q || a.institution.toLowerCase().includes(q) || a.category.toLowerCase().includes(q));
                container.innerHTML = `<div class="mb-4"><h3 class="text-xl font-extrabold text-navy">Manage Advertisements</h3><p class="text-xs text-slate-500">Approve, feature, or remove Hospital, Medical College &amp; Diagnostic ads.</p></div><div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="text-[11px] uppercase text-slate-500 bg-slate-50 border-y border-slate-200"><tr><th class="px-4 py-3">Institution</th><th class="px-4 py-3">Category</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Actions</th></tr></thead><tbody class="divide-y divide-slate-100">${rows.map(a => `<tr class="hover:bg-slate-50/70"><td class="px-4 py-3"><div class="font-bold text-navy">${a.institution}</div><div class="text-xs text-slate-500">${a.location}</div></td><td class="px-4 py-3 text-xs font-semibold text-slate-600">${a.category}</td><td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full text-xs font-bold ${a.status === 'Featured' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700'}">${a.status}</span></td><td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap"><button type="button" onclick="adminToggleAdFeature(${a.id})" class="px-2.5 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-500 hover:text-white text-amber-700 text-xs font-bold transition-colors">${a.status === 'Featured' ? 'Standard' : 'Feature'}</button><button type="button" onclick="adminDeleteAd(${a.id})" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-500 hover:text-white text-rose-600 text-xs font-bold transition-colors">Remove</button></td></tr>`).join('')}</tbody></table></div>`;
            } else if (adminActiveTab === 'subscriptions') {
                container.innerHTML = `<div class="mb-4"><h3 class="text-xl font-extrabold text-navy">Active Subscriptions</h3><p class="text-xs text-slate-500">Overview of active Hospital, College &amp; Doctor subscription plans.</p></div><div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="text-[11px] uppercase text-slate-500 bg-slate-50 border-y border-slate-200"><tr><th class="px-4 py-3">ID</th><th class="px-4 py-3">Subscriber</th><th class="px-4 py-3">Plan</th><th class="px-4 py-3">Billing</th><th class="px-4 py-3">Status</th></tr></thead><tbody class="divide-y divide-slate-100">${adminSubscriptions.map(s => `<tr class="hover:bg-slate-50/70"><td class="px-4 py-3 font-mono text-xs font-bold text-slate-500">${s.id}</td><td class="px-4 py-3 font-bold text-navy">${s.entity}</td><td class="px-4 py-3 text-xs font-semibold text-tealbrand">${s.plan}</td><td class="px-4 py-3 text-xs text-slate-600">${s.cycle} &bull; <strong class="text-navy">${s.amount}</strong></td><td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full text-xs font-bold ${s.status === 'Active' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'}">${s.status}</span></td></tr>`).join('')}</tbody></table></div>`;
            } else if (adminActiveTab === 'directory') {
                container.innerHTML = `<div class="mb-4"><h3 class="text-xl font-extrabold text-navy">Doctors &amp; Hospitals Directory</h3><p class="text-xs text-slate-500">Toggle KYC verification status for registered doctors and institutions.</p></div><div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="text-[11px] uppercase text-slate-500 bg-slate-50 border-y border-slate-200"><tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Role / Type</th><th class="px-4 py-3">City</th><th class="px-4 py-3 text-right">Verified Status</th></tr></thead><tbody class="divide-y divide-slate-100">${adminDirectory.map(d => `<tr class="hover:bg-slate-50/70"><td class="px-4 py-3 font-bold text-navy">${d.name}</td><td class="px-4 py-3 text-xs font-semibold text-slate-600">${d.role}</td><td class="px-4 py-3 text-xs text-slate-600">${d.city}</td><td class="px-4 py-3 text-right"><button type="button" onclick="adminToggleVerify('${d.id}')" class="px-3 py-1 rounded-full text-xs font-bold transition-all ${d.verified ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-tealbrand hover:text-white'}"><i class="fa-solid ${d.verified ? 'fa-circle-check' : 'fa-clock'} mr-1"></i>${d.verified ? 'Verified' : 'Mark Verified'}</button></td></tr>`).join('')}</tbody></table></div>`;
            }
        }
        function adminToggleJobStatus(jobId) { const job = adminJobs.find(j => j.id === jobId); if (!job) return; job.status = job.status === 'Approved' ? 'Paused' : 'Approved'; renderAdminActiveTab(); showToast(`Job "${job.title}" marked as ${job.status}`); }
        function adminDeleteJob(jobId) { adminJobs = adminJobs.filter(j => j.id !== jobId); renderAdminActiveTab(); showToast('Job listing removed', 'fa-trash'); }
        function adminToggleAdFeature(adId) { const ad = adminAds.find(a => a.id === adId); if (!ad) return; ad.status = ad.status === 'Featured' ? 'Active' : 'Featured'; renderAdminActiveTab(); showToast(`Ad status updated to ${ad.status}`); }
        function adminDeleteAd(adId) { adminAds = adminAds.filter(a => a.id !== adId); renderAdminActiveTab(); showToast('Advertisement removed', 'fa-trash'); }
        function adminToggleVerify(dirId) { const entry = adminDirectory.find(d => d.id === dirId); if (!entry) return; entry.verified = !entry.verified; renderAdminActiveTab(); showToast(`${entry.name} is now ${entry.verified ? 'Verified' : 'Unverified'}`); }
    </script>
    @stack('scripts')
</body>
</html>
