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

                <div class="pr-legal-kicker">Privacy Policy</div>

                <h1 class="mt-5 text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-[1.02]" style="letter-spacing:-0.05em;">
                    How we collect,
                    <span class="text-cyan-300">use, and protect data</span>
                </h1>

                <p class="mt-5 max-w-3xl text-[15px] sm:text-[16px] text-white/70 leading-8">
                    This Privacy Policy explains what information PAK RENTALS collects, how it is used to operate the platform,
                    and what steps we take to improve security, trust, and user experience.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">
                    <div class="pr-legal-summary">
                        <div class="pr-legal-summary-label">Effective Date</div>
                        <div class="text-white font-bold">April 24, 2026</div>
                    </div>
                    <div class="pr-legal-summary">
                        <div class="pr-legal-summary-label">Covers</div>
                        <div class="text-white font-bold">Visitors, registered users, hosts, renters, and support interactions</div>
                    </div>
                    <div class="pr-legal-summary">
                        <div class="pr-legal-summary-label">Focus</div>
                        <div class="text-white font-bold">Transparency around account data, payments, communication, and safety checks</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-[260px_minmax(0,1fr)] gap-6">
            <aside class="pr-glass rounded-3xl border border-black/10 dark:border-white/10 p-4 h-max pr-fade-up">
                <p class="text-[11px] font-black uppercase tracking-[0.18em] text-cyan-400 mb-4">On This Page</p>
                <div class="flex flex-col gap-3">
                    <a href="#information" class="pr-legal-anchor">Information We Collect</a>
                    <a href="#usage" class="pr-legal-anchor">How We Use Data</a>
                    <a href="#sharing" class="pr-legal-anchor">When We Share Data</a>
                    <a href="#security" class="pr-legal-anchor">Security</a>
                    <a href="#retention" class="pr-legal-anchor">Retention</a>
                    <a href="#rights" class="pr-legal-anchor">Your Choices</a>
                    <a href="#cookies" class="pr-legal-anchor">Cookies</a>
                    <a href="#contact" class="pr-legal-anchor">Contact</a>
                </div>
            </aside>

            <div class="space-y-5">
                <section id="information" class="pr-legal-card pr-fade-up">
                    <h2>1. Information We Collect</h2>
                    <p>
                        We may collect information you provide directly, such as your name, email, phone number, city,
                        booking details, listing information, messages, payment-related details, and support requests.
                    </p>
                    <ul>
                        <li>Account and profile details you submit when registering or updating your account.</li>
                        <li>Listing, booking, review, and communication data created through platform use.</li>
                        <li>Technical information such as browser, device, session, and usage data.</li>
                    </ul>
                </section>

                <section id="usage" class="pr-legal-card pr-fade-up">
                    <h2>2. How We Use Information</h2>
                    <p>
                        We use information to operate the marketplace, process bookings, support account security,
                        improve platform features, reduce fraud, and communicate important service updates.
                    </p>
                    <ul>
                        <li>To create and manage accounts, listings, bookings, and payments.</li>
                        <li>To send transactional alerts, approvals, notifications, and support responses.</li>
                        <li>To monitor abuse, detect suspicious activity, and protect users and the platform.</li>
                    </ul>
                </section>

                <section id="sharing" class="pr-legal-card pr-fade-up">
                    <h2>3. When We Share Information</h2>
                    <p>
                        We do not sell personal data as part of normal platform operations. We may share limited information
                        when it is necessary to complete bookings, comply with legal requirements, provide services, or protect the platform.
                    </p>
                    <ul>
                        <li>With other users when a booking, listing, or message interaction requires it.</li>
                        <li>With payment, verification, hosting, or infrastructure providers supporting platform operations.</li>
                        <li>With authorities or advisers when required by law, policy enforcement, or fraud review.</li>
                    </ul>
                </section>

                <section id="security" class="pr-legal-card pr-fade-up">
                    <h2>4. Security and Protection</h2>
                    <p>
                        We use reasonable administrative and technical measures to protect user information, but no system is completely risk-free.
                        Users are also responsible for safeguarding their account credentials and reporting suspicious activity quickly.
                    </p>
                </section>

                <section id="retention" class="pr-legal-card pr-fade-up">
                    <h2>5. Data Retention</h2>
                    <p>
                        We keep information for as long as it is reasonably needed to operate the platform, comply with legal obligations,
                        resolve disputes, enforce policies, or maintain records related to account and booking history.
                    </p>
                </section>

                <section id="rights" class="pr-legal-card pr-fade-up">
                    <h2>6. Your Choices and Rights</h2>
                    <p>
                        You may be able to review or update parts of your account information directly through the platform.
                        You can also contact support regarding corrections, account concerns, or questions about how your information is handled.
                    </p>
                    <ul>
                        <li>You can update profile details from your account where that functionality is available.</li>
                        <li>You may request help with account issues, security concerns, or record corrections.</li>
                        <li>Some information may still be retained where necessary for legal, fraud, or platform integrity reasons.</li>
                    </ul>
                </section>

                <section id="cookies" class="pr-legal-card pr-fade-up">
                    <h2>7. Cookies and Session Data</h2>
                    <p>
                        We may use cookies or similar technologies to maintain sessions, improve performance, remember preferences,
                        and better understand how users interact with the platform.
                    </p>
                </section>

                <section id="changes" class="pr-legal-card pr-fade-up">
                    <h2>8. Policy Updates</h2>
                    <p>
                        We may update this Privacy Policy over time as the platform evolves. When significant changes are made,
                        we may update the effective date and publish the revised version on this page.
                    </p>
                </section>

                <section id="contact" class="pr-legal-card pr-fade-up">
                    <h2>9. Contact</h2>
                    <p>
                        If you have questions about this Privacy Policy or how your information is handled on PAK RENTALS,
                        please contact the platform through the support and contact options available on the site.
                    </p>
                </section>
            </div>
        </section>
    </div>
</x-app-layout>
