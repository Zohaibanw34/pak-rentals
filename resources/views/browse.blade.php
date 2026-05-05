<x-app-layout>
    @push('styles')
    <style>
        .pr-browse-back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.9rem;
            min-height: 3.5rem;
            padding: 0.7rem 1.2rem;
            border-radius: 999px;
            text-decoration: none;
            color: #f8fbff;
            font-size: 0.88rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            background: linear-gradient(135deg, rgba(8, 17, 34, 0.92), rgba(14, 30, 60, 0.88));
            border: 1px solid rgba(110, 217, 255, 0.18);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.06), 0 0 24px rgba(0, 200, 255, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .pr-browse-back-link:hover {
            transform: translateY(-2px);
            border-color: rgba(110, 217, 255, 0.34);
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.34), 0 0 34px rgba(0, 200, 255, 0.16);
        }

        .pr-browse-back-icon {
            width: 2.2rem;
            height: 2.2rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #00d4ff, #2563eb);
            color: #03111f;
            font-size: 1rem;
            box-shadow: 0 10px 24px rgba(0, 200, 255, 0.28);
            transition: transform 0.3s ease;
        }

        .pr-browse-back-link:hover .pr-browse-back-icon {
            transform: translateX(-3px);
        }

        .pr-browse-hero {
            position: relative;
            overflow: hidden;
            margin-bottom: 2.75rem;
            padding: 2rem 1.4rem 1.4rem;
            border-radius: 28px;
            background: radial-gradient(circle at top right, rgba(0, 200, 255, 0.14), transparent 32%), linear-gradient(135deg, rgba(7, 14, 28, 0.96), rgba(10, 21, 44, 0.92));
            border: 1px solid rgba(255, 255, 255, 0.07);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.42);
        }

        .pr-browse-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, rgba(255, 255, 255, 0.06), transparent 30%, transparent 70%, rgba(0, 200, 255, 0.08));
            pointer-events: none;
        }

        .pr-browse-topbar {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.9rem;
        }

        .pr-browse-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            min-height: 3.5rem;
            padding: 0.7rem 1.2rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #8fe7ff;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .pr-browse-kicker::before {
            content: '';
            width: 0.55rem;
            height: 0.55rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #00f2fe, #38bdf8);
            box-shadow: 0 0 14px rgba(0, 242, 254, 0.45);
        }

        .pr-browse-title {
            position: relative;
            z-index: 1;
            font-size: clamp(2.5rem, 6vw, 4.8rem);
            line-height: 1.06;
            letter-spacing: -0.05em;
            font-weight: 900;
            color: #ffffff;
            text-wrap: balance;
            margin-top: 1.35rem;
        }

        .pr-browse-title-accent {
            display: inline-block;
            color: #8fe7ff;
            text-shadow:
                0 0 18px rgba(88, 216, 255, 0.22),
                0 0 34px rgba(88, 216, 255, 0.12);
            padding-right: 0.04em;
            padding-bottom: 0.08em;
        }

        .pr-browse-subtitle {
            position: relative;
            z-index: 1;
            max-width: 42rem;
            margin-top: 1rem;
            color: rgba(204, 225, 244, 0.76);
            font-size: 1rem;
            font-weight: 500;
            line-height: 1.75;
        }

        @media (max-width: 900px) {
            .pr-browse-hero {
                padding: 1.6rem 1.15rem 1.2rem;
            }

            .pr-browse-title {
                font-size: clamp(2.2rem, 7vw, 3.7rem);
            }

            .pr-browse-kicker {
                font-size: 0.68rem;
                letter-spacing: 0.14em;
            }
        }

        @media (max-width: 640px) {
            .pr-browse-hero {
                padding: 1.25rem 1rem 1rem;
                border-radius: 22px;
            }

            .pr-browse-topbar {
                gap: 0.75rem;
            }

            .pr-browse-back-link,
            .pr-browse-kicker {
                width: 100%;
                justify-content: center;
                min-height: 3.2rem;
                padding: 0.65rem 1rem;
            }

            .pr-browse-back-link {
                font-size: 0.82rem;
            }

            .pr-browse-back-icon {
                width: 2rem;
                height: 2rem;
                font-size: 0.92rem;
            }

            .pr-browse-kicker {
                font-size: 0.64rem;
                letter-spacing: 0.12em;
                text-align: center;
                white-space: normal;
                line-height: 1.4;
            }

            .pr-browse-title {
                margin-top: 1rem;
                font-size: clamp(2rem, 10vw, 3rem);
                line-height: 1.02;
            }

            .pr-browse-subtitle {
                font-size: 0.94rem;
                line-height: 1.65;
            }
        }
    </style>
    @endpush

    <div class="relative z-10 max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-16">
        <div class="pr-browse-hero pr-fade-up">
            <div class="pr-browse-topbar">
                <a href="{{ route('home') }}" class="pr-browse-back-link">
                    <span class="pr-browse-back-icon" aria-hidden="true">&larr;</span>
                    <span>Back to Home</span>
                </a>

                <div class="pr-browse-kicker">Verified rentals across Pakistan</div>
            </div>

            <h1 class="pr-browse-title">
                Browse <span class="pr-browse-title-accent">Listings</span>
            </h1>

            <p class="pr-browse-subtitle">
                Discover homes, vehicles, electronics, and standout rental finds with a cleaner, sharper view that feels premium from the first glance.
            </p>
        </div>

        <livewire:listings.browse-listings />
    </div>
</x-app-layout>
