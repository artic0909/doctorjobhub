@extends('frontend.layouts.app')

@section('title', 'Hospital Login | DrJobHub Recruitment Dashboard')
@section('meta_description', 'Login to your DrJobHub hospital account to post medical vacancies, search doctor CVs, shortlist candidates, and manage recruitment credits.')

@section('content')
    <section class="mx-auto max-w-[500px] px-4 py-12 sm:px-6">
        <div class="hero-animate rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_12px_32px_rgba(15,45,89,0.08)] sm:p-8">
            <div class="flex items-center justify-between">
                <span class="rounded-md bg-[#e8f3fd] px-2.5 py-1 text-xs font-bold text-[#0b5ed7]">Hospital Portal</span>
                <a href="{{ route('doctor.login') }}" class="text-xs font-semibold text-[#0e8a4e] hover:underline">Doctor Login &rarr;</a>
            </div>
            <h1 class="mt-3 text-2xl font-extrabold text-[#0f2d59]">Hospital Sign In</h1>
            <p class="mt-1 text-sm text-[#4a6385]">Manage job vacancies, doctor CVs, and recruitment credits.</p>

            <form action="{{ Route::has('login') ? route('login') : '#' }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="hosp-email" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Official Hospital Email</label>
                    <input id="hosp-email" type="email" name="email" required placeholder="hr@hospital.com"
                           class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm text-[#0f2d59] focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <div class="mb-1 flex items-center justify-between">
                        <label for="hosp-pass" class="text-xs font-bold text-[#1e3a5f]">Password</label>
                        <a href="{{ route('portal.forgot-password') }}" class="text-xs font-semibold text-[#0b5ed7] hover:underline">Forgot password?</a>
                    </div>
                    <input id="hosp-pass" type="password" name="password" required placeholder="Enter password"
                           class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm text-[#0f2d59] focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                </div>

                <button type="submit" class="h-11 w-full rounded-lg bg-gradient-to-r from-[#0b5ed7] to-[#084298] text-sm font-bold text-white shadow-sm transition hover:scale-[1.01]">
                    Login as Hospital &rarr;
                </button>
            </form>

            <p class="mt-6 border-t border-[#e6eff8] pt-4 text-center text-sm text-[#4a6385]">
                New hospital partner?
                <button type="button" onclick="openAuthModal('register', 'hospital')" class="font-bold text-[#0b5ed7] hover:underline">Register Hospital (1 Free CV Unlock)</button>
            </p>
        </div>
    </section>
@endsection
