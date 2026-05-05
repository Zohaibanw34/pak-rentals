<x-app-layout>
    @push('styles')
    <style>
        .pr-legal-shell {
            position: relative;
            overflow: hidden;
            border-radius: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background:
                radial-gradient(circle at top right, rgba(0, 200, 255, 0.12), transparent 24rem),
                linear-gradient(135deg, rgba(7, 14, 28, 0.96), rgba(10, 21, 44, 0.92));
            box-shadow: 0 28px 80px rgba(0, 0, 0, 0.42);
        }

        .pr-legal-shell::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, rgba(255, 255, 255, 0.05), transparent 32%, transparent 72%, rgba(0, 200, 255, 0.07));
            pointer-events: none;
        }

        .pr-legal-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.55rem 0.95rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.04);
            color: #8fe7ff;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .pr-legal-kicker::before {
            content: '';
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #00f2fe, #38bdf8);
            box-shadow: 0 0 14px rgba(0, 242, 254, 0.45);
        }

        .pr-legal-summary {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1.25rem;
            padding: 1.1rem 1rem;
            min-height: 100%;
        }

        .pr-legal-summary-label {
            color: rgba(143, 231, 255, 0.72);
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            margin-bottom: 0.45rem;
        }

        .pr-legal-card {
            background: rgba(7, 13, 28, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1.5rem;
            padding: 1.4rem 1.25rem;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04);
        }

        .pr-legal-card h2 {
            color: #ffffff;
            font-size: 1.15rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
        }

        .pr-legal-card p,
        .pr-legal-card li {
            color: rgba(210, 226, 242, 0.8);
            line-height: 1.8;
            font-size: 0.97rem;
        }

        .pr-legal-card ul {
            margin-top: 0.75rem;
            padding-left: 1.1rem;
        }

        .pr-legal-card li + li {
            margin-top: 0.45rem;
        }

        .pr-legal-anchor {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.8rem 1rem;
            border-radius: 999px;
            text-decoration: none;
            color: #eefbff;
            font-size: 0.82rem;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.04);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .pr-legal-anchor:hover {
            transform: translateY(-2px);
            border-color: rgba(0, 200, 255, 0.28);
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.28), 0 0 24px rgba(0, 200, 255, 0.08);
        }

        @media (max-width: 640px) {
            .pr-legal-shell {
                border-radius: 1.5rem;
            }

            .pr-legal-card {
                border-radius: 1.2rem;
                padding: 1.15rem 1rem;
            }
        }
    </style>
    @endpush

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-20">
        <section class="pr-legal-shell pr-fade-up p-6 sm:p-8 lg:p-10 mb-8">
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="pr-section-link pr-section-link-large mb-6">
                    <span>&larr;</span>
                    Back to Home
                </a>

                <div class="pr-legal-kicker">Terms of Service</div>

                <h1 class="mt-5 text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-[1.02]" style="letter-spacing:-0.05em;">
                    Clear rules for
                    <span class="text-cyan-300">safe renting</span>
                </h1>

                <p class="mt-5 max-w-3xl text-[15px] sm:text-[16px] text-white/70 leading-8">
                    These Terms of Service explain how PAK RENTALS works, what users can expect from the platform,
                    and the responsibilities hosts and renters accept when using our marketplace.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">
                    <div class="pr-legal-summary">
                        <div class="pr-legal-summary-label">Effective Date</div>
                        <div class="text-white font-bold">April 24, 2026</div>
                    </div>
                    <div class="pr-legal-summary">
                        <div class="pr-legal-summary-label">Applies To</div>
                        <div class="text-white font-bold">Hosts, renters, and visitors using PAK RENTALS</div>
                    </div>
                    <div class="pr-legal-summary">
                        <div class="pr-legal-summary-label">Main Purpose</div>
                        <div class="text-white font-bold">Create safe, transparent, and trusted rentals across Pakistan</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-[260px_minmax(0,1fr)] gap-6">
            <aside class="pr-glass rounded-3xl border border-black/10 dark:border-white/10 p-4 h-max pr-fade-up">
                <p class="text-[11px] font-black uppercase tracking-[0.18em] text-cyan-400 mb-4">On This Page</p>
                <div class="flex flex-col gap-3">
                    <a href="#acceptance" class="pr-legal-anchor">Acceptance</a>
                    <a href="#accounts" class="pr-legal-anchor">Accounts</a>
                    <a href="#marketplace" class="pr-legal-anchor">Marketplace Use</a>
                    <a href="#payments" class="pr-legal-anchor">Payments</a>
                    <a href="#conduct" class="pr-legal-anchor">User Conduct</a>
                    <a href="#liability" class="pr-legal-anchor">Liability</a>
                    <a href="#termination" class="pr-legal-anchor">Termination</a>
                    <a href="#contact" class="pr-legal-anchor">Contact</a>
                </div>
            </aside>

            <div class="space-y-5">
                <section id="acceptance" class="pr-legal-card pr-fade-up">
                    <h2>1. Acceptance of Terms</h2>
                    <p>
                        By accessing or using PAK RENTALS, you agree to follow these Terms of Service and any applicable
                        laws, platform policies, and booking rules shown on the site. If you do not agree, you should not use the platform.
                    </p>
                </section>

                <section id="accounts" class="pr-legal-card pr-fade-up">
                    <h2>2. Accounts and Eligibility</h2>
                    <p>
                        You are responsible for providing accurate information when creating an account and for keeping your login credentials secure.
                        You may not create accounts using false identities, misleading contact details, or information that belongs to someone else.
                    </p>
                    <ul>
                        <li>You must be legally able to enter into rental arrangements.</li>
                        <li>You are responsible for activity that happens through your account.</li>
                        <li>We may request identity, payment, or verification details when needed.</li>
                    </ul>
                </section>

                <section id="marketplace" class="pr-legal-card pr-fade-up">
                    <h2>3. Marketplace Use</h2>
                    <p>
                        PAK RENTALS provides a platform for hosts to list items or spaces and for renters to discover and book them.
                        Listings must be accurate, lawful, and honestly described. Renters must review listing details carefully before booking.
                    </p>
                    <ul>
                        <li>Hosts must only list items they are authorized to rent out.</li>
                        <li>Listing photos, prices, availability, and conditions must not be misleading.</li>
                        <li>Renters must use rented items lawfully and return them in the agreed condition, subject to fair wear and tear.</li>
                    </ul>
                </section>

                <section id="payments" class="pr-legal-card pr-fade-up">
                    <h2>4. Payments, Fees, and Booking Flow</h2>
                    <p>
                        Some bookings may require payment through supported methods on the platform. Platform fees, booking totals,
                        and payment status are shown during the booking flow. Hosts and renters are responsible for reviewing the final amount before confirming.
                    </p>
                    <ul>
                        <li>Payment confirmation may be required before a booking becomes active.</li>
                        <li>Refunds, reversals, or disputes may depend on the booking status and platform review.</li>
                        <li>We may delay or restrict transactions where fraud, abuse, or policy violations are suspected.</li>
                    </ul>
                </section>

                <section id="conduct" class="pr-legal-card pr-fade-up">
                    <h2>5. Prohibited Conduct</h2>
                    <p>
                        You may not use PAK RENTALS to commit fraud, impersonate others, avoid fees, post unlawful items,
                        abuse another user, or interfere with platform operations.
                    </p>
                    <ul>
                        <li>No fake listings, fake reviews, or manipulated ratings.</li>
                        <li>No harassment, threats, scams, or harmful behavior.</li>
                        <li>No attempts to bypass safety checks, moderation, or payment protections.</li>
                    </ul>
                </section>

                <section id="liability" class="pr-legal-card pr-fade-up">
                    <h2>6. Platform Role and Liability</h2>
                    <p>
                        PAK RENTALS operates as a marketplace platform. We work to improve trust, moderation, and transparency,
                        but we do not guarantee that every listing, user, or transaction will be risk-free. Users remain responsible
                        for their own decisions, communications, and agreements made through the platform.
                    </p>
                    <ul>
                        <li>We do not take ownership of listed items unless clearly stated otherwise.</li>
                        <li>We may review disputes, but we do not guarantee a particular outcome in every case.</li>
                        <li>To the extent permitted by law, our liability is limited to the platform services we directly provide.</li>
                    </ul>
                </section>

                <section id="termination" class="pr-legal-card pr-fade-up">
                    <h2>7. Suspension and Termination</h2>
                    <p>
                        We may suspend, restrict, or terminate access to the platform if we believe an account has violated these terms,
                        created safety risks, provided false information, or engaged in abusive or fraudulent behavior.
                    </p>
                </section>

                <section id="changes" class="pr-legal-card pr-fade-up">
                    <h2>8. Changes to These Terms</h2>
                    <p>
                        We may update these terms as the platform grows. When material changes are made, we may update the effective date
                        and publish the revised version on this page. Continued use of PAK RENTALS after changes means you accept the updated terms.
                    </p>
                </section>

                <section id="contact" class="pr-legal-card pr-fade-up">
                    <h2>9. Contact</h2>
                    <p>
                        If you have questions about these Terms of Service, contact the PAK RENTALS team through the platform support flow
                        or the contact options made available on the site.
                    </p>
                </section>
            </div>
        </section>
    </div>
</x-app-layout>
