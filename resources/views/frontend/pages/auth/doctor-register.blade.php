@extends('frontend.layouts.app')

@section('title', 'Doctor Registration | DrJobHub – Free Profile & PDF CV Upload')
@section('meta_description', 'Register as a doctor on DrJobHub with Mobile OTP, select your medical qualification and speciality, upload your PDF CV, and apply to verified hospitals.')

@section('content')
    <section class="mx-auto max-w-[680px] px-4 py-12 sm:px-6">
        <div class="hero-animate rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-[0_12px_32px_rgba(15,45,89,0.08)] sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="rounded-md bg-[#e8f7ef] px-2.5 py-1 text-xs font-bold text-[#0e8a4e]">Doctor Registration (Free)</span>
                <a href="{{ route('hospital.register') }}" class="text-xs font-semibold text-[#0b5ed7] hover:underline">Represent a Hospital? &rarr;</a>
            </div>
            <h1 class="mt-3 text-2xl font-extrabold text-[#0f2d59] sm:text-3xl">Create Your Doctor Profile</h1>
            <p class="mt-1 text-sm text-[#4a6385]">Mobile OTP verification, qualification selection, and PDF CV upload.</p>

            <form action="{{ Route::has('register') ? route('register') : '#' }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="dr-name" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Full Name (with Dr.)</label>
                        <input id="dr-name" type="text" name="name" required placeholder="Dr. Ananya Sharma" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0e8a4e] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="dr-mobile" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Mobile Number (OTP)</label>
                        <input id="dr-mobile" type="tel" name="phone" required placeholder="+91 98XXXXXXXX" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0e8a4e] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="dr-email" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Email Address</label>
                        <input id="dr-email" type="email" name="email" required placeholder="doctor@example.com" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0e8a4e] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="dr-qual" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Highest Qualification</label>
                        <select id="dr-qual" name="qualification" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm focus:border-[#0e8a4e] focus:bg-white focus:outline-none">
                            <option value="mbbs">MBBS</option>
                            <option value="md">MD</option>
                            <option value="ms">MS</option>
                            <option value="dnb">DNB</option>
                            <option value="dm">DM / MCh</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="dr-spec" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Medical Speciality</label>
                        <select id="dr-spec" name="speciality" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm focus:border-[#0e8a4e] focus:bg-white focus:outline-none">
                            <option>General Medicine</option>
                            <option>Cardiology</option>
                            <option>General Surgery</option>
                            <option>Orthopaedics</option>
                            <option>Gynaecology</option>
                            <option>Radiology</option>
                            <option>Paediatrics</option>
                            <option>Neurology</option>
                        </select>
                    </div>
                    <div>
                        <label for="dr-cv" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Upload CV (PDF Format)</label>
                        <input id="dr-cv" type="file" name="cv" accept="application/pdf" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 py-2 text-xs text-[#4a6385]">
                    </div>
                </div>

                <div>
                    <label for="dr-pass" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Create Password</label>
                    <input id="dr-pass" type="password" name="password" required placeholder="Minimum 8 characters" class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0e8a4e] focus:bg-white focus:outline-none">
                </div>

                <button type="submit" class="h-11 w-full rounded-lg bg-gradient-to-r from-[#0e8a4e] to-[#0a6e3d] text-sm font-bold text-white shadow-sm transition hover:scale-[1.01]">
                    Register as Doctor &amp; Verify OTP &rarr;
                </button>
            </form>

            <p class="mt-6 border-t border-[#e6eff8] pt-4 text-center text-sm text-[#4a6385]">
                Already registered?
                <a href="{{ route('doctor.login') }}" class="font-bold text-[#0e8a4e] hover:underline">Doctor Login</a>
            </p>
        </div>
    </section>
@endsection
