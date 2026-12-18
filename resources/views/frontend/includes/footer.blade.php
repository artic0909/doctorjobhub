<footer id="contact-footer" role="contentinfo" class="border-t border-slate-200 bg-[#0b172a] text-slate-300">
    <div class="mx-auto max-w-[1200px] px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-6">
            {{-- Brand & Contact Column --}}
            <div class="lg:col-span-2">
                <a href="{{ route('home') }}" class="inline-flex rounded-lg bg-white p-2.5 shadow-xs" aria-label="DrJobHub Home">
                    <img src="{{ asset('logo.png') }}"
                         alt="DrJobHub.co.in – Healthcare Recruitment Platform"
                         class="h-16 w-auto object-contain sm:h-[70px]"
                         width="220" height="70" loading="lazy">
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-400">
                    DrJobHub.co.in is India’s dedicated healthcare recruitment platform connecting KYC-verified doctors with accredited hospitals for medical jobs, CV search, and transparent hiring.
                </p>
                <div class="mt-4 space-y-1.5 text-sm text-slate-300">
                    <p>
                        <span class="text-slate-500">Email:</span>
                        <a href="mailto:admin@drjobhub.com" class="font-medium text-sky-400 hover:text-sky-300 hover:underline">admin@drjobhub.com</a>
                    </p>
                    <p class="text-xs text-slate-500">Pan-India Medical &amp; Hospital Job Network</p>
                </div>
            </div>

            {{-- For Doctors --}}
            <nav aria-label="For Doctors links">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-white">For Doctors</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}" class="hover:text-white transition-colors">Doctor Registration</a></li>
                    <li><a href="{{ Route::has('login') ? route('login') : '#register-doctor' }}" class="hover:text-white transition-colors">Doctor Login</a></li>
                    <li><a href="#job-search" class="hover:text-white transition-colors">Find Hospital Jobs</a></li>
                    <li><a href="#latest-vacancies" class="hover:text-white transition-colors">Latest Vacancies</a></li>
                    <li><a href="#job-alerts" class="hover:text-white transition-colors">Job Alerts (Email/SMS)</a></li>
                    <li><a href="#dashboards" class="hover:text-white transition-colors">CV Builder &amp; Upload</a></li>
                </ul>
            </nav>

            {{-- For Hospitals --}}
            <nav aria-label="For Hospitals links">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-white">For Hospitals</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="hover:text-white transition-colors">Hospital Registration</a></li>
                    <li><a href="{{ Route::has('login') ? route('login') : '#register-hospital' }}" class="hover:text-white transition-colors">Hospital Login</a></li>
                    <li><a href="#find-doctors" class="hover:text-white transition-colors">Find Doctors</a></li>
                    <li><a href="#featured-hospitals" class="hover:text-white transition-colors">Hospital Directory</a></li>
                    <li><a href="#pricing-plans" class="hover:text-white transition-colors">Subscription Plans</a></li>
                    <li><a href="#featured-hospitals" class="hover:text-white transition-colors">Advertise Hospital</a></li>
                </ul>
            </nav>

            {{-- Jobs by Location --}}
            <nav aria-label="Jobs by Location">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-white">Jobs by City</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ route('home', ['location' => 'mumbai']) }}#latest-vacancies" class="hover:text-white transition-colors">Doctor Jobs in Mumbai</a></li>
                    <li><a href="{{ route('home', ['location' => 'delhi-ncr']) }}#latest-vacancies" class="hover:text-white transition-colors">Doctor Jobs in Delhi NCR</a></li>
                    <li><a href="{{ route('home', ['location' => 'bengaluru']) }}#latest-vacancies" class="hover:text-white transition-colors">Doctor Jobs in Bengaluru</a></li>
                    <li><a href="{{ route('home', ['location' => 'kolkata']) }}#latest-vacancies" class="hover:text-white transition-colors">Doctor Jobs in Kolkata</a></li>
                    <li><a href="{{ route('home', ['location' => 'hyderabad']) }}#latest-vacancies" class="hover:text-white transition-colors">Doctor Jobs in Hyderabad</a></li>
                    <li><a href="{{ route('home', ['location' => 'chennai']) }}#latest-vacancies" class="hover:text-white transition-colors">Doctor Jobs in Chennai</a></li>
                </ul>
            </nav>

            {{-- Company & Legal --}}
            <nav aria-label="Company and Legal links">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-white">Company &amp; Legal</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li><a href="#verification" class="hover:text-white transition-colors">About Us &amp; Trust</a></li>
                    <li><a href="#contact-footer" class="hover:text-white transition-colors">Contact Us</a></li>
                    <li><a href="#faq" class="hover:text-white transition-colors">FAQ</a></li>
                    <li><a href="#pricing-plans" class="hover:text-white transition-colors">Credits &amp; Billing</a></li>
                    <li><a href="{{ url('/privacy-policy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="{{ url('/terms-and-conditions') }}" class="hover:text-white transition-colors">Terms &amp; Conditions</a></li>
                </ul>
            </nav>
        </div>

        {{-- SEO Specialities Bar --}}
        <div class="mt-10 border-t border-slate-800 pt-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Popular Medical Job Categories</p>
            <div class="mt-2.5 flex flex-wrap gap-x-4 gap-y-1.5 text-xs text-slate-500">
                @foreach (['Cardiology Jobs', 'Paediatrics Jobs', 'Radiology Jobs', 'General Medicine Jobs', 'General Surgery Jobs', 'Orthopaedics Jobs', 'Gynaecology Jobs', 'Neurology Jobs', 'Emergency Medicine Jobs', 'Anaesthesiology Jobs', 'MBBS Doctor Jobs', 'MD / DNB Vacancies'] as $seoLink)
                    <a href="{{ route('home', ['speciality' => \Illuminate\Support\Str::slug(str_replace(' Jobs', '', $seoLink))]) }}#latest-vacancies" class="hover:text-slate-300 transition-colors">{{ $seoLink }}</a>
                @endforeach
            </div>
        </div>

        <div class="mt-8 flex flex-col items-center justify-between gap-2 border-t border-slate-800 pt-6 text-xs text-slate-500 sm:flex-row">
            <p>&copy; {{ date('Y') }} DrJobHub.co.in. All rights reserved.</p>
            <p>
                <a href="{{ url('/privacy-policy') }}" class="hover:text-slate-300">Privacy</a>
                <span class="mx-2">&bull;</span>
                <a href="{{ url('/terms-and-conditions') }}" class="hover:text-slate-300">Terms</a>
                <span class="mx-2">&bull;</span>
                <a href="mailto:admin@drjobhub.com" class="hover:text-slate-300">Support</a>
            </p>
        </div>
    </div>
</footer>
