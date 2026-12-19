@extends('frontend.layouts.app')

@section('title', 'Privacy Policy | DrJobHub.co.in')
@section('meta_description', 'Read the Privacy Policy of DrJobHub.co.in explaining how we collect, use, store, process, disclose and protect information for doctors, hospitals and users.')

@section('content')
    <section class="border-b border-[#d7e5f5] bg-gradient-to-r from-[#eaf3fc] via-[#f5f9ff] to-[#eef6fd] py-10">
        <div class="mx-auto max-w-[960px] px-4 sm:px-6 lg:px-8">
            <p class="hero-animate text-xs font-bold uppercase tracking-wider text-[#0e8a4e]">Website: DrJobHub.co.in</p>
            <h1 class="hero-animate-delay-1 mt-2 text-2xl font-extrabold tracking-tight text-[#0f2d59] sm:text-4xl">PRIVACY POLICY</h1>
            <p class="hero-animate-delay-2 mt-2 text-sm text-[#4a6385]">
                Connecting Doctors with Hospitals &ndash; Creating Better Healthcare Opportunities<br>
                Effective Date: {{ date('F d, Y') }} &bull; Last Updated: {{ date('F d, Y') }}
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-[960px] px-4 py-10 sm:px-6 lg:px-8">
        <div class="reveal-section rounded-2xl border border-[#d7e5f5] bg-white p-6 shadow-xs sm:p-10">
            <div class="space-y-8 text-sm leading-relaxed text-[#3b5577]">
                {{-- 1. Introduction --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">1. Introduction</h2>
                    <p class="mt-2">Welcome to DrJobHub.co.in ("we", "our", "us", "Website" or "Portal").</p>
                    <p class="mt-2">DrJobHub.co.in is an online recruitment platform that connects doctors and other medical professionals with hospitals, clinics, nursing homes, diagnostic centres and healthcare organisations.</p>
                    <p class="mt-2">We respect the privacy of our users and are committed to protecting their personal information.</p>
                    <p class="mt-2">This Privacy Policy explains how we collect, use, store, process, disclose and protect information when doctors, hospitals and other users access or register on our website.</p>
                    <p class="mt-2">By using our website, you acknowledge that you have read this Privacy Policy.</p>
                </div>

                {{-- 2. Information We Collect --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">2. Information We Collect</h2>
                    <p class="mt-2">We may collect the following categories of information.</p>

                    <h3 class="mt-4 text-sm font-bold text-[#0f2d59]">A. Doctor Registration Information</h3>
                    <p class="mt-1.5">When a doctor registers on our portal, we may collect:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>Full name</li>
                        <li>Mobile number</li>
                        <li>Email address</li>
                        <li>Date of birth, where required</li>
                        <li>Gender, where voluntarily provided or relevant</li>
                        <li>Residential city, state and address, where required</li>
                        <li>Medical speciality and sub-speciality</li>
                        <li>Educational qualifications</li>
                        <li>Medical college and university details</li>
                        <li>Medical registration number and registration authority</li>
                        <li>Professional experience</li>
                        <li>Current and previous employment details</li>
                        <li>Expected salary and preferred job location</li>
                        <li>Professional photograph, if provided</li>
                        <li>CV/resume and supporting documents</li>
                    </ul>

                    <h3 class="mt-5 text-sm font-bold text-[#0f2d59]">B. Doctor CV and Document Information</h3>
                    <p class="mt-1.5">Doctors may create a professional CV directly on the portal or upload an existing CV in PDF or another supported format.</p>
                    <p class="mt-2">Uploaded documents may contain:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>Educational certificates</li>
                        <li>Medical registration certificates</li>
                        <li>Work experience details</li>
                        <li>Professional achievements</li>
                        <li>Contact information</li>
                        <li>References, where provided</li>
                    </ul>
                    <p class="mt-2">Doctors are responsible for ensuring that uploaded information is accurate and that they are authorised to submit the documents.</p>

                    <h3 class="mt-5 text-sm font-bold text-[#0f2d59]">C. Hospital Registration Information</h3>
                    <p class="mt-1.5">When a hospital or healthcare organisation registers, we may collect:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>Hospital or organisation name</li>
                        <li>Hospital registration number, where applicable</li>
                        <li>Type of healthcare facility</li>
                        <li>Complete business address</li>
                        <li>City, district, state and PIN code</li>
                        <li>Hospital contact number</li>
                        <li>Official email address</li>
                        <li>Website address</li>
                        <li>Name of owner, director or authorised representative</li>
                        <li>HR or recruitment contact details</li>
                        <li>Hospital departments and specialities</li>
                        <li>Available medical facilities</li>
                        <li>Required doctor specialities</li>
                        <li>Organisational documents and verification records</li>
                    </ul>
                    <p class="mt-2">This information is used to establish and manage hospital accounts and recruitment services.</p>

                    <h3 class="mt-5 text-sm font-bold text-[#0f2d59]">D. Mobile Number and OTP Verification</h3>
                    <p class="mt-1.5">To improve account security and prevent unauthorised registrations, DrJobHub.co.in may use mobile OTP (One-Time Password) verification.</p>
                    <p class="mt-2">We may collect and process:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>Registered mobile number</li>
                        <li>OTP verification status</li>
                        <li>OTP request and verification timestamps</li>
                        <li>Login and authentication records</li>
                        <li>Security and device-related information</li>
                    </ul>
                    <p class="mt-2">OTP codes are used only for authentication and account security. Users should never share their OTP with another person.</p>
                    <p class="mt-2">We do not intend to use OTP information for unrelated marketing purposes.</p>

                    <h3 class="mt-5 text-sm font-bold text-[#0f2d59]">E. Payment and Transaction Information</h3>
                    <p class="mt-1.5">Our portal may offer paid services, including hospital subscriptions, vacancy postings, premium doctor profiles and recruitment assistance.</p>
                    <p class="mt-2">When a user makes a payment, we may collect:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>Transaction ID</li>
                        <li>Order ID</li>
                        <li>Payment amount</li>
                        <li>Subscription plan</li>
                        <li>Payment date and time</li>
                        <li>Payment status</li>
                        <li>Invoice and receipt details</li>
                        <li>Refund and transaction records</li>
                    </ul>
                    <p class="mt-2">Payments may be processed through authorised third-party payment gateway providers.</p>
                    <p class="mt-2">We do not intend to store complete debit card numbers, credit card numbers, CVV codes or UPI PINs on our servers. Such sensitive payment credentials should be handled by the authorised payment provider.</p>

                    <h3 class="mt-5 text-sm font-bold text-[#0f2d59]">F. Website and Technical Information</h3>
                    <p class="mt-1.5">When users visit our website, certain technical information may be collected automatically, including:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>IP address</li>
                        <li>Browser type</li>
                        <li>Device information</li>
                        <li>Operating system</li>
                        <li>Website access logs</li>
                        <li>Pages visited</li>
                        <li>Login activity</li>
                        <li>Cookies and session information</li>
                    </ul>
                    <p class="mt-2">This information helps us improve website performance, security and user experience.</p>
                </div>

                {{-- 3. How We Use Your Information --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">3. How We Use Your Information</h2>
                    <p class="mt-2">We use collected information for the following purposes:</p>
                    <ol class="mt-2 list-decimal space-y-1 pl-5">
                        <li>Creating and managing doctor and hospital accounts.</li>
                        <li>Verifying user identity and account details.</li>
                        <li>Allowing doctors to create or upload CVs.</li>
                        <li>Enabling hospitals to post doctor vacancies.</li>
                        <li>Connecting suitable doctors with hospitals.</li>
                        <li>Processing job applications and recruitment enquiries.</li>
                        <li>Allowing authorised hospitals to view candidate profiles according to permissions and subscription limits.</li>
                        <li>Processing subscriptions, payments and refunds.</li>
                        <li>Sending OTPs, account notifications and job alerts.</li>
                        <li>Providing customer support.</li>
                        <li>Preventing fraudulent registrations and unauthorised access.</li>
                        <li>Improving portal services and website functionality.</li>
                        <li>Meeting applicable legal and regulatory obligations.</li>
                    </ol>
                </div>

                {{-- 4. Sharing of Doctor Information and CVs --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">4. Sharing of Doctor Information and CVs</h2>
                    <p class="mt-2">Doctor information is an important part of the recruitment process.</p>
                    <p class="mt-2">We may share relevant doctor profile information with registered hospitals and authorised recruiters for legitimate recruitment purposes.</p>
                    <p class="mt-2">Such sharing will be governed by:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>The doctor's consent and profile visibility settings.</li>
                        <li>The hospital's authorised account access.</li>
                        <li>The purpose for which the information was collected.</li>
                        <li>Applicable privacy and data protection laws.</li>
                    </ul>
                    <p class="mt-2">Doctors should review their profile visibility settings before uploading documents.</p>
                    <p class="mt-2">We will not knowingly sell doctors' personal CVs or private contact information to unrelated third parties for their independent marketing purposes.</p>
                    <p class="mt-2">Hospitals must not download, copy, distribute, publish or use candidate information for purposes unrelated to recruitment.</p>
                </div>

                {{-- 5. Sharing of Hospital Information --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">5. Sharing of Hospital Information</h2>
                    <p class="mt-2">Hospital information may be used to:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>Display hospital profiles.</li>
                        <li>Publish recruitment vacancies.</li>
                        <li>Allow doctors to identify prospective employers.</li>
                        <li>Manage recruitment enquiries.</li>
                        <li>Verify hospital accounts.</li>
                        <li>Provide portal services.</li>
                    </ul>
                    <p class="mt-2">Certain information, such as hospital name, location, departments and published vacancies, may be publicly displayed if the hospital chooses to publish it.</p>
                    <p class="mt-2">Private contact and administrative information will be restricted according to account permissions and applicable law.</p>
                </div>

                {{-- 6. Data Sharing with Third Parties --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">6. Data Sharing with Third Parties</h2>
                    <p class="mt-2">We may share necessary information with trusted service providers for operating the portal, including:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>Payment gateway providers.</li>
                        <li>SMS and OTP service providers.</li>
                        <li>Email and communication service providers.</li>
                        <li>Website hosting and cloud storage providers.</li>
                        <li>Website security and technical support providers.</li>
                        <li>Analytics and performance service providers.</li>
                    </ul>
                    <p class="mt-2">These providers may process information only for authorised service-related purposes, subject to applicable contractual and legal safeguards.</p>
                    <p class="mt-2">We may also disclose information where required by law, court orders, competent authorities or to protect legal rights and prevent fraud.</p>
                </div>

                {{-- 7. Payment Security --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">7. Payment Security</h2>
                    <p class="mt-2">DrJobHub.co.in may integrate payment services such as Razorpay, Cashfree or other authorised payment providers.</p>
                    <p class="mt-2">Users may make payments through available payment methods, including:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>UPI</li>
                        <li>Debit cards</li>
                        <li>Credit cards</li>
                        <li>Net banking</li>
                        <li>Other supported payment methods</li>
                    </ul>
                    <p class="mt-2">Payment processing is subject to the payment provider's own terms and privacy policy.</p>
                    <p class="mt-2">We do not request or require users to share their UPI PIN, card CVV or banking passwords with our customer support team.</p>
                </div>

                {{-- 8. Data Storage and Security --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">8. Data Storage and Security</h2>
                    <p class="mt-2">We take reasonable technical and organisational measures to protect user information.</p>
                    <p class="mt-2">Security measures may include:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>Secure website connections (HTTPS/SSL).</li>
                        <li>Password encryption or secure password hashing.</li>
                        <li>OTP-based account verification.</li>
                        <li>Role-based access controls.</li>
                        <li>Restricted access to CVs and documents.</li>
                        <li>Database security and backups.</li>
                        <li>Monitoring of suspicious account activity.</li>
                        <li>Regular security updates.</li>
                    </ul>
                    <p class="mt-2">However, no internet-based system can guarantee absolute security. Users should also maintain strong passwords and protect their login credentials.</p>
                </div>

                {{-- 9. Data Retention and Deletion --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">9. Data Retention and Deletion</h2>
                    <p class="mt-2">We retain personal information only for as long as reasonably necessary for the purposes described in this Privacy Policy, including providing services, maintaining accounts, resolving disputes and meeting legal obligations.</p>
                    <p class="mt-2">Users may request:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>Correction of inaccurate personal information.</li>
                        <li>Updating of profile details.</li>
                        <li>Deletion of uploaded CVs, subject to applicable retention requirements.</li>
                        <li>Closure or deletion of their account.</li>
                        <li>Withdrawal of consent for optional data processing.</li>
                    </ul>
                    <p class="mt-2">Certain transaction, accounting, security or legally required records may need to be retained even after account closure, where permitted or required by law.</p>
                    <p class="mt-2">We will handle eligible requests within applicable legal timelines.</p>
                </div>

                {{-- 10. Cookies and Tracking Technologies --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">10. Cookies and Tracking Technologies</h2>
                    <p class="mt-2">Our website may use cookies and similar technologies to:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>Maintain login sessions.</li>
                        <li>Remember user preferences.</li>
                        <li>Improve website performance.</li>
                        <li>Understand website usage.</li>
                        <li>Protect accounts against suspicious activity.</li>
                    </ul>
                    <p class="mt-2">Users may manage cookies through their browser settings. Disabling certain cookies may affect website functionality.</p>
                    <p class="mt-2">Where required, we will obtain consent before using non-essential cookies or tracking technologies.</p>
                </div>

                {{-- 11. Marketing Communications and Notifications --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">11. Marketing Communications and Notifications</h2>
                    <p class="mt-2">We may send users service-related communications, including:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>OTP verification messages.</li>
                        <li>Registration confirmations.</li>
                        <li>Job application updates.</li>
                        <li>Vacancy notifications.</li>
                        <li>Subscription and payment notifications.</li>
                        <li>Important policy updates.</li>
                    </ul>
                    <p class="mt-2">Promotional communications will be sent in accordance with applicable consent and communication requirements.</p>
                    <p class="mt-2">Users may opt out of promotional messages through the available unsubscribe or preference options.</p>
                    <p class="mt-2">Essential account and security communications may continue where necessary to provide the services.</p>
                </div>

                {{-- 12. User Rights and Privacy Choices --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">12. User Rights and Privacy Choices</h2>
                    <p class="mt-2">Subject to applicable law, users may have the right to:</p>
                    <ol class="mt-2 list-decimal space-y-1 pl-5">
                        <li>Access information about their personal data.</li>
                        <li>Request correction or updating of inaccurate information.</li>
                        <li>Request deletion of personal data.</li>
                        <li>Withdraw consent where processing is based on consent.</li>
                        <li>Raise grievances regarding personal information.</li>
                        <li>Nominate another individual to exercise applicable rights in the event of death or incapacity, where provided by law.</li>
                    </ol>
                    <p class="mt-2">Requests can be submitted using the contact details provided below.</p>
                    <p class="mt-2">We may request reasonable verification before processing privacy-related requests.</p>
                </div>

                {{-- 13. Children's Privacy --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">13. Children's Privacy</h2>
                    <p class="mt-2">DrJobHub.co.in is intended for adults seeking professional employment and recruitment services.</p>
                    <p class="mt-2">The portal is not designed for children. We do not knowingly invite children to create professional recruitment accounts.</p>
                    <p class="mt-2">If we become aware that personal information has been collected from a child in violation of applicable law, we will take appropriate action.</p>
                </div>

                {{-- 14. Third-Party Websites --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">14. Third-Party Websites</h2>
                    <p class="mt-2">Our website may contain links to external websites, payment providers and other online services.</p>
                    <p class="mt-2">We are not responsible for the privacy practices or content of third-party websites.</p>
                    <p class="mt-2">Users should review the privacy policies of such services before providing personal information.</p>
                </div>

                {{-- 15. Data Breach and Security Incidents --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">15. Data Breach and Security Incidents</h2>
                    <p class="mt-2">If a personal data breach occurs, we will assess and respond to the incident in accordance with applicable legal requirements.</p>
                    <p class="mt-2">Where required, we will notify affected individuals and relevant authorities within the prescribed timelines.</p>
                    <p class="mt-2">We will take reasonable steps to investigate, contain and mitigate the incident.</p>
                </div>

                {{-- 16. Changes to This Privacy Policy --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">16. Changes to This Privacy Policy</h2>
                    <p class="mt-2">We may update this Privacy Policy from time to time to reflect changes in our services, technology or applicable laws.</p>
                    <p class="mt-2">The updated policy will be published on DrJobHub.co.in with a revised date.</p>
                    <p class="mt-2">Users are encouraged to review this page periodically.</p>
                </div>

                {{-- 17. Contact and Grievance Redressal --}}
                <div class="rounded-xl border border-[#d7e5f5] bg-[#f8fbff] p-6">
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">17. Contact and Grievance Redressal</h2>
                    <p class="mt-2">For privacy-related questions, data correction requests, account deletion requests or complaints, please contact:</p>
                    <ul class="mt-3 space-y-1 text-sm">
                        <li><strong>DrJobHub.co.in</strong></li>
                        <li>Connecting Doctors with Hospitals &ndash; Creating Better Healthcare Opportunities</li>
                        <li><strong>Website:</strong> <a href="https://drjobhub.co.in" class="font-semibold text-[#0b5ed7] hover:underline">https://drjobhub.co.in</a></li>
                        <li><strong>Email:</strong> <a href="mailto:admin@drjobhub.com" class="font-semibold text-[#0b5ed7] hover:underline">admin@drjobhub.com</a></li>
                        <li><strong>Location:</strong> Jaipur, Rajasthan, India</li>
                    </ul>
                    <div class="mt-4 border-t border-[#dce8f5] pt-3">
                        <p class="font-bold text-[#0f2d59]">Grievance Officer / Privacy Contact:</p>
                        <ul class="mt-1.5 space-y-1 text-sm">
                            <li><strong>Email:</strong> <a href="mailto:admin@drjobhub.com" class="font-semibold text-[#0b5ed7] hover:underline">admin@drjobhub.com</a></li>
                            <li><strong>Location:</strong> Jaipur, Rajasthan, India</li>
                        </ul>
                    </div>
                    <p class="mt-3 text-xs text-[#526a8a]">We will acknowledge and address grievances within the timelines prescribed under applicable law.</p>
                </div>

                {{-- 18. Applicable Law --}}
                <div>
                    <h2 class="text-lg font-extrabold text-[#0f2d59]">18. Applicable Law</h2>
                    <p class="mt-2">This Privacy Policy shall be governed by the laws of India, including applicable data protection and information technology laws.</p>
                    <p class="mt-2">Any disputes shall be subject to the jurisdiction of competent courts at <strong>Jaipur, Rajasthan</strong>, subject to applicable law.</p>
                </div>

                <div class="border-t border-[#e6eff8] pt-6 text-center">
                    <p class="text-base font-extrabold text-[#0f2d59]">DrJobHub.co.in</p>
                    <p class="mt-1 text-xs font-semibold text-[#0e8a4e]">Connecting Doctors with Hospitals &ndash; Creating Better Healthcare Opportunities.</p>
                    <p class="mt-2 text-xs text-[#526a8a]">Your privacy and trust are important to us. We are committed to handling personal information responsibly and securely.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
