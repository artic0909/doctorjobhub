<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- Primary SEO Meta Tags --}}
    <title>@yield('title', 'DrJobHub – Connecting Doctors with Hospitals | Healthcare Recruitment Platform')</title>
    <meta name="description" content="@yield('meta_description', 'DrJobHub is India\'s trusted healthcare recruitment platform connecting qualified doctors with verified hospitals. Search medical jobs by speciality, state, city, qualification, and experience.')">
    <meta name="keywords" content="@yield('meta_keywords', 'doctor jobs India, hospital recruitment, medical vacancies, healthcare jobs, MBBS jobs, MD DNB vacancies, cardiology jobs, hospital hiring platform, DrJobHub')">
    <meta name="author" content="DrJobHub">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="theme-color" content="#0b5ed7">

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_IN">
    <meta property="og:site_name" content="DrJobHub">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('og_title', 'DrJobHub – Connecting Doctors with Hospitals')">
    <meta property="og:description" content="@yield('og_description', 'Discover verified medical career opportunities or hire qualified doctors faster on DrJobHub — India\'s dedicated healthcare recruitment platform.')">
    <meta property="og:image" content="@yield('og_image', asset('images/hero-bg.jpg'))">
    <meta property="og:image:alt" content="DrJobHub – Healthcare Recruitment Platform connecting doctors with hospitals">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'DrJobHub – Connecting Doctors with Hospitals')">
    <meta name="twitter:description" content="@yield('og_description', 'Discover verified medical career opportunities or hire qualified doctors faster on DrJobHub.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/hero-bg.jpg'))">

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('icon.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('icon.png') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Structured Data (JSON-LD) --}}
    @stack('structured_data')
    @stack('styles')
</head>
<body class="overflow-x-hidden bg-[#f4f8fd] text-[#0f2d59] font-sans antialiased selection:bg-[#0b5ed7]/15 selection:text-[#0b5ed7]">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-[#0b5ed7] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg">
        Skip to main content
    </a>

    @include('frontend.includes.header')

    <main id="main-content" class="min-h-[60vh]">
        @yield('content')
    </main>

    @include('frontend.includes.footer')

    <script>
        (function () {
            const mobileBtn = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const openIcon = document.getElementById('mobile-icon-open');
            const closeIcon = document.getElementById('mobile-icon-close');

            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', function () {
                    const isOpen = !mobileMenu.classList.contains('hidden');
                    mobileMenu.classList.toggle('hidden', isOpen);
                    openIcon?.classList.toggle('hidden', !isOpen);
                    closeIcon?.classList.toggle('hidden', isOpen);
                    mobileBtn.setAttribute('aria-expanded', String(!isOpen));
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

            // Smooth scroll reveal observer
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

                revealEls.forEach(function (el) {
                    observer.observe(el);
                });
            } else {
                revealEls.forEach(function (el) {
                    el.classList.add('is-visible');
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
