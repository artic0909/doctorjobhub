<footer id="contact-footer" class="mt-10 border-t border-[#d7e5f5] bg-[#0b2347] text-slate-200">
    <div class="mx-auto max-w-[1280px] px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Brand Info --}}
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20">
                        <svg class="h-6 w-6" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M20 35C20 35 6 26.2 6 15.2C6 10.1 9.9 6 14.8 6C17.6 6 20 7.4 20 7.4C20 7.4 22.4 6 25.2 6C30.1 6 34 10.1 34 15.2C34 26.2 20 35 20 35Z" stroke="#60a5fa" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14.5 14.5V19.5C14.5 22.3 16.7 24.5 19.5 24.5C22.3 24.5 24.5 22.3 24.5 19.5V16.5" stroke="#34d399" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="24.5" cy="14.5" r="2.2" fill="#34d399"/>
                        </svg>
                    </span>
                    <span class="text-xl font-extrabold tracking-tight text-white">DrJobHub</span>
                </a>
                <p class="text-sm leading-relaxed text-slate-300">
                    India’s dedicated healthcare recruitment platform connecting qualified doctors with verified hospitals for a healthier future.
                </p>
                <div class="pt-1 text-sm text-slate-300">
                    <a href="mailto:admin@drjobhub.com" class="inline-flex items-center gap-2 font-medium text-sky-300 hover:text-white transition-colors">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        admin@drjobhub.com
                    </a>
                </div>
            </div>

            {{-- For Doctors --}}
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">For Doctors</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-300">
                    <li><a href="#job-search" class="hover:text-white transition-colors">Search Hospital Jobs</a></li>
                    <li><a href="#specialities" class="hover:text-white transition-colors">Jobs by Speciality</a></li>
                    <li><a href="#job-search" class="hover:text-white transition-colors">Jobs by State &amp; City</a></li>
                    <li><a href="{{ Route::has('register') ? route('register', ['role' => 'doctor']) : '#register-doctor' }}" class="hover:text-white transition-colors">Doctor Registration &amp; CV Upload</a></li>
                    <li><a href="#latest-vacancies" class="hover:text-white transition-colors">Latest Vacancies</a></li>
                </ul>
            </div>

            {{-- For Hospitals --}}
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">For Hospitals</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-300">
                    <li><a href="{{ Route::has('register') ? route('register', ['role' => 'hospital']) : '#register-hospital' }}" class="hover:text-white transition-colors">Hospital Registration &amp; KYC</a></li>
                    <li><a href="#for-hospitals" class="hover:text-white transition-colors">Post a Medical Vacancy</a></li>
                    <li><a href="#for-hospitals" class="hover:text-white transition-colors">Find Qualified Doctors</a></li>
                    <li><a href="#why-choose" class="hover:text-white transition-colors">Hospital Directory</a></li>
                    <li><a href="#why-choose" class="hover:text-white transition-colors">Subscription Plans &amp; Credits</a></li>
                </ul>
            </div>

            {{-- Quick Links & Legal --}}
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Company &amp; Legal</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-300">
                    <li><a href="#why-choose" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="#contact-footer" class="hover:text-white transition-colors">Contact Us</a></li>
                    <li><a href="#how-it-works" class="hover:text-white transition-colors">How DrJobHub Works</a></li>
                    <li><a href="{{ url('/privacy-policy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="{{ url('/terms-and-conditions') }}" class="hover:text-white transition-colors">Terms &amp; Conditions</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-slate-400 sm:flex-row">
            <p>&copy; {{ date('Y') }} DrJobHub.co.in. All rights reserved.</p>
            <p>Verified Doctors &bull; Verified Hospitals &bull; Better Healthcare Together</p>
        </div>
    </div>
</footer>
