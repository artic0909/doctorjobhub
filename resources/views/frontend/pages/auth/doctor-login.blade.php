@extends('frontend.layouts.app')

@section('title', 'Doctor Login | DrJobHub')
@section('meta_description', 'Sign in to your DrJobHub doctor account using Mobile OTP or Email & Password to manage your CV and track hospital job applications.')

@section('content')
    <section class="mx-auto max-w-[500px] px-4 py-12 sm:px-6">
        <div class="hero-animate rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_12px_32px_rgba(15,45,89,0.08)] sm:p-8">
            <div class="flex items-center justify-between">
                <span class="rounded-md bg-[#e8f7ef] px-2.5 py-1 text-xs font-bold text-[#0e8a4e]">Doctor Portal</span>
                <a href="{{ route('hospital.login') }}" class="text-xs font-semibold text-[#0b5ed7] hover:underline">Hospital Login &rarr;</a>
            </div>
            <h1 class="mt-3 text-2xl font-extrabold text-[#0f2d59]">Doctor Sign In</h1>
            <p class="mt-1 text-sm text-[#4a6385]">Access your medical profile, saved jobs, and application status.</p>

            <form action="{{ Route::has('login') ? route('login') : '#' }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="doc-login-id" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Mobile Number or Email</label>
                    <input id="doc-login-id" type="text" name="email" required placeholder="+91 98XXXXXXXX or doctor@example.com"
                           class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm text-[#0f2d59] focus:border-[#0e8a4e] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <div class="mb-1 flex items-center justify-between">
                        <label for="doc-login-pass" class="text-xs font-bold text-[#1e3a5f]">Password or OTP</label>
                        <a href="{{ route('portal.forgot-password') }}" class="text-xs font-semibold text-[#0b5ed7] hover:underline">Forgot password?</a>
                    </div>
                    <input id="doc-login-pass" type="password" name="password" required placeholder="Enter password"
                           class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm text-[#0f2d59] focus:border-[#0e8a4e] focus:bg-white focus:outline-none">
                </div>

                <button type="submit" class="h-11 w-full rounded-lg bg-gradient-to-r from-[#0e8a4e] to-[#0a6e3d] text-sm font-bold text-white shadow-sm transition hover:scale-[1.01]">
                    Login as Doctor &rarr;
                </button>
            </form>

            <p class="mt-6 border-t border-[#e6eff8] pt-4 text-center text-sm text-[#4a6385]">
                New to DrJobHub?
                <button type="button" onclick="openAuthModal('register', 'doctor')" class="font-bold text-[#0e8a4e] hover:underline">Create Doctor Profile</button>
            </p>
        </div>
    </section>
@endsection
