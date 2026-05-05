<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
        
        <div class="mb-10 pr-fade-up">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-[14px] text-[var(--color-text-secondary)] hover:text-white transition-colors mb-4 no-underline group">
                <span class="group-hover:-translate-x-1 transition-transform">←</span> Go Back
            </a>
            <h2 class="text-4xl font-bold text-white mb-2">
                <span class="text-red-400 drop-shadow-[0_0_10px_rgba(239,68,68,0.5)]">🚩</span> Submit a Report
            </h2>
            <p class="text-[var(--color-text-secondary)] font-medium">Let us know if something isn't right. We're here to help.</p>
        </div>

        <div class="pr-glass rounded-3xl overflow-hidden border border-black/10 dark:border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.5)] pr-fade-up pr-delay-1">
            <div class="p-8">
                <form method="POST" action="{{ route('reports.store') }}" class="space-y-8">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="pr-label text-white block mb-2">Report Type</label>
                            <select name="type" class="pr-input h-14 bg-[var(--color-bg-base)] text-white" required>
                                <option value="booking_dispute">Booking Dispute</option>
                                <option value="listing_issue">Listing Issue</option>
                                <option value="payment_issue">Payment Issue</option>
                                <option value="fraud">Fraud / Scam</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="pr-label text-white block mb-2">Subject</label>
                            <input type="text" name="subject" placeholder="Brief summary of the issue" class="pr-input h-14" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="pr-label text-white block mb-2">Related Booking <span class="text-[var(--color-text-muted)] font-normal text-[11px] ml-1">(optional)</span></label>
                            <select name="booking_id" class="pr-input h-14 bg-[var(--color-bg-base)] text-white">
                                <option value="">None / Not Applicable</option>
                                @foreach ($myBookings as $booking)
                                    <option value="{{ $booking->id }}">#{{ $booking->id }} — {{ $booking->listing?->title }} ({{ $booking->start_date->format('M d, Y') }})</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label class="pr-label text-white block mb-2">Related Listing <span class="text-[var(--color-text-muted)] font-normal text-[11px] ml-1">(optional)</span></label>
                            <select name="listing_id" class="pr-input h-14 bg-[var(--color-bg-base)] text-white">
                                <option value="">None / Not Applicable</option>
                                @foreach ($myListings as $listing)
                                    <option value="{{ $listing->id }}">{{ $listing->title }} — Rs {{ number_format($listing->price_per_day) }}/day</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="pr-label text-white block mb-2">Detailed Description</label>
                        <textarea name="description" rows="6" placeholder="Please provide as much detail as possible to help us investigate..." class="pr-input py-4 resize-none" required></textarea>
                        <p class="text-[11px] text-[var(--color-text-muted)] mt-2 italic font-medium">Your report will be reviewed by our moderation team within 24 hours.</p>
                    </div>

                    <div class="pt-4 border-t border-black/10 dark:border-white/10 flex justify-end">
                        <button type="submit" class="pr-btn pr-btn-primary px-10 py-4 text-[16px] shadow-[0_10px_30px_rgba(0,114,255,0.4)]">
                            Submit Report 🚀
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
