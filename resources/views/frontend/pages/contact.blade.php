@extends('frontend.layouts.app')

@section('title', 'Contact Us | DrJobHub.co.in – We\'re Here to Help You Connect')
@section('meta_description', 'Get in touch with DrJobHub (Doctor & Hospital Recruitment Portal) in Jaipur, Rajasthan, India. Support for doctors, hospitals, vacancy postings, and general enquiries.')

@section('content')
    <section class="border-b border-[#d7e5f5] bg-gradient-to-r from-[#eaf3fc] via-[#f5f9ff] to-[#eef6fd] py-10 sm:py-12">
        <div class="mx-auto max-w-[1160px] px-4 sm:px-6 lg:px-8">
            <p class="hero-animate text-xs font-bold uppercase tracking-wider text-[#0b5ed7]">Get in Touch</p>
            <h1 class="hero-animate-delay-1 mt-2 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-4xl">
                We’re Here to Help You Connect!
            </h1>
            <p class="hero-animate-delay-2 mt-2.5 max-w-3xl text-sm leading-relaxed text-[#4a6385] sm:text-base">
                Whether you are a doctor looking for new career opportunities or a hospital searching for qualified medical professionals, we are here to assist you. At Doctor &amp; Hospital Recruitment Portal, we believe that the right connection can create better career opportunities and strengthen healthcare services.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-[1160px] px-4 py-12 sm:px-6 lg:px-8">
        <div class="reveal-section grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Left Info & Support Categories --}}
            <div class="space-y-5 lg:col-span-5">
                <div class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs">
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">Contact Information</h2>
                    <p class="mt-1.5 text-sm text-[#4a6385]">Have a question, need assistance with registration, or want to know more about our recruitment services? Feel free to contact us.</p>
                    <div class="mt-4 space-y-2.5 text-sm text-[#2c4465]">
                        <p><strong class="text-[#0f2d59]">Portal:</strong> DrJobHub.co.in (Doctor &amp; Hospital Recruitment Portal)</p>
                        <p><strong class="text-[#0f2d59]">Location:</strong> Jaipur, Rajasthan, India</p>
                        <p><strong class="text-[#0f2d59]">Email:</strong> <a href="mailto:admin@drjobhub.com" class="font-semibold text-[#0b5ed7] hover:underline">admin@drjobhub.com</a></p>
                        <p><strong class="text-[#0f2d59]">Website:</strong> <a href="https://drjobhub.co.in" class="font-semibold text-[#0b5ed7] hover:underline">https://drjobhub.co.in</a></p>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs space-y-4">
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">How Can We Help You?</h2>
                    <div>
                        <h3 class="text-sm font-bold text-[#0e8a4e]">For Doctors</h3>
                        <p class="mt-1 text-xs leading-relaxed text-[#4a6385]">Need help with registration, CV upload, job search or application status? Contact our support team.</p>
                    </div>
                    <div class="border-t border-[#e6eff8] pt-3">
                        <h3 class="text-sm font-bold text-[#0b5ed7]">For Hospitals</h3>
                        <p class="mt-1 text-xs leading-relaxed text-[#4a6385]">Need assistance with hospital registration, posting vacancies or finding doctors? We are ready to help.</p>
                    </div>
                    <div class="border-t border-[#e6eff8] pt-3">
                        <h3 class="text-sm font-bold text-[#0f2d59]">For General Enquiries</h3>
                        <p class="mt-1 text-xs leading-relaxed text-[#4a6385]">For suggestions, feedback, technical support or business enquiries, please get in touch.</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#d7e5f5] bg-[#eef6fd] p-5">
                    <h2 class="text-sm font-extrabold text-[#0f2d59]">Our Commitment</h2>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#3b5577]">
                        Your questions and feedback are important to us. We aim to provide a smooth, transparent and user-friendly recruitment experience.
                    </p>
                    <p class="mt-2 text-xs font-bold text-[#0e8a4e]">Let’s Connect and Build Better Healthcare Together!</p>
                </div>
            </div>

            {{-- Right Contact Form --}}
            <div class="rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-sm sm:p-8 lg:col-span-7">
                <h2 class="text-xl font-extrabold text-[#0f2d59]">Send Us a Message</h2>
                <p class="mt-1 text-sm text-[#4a6385]">Please fill out the contact form below. Our team will get back to you as soon as possible.</p>

                <form action="{{ route('contact') }}" method="GET" class="mt-6 space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="c-name" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Full Name</label>
                            <input id="c-name" type="text" name="name" required placeholder="Enter your full name"
                                   class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="c-email" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Email Address</label>
                            <input id="c-email" type="email" name="email" required placeholder="you@example.com"
                                   class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="c-phone" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Mobile Number</label>
                            <input id="c-phone" type="tel" name="phone" required placeholder="+91 98XXXXXXXX"
                                   class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="c-role" class="mb-1 block text-xs font-bold text-[#1e3a5f]">I am a</label>
                            <select id="c-role" name="role"
                                    class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                                <option value="Doctor">Doctor</option>
                                <option value="Hospital">Hospital</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="c-subject" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Subject</label>
                        <input id="c-subject" type="text" name="subject" required placeholder="How can we help?"
                               class="h-11 w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] px-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="c-msg" class="mb-1 block text-xs font-bold text-[#1e3a5f]">Your Message</label>
                        <textarea id="c-msg" name="message" rows="5" required placeholder="Write your message here..."
                                  class="w-full rounded-lg border border-[#d4e3f3] bg-[#f8fbff] p-3.5 text-sm focus:border-[#0b5ed7] focus:bg-white focus:outline-none"></textarea>
                    </div>

                    <button type="submit" class="btn-sheen inline-flex h-11 items-center justify-center rounded-lg bg-gradient-to-r from-[#0b5ed7] to-[#084298] px-7 text-sm font-bold text-white shadow-sm transition hover:scale-[1.01]">
                        Send Message &rarr;
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
