@extends('frontend.layouts.app')

@section('title', 'Hospital Directory & Advertisements | DrJobHub')
@section('meta_description', 'Explore KYC-verified hospitals, clinics, and multi-speciality healthcare centres hiring doctors across India on DrJobHub.')

@section('content')
    <section class="border-b border-[#d7e5f5] bg-gradient-to-r from-[#eaf3fc] via-[#f5f9ff] to-[#eef6fd] py-10">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="hero-animate text-xs font-bold uppercase tracking-wider text-[#0b5ed7]">Verified Healthcare Employers</p>
                    <h1 class="hero-animate-delay-1 mt-2 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-4xl">Hospital Directory</h1>
                    <p class="hero-animate-delay-2 mt-2 max-w-2xl text-sm text-[#4a6385]">Browse accredited hospitals and promote your medical facility to doctors nationwide.</p>
                </div>
                <button type="button" onclick="openAuthModal('register', 'hospital')" class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#0b5ed7] px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#084298]">
                    Register &amp; Advertise Hospital &rarr;
                </button>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1280px] px-4 py-10 sm:px-6 lg:px-8">
        @php
            $hospitals = [
                ['name' => 'Apollo Multispeciality Hospital', 'city' => 'Mumbai, Maharashtra', 'type' => 'NABH Accredited • 500+ Beds', 'depts' => 'Cardiology, ICU, General Surgery', 'jobs' => '12 Open Roles', 'featured' => true],
                ['name' => 'City Care Super Speciality Hospital', 'city' => 'New Delhi, Delhi NCR', 'type' => 'Multi-Speciality • 350+ Beds', 'depts' => 'Paediatrics, OB-GYN, Radiology', 'jobs' => '8 Open Roles', 'featured' => true],
                ['name' => 'Medanta Care Centre', 'city' => 'Bengaluru, Karnataka', 'type' => 'Tertiary Care • 400+ Beds', 'depts' => 'Emergency Medicine, Neurology', 'jobs' => '15 Open Roles', 'featured' => true],
                ['name' => 'Sunrise Diagnostics & Hospital', 'city' => 'Kolkata, West Bengal', 'type' => 'NABH Accredited • 220+ Beds', 'depts' => 'Radiology, Orthopaedics, Medicine', 'jobs' => '6 Open Roles', 'featured' => false],
                ['name' => 'Apex Trauma & Ortho Hospital', 'city' => 'Pune, Maharashtra', 'type' => 'Speciality Care • 180+ Beds', 'depts' => 'Orthopaedics, Trauma, Anaesthesia', 'jobs' => '4 Open Roles', 'featured' => false],
                ['name' => 'Lotus Mother & Child Care', 'city' => 'Hyderabad, Telangana', 'type' => 'Maternity & NICU • 150+ Beds', 'depts' => 'Gynaecology, Paediatrics', 'jobs' => '5 Open Roles', 'featured' => false],
            ];
        @endphp

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($hospitals as $hosp)
                <article class="reveal-section flex flex-col justify-between rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs transition-all duration-300 hover:-translate-y-1 hover:border-[#0b5ed7]/40 hover:shadow-[0_14px_30px_rgba(11,94,215,0.1)]">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-md bg-[#e8f7ef] px-2.5 py-0.5 text-[11px] font-bold text-[#0e8a4e]">&#10003; KYC Verified</span>
                            @if ($hosp['featured'])
                                <span class="rounded-md bg-[#e8f3fd] px-2.5 py-0.5 text-[11px] font-bold text-[#0b5ed7]">Featured Ad</span>
                            @endif
                        </div>
                        <h2 class="mt-3 text-lg font-extrabold text-[#0f2d59]">{{ $hosp['name'] }}</h2>
                        <p class="mt-1 text-sm font-semibold text-[#4a6385]">{{ $hosp['city'] }}</p>
                        <p class="mt-1 text-xs text-[#647b99]">{{ $hosp['type'] }}</p>
                        <p class="mt-3 rounded-lg bg-[#f4f8fd] px-3 py-2 text-xs font-semibold text-[#1e3a5f]">
                            Departments: {{ $hosp['depts'] }}
                        </p>
                    </div>
                    <div class="mt-5 flex items-center justify-between border-t border-[#e6eff8] pt-3.5">
                        <span class="text-xs font-bold text-[#0b5ed7]">{{ $hosp['jobs'] }}</span>
                        <a href="{{ route('jobs.index') }}" class="rounded-lg border border-[#0b5ed7] px-4 py-1.5 text-xs font-bold text-[#0b5ed7] transition hover:bg-[#0b5ed7] hover:text-white">
                            View Vacancies &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
