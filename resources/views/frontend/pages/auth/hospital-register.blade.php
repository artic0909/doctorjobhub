@extends('frontend.layouts.app')

@section('title', 'Hospital Registration | DrJobHub – Post Vacancies & Unlock 1 Free CV')
@section('meta_description', 'Register your hospital on DrJobHub, complete KYC verification, post medical vacancies, and get 1 free doctor CV/contact unlock.')

@section('content')
    <section class="mx-auto max-w-[680px] px-4 py-12 sm:px-6">
        <div class="hero-animate rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_12px_32px_rgba(15,45,89,0.08)] sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="rounded-md bg-[#e8f3fd] px-2.5 py-1 text-xs font-bold text-[#0b5ed7]">Hospital Registration • 1 Free CV Unlock</span>
                <a href="{{ route('doctor.register') }}" class="text-xs font-semibold text-[#0e8a4e] hover:underline">Are you a Doctor? &rarr;</a>
            </div>
            <h1 class="mt-3 text-2xl font-extrabold text-[#0f2d59] sm:text-3xl">Register Your Hospital</h1>
            <p class="mt-1 text-sm text-[#4a6385]">Complete onboarding &amp; KYC verification to start posting vacancies.</p>

            <form action="{{ Route::has('register') ? route('register') : '#' }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="h-name" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Hospital / Clinic Name</label>
                        <input id="h-name" type="text" name="name" required placeholder="Apollo Multispeciality Hospital" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="h-reg" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Registration / KYC ID</label>
                        <input id="h-reg" type="text" name="kyc_number" required placeholder="Clinical Est. / NABH No." class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="h-email" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Official Email</label>
                        <input id="h-email" type="email" name="email" required placeholder="hr@hospital.com" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="h-phone" class="mb-1 block text-xs font-bold text-[#1e3a5f]">HR Contact Number</label>
                        <input id="h-phone" type="tel" name="phone" required placeholder="+91 98XXXXXXXX" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="h-state" class="mb-1 block text-xs font-bold text-[#1e3a5f]">State</label>
                        <input id="h-state" type="text" name="state" required placeholder="e.g. Maharashtra" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="h-city" class="mb-1 block text-xs font-bold text-[#1e3a5f]">City</label>
                        <input id="h-city" type="text" name="city" required placeholder="e.g. Mumbai" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="h-pass" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Create Password</label>
                    <input id="h-pass" type="password" name="password" required placeholder="Minimum 8 characters" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                </div>

                <button type="submit" class="h-11 w-full rounded-lg bg-gradient-to-r from-[#0b5ed7] to-[#084298] text-sm font-bold text-white shadow-sm transition hover:scale-[1.01]">
                    Register Hospital &amp; Submit KYC &rarr;
                </button>
            </form>

            <p class="mt-6 border-t border-[#e6eff8] pt-4 text-center text-sm text-[#4a6385]">
                Already registered?
                <a href="{{ route('hospital.login') }}" class="font-bold text-[#0b5ed7] hover:underline">Hospital Login</a>
            </p>
        </div>
    </section>
@endsection
