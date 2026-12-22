<footer id="footer" role="contentinfo" class="bg-navy text-slate-300 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-white/10">
            {{-- Brand Col --}}
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="inline-block bg-white rounded-2xl px-4 py-2.5 shadow-md" aria-label="DrJobHub Home">
                    <img src="{{ asset('logo.png') }}" alt="DrJobHub.co.in Logo" class="h-11 w-auto object-contain mix-blend-multiply" loading="lazy">
                </a>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Connecting Doctors with Hospitals. Creating Better Healthcare Opportunities across India through verified and transparent recruitment.
                </p>
                <div class="flex gap-3 pt-1">
                    <a href="#" aria-label="LinkedIn" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-tealbrand flex items-center justify-center text-white transition-colors"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" aria-label="X Twitter" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-tealbrand flex items-center justify-center text-white transition-colors"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-tealbrand flex items-center justify-center text-white transition-colors"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>

            {{-- Quick Links --}}
            <nav aria-label="Quick Links">
                <h4 class="text-white font-bold text-base mb-4">Quick Links</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-aqua-mid transition-colors">Home</a></li>
                    <li><a href="{{ route('jobs.index') }}" class="hover:text-aqua-mid transition-colors">Find Jobs</a></li>
                    <li><a href="{{ route('doctors.index') }}" class="hover:text-aqua-mid transition-colors">Find Doctors</a></li>
                    <li><a href="{{ route('hospitals.index') }}" class="hover:text-aqua-mid transition-colors">Hospital Directory</a></li>
                    <li><a href="{{ route('plans.index') }}" class="hover:text-aqua-mid transition-colors">Subscription Plans</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-aqua-mid transition-colors">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-aqua-mid transition-colors">Contact Us</a></li>
                </ul>
            </nav>

            {{-- Top Specialties --}}
            <nav aria-label="Top Specialties">
                <h4 class="text-white font-bold text-base mb-4">Top Specialties</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('jobs.index', ['speciality' => 'cardiology']) }}" class="hover:text-aqua-mid transition-colors">Cardiology Jobs</a></li>
                    <li><a href="{{ route('jobs.index', ['speciality' => 'orthopaedics']) }}" class="hover:text-aqua-mid transition-colors">Orthopedic Surgeons</a></li>
                    <li><a href="{{ route('jobs.index', ['speciality' => 'paediatrics']) }}" class="hover:text-aqua-mid transition-colors">Pediatric Consultants</a></li>
                    <li><a href="{{ route('jobs.index', ['speciality' => 'radiology']) }}" class="hover:text-aqua-mid transition-colors">Radiology Specialists</a></li>
                    <li><a href="{{ route('jobs.index', ['speciality' => 'general-medicine']) }}" class="hover:text-aqua-mid transition-colors">General Medicine Jobs</a></li>
                </ul>
            </nav>

            {{-- Contact Info --}}
            <div>
                <h4 class="text-white font-bold text-base mb-4">Contact Us</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-aqua-mid"></i>
                        <a href="mailto:admin@drjobhub.com" class="hover:text-white transition-colors">admin@drjobhub.com</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-location-dot text-aqua-mid"></i>
                        <span>Jaipur, Rajasthan, India</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-clock text-aqua-mid"></i>
                        <span>Mon – Sat, 9:00 AM – 7:00 PM IST</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <p>&copy; {{ date('Y') }} DrJobHub.co.in. All rights reserved.</p>
            <div class="flex gap-5">
                <a href="{{ route('privacy') }}" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="hover:text-white transition-colors">Terms &amp; Conditions</a>
            </div>
        </div>
    </div>
</footer>
