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
    </script>
    @stack('scripts')
</body>
</html>
