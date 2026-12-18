@extends('frontend.layouts.app')

@section('title', 'Contact Us | DrJobHub Support & Hospital Partnerships')
@section('meta_description', 'Get in touch with DrJobHub for doctor support, hospital onboarding, featured advertisements, or subscription inquiries at admin@drjobhub.com.')

@section('content')
    <section class="border-b border-[#d7e5f5] bg-gradient-to-r from-[#eaf3fc] via-[#f5f9ff] to-[#eef6fd] py-12">
        <div class="mx-auto max-w-[1100px] px-4 sm:px-6 lg:px-8">
            <p class="hero-animate text-xs font-bold uppercase tracking-wider text-[#0b5ed7]">Contact Support</p>
            <h1 class="hero-animate-delay-1 mt-2 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-4xl">Contact DrJobHub</h1>
            <p class="hero-animate-delay-2 mt-2 max-w-2xl text-sm text-[#4a6385] sm:text-base">
                Have questions about doctor registration, hospital KYC verification, or featured hospital advertisements? Reach out to our team.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-[1100px] px-4 py-12 sm:px-6 lg:px-8">
        <div class="reveal-section grid grid-cols-1 gap-8 lg:grid-cols-12">
            <div class="space-y-4 lg:col-span-5">
                <div class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs">
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">Direct Contact</h2>
                    <p class="mt-2 text-sm text-[#4a6385]">Our support and onboarding team responds within 24 business hours.</p>
                    <div class="mt-4 space-y-3 text-sm">
                        <p><span class="font-bold text-[#0f2d59]">Official Email:</span> <a href="mailto:admin@drjobhub.com" class="font-semibold text-[#0b5ed7] hover:underline">admin@drjobhub.com</a></p>
                        <p><span class="font-bold text-[#0f2d59]">Support Hours:</span> Mon – Sat, 9:30 AM – 6:30 PM IST</p>
                        <p><span class="font-bold text-[#0f2d59]">Coverage:</span> Pan-India Healthcare Network</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-sm lg:col-span-7">
                <h2 class="text-lg font-extrabold text-[#0f2d59]">Send us a message</h2>
                <form action="{{ route('contact') }}" method="GET" class="mt-4 space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="c-name" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Full Name</label>
                            <input id="c-name" type="text" required placeholder="Dr. / HR Manager Name" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="c-email" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Email Address</label>
                            <input id="c-email" type="email" required placeholder="you@example.com" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label for="c-type" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Inquiry Type</label>
                        <select id="c-type" class="h-10 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                            <option>Doctor Account &amp; KYC Support</option>
                            <option>Hospital Onboarding &amp; Subscriptions</option>
                            <option>Featured Hospital Advertisement</option>
                            <option>General Inquiry</option>
                        </select>
                    </div>
                    <div>
                        <label for="c-msg" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Message</label>
                        <textarea id="c-msg" rows="4" required placeholder="How can we help you?" class="w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] p-3 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none"></textarea>
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#0b5ed7] px-6 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#084298]">
                        Send Message &rarr;
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
