@extends('frontend.layouts.app')

@section('title', 'Find Hospital Jobs in India | DrJobHub Medical Vacancies')
@section('meta_description', 'Browse verified doctor and hospital jobs across India. Filter medical vacancies by speciality, state, city, qualification, and experience on DrJobHub.')

@section('content')
    {{-- Page Header --}}
    <section class="border-b border-[#d7e5f5] bg-gradient-to-r from-[#eaf3fc] via-[#f5f9ff] to-[#eef6fd] py-8 sm:py-10">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <p class="hero-animate text-xs font-bold uppercase tracking-wider text-[#0e8a4e]">Find Hospital Jobs Directory</p>
            <h1 class="hero-animate-delay-1 mt-2 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-4xl">
                Medical &amp; Hospital Vacancies
            </h1>
            <p class="hero-animate-delay-2 mt-2 max-w-2xl text-sm text-[#4a6385] sm:text-base">
                Search KYC-verified hospital openings by department, state, city, qualification, and years of experience.
            </p>
        </div>
    </section>

    {{-- Main Filter + Job Listings --}}
    <section class="mx-auto max-w-[1280px] px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Advanced Filters Sidebar --}}
            <aside class="lg:col-span-4 xl:col-span-3">
                <form action="{{ route('jobs.index') }}" method="GET" class="reveal-section rounded-2xl border border-[#d7e5f5] bg-white p-5 shadow-[0_8px_24px_rgba(15,45,89,0.06)] lg:sticky lg:top-24">
                    <div class="flex items-center justify-between border-b border-[#e6eff8] pb-3">
                        <h2 class="text-base font-extrabold text-[#0f2d59]">Advanced Filters</h2>
                        <a href="{{ route('jobs.index') }}" class="text-xs font-semibold text-[#0b5ed7] hover:underline">Reset</a>
                    </div>

                    <div class="mt-4 space-y-4">
                        <div>
                            <label for="f-keyword" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Keyword / Role</label>
                            <input id="f-keyword" type="text" name="q" value="{{ request('q') }}" placeholder="e.g. Cardiologist, ICU, MBBS"
                                   class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm text-[#0f2d59] focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <label for="f-speciality" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Speciality / Department</label>
                            <select id="f-speciality" name="speciality" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm text-[#0f2d59] focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                                <option value="">All Specialities</option>
                                @foreach (['general-medicine' => 'General Medicine', 'cardiology' => 'Cardiology', 'surgery' => 'General Surgery', 'orthopaedics' => 'Orthopaedics', 'gynaecology' => 'Gynaecology', 'radiology' => 'Radiology', 'paediatrics' => 'Paediatrics', 'neurology' => 'Neurology'] as $val => $label)
                                    <option value="{{ $val }}" @selected(request('speciality') === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="f-state" class="mb-1 block text-xs font-bold text-[#1e3a5f]">State</label>
                            <select id="f-state" name="state" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm text-[#0f2d59] focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                                <option value="">All States</option>
                                @foreach (['maharashtra' => 'Maharashtra', 'delhi' => 'Delhi NCR', 'karnataka' => 'Karnataka', 'west-bengal' => 'West Bengal', 'telangana' => 'Telangana', 'tamil-nadu' => 'Tamil Nadu', 'gujarat' => 'Gujarat'] as $val => $label)
                                    <option value="{{ $val }}" @selected(request('state') === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="f-city" class="mb-1 block text-xs font-bold text-[#1e3a5f]">City</label>
                            <select id="f-city" name="location" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm text-[#0f2d59] focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                                <option value="">All Cities</option>
                                @foreach (['mumbai' => 'Mumbai', 'new-delhi' => 'New Delhi', 'bengaluru' => 'Bengaluru', 'kolkata' => 'Kolkata', 'hyderabad' => 'Hyderabad', 'chennai' => 'Chennai', 'pune' => 'Pune'] as $val => $label)
                                    <option value="{{ $val }}" @selected(request('location') === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="f-qual" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Qualification</label>
                            <select id="f-qual" name="qualification" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm text-[#0f2d59] focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                                <option value="">All Qualifications</option>
                                @foreach (['mbbs' => 'MBBS', 'md' => 'MD', 'ms' => 'MS', 'dnb' => 'DNB', 'dm' => 'DM / MCh'] as $val => $label)
                                    <option value="{{ $val }}" @selected(request('qualification') === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="f-exp" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Experience</label>
                            <select id="f-exp" name="experience" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm text-[#0f2d59] focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                                <option value="">Any Experience</option>
                                <option value="0-2" @selected(request('experience') === '0-2')>0–2 yrs</option>
                                <option value="2-5" @selected(request('experience') === '2-5')>2–5 yrs</option>
                                <option value="5-10" @selected(request('experience') === '5-10')>5–10 yrs</option>
                                <option value="10+" @selected(request('experience') === '10+')>10+ yrs</option>
                            </select>
                        </div>

                        <button type="submit" class="mt-2 inline-flex h-11 w-full items-center justify-center rounded-lg bg-gradient-to-r from-[#0b5ed7] to-[#084298] px-5 text-sm font-bold text-white shadow-sm transition hover:scale-[1.01]">
                            Apply Filters &rarr;
                        </button>
                    </div>
                </form>
            </aside>

            {{-- Job Cards List --}}
            <div class="lg:col-span-8 xl:col-span-9">
                @php
                    $allJobs = [
                        ['title' => 'Consultant Cardiologist', 'hospital' => 'Apollo Multispeciality Hospital', 'location' => 'Mumbai, Maharashtra', 'dept' => 'Cardiology', 'qual' => 'MD / DNB Cardiology', 'exp' => '3–7 yrs', 'salary' => '₹2.5L – ₹4.0L / mo', 'type' => 'Full Time', 'posted' => '2 days ago'],
                        ['title' => 'Senior Paediatrician', 'hospital' => 'City Care Hospital', 'location' => 'New Delhi, Delhi NCR', 'dept' => 'Paediatrics', 'qual' => 'MD Paediatrics', 'exp' => '5+ yrs', 'salary' => '₹1.8L – ₹2.8L / mo', 'type' => 'Full Time', 'posted' => '3 days ago'],
                        ['title' => 'Emergency Medicine Officer (EMO)', 'hospital' => 'Medanta Care Centre', 'location' => 'Bengaluru, Karnataka', 'dept' => 'Emergency Care', 'qual' => 'MBBS / DNB EM', 'exp' => '2–5 yrs', 'salary' => '₹90K – ₹1.4L / mo', 'type' => 'Shift / ICU', 'posted' => '4 days ago'],
                        ['title' => 'Consultant Radiologist', 'hospital' => 'Sunrise Diagnostics & Hospital', 'location' => 'Kolkata, West Bengal', 'dept' => 'Radiology', 'qual' => 'MD / DMRD Radiology', 'exp' => '3–8 yrs', 'salary' => '₹2.2L – ₹3.5L / mo', 'type' => 'Full Time', 'posted' => '5 days ago'],
                        ['title' => 'Orthopaedic & Joint Replacement Surgeon', 'hospital' => 'Apex Trauma & Ortho Hospital', 'location' => 'Pune, Maharashtra', 'dept' => 'Orthopaedics', 'qual' => 'MS Orthopaedics', 'exp' => '4–9 yrs', 'salary' => '₹2.0L – ₹3.2L / mo', 'type' => 'Full Time', 'posted' => '6 days ago'],
                        ['title' => 'Consultant Obstetrician & Gynaecologist', 'hospital' => 'Lotus Mother & Child Care', 'location' => 'Hyderabad, Telangana', 'dept' => 'Gynaecology', 'qual' => 'MS / DGO OB-GYN', 'exp' => '3–6 yrs', 'salary' => '₹1.6L – ₹2.4L / mo', 'type' => 'Full Time', 'posted' => '1 week ago'],
                    ];
                @endphp

                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-semibold text-[#4a6385]">Showing <span class="font-bold text-[#0f2d59]">{{ count($allJobs) }}</span> verified hospital vacancies</p>
                    <button type="button" onclick="openAuthModal('register', 'doctor')" class="text-xs font-bold text-[#0e8a4e] hover:underline">Get Email &amp; SMS alerts for matching jobs &rarr;</button>
                </div>

                <div class="space-y-4">
                    @foreach ($allJobs as $job)
                        <article class="reveal-section flex flex-col justify-between gap-4 rounded-2xl border border-[#d7e5f5] bg-white p-5 shadow-xs transition-all duration-300 hover:-translate-y-1 hover:border-[#0b5ed7]/40 hover:shadow-[0_14px_30px_rgba(11,94,215,0.1)] sm:flex-row sm:items-center">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-lg font-extrabold text-[#0f2d59]">{{ $job['title'] }}</h3>
                                    <span class="rounded-md bg-[#e8f3fd] px-2.5 py-0.5 text-[11px] font-bold text-[#0b5ed7]">{{ $job['type'] }}</span>
                                    <span class="rounded-md bg-[#e8f7ef] px-2 py-0.5 text-[11px] font-bold text-[#0e8a4e]">&#10003; KYC Verified</span>
                                </div>
                                <p class="mt-1 text-sm font-semibold text-[#385073]">
                                    {{ $job['hospital'] }} <span class="text-[#9bb2ce]">|</span> {{ $job['location'] }}
                                </p>
                                <div class="mt-3 flex flex-wrap items-center gap-2 text-xs font-semibold text-[#4a6385]">
                                    <span class="rounded-md bg-[#f4f8fd] px-2.5 py-1">{{ $job['dept'] }}</span>
                                    <span class="rounded-md bg-[#f4f8fd] px-2.5 py-1">{{ $job['qual'] }}</span>
                                    <span class="rounded-md bg-[#f4f8fd] px-2.5 py-1">{{ $job['exp'] }}</span>
                                    <span class="rounded-md bg-[#eef9f3] px-2.5 py-1 text-[#0e8a4e]">{{ $job['salary'] }}</span>
                                </div>
                            </div>
                            <div class="flex shrink-0 flex-row items-center justify-between gap-3 sm:flex-col sm:items-end">
                                <button type="button" onclick="openAuthModal('register', 'doctor')" class="inline-flex items-center justify-center whitespace-nowrap rounded-lg bg-gradient-to-r from-[#0e8a4e] to-[#0a6e3d] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:scale-[1.03]">
                                    Apply Now &rarr;
                                </button>
                                <span class="text-xs text-[#6e85a3]">Posted {{ $job['posted'] }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
