@extends('frontend.layouts.app')

@section('title', 'Forgot Password | DrJobHub Account Recovery')
@section('meta_description', 'Reset your DrJobHub doctor or hospital account password using your registered email address or mobile number.')

@section('content')
    <section class="mx-auto max-w-[480px] px-4 py-14 sm:px-6">
        <div class="hero-animate rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_12px_32px_rgba(15,45,89,0.08)] sm:p-8">
            <span class="rounded-md bg-[#eef5fc] px-2.5 py-1 text-xs font-bold text-[#0b5ed7]">Account Recovery</span>
            <h1 class="mt-3 text-2xl font-extrabold text-[#0f2d59]">Forgot Password?</h1>
            <p class="mt-1.5 text-sm text-[#4a6385]">Enter your registered email or mobile number and we will send a password reset link or OTP.</p>

            <form action="{{ Route::has('password.email') ? route('password.email') : '#' }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="fp-email" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Email Address or Mobile Number</label>
                    <input id="fp-email" type="text" name="email" required placeholder="you@example.com or +91 98XXXXXXXX"
                           class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm text-[#0f2d59] focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                </div>

                <button type="submit" class="h-11 w-full rounded-lg bg-gradient-to-r from-[#0b5ed7] to-[#084298] text-sm font-bold text-white shadow-sm transition hover:scale-[1.01]">
                    Send Reset Link / OTP &rarr;
                </button>
            </form>

            <div class="mt-6 flex items-center justify-between border-t border-[#e6eff8] pt-4 text-xs font-semibold">
                <a href="{{ route('doctor.login') }}" class="text-[#0e8a4e] hover:underline">&larr; Doctor Login</a>
                <a href="{{ route('hospital.login') }}" class="text-[#0b5ed7] hover:underline">Hospital Login &rarr;</a>
            </div>
        </div>
    </section>
@endsection
