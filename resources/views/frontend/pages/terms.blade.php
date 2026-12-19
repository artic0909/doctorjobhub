@extends('frontend.layouts.app')

@section('title', 'Terms & Conditions | DrJobHub.co.in')
@section('meta_description', 'Read the official Terms & Conditions of DrJobHub.co.in covering doctor and hospital registration, job postings, subscriptions, free credits, cancellation & refund policy, KYC verification, and governing law.')

@section('content')
    <section class="border-b border-[#d7e5f5] bg-gradient-to-r from-[#eaf3fc] via-[#f5f9ff] to-[#eef6fd] py-10">
        <div class="mx-auto max-w-[960px] px-4 sm:px-6 lg:px-8">
            <p class="hero-animate text-xs font-bold uppercase tracking-wider text-[#0b5ed7]">Legal Documentation &bull; DrJobHub.co.in</p>
            <h1 class="hero-animate-delay-1 mt-2 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-4xl">Terms &amp; Conditions</h1>
            <p class="hero-animate-delay-2 mt-2 text-sm text-[#4a6385]">
                Connecting Doctors with Hospitals &ndash; Creating Better Healthcare Opportunities &bull; Last Updated: {{ date('F Y') }}
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-[960px] px-4 py-10 sm:px-6 lg:px-8">
        <div class="reveal-section rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs sm:p-10">
            <div class="space-y-8 text-sm leading-relaxed text-[#3b5577]">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">1. Introduction</h2>
                    <p class="mt-2">Welcome to <strong>DrJobHub.co.in</strong> (&ldquo;Website&rdquo;, &ldquo;Portal&rdquo;, &ldquo;we&rdquo;, &ldquo;our&rdquo; or &ldquo;us&rdquo;).</p>
                    <p class="mt-2">DrJobHub.co.in is an online doctor and hospital recruitment platform designed to connect qualified medical professionals with hospitals, clinics, nursing homes, diagnostic centres and other healthcare institutions.</p>
                    <p class="mt-2">By accessing, registering or using our website, you agree to comply with these Terms &amp; Conditions. If you do not agree with these terms, please do not use our services.</p>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">2. Definitions</h2>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5">
                        <li><strong>Portal:</strong> Refers to DrJobHub.co.in and its associated services.</li>
                        <li><strong>Doctor/Candidate:</strong> A medical professional registering to search and apply for employment opportunities.</li>
                        <li><strong>Hospital/Employer:</strong> A hospital, clinic, nursing home or healthcare organisation registering to recruit medical professionals.</li>
                        <li><strong>User:</strong> Any person accessing or using the portal.</li>
                        <li><strong>Account:</strong> A registered user profile created on the website.</li>
                        <li><strong>Services:</strong> Registration, CV creation, vacancy posting, job search, applications, recruitment support and related services.</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">3. Eligibility and Registration</h2>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                        <li>Users must provide accurate, complete and current information during registration.</li>
                        <li>Doctors must provide genuine educational qualifications, professional experience and registration details.</li>
                        <li>Hospitals must provide valid organisational details and authorised contact information.</li>
                        <li>Users must maintain the confidentiality of their login credentials.</li>
                        <li>Users must not create fake, duplicate or misleading accounts.</li>
                        <li>We reserve the right to suspend or terminate accounts containing false or misleading information.</li>
                    </ol>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">4. Doctor Terms and Conditions</h2>
                    <p class="mt-2">Doctors using DrJobHub.co.in agree that:</p>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                        <li>All personal, educational and professional information submitted is accurate.</li>
                        <li>Medical registration and qualification details must be genuine and verifiable.</li>
                        <li>CVs and documents uploaded must belong to the registered candidate or be submitted with proper authorisation.</li>
                        <li>Doctors are responsible for applying to suitable vacancies.</li>
                        <li>Doctors must not misuse hospital contact details or recruitment information.</li>
                        <li>Registration on the portal does not guarantee employment or an interview.</li>
                        <li>Doctors are responsible for independently evaluating employment offers and verifying prospective employers.</li>
                    </ol>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">5. Hospital Terms and Conditions</h2>
                    <p class="mt-2">Hospitals and employers using the portal agree that:</p>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                        <li>They will provide genuine hospital and organisation information.</li>
                        <li>Only authorised representatives may create and manage hospital accounts.</li>
                        <li>All vacancies must represent genuine employment opportunities.</li>
                        <li>Job descriptions must clearly mention speciality, qualifications, experience, location and other relevant requirements.</li>
                        <li>Hospitals must not post misleading, discriminatory or fraudulent job advertisements.</li>
                        <li>Hospitals must use doctor information only for legitimate recruitment purposes.</li>
                        <li>Hospitals must not share, sell or misuse candidate CVs or personal information.</li>
                        <li>Hospitals are responsible for verifying the qualifications, medical registration and suitability of candidates before employment.</li>
                    </ol>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">6. Job Posting and Recruitment</h2>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                        <li>DrJobHub.co.in provides an online platform for publishing vacancies and connecting employers with candidates.</li>
                        <li>The portal does not guarantee that any vacancy will receive applications.</li>
                        <li>The portal does not guarantee selection, placement, salary or employment.</li>
                        <li>Final recruitment decisions rest solely with the hospital or employer.</li>
                        <li>Doctors and hospitals are responsible for conducting interviews, checking credentials and finalising employment agreements.</li>
                        <li>DrJobHub.co.in is not the employer of doctors registered on the platform.</li>
                    </ol>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">7. Registration Fees and Subscription Plans</h2>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                        <li>Basic registration may be offered free of charge to doctors and hospitals under applicable introductory offers.</li>
                        <li>Certain services may be available under paid subscription plans.</li>
                        <li>Paid services may include vacancy posting, premium listings, additional doctor-profile access, featured profiles and recruitment assistance.</li>
                        <li>Subscription prices and service limits will be displayed on the website before purchase.</li>
                        <li>We reserve the right to revise pricing and subscription features with appropriate notice.</li>
                        <li>Users must make payments through the authorised payment methods available on the portal.</li>
                        <li>Applicable taxes and payment gateway charges, where relevant, will be disclosed before payment.</li>
                        <li>Subscription benefits are subject to the selected plan and its validity period.</li>
                    </ol>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">8. Free Credits and Usage Limits</h2>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                        <li>Introductory free credits may be provided to new hospital and doctor accounts.</li>
                        <li>Free credits may be subject to usage limits, validity periods and eligibility conditions.</li>
                        <li>Credits are non-transferable unless expressly permitted by the portal.</li>
                        <li>Unused credits may expire according to the applicable plan conditions.</li>
                        <li>The portal may modify promotional credit offers with reasonable notice.</li>
                    </ol>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">9. Cancellation and Refund Policy</h2>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                        <li>Users may cancel subscriptions according to the cancellation process described on the website.</li>
                        <li>Refund eligibility will depend on the service purchased and the applicable refund policy.</li>
                        <li>Successfully used recruitment credits and completed services may not be refundable, subject to applicable law.</li>
                        <li>Duplicate payments, verified technical payment failures and other eligible refund claims will be reviewed.</li>
                        <li>Approved refunds will be processed through the original payment method wherever possible.</li>
                        <li>No refund restriction in these terms overrides any mandatory consumer rights under applicable law.</li>
                    </ol>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">10. Privacy and Personal Information</h2>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                        <li>We collect personal and professional information necessary to provide recruitment services.</li>
                        <li>Information may include name, contact details, qualifications, experience, CVs, hospital details and job applications.</li>
                        <li>Personal information will be processed in accordance with our <a href="{{ route('privacy') }}" class="font-semibold text-[#0b5ed7] hover:underline">Privacy Policy</a> and applicable Indian data protection laws.</li>
                        <li>Doctor profiles and CVs will be accessible to hospitals only according to the candidate&rsquo;s consent, account settings and applicable service permissions.</li>
                        <li>We will take reasonable measures to protect user information from unauthorised access and misuse.</li>
                        <li>Users must not misuse, copy or distribute another user&rsquo;s personal information without lawful authorisation.</li>
                    </ol>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">11. Prohibited Activities</h2>
                    <p class="mt-2">Users must not:</p>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5">
                        <li>Submit false qualifications or fake hospital information.</li>
                        <li>Post fraudulent vacancies.</li>
                        <li>Harass, threaten or discriminate against other users.</li>
                        <li>Misuse personal information or contact details.</li>
                        <li>Upload malicious software or harmful files.</li>
                        <li>Attempt unauthorised access to the website or database.</li>
                        <li>Use the portal for spam, scams or illegal activities.</li>
                        <li>Copy or commercially exploit portal content without permission.</li>
                    </ul>
                    <p class="mt-2">We reserve the right to investigate and take appropriate action against violations.</p>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">12. Verification and Accuracy of Information</h2>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                        <li>DrJobHub.co.in may conduct verification checks on doctors and hospitals.</li>
                        <li>Verification may include reviewing submitted documents and registration details.</li>
                        <li>A verification badge indicates only the checks specifically completed by the portal.</li>
                        <li>Verification does not constitute a guarantee of professional competence, employment suitability or the authenticity of every future communication.</li>
                        <li>Users should independently verify relevant credentials and employment information before entering into any agreement.</li>
                    </ol>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">13. Limitation of Liability</h2>
                    <p class="mt-2">DrJobHub.co.in acts as an online recruitment intermediary. We are not responsible for:</p>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-5">
                        <li>Disputes between doctors and hospitals.</li>
                        <li>Incorrect information submitted by users.</li>
                        <li>Employment decisions or salary negotiations.</li>
                        <li>Fraudulent communications by third parties.</li>
                        <li>Losses arising from unauthorised disclosure of information despite reasonable security measures.</li>
                        <li>Temporary website interruptions or technical issues.</li>
                    </ol>
                    <p class="mt-2">Nothing in these terms excludes liability that cannot legally be excluded under applicable law.</p>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">14. Intellectual Property</h2>
                    <p class="mt-2">All website designs, logos, branding, software, original content and other intellectual property belonging to DrJobHub.co.in are protected under applicable laws. Users may not reproduce, distribute or commercially exploit such materials without prior written permission. Users retain their rights in the CVs and content they submit, subject to the licence necessary for us to operate the portal and provide the requested services.</p>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">15. Account Suspension and Termination</h2>
                    <p class="mt-2">We may restrict, suspend or terminate accounts if users:</p>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5">
                        <li>Violate these Terms &amp; Conditions.</li>
                        <li>Submit fraudulent or misleading information.</li>
                        <li>Misuse the recruitment platform.</li>
                        <li>Engage in unlawful activities.</li>
                        <li>Fail to comply with applicable payment obligations.</li>
                    </ul>
                    <p class="mt-2">Where appropriate, users will be informed of the reason and given an opportunity to resolve the issue.</p>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">16. Third-Party Services and Links</h2>
                    <p class="mt-2">The website may contain links or integrations with third-party services, including payment gateways, communication platforms and external websites. DrJobHub.co.in is not responsible for the independent content, policies or practices of third-party services. Users should review the applicable third-party terms before using those services.</p>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">17. Changes to Terms &amp; Conditions</h2>
                    <p class="mt-2">We reserve the right to modify or update these Terms &amp; Conditions from time to time. Updated terms will be published on DrJobHub.co.in with a revised effective or updated date. Continued use of the website after changes take effect will be subject to the updated terms, to the extent permitted by law.</p>
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">18. Governing Law and Jurisdiction</h2>
                    <p class="mt-2">These Terms &amp; Conditions shall be governed by the laws of India. Any disputes arising from the use of this portal shall be subject to the jurisdiction of the competent courts at <strong>Jaipur, Rajasthan</strong>, subject to applicable law.</p>
                </div>

                <div class="rounded-xl border border-[#d7e5f5] bg-[#f8fbff] p-5">
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">19. Contact Information</h2>
                    <p class="mt-2">For questions, complaints, account-related concerns or clarification regarding these Terms &amp; Conditions, please contact:</p>
                    <ul class="mt-3 space-y-1 text-sm">
                        <li><strong>Portal:</strong> DrJobHub.co.in (Connecting Doctors with Hospitals &ndash; Creating Better Healthcare Opportunities)</li>
                        <li><strong>Website:</strong> <a href="https://drjobhub.co.in" class="font-semibold text-[#0b5ed7] hover:underline">https://drjobhub.co.in</a></li>
                        <li><strong>Email:</strong> <a href="mailto:admin@drjobhub.com" class="font-semibold text-[#0b5ed7] hover:underline">admin@drjobhub.com</a></li>
                        <li><strong>Location:</strong> Jaipur, Rajasthan, India</li>
                    </ul>
                    <p class="mt-3 text-xs font-semibold text-[#0f2d59]">By registering or using DrJobHub.co.in, you acknowledge that you have read, understood and agreed to these Terms &amp; Conditions.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
