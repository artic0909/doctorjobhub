@extends('frontend.layouts.app')

@section('title', 'Subscription Plans | DrJobHub.co.in')
@section('meta_description', 'Compare monthly and annual subscription plans for Doctors, Hospitals, Clinics, and Medical Colleges on DrJobHub.co.in.')

@section('content')
    <section class="py-16 sm:py-24 bg-[#F4F9FA] border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10">
                <div class="hero-animate inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-tealbrand/30 shadow-sm mb-4">
                    <span class="w-2 h-2 rounded-full bg-tealbrand"></span>
                    <span class="text-xs font-bold tracking-wider text-tealbrand uppercase">Subscription Plans &bull; Transparent Pricing</span>
                </div>
                <h1 class="hero-animate-delay-1 text-3xl sm:text-4xl font-extrabold text-navy tracking-tight">
                    Flexible Plans for Doctors, Hospitals &amp; Medical Colleges
                </h1>
                <p class="hero-animate-delay-2 text-slate-600 mt-3 text-sm sm:text-base leading-relaxed">
                    Choose the right plan to accelerate your medical career or scale verified healthcare recruitment across India.
                </p>

                <div class="mt-8 inline-flex items-center gap-1 p-1.5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <button id="billMonthlyBtn" type="button" onclick="setBillingCycle('monthly')" class="px-5 py-2 rounded-xl text-sm font-bold bg-tealbrand text-white shadow-sm transition-all">
                        Monthly
                    </button>
                    <button id="billAnnualBtn" type="button" onclick="setBillingCycle('annual')" class="px-5 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-navy transition-all inline-flex items-center gap-2">
                        <span>Annual</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold uppercase">Save 20%</span>
                    </button>
                </div>
            </div>

            <div id="pricingGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch"></div>

            <div class="mt-10 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-xs sm:text-sm font-semibold text-slate-600">
                <div class="flex items-center gap-2"><i class="fa-solid fa-rotate-left text-tealbrand"></i><span>Cancel anytime</span></div>
                <div class="flex items-center gap-2"><i class="fa-solid fa-file-invoice text-tealbrand"></i><span>GST Invoice included</span></div>
                <div class="flex items-center gap-2"><i class="fa-solid fa-shield-halved text-tealbrand"></i><span>Secure UPI / Card payments</span></div>
            </div>
        </div>
    </section>

    {{-- ==================== SUBSCRIPTION CHECKOUT MODAL ==================== --}}
    <div id="subscriptionModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-6 sm:p-8 relative max-h-[90vh] overflow-y-auto">
            <button type="button" onclick="closeSubscriptionModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tealbrand/10 text-tealbrand text-xs font-bold mb-3">
                <i class="fa-solid fa-crown"></i> Subscription Plan
            </span>
            <h3 id="subModalPlanName" class="text-2xl font-extrabold text-navy">Pro Doctor</h3>
            <div class="mt-2 p-3.5 rounded-2xl bg-[#F0FAFB] border border-tealbrand/20 flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-slate-500">Billing Cycle</div>
                    <div id="subModalCycle" class="text-sm font-bold text-navy capitalize">Monthly Billing</div>
                </div>
                <div class="text-right">
                    <div id="subModalPrice" class="text-xl font-extrabold text-tealbrand">₹499</div>
                    <div id="subModalPeriod" class="text-[11px] font-medium text-slate-500">per month</div>
                </div>
            </div>

            <form onsubmit="handleSubscriptionSubmit(event)" class="space-y-3.5 mt-5">
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Full Name / Institution Name</label>
                    <input type="text" required placeholder="e.g. Dr. Ananya Sharma / City Hospital" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-navy mb-1">Email Address</label>
                        <input type="email" required placeholder="name@example.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-navy mb-1">Phone Number</label>
                        <input type="tel" required placeholder="+91 98765 43210" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">GSTIN (Optional for Invoice)</label>
                    <input type="text" placeholder="22AAAAA0000A1Z5" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-tealbrand">
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-sm shadow-md transition-all">
                    Confirm &amp; Proceed <i class="fa-solid fa-arrow-right ml-2"></i>
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const subscriptionPlans = [
            { id: 'starter', name: 'Starter', audience: 'For individual doctors', monthlyPrice: 0, annualPrice: 0, ctaText: 'Get Started Free', popular: false, icon: 'fa-user-doctor', features: ['Verified doctor profile', 'Browse & apply to 5 jobs/month', 'Basic email job alerts', 'Standard search visibility'] },
            { id: 'pro-doctor', name: 'Pro Doctor', audience: 'For active specialists', monthlyPrice: 499, annualPrice: 399, ctaText: 'Choose Plan', popular: true, icon: 'fa-stethoscope', features: ['Unlimited job applications', 'Priority recruiter visibility', 'CME & conference discounts', 'Direct hospital chat', 'Medical resume builder'] },
            { id: 'hospital-clinic', name: 'Hospital & Clinic', audience: 'For regular hiring', monthlyPrice: 4999, annualPrice: 3999, ctaText: 'Choose Plan', popular: false, icon: 'fa-hospital', features: ['10 active job posts', 'Access 50,000+ verified doctors', 'Featured job boosts', 'Dedicated account manager', 'Built-in applicant tracking'] },
            { id: 'enterprise', name: 'Enterprise / College', audience: 'Hospital chains & advertisers', monthlyPrice: 14999, annualPrice: 11999, ctaText: 'Contact Sales', popular: false, icon: 'fa-building-columns', features: ['Unlimited job posts', 'Homepage spotlight ad placement', 'Bulk recruitment drives', 'Custom branding & API access', 'Priority 24/7 support'] }
        ];

        let billingCycle = 'monthly';
        function formatINR(amount) { return amount === 0 ? '₹0' : '₹' + amount.toLocaleString('en-IN'); }

        function setBillingCycle(cycle) {
            billingCycle = cycle;
            const monthlyBtn = document.getElementById('billMonthlyBtn');
            const annualBtn = document.getElementById('billAnnualBtn');
            if (cycle === 'monthly') {
                monthlyBtn.className = 'px-5 py-2 rounded-xl text-sm font-bold bg-tealbrand text-white shadow-sm transition-all';
                annualBtn.className = 'px-5 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-navy transition-all inline-flex items-center gap-2';
            } else {
                annualBtn.className = 'px-5 py-2 rounded-xl text-sm font-bold bg-tealbrand text-white shadow-sm transition-all inline-flex items-center gap-2';
                monthlyBtn.className = 'px-5 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-navy transition-all';
            }
            renderPricing();
        }

        function renderPricing() {
            const grid = document.getElementById('pricingGrid');
            if (!grid) return;
            grid.innerHTML = subscriptionPlans.map(plan => {
                const price = billingCycle === 'monthly' ? plan.monthlyPrice : plan.annualPrice;
                const priceText = formatINR(price);
                const periodText = price === 0 ? 'Forever Free' : (billingCycle === 'monthly' ? '/ month' : '/ month (billed annually)');
                const cardClasses = plan.popular
                    ? 'relative bg-white rounded-3xl border-2 border-tealbrand shadow-card-hover p-6 sm:p-7 flex flex-col justify-between lg:-translate-y-2 transition-all duration-300'
                    : 'relative bg-white/95 rounded-3xl border border-slate-200/80 shadow-glass hover:border-tealbrand/40 hover:shadow-card-hover hover:-translate-y-1 p-6 sm:p-7 flex flex-col justify-between transition-all duration-300';
                const btnClasses = plan.popular
                    ? 'w-full py-3 rounded-xl bg-tealbrand hover:bg-tealbrand-dark text-white font-bold text-sm shadow-md transition-all'
                    : 'w-full py-3 rounded-xl bg-navy hover:bg-navy-light text-white font-bold text-sm shadow-sm transition-all';

                return `
                    <article class="${cardClasses}">
                        ${plan.popular ? `<div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-3.5 py-1 rounded-full bg-tealbrand text-white text-[10px] font-extrabold uppercase tracking-wider shadow-md whitespace-nowrap"><i class="fa-solid fa-star text-amber-300 mr-1"></i> Most Popular</div>` : ''}
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-11 h-11 rounded-2xl ${plan.popular ? 'bg-tealbrand text-white' : 'bg-tealbrand/10 text-tealbrand'} flex items-center justify-center text-lg shrink-0"><i class="fa-solid ${plan.icon}"></i></div>
                                <div>
                                    <h3 class="text-lg font-extrabold text-navy leading-tight">${plan.name}</h3>
                                    <p class="text-xs text-slate-500 font-medium">${plan.audience}</p>
                                </div>
                            </div>
                            <div class="pb-5 mb-5 border-b border-slate-100">
                                <div class="text-3xl sm:text-4xl font-extrabold text-navy tracking-tight">${priceText}</div>
                                <div class="text-xs font-medium text-slate-500 mt-1">${periodText}</div>
                            </div>
                            <ul class="space-y-3 mb-7 text-sm text-slate-600">
                                ${plan.features.map(f => `<li class="flex items-start gap-2.5"><i class="fa-solid fa-circle-check text-tealbrand mt-0.5 shrink-0"></i><span>${f}</span></li>`).join('')}
                            </ul>
                        </div>
                        <button type="button" onclick="openSubscriptionModal('${plan.id}')" class="${btnClasses}">${plan.ctaText}</button>
                    </article>
                `;
            }).join('');
        }

        function openSubscriptionModal(planId) {
            const plan = subscriptionPlans.find(p => p.id === planId);
            if (!plan) return;
            const price = billingCycle === 'monthly' ? plan.monthlyPrice : plan.annualPrice;
            document.getElementById('subModalPlanName').textContent = plan.name;
            document.getElementById('subModalCycle').textContent = billingCycle === 'monthly' ? 'Monthly Billing' : 'Annual Billing (20% Off)';
            document.getElementById('subModalPrice').textContent = formatINR(price);
            document.getElementById('subModalPeriod').textContent = price === 0 ? 'Forever Free' : 'per month';
            document.getElementById('subscriptionModal').classList.remove('hidden');
        }
        function closeSubscriptionModal() { document.getElementById('subscriptionModal').classList.add('hidden'); }
        function handleSubscriptionSubmit(e) {
            e.preventDefault();
            const planName = document.getElementById('subModalPlanName').textContent;
            closeSubscriptionModal();
            showToast(`Request received for ${planName}! Our team will activate your plan shortly.`, 'fa-crown');
        }

        renderPricing();
    </script>
@endpush
