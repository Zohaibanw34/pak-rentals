<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Category;
use App\Models\FeaturedListing;
use App\Models\Listing;
use App\Models\Message;
use App\Models\Payment;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RandomDataSeeder extends Seeder
{
    // Pakistani names pool
    private array $maleNames   = ['Ali','Usman','Ahmed','Hassan','Bilal','Kamran','Tariq','Imran','Zubair','Faisal','Asad','Hamza','Omer','Saad','Waqas','Junaid','Adeel','Fahad','Shahid','Rizwan','Nasir','Arif','Khalid','Tahir','Waseem'];
    private array $femaleNames = ['Ayesha','Fatima','Zara','Sana','Hina','Nadia','Rabia','Amna','Sara','Maryam','Iqra','Noor','Maham','Sadia','Uzma','Farah','Bushra','Shazia','Rukhsana','Mehwish'];
    private array $surnames    = ['Khan','Ahmed','Ali','Hassan','Malik','Chaudhry','Sheikh','Butt','Iqbal','Siddiqui','Qureshi','Mirza','Baig','Raza','Hussain','Nawaz','Javed','Aslam','Riaz','Mehmood','Farooq','Anwar','Zafar','Latif','Rehman'];
    private array $cities      = ['Lahore','Karachi','Islamabad','Rawalpindi','Faisalabad','Multan','Peshawar','Quetta','Sialkot','Gujranwala','Hyderabad','Bahawalpur','Sargodha','Sukkur','Larkana','Sheikhupura','Rahim Yar Khan','Jhang','Gujrat','Mardan'];
    private array $areas       = ['DHA','Gulberg','Model Town','Bahria Town','Johar Town','Clifton','Defence','F-7','F-10','G-9','Saddar','Cantt','Gulshan-e-Iqbal','North Nazimabad','Hayatabad','University Town','Wapda Town','Valencia','Askari','PAF Colony'];

    public function run(): void
    {
        Role::findOrCreate('user', 'web');

        $this->command->info('Creating 60 random users...');
        $users = $this->createUsers(60);

        $categories = Category::all()->keyBy('slug');
        if ($categories->isEmpty()) {
            $this->call(CategorySeeder::class);
            $categories = Category::all()->keyBy('slug');
        }

        $this->command->info('Creating 80 random listings...');
        $listings = $this->createListings($users, $categories);

        $this->command->info('Creating featured listings...');
        $this->createFeatured($listings);

        $this->command->info('Creating 150 bookings with payments & reviews...');
        $this->createBookings($listings, $users);

        $this->command->info('Creating 80 messages...');
        $this->createMessages($listings, $users);

        $this->command->info('Creating 15 reports...');
        $this->createReports($listings, $users);

        $counts = [
            User::count(), Listing::count(), Booking::count(),
            Review::count(), Message::count(), Report::count(),
        ];
        $this->command->info("Done! Users:{$counts[0]} Listings:{$counts[1]} Bookings:{$counts[2]} Reviews:{$counts[3]} Messages:{$counts[4]} Reports:{$counts[5]}");
    }

    private function name(bool $female = false): string
    {
        $first = $female
            ? $this->femaleNames[array_rand($this->femaleNames)]
            : $this->maleNames[array_rand($this->maleNames)];
        return $first . ' ' . $this->surnames[array_rand($this->surnames)];
    }

    private function city(): string { return $this->cities[array_rand($this->cities)]; }
    private function area(): string { return $this->areas[array_rand($this->areas)]; }
    private function phone(): string { return '03' . rand(0,4) . rand(10000000,99999999); }

    private function createUsers(int $count): array
    {
        $users = [];
        for ($i = 0; $i < $count; $i++) {
            $female = $i % 3 === 0;
            $name   = $this->name($female);
            $slug   = strtolower(str_replace(' ', '.', $name)) . rand(10,99);
            $u = User::updateOrCreate(
                ['email' => $slug . '@test.com'],
                [
                    'name'               => $name,
                    'phone'              => $this->phone(),
                    'city'               => $this->city(),
                    'password'           => Hash::make('password'),
                    'email_verified_at'  => now()->subDays(rand(1,365)),
                    'preferred_language' => rand(0,1) ? 'English' : 'Urdu',
                ]
            );
            $u->syncRoles(['user']);
            $users[] = $u;
        }
        return $users;
    }
    private function createListings(array $users, $categories): array
    {
        $listings = [];
        $commissionRate = config('rentals.commission_rate', 0.12);

        $templates = [
            'properties' => [
                ['3-Bedroom House in {area}','Fully furnished 3-bedroom house with modern kitchen, 24/7 security, backup generator and parking. Perfect for families.',4500,28000,95000,15000],
                ['Luxury Apartment — {area}','Stunning high-floor apartment with city views. 2 bedrooms, 2 bathrooms, gym access and concierge.',8000,50000,180000,25000],
                ['Studio Flat in {area}','Modern studio with high-speed WiFi, fully furnished, utilities included. Ideal for professionals.',3000,18000,60000,8000],
                ['Commercial Shop — {area}','Prime commercial space, ground floor, high foot traffic. Suitable for retail or office.',5000,null,120000,40000],
                ['Furnished Room — {area}','Single furnished room with attached bathroom. WiFi, electricity and water included.',1500,9000,30000,4000],
                ['5-Marla House — {area}','Well-maintained 5-marla house with lawn, 3 bedrooms, drawing room and servant quarter.',6000,38000,130000,20000],
                ['Penthouse Suite — {area}','Exclusive penthouse with rooftop terrace, 4 bedrooms, premium furnishing and panoramic views.',15000,95000,350000,50000],
                ['Office Space — {area}','Professional office space with meeting room, reception and high-speed internet.',7000,42000,150000,30000],
            ],
            'vehicles' => [
                ['Toyota Corolla 2022 — Self Drive','Well-maintained Corolla with full insurance, tracker and 24/7 roadside assistance. Fuel not included.',5500,35000,120000,20000],
                ['Honda CD 70 Motorcycle','Reliable CD 70 in excellent condition. Helmet provided. Valid CNIC required.',800,5000,16000,3000],
                ['Suzuki Alto 2021 — With Driver','Alto with experienced driver. Ideal for city tours and airport transfers.',3500,22000,80000,10000],
                ['Toyota Hilux Revo — 4x4','Powerful 4x4 pickup for off-road adventures. Full insurance included.',12000,75000,250000,40000],
                ['Honda Civic 2023 — Self Drive','Latest Civic with sunroof, automatic transmission. Tracker installed.',8000,50000,170000,25000],
                ['Rickshaw — Daily Hire','Auto-rickshaw with driver for city commuting. Affordable and convenient.',600,3500,12000,2000],
                ['Coaster Bus — 30 Seats','30-seat coaster for events, school trips and corporate travel. Driver included.',15000,90000,300000,50000],
                ['Yamaha YBR 125','Fuel-efficient 125cc bike. Perfect for daily commuting. Helmet included.',1200,7500,25000,5000],
            ],
            'electronics' => [
                ['Sony A7 III Camera Kit','Professional mirrorless camera with 24-70mm lens, 2 batteries and carrying case.',4500,28000,null,15000],
                ['Dell XPS 15 Laptop','Intel i7, 16GB RAM, 512GB SSD. Ideal for developers and designers.',2500,15000,50000,10000],
                ['Epson 4K Projector','3500 lumens projector with HDMI cable and carry bag. Perfect for events.',3000,18000,null,8000],
                ['DJI Mavic 3 Drone','Professional drone with 4K camera, 3 batteries and carrying case.',6000,38000,null,20000],
                ['Canon EOS R5 Camera','45MP mirrorless with 4K video. Includes 50mm lens and accessories.',5500,35000,null,18000],
                ['MacBook Pro M3','Apple M3 chip, 16GB RAM, 512GB SSD. Perfect for creative professionals.',4000,25000,85000,15000],
                ['PlayStation 5 Console','PS5 with 2 controllers and 5 games. Perfect for events and parties.',2000,12000,null,8000],
                ['Ring Light + Tripod Kit','Professional 18-inch ring light with tripod and phone holder for content creation.',800,5000,null,3000],
            ],
            'shadi-wear' => [
                ['Bridal Lehenga — Crimson & Gold','Hand-embroidered bridal lehenga with dupatta and blouse. Size M-L adjustable.',8000,null,null,20000],
                ['Groom Sherwani — Navy Blue','Premium sherwani with gold embroidery. Includes khussa and turban. Size 40-42.',5000,null,null,15000],
                ['Mehndi Dress — Yellow & Green','Vibrant mehndi outfit with heavy embroidery. Includes dupatta. Size S-M.',4000,null,null,12000],
                ['Walima Gown — Ivory White','Elegant walima gown with pearl work. Includes matching accessories. Size M.',6000,null,null,18000],
                ['Baraat Sherwani — Maroon','Royal maroon sherwani with silver embroidery. Complete set with accessories.',7000,null,null,20000],
                ['Bridal Jewelry Set','Complete bridal jewelry set with necklace, earrings, maang tikka and bangles.',3000,null,null,10000],
            ],
            'tools' => [
                ['Bosch Power Drill Set','Cordless drill with 20 bits, 2 batteries and charger. For renovation work.',1200,7000,22000,5000],
                ['Concrete Mixer Machine','200L electric mixer. Delivery available. Operator on request.',3500,20000,65000,12000],
                ['Angle Grinder — Heavy Duty','9-inch angle grinder for cutting and grinding metal and stone.',1000,6000,20000,4000],
                ['Scaffolding Set — 3 Floors','Complete scaffolding for 3-floor construction. Delivery and setup included.',8000,48000,160000,25000],
                ['Generator — 5KVA','5KVA petrol generator. Perfect for events and power outages.',2500,15000,50000,10000],
                ['Pressure Washer','High-pressure washer for cars, driveways and buildings.',1500,9000,30000,6000],
            ],
        ];

        foreach ($templates as $catSlug => $items) {
            $cat = $categories->get($catSlug);
            if (!$cat) continue;

            foreach ($items as $item) {
                [$titleTpl, $desc, $day, $week, $month, $deposit] = $item;
                $city = $this->city();
                $area = $this->area();
                $title = str_replace('{area}', $area, $titleTpl);
                $host  = $users[array_rand($users)];

                // Create 2-4 variations per template
                $variations = rand(2, 4);
                for ($v = 0; $v < $variations; $v++) {
                    $priceMultiplier = [0.7, 0.85, 1.0, 1.15, 1.3][rand(0,4)];
                    $status = rand(0,9) < 8 ? 'approved' : (rand(0,1) ? 'pending' : 'rejected');
                    $isFeatured = rand(0,9) < 2;

                    $listing = Listing::create([
                        'user_id'          => $users[array_rand($users)]->id,
                        'category_id'      => $cat->id,
                        'title'            => $title . ($v > 0 ? ' #'.($v+1) : ''),
                        'description'      => $desc . ' Located in ' . $area . ', ' . $city . '.',
                        'price_per_day'    => round($day * $priceMultiplier),
                        'price_per_week'   => $week ? round($week * $priceMultiplier) : null,
                        'price_per_month'  => $month ? round($month * $priceMultiplier) : null,
                        'security_deposit' => round($deposit * $priceMultiplier),
                        'location_city'    => $city,
                        'location_area'    => $area,
                        'images'           => [],
                        'status'           => $status,
                        'is_featured'      => $isFeatured,
                        'meta'             => ['condition' => ['excellent','good','fair'][rand(0,2)]],
                        'created_at'       => now()->subDays(rand(1,180)),
                    ]);
                    $listings[] = $listing;
                }
            }
        }
        return $listings;
    }

    private function createFeatured(array $listings): void
    {
        $featured = array_filter($listings, fn($l) => $l->is_featured && $l->status === 'approved');
        foreach ($featured as $listing) {
            FeaturedListing::firstOrCreate(
                ['listing_id' => $listing->id],
                [
                    'starts_at' => now()->subDays(rand(1,10)),
                    'ends_at'   => now()->addDays(rand(15,30)),
                    'amount'    => 2500,
                    'is_active' => true,
                ]
            );
        }
    }

    private function createBookings(array $listings, array $users): void
    {
        $approvedListings = array_values(array_filter($listings, fn($l) => $l->status === 'approved'));
        if (empty($approvedListings)) return;

        $commissionRate = config('rentals.commission_rate', 0.12);
        $gateways = ['jazzcash','easypaisa','bank-transfer'];
        $statuses = [
            'completed' => 40,
            'active'    => 15,
            'approved'  => 15,
            'pending'   => 20,
            'cancelled' => 7,
            'rejected'  => 3,
        ];

        $created = 0;
        $attempts = 0;

        while ($created < 150 && $attempts < 600) {
            $attempts++;
            $listing = $approvedListings[array_rand($approvedListings)];
            $renter  = $users[array_rand($users)];
            if ($renter->id === $listing->user_id) continue;

            // Pick status weighted
            $rand = rand(1,100);
            $cumulative = 0;
            $status = 'pending';
            foreach ($statuses as $s => $weight) {
                $cumulative += $weight;
                if ($rand <= $cumulative) { $status = $s; break; }
            }

            $daysAgo  = rand(1, 120);
            $duration = rand(1, 14);
            $start    = now()->subDays($daysAgo)->startOfDay();
            $end      = $start->copy()->addDays($duration);

            // Skip if overlap exists
            $overlap = Booking::where('listing_id', $listing->id)
                ->whereIn('status', ['pending','approved','active','completed'])
                ->whereDate('start_date', '<=', $end->toDateString())
                ->whereDate('end_date', '>=', $start->toDateString())
                ->exists();
            if ($overlap) continue;

            $listingAmount    = round($duration * $listing->price_per_day, 2);
            $commissionAmount = round($listingAmount * $commissionRate, 2);
            $total            = $listingAmount + $commissionAmount;

            $payStatus = match($status) {
                'completed','active' => 'paid',
                'cancelled'          => rand(0,1) ? 'failed' : 'refunded',
                'rejected'           => 'failed',
                'approved'           => rand(0,1) ? 'pending' : 'paid',
                default              => 'pending',
            };

            $booking = Booking::create([
                'listing_id'        => $listing->id,
                'renter_id'         => $renter->id,
                'host_id'           => $listing->user_id,
                'start_date'        => $start->toDateString(),
                'end_date'          => $end->toDateString(),
                'listing_amount'    => $listingAmount,
                'commission_amount' => $commissionAmount,
                'delivery_fee'      => 0,
                'total_amount'      => $total,
                'status'            => $status,
                'payment_status'    => $payStatus,
                'created_at'        => $start->copy()->subDays(rand(1,5)),
            ]);

            // Payment record
            if ($payStatus === 'paid') {
                Payment::create([
                    'booking_id'     => $booking->id,
                    'amount'         => $total,
                    'gateway'        => $gateways[array_rand($gateways)],
                    'transaction_id' => 'TXN-' . strtoupper(substr(md5(uniqid()), 0, 10)),
                    'status'         => 'success',
                    'payload'        => ['mode' => 'random-seed'],
                    'paid_at'        => $start->copy()->subDays(rand(0,2)),
                ]);
            } elseif ($payStatus === 'pending' && $status === 'approved') {
                Payment::create([
                    'booking_id'     => $booking->id,
                    'amount'         => $total,
                    'gateway'        => $gateways[array_rand($gateways)],
                    'transaction_id' => 'PENDING-' . strtoupper(substr(md5(uniqid()), 0, 10)),
                    'status'         => 'pending',
                    'payload'        => ['mode' => 'awaiting-gateway'],
                    'paid_at'        => null,
                ]);
            }

            // Review for completed bookings (70% chance)
            if ($status === 'completed' && rand(0,9) < 7) {
                $rating = [5,5,5,4,4,4,3,3,2][rand(0,8)];
                $comments = [
                    5 => ['Absolutely amazing! Highly recommended.','Perfect experience from start to finish. Will rent again!','Exceeded all expectations. The host was very responsive.','Outstanding quality and exactly as described. 5 stars!','Best rental experience I have had. Totally worth it.'],
                    4 => ['Very good overall. Minor issues but host resolved quickly.','Great value for money. Would recommend to others.','Good experience. Listing was accurate and host was helpful.','Solid rental. A few small things could be better but overall great.'],
                    3 => ['Decent experience. Some things were not as described.','Average. Got what was needed but nothing special.','OK rental. Host was slow to respond but eventually helpful.'],
                    2 => ['Below expectations. Several issues during the rental.','Not great. Listing photos were misleading.'],
                ];
                $pool = $comments[$rating] ?? $comments[3];
                Review::firstOrCreate(
                    ['booking_id' => $booking->id, 'reviewer_id' => $renter->id],
                    [
                        'listing_id' => $listing->id,
                        'rating'     => $rating,
                        'comment'    => $pool[array_rand($pool)],
                        'created_at' => $end->copy()->addDays(rand(1,7)),
                    ]
                );
            }

            $created++;
        }
    }

    private function createMessages(array $listings, array $users): void
    {
        $approvedListings = array_values(array_filter($listings, fn($l) => $l->status === 'approved'));
        if (empty($approvedListings)) return;

        $msgTemplates = [
            ['Is this still available for next week?', 'Yes it is available! When would you like to book?', 'I was thinking from Friday to Sunday. Is that OK?', 'Perfect, those dates are free. Please go ahead and book.'],
            ['What is the exact location?', 'It is in {area}. I can share the exact address after booking.', 'OK great. Is parking available?', 'Yes, free parking is included.'],
            ['Can I get a discount for 7 days?', 'For 7 days I can offer the weekly rate which is better value.', 'That sounds good. What is included?', 'Everything listed plus free WiFi and utilities.'],
            ['Is the item in good condition?', 'Yes, excellent condition. Cleaned and maintained regularly.', 'Any damage or scratches?', 'No damage at all. You can inspect before taking.'],
            ['Do you deliver?', 'Yes delivery is available within the city for a small fee.', 'How much is the delivery charge?', 'Rs 500 within 10km. Free pickup from my location.'],
            ['Can I see it before booking?', 'Of course! You can visit any time between 10am and 6pm.', 'I will come tomorrow afternoon.', 'Perfect, I will be available. See you then!'],
        ];

        for ($i = 0; $i < 80; $i++) {
            $listing = $approvedListings[array_rand($approvedListings)];
            $renter  = $users[array_rand($users)];
            if ($renter->id === $listing->user_id) continue;

            $host     = User::find($listing->user_id);
            if (!$host) continue;

            $thread   = $msgTemplates[array_rand($msgTemplates)];
            $msgCount = rand(2, count($thread));
            $baseTime = now()->subHours(rand(1, 720));

            for ($m = 0; $m < $msgCount; $m++) {
                $isRenter = $m % 2 === 0;
                $sender   = $isRenter ? $renter : $host;
                $receiver = $isRenter ? $host   : $renter;
                $text     = str_replace('{area}', $listing->location_area ?? 'the area', $thread[$m]);

                Message::create([
                    'sender_id'   => $sender->id,
                    'receiver_id' => $receiver->id,
                    'listing_id'  => $listing->id,
                    'message'     => $text,
                    'read_at'     => $m < $msgCount - 1 ? $baseTime->copy()->addMinutes($m * 30) : null,
                    'created_at'  => $baseTime->copy()->addMinutes($m * rand(5, 60)),
                    'updated_at'  => $baseTime->copy()->addMinutes($m * rand(5, 60)),
                ]);
            }
        }
    }

    private function createReports(array $listings, array $users): void
    {
        $approvedListings = array_values(array_filter($listings, fn($l) => $l->status === 'approved'));
        if (empty($approvedListings) || empty($users)) return;

        $types = ['booking_dispute','listing_issue','payment_issue','fraud','other'];
        $statuses = ['open','open','open','under_review','under_review','resolved','rejected'];

        $reportTemplates = [
            ['Listing photos do not match actual item', 'The photos shown are from a different item. The actual condition is much worse than advertised.'],
            ['Host asked for payment outside platform', 'The host contacted me on WhatsApp and asked me to pay directly to avoid platform fees. This is suspicious.'],
            ['Item was damaged when returned', 'The host is claiming damage that was already there before I rented. I have photos to prove it.'],
            ['Listing price changed after booking', 'The host tried to charge extra fees not mentioned in the listing after I had already booked.'],
            ['Host was unresponsive', 'The host did not respond for 3 days after I booked. I had to cancel my plans.'],
            ['Item not as described', 'The item was in poor condition and missing several accessories mentioned in the listing.'],
            ['Fraudulent listing', 'I believe this listing is fake. The host asked for a deposit before I could view the item.'],
            ['Payment not refunded', 'My booking was cancelled but I have not received my refund after 2 weeks.'],
        ];

        for ($i = 0; $i < 15; $i++) {
            $listing  = $approvedListings[array_rand($approvedListings)];
            $reporter = $users[array_rand($users)];
            $template = $reportTemplates[array_rand($reportTemplates)];
            $status   = $statuses[array_rand($statuses)];

            Report::firstOrCreate(
                ['reporter_id' => $reporter->id, 'subject' => $template[0] . ' #' . ($i+1)],
                [
                    'listing_id'  => $listing->id,
                    'type'        => $types[array_rand($types)],
                    'description' => $template[1],
                    'status'      => $status,
                    'admin_note'  => $status === 'resolved' ? 'Reviewed and resolved. No further action required.' : null,
                    'created_at'  => now()->subDays(rand(1,60)),
                ]
            );
        }
    }
}
