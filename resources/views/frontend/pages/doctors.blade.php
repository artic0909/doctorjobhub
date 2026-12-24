@extends('frontend.layouts.app')

@section('title', 'Find Qualified Doctors | DrJobHub Doctor Database')
@section('meta_description', 'Search KYC-verified doctors by speciality, state, city, qualification, and availability. Registered hospitals get 1 free doctor CV & contact unlock on DrJobHub.')

@section('content')
    <section class="border-b border-[#d7e5f5] bg-gradient-to-r from-[#0f2d59] via-[#133d7a] to-[#0b5ed7] py-12 text-white">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <span class="hero-animate inline-block rounded-md bg-emerald-400/20 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-300">
                        For Hospitals &bull; 1 Free CV / Contact Unlock
                    </span>
                    <h1 class="hero-animate-delay-1 mt-3 text-2xl font-extrabold tracking-tight sm:text-4xl">Find Qualified Doctors Across India</h1>
                    <p class="hero-animate-delay-2 mt-2.5 text-sm leading-relaxed text-sky-100/90 sm:text-base">
                        Filter verified doctor profiles by speciality, location, qualification, and availability. View PDF CVs, shortlist candidates, and contact talent directly.
                    </p>
                </div>
                <button type="button" onclick="openAuthModal('register', 'hospital')" class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#0e8a4e] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#0a6e3d]">
                    Register Hospital &amp; Claim 1 Free Unlock &rarr;
                </button>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1280px] px-4 py-10 sm:px-6 lg:px-8">
        {{-- Filter Bar --}}
        <form action="{{ route('doctors.index') }}" method="GET" class="rounded-2xl border border-[#d7e5f5] bg-white p-5 shadow-sm">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5 lg:items-end">
                <div>
                    <label for="d-spec" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Speciality</label>
                    <select id="d-spec" name="speciality" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm text-[#0f2d59]">
                        <option value="">All Specialities</option>
                        <option value="cardiology">Cardiology</option>
                        <option value="paediatrics">Paediatrics</option>
                        <option value="radiology">Radiology</option>
                        <option value="gynaecology">Gynaecology</option>
                        <option value="surgery">General Surgery</option>
                    </select>
                </div>
                <div>
                    <label for="d-loc" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Location</label>
                    <select id="d-loc" name="location" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm text-[#0f2d59]">
                        <option value="">All Cities</option>
                        <option value="mumbai">Mumbai</option>
                        <option value="delhi-ncr">Delhi NCR</option>
                        <option value="bengaluru">Bengaluru</option>
                        <option value="kolkata">Kolkata</option>
                        <option value="hyderabad">Hyderabad</option>
                    </select>
                </div>
                <div>
                    <label for="d-avail" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Availability</label>
                    <select id="d-avail" name="availability" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm text-[#0f2d59]">
                        <option value="">Any Availability</option>
                        <option value="immediate">Immediate Joiner</option>
                        <option value="30-days">30 Days Notice</option>
                    </select>
                </div>
                <div>
                    <label for="d-qual" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Qualification</label>
                    <select id="d-qual" name="qualification" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm text-[#0f2d59]">
                        <option value="">All Qualifications</option>
                        <option value="mbbs">MBBS</option>
                        <option value="md">MD</option>
                        <option value="ms">MS</option>
                        <option value="dm">DM / MCh</option>
                    </select>
                </div>
                <button type="submit" class="h-10 w-full rounded-lg bg-[#0b5ed7] px-4 text-sm font-bold text-white transition hover:bg-[#084298]">
                    Search Doctors
                </button>
            </div>
        </form>

        {{-- Candidate Cards --}}
        @php
            $doctors = [
                ['role' => 'Senior Interventional Cardiologist', 'qual' => 'MBBS, MD, DM (Cardiology)', 'exp' => '9 Years', 'city' => 'Mumbai, Maharashtra', 'avail' => 'Immediate Joiner'],
                ['role' => 'Consultant Gynaecologist & Obstetrician', 'qual' => 'MBBS, MS (OB-GYN)', 'exp' => '6 Years', 'city' => 'New Delhi, Delhi NCR', 'avail' => '30 Days Notice'],
                ['role' => 'Diagnostic Radiologist', 'qual' => 'MBBS, MD (Radiology)', 'exp' => '5 Years', 'city' => 'Bengaluru, Karnataka', 'avail' => 'Available Now'],
                ['role' => 'Consultant Paediatrician & Neonatologist', 'qual' => 'MBBS, MD (Paediatrics)', 'exp' => '7 Years', 'city' => 'Kolkata, West Bengal', 'avail' => 'Immediate Joiner'],
                ['role' => 'General & Laparoscopic Surgeon', 'qual' => 'MBBS, MS (General Surgery)', 'exp' => '8 Years', 'city' => 'Hyderabad, Telangana', 'avail' => '15 Days Notice'],
                ['role' => 'Emergency Medicine Physician', 'qual' => 'MBBS, DNB (Emergency Medicine)', 'exp' => '4 Years', 'city' => 'Pune, Maharashtra', 'avail' => 'Available Now'],
            ];
        @endphp

        <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($doctors as $doc)
                <article class="reveal-section flex flex-col justify-between rounded-2xl border border-[#d7e5f5] bg-white p-5 shadow-xs transition-all duration-300 hover:-translate-y-1 hover:border-[#0b5ed7]/40 hover:shadow-[0_14px_30px_rgba(11,94,215,0.1)]">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <span class="rounded-md bg-[#e8f7ef] px-2.5 py-1 text-[11px] font-bold text-[#0e8a4e]">&#10003; KYC Verified</span>
                            <span class="text-xs font-bold text-[#0b5ed7]">{{ $doc['avail'] }}</span>
                        </div>
                        <h2 class="mt-3 text-lg font-extrabold text-[#0f2d59]">{{ $doc['role'] }}</h2>
                        <p class="mt-1 text-sm font-semibold text-[#385073]">{{ $doc['qual'] }}</p>
                        <p class="mt-1 text-xs text-[#526a8a]">{{ $doc['exp'] }} Experience &bull; {{ $doc['city'] }}</p>
                    </div>
                    <div class="mt-5 flex items-center justify-between border-t border-[#e6eff8] pt-3.5">
                        <span class="text-xs font-semibold text-[#647b99]">PDF CV Available</span>
                        <button type="button" onclick="openAuthModal('register', 'hospital')" class="rounded-lg bg-[#0b5ed7] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#084298]">
                            Unlock CV &amp; Contact
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
