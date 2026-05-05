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
use App\Models\SubCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // ── Roles ──────────────────────────────────────────────────────────────
        Role::findOrCreate('admin',     'web');
        Role::findOrCreate('moderator', 'web');
        Role::findOrCreate('user',      'web');

        // ── Fixed accounts ─────────────────────────────────────────────────────
        $admin = User::updateOrCreate(['email' => 'admin@pakrentals.test'], [
            'name'               => 'PAK Rentals Admin',
            'phone'              => '03001234567',
            'city'               => 'Lahore',
            'tehsil'             => 'Model Town',
            'password'           => Hash::make('Admin123456'),
            'email_verified_at'  => now(),
            'verified_at'        => now(),
            'preferred_language' => 'English',
        ]);
        $admin->syncRoles(['admin']);

        $mod = User::updateOrCreate(['email' => 'mod@pakrentals.test'], [
            'name'               => 'Sara Moderator',
            'phone'              => '03111234567',
            'city'               => 'Karachi',
            'password'           => Hash::make('password'),
            'email_verified_at'  => now(),
            'preferred_language' => 'English',
        ]);
        $mod->syncRoles(['moderator']);

        $testUser = User::updateOrCreate(['email' => 'test@example.com'], [
            'name'               => 'Test User',
            'phone'              => '03211234567',
            'city'               => 'Islamabad',
            'password'           => Hash::make('password'),
            'email_verified_at'  => now(),
            'preferred_language' => 'English',
        ]);
        $testUser->syncRoles(['user']);

        // ── Pakistani host/renter users ────────────────────────────────────────
        $hosts = $this->createHosts();
        $renters = $this->createRenters();

        // ── Categories (idempotent) ────────────────────────────────────────────
        $this->call(CategorySeeder::class);
        $categories = Category::all()->keyBy('slug');

        // ── Listings ───────────────────────────────────────────────────────────
        $listings = $this->createListings($hosts, $categories);

        // ── Featured listings ──────────────────────────────────────────────────
        $this->createFeaturedListings($listings);

        // ── Bookings, payments, reviews ────────────────────────────────────────
        $this->createBookingsAndReviews($listings, $renters, $testUser);

        // ── Messages ───────────────────────────────────────────────────────────
        $this->createMessages($hosts, $renters, $listings, $testUser);

        // ── Reports ────────────────────────────────────────────────────────────
        $this->createReports($renters, $listings);

        $this->command->info('Test data seeded successfully.');
        $this->command->table(
            ['Account', 'Email', 'Password'],
            [
                ['Admin',     'admin@pakrentals.test', 'Admin123456'],
                ['Moderator', 'mod@pakrentals.test',   'password'],
                ['Test User', 'test@example.com',      'password'],
                ['Host 1',    'ali.host@test.com',     'password'],
                ['Renter 1',  'fatima.renter@test.com','password'],
            ]
        );
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    private function createHosts(): array
    {
        $data = [
            ['name'=>'Ali Hassan',      'email'=>'ali.host@test.com',     'city'=>'Lahore',     'phone'=>'03001111111'],
            ['name'=>'Ayesha Khan',     'email'=>'ayesha.host@test.com',  'city'=>'Karachi',    'phone'=>'03002222222'],
            ['name'=>'Usman Malik',     'email'=>'usman.host@test.com',   'city'=>'Islamabad',  'phone'=>'03003333333'],
            ['name'=>'Zara Ahmed',      'email'=>'zara.host@test.com',    'city'=>'Rawalpindi', 'phone'=>'03004444444'],
            ['name'=>'Bilal Chaudhry', 'email'=>'bilal.host@test.com',   'city'=>'Faisalabad', 'phone'=>'03005555555'],
            ['name'=>'Hina Siddiqui',  'email'=>'hina.host@test.com',    'city'=>'Multan',     'phone'=>'03006666666'],
        ];
        $hosts = [];
        foreach ($data as $d) {
            $u = User::updateOrCreate(['email' => $d['email']], [
                'name'              => $d['name'],
                'phone'             => $d['phone'],
                'city'              => $d['city'],
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'verified_at'       => now(),
            ]);
            $u->syncRoles(['user']);
            $hosts[] = $u;
        }
        return $hosts;
    }

    private function createRenters(): array
    {
        $data = [
            ['name'=>'Fatima Renter',   'email'=>'fatima.renter@test.com',  'city'=>'Lahore'],
            ['name'=>'Omar Sheikh',     'email'=>'omar.renter@test.com',    'city'=>'Karachi'],
            ['name'=>'Sana Butt',       'email'=>'sana.renter@test.com',    'city'=>'Islamabad'],
            ['name'=>'Kamran Iqbal',    'email'=>'kamran.renter@test.com',  'city'=>'Peshawar'],
            ['name'=>'Nadia Farooq',    'email'=>'nadia.renter@test.com',   'city'=>'Quetta'],
            ['name'=>'Tariq Mehmood',   'email'=>'tariq.renter@test.com',   'city'=>'Sialkot'],
            ['name'=>'Rabia Nawaz',     'email'=>'rabia.renter@test.com',   'city'=>'Hyderabad'],
            ['name'=>'Imran Javed',     'email'=>'imran.renter@test.com',   'city'=>'Gujranwala'],
        ];
        $renters = [];
        foreach ($data as $d) {
            $u = User::updateOrCreate(['email' => $d['email']], [
                'name'              => $d['name'],
                'phone'             => '030' . rand(10000000, 99999999),
                'city'              => $d['city'],
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
            $u->syncRoles(['user']);
            $renters[] = $u;
        }
        return $renters;
    }

    private function createListings(array $hosts, $categories): array
    {
        $listings = [];

        $data = [
            // Properties
            [
                'host' => 0, 'cat' => 'properties', 'status' => 'approved', 'featured' => true,
                'title' => '3-Bedroom House in DHA Phase 5',
                'desc'  => 'Fully furnished 3-bedroom house in the heart of DHA Phase 5, Lahore. Modern kitchen, 24/7 security, backup generator, and parking for 2 cars. Perfect for families or corporate stays.',
                'price' => 8500, 'week' => 55000, 'month' => 200000, 'deposit' => 25000,
                'city'  => 'Lahore', 'area' => 'DHA Phase 5',
            ],
            [
                'host' => 1, 'cat' => 'properties', 'status' => 'approved', 'featured' => true,
                'title' => 'Luxury Apartment — Clifton Block 4',
                'desc'  => 'Stunning sea-view apartment on the 12th floor in Clifton. 2 bedrooms, 2 bathrooms, fully equipped kitchen, gym access, and 24/7 concierge. Ideal for business travellers.',
                'price' => 12000, 'week' => 75000, 'month' => 280000, 'deposit' => 35000,
                'city'  => 'Karachi', 'area' => 'Clifton Block 4',
            ],
            [
                'host' => 2, 'cat' => 'properties', 'status' => 'approved', 'featured' => false,
                'title' => 'Cozy Studio in F-7 Islamabad',
                'desc'  => 'Modern studio apartment in the prime F-7 sector. Walking distance to Jinnah Super Market. High-speed WiFi, fully furnished, and utilities included.',
                'price' => 4500, 'week' => 28000, 'month' => 95000, 'deposit' => 15000,
                'city'  => 'Islamabad', 'area' => 'F-7 Markaz',
            ],
            [
                'host' => 3, 'cat' => 'properties', 'status' => 'approved', 'featured' => false,
                'title' => 'Commercial Shop — Saddar Rawalpindi',
                'desc'  => 'Prime commercial space in Saddar Rawalpindi. 400 sq ft, ground floor, high foot traffic area. Suitable for retail, office, or showroom.',
                'price' => 6000, 'week' => null, 'month' => 150000, 'deposit' => 50000,
                'city'  => 'Rawalpindi', 'area' => 'Saddar',
            ],
            [
                'host' => 4, 'cat' => 'properties', 'status' => 'pending', 'featured' => false,
                'title' => 'Furnished Room — Gulberg Faisalabad',
                'desc'  => 'Single furnished room with attached bathroom in a quiet residential area. Includes WiFi, electricity, and water. Ideal for students or working professionals.',
                'price' => 1800, 'week' => 11000, 'month' => 38000, 'deposit' => 5000,
                'city'  => 'Faisalabad', 'area' => 'Gulberg',
            ],
            // Vehicles
            [
                'host' => 0, 'cat' => 'vehicles', 'status' => 'approved', 'featured' => true,
                'title' => 'Toyota Corolla 2022 — Self Drive',
                'desc'  => 'Well-maintained Toyota Corolla 2022 available for self-drive rental. Full insurance, tracker installed, and 24/7 roadside assistance. Fuel not included.',
                'price' => 5500, 'week' => 35000, 'month' => 120000, 'deposit' => 20000,
                'city'  => 'Lahore', 'area' => 'Johar Town',
            ],
            [
                'host' => 1, 'cat' => 'vehicles', 'status' => 'approved', 'featured' => false,
                'title' => 'Honda CD 70 Motorcycle',
                'desc'  => 'Reliable Honda CD 70 in excellent condition. Perfect for daily commuting in Karachi. Helmet provided. Valid CNIC required.',
                'price' => 800, 'week' => 5000, 'month' => 16000, 'deposit' => 3000,
                'city'  => 'Karachi', 'area' => 'Gulshan-e-Iqbal',
            ],
            [
                'host' => 5, 'cat' => 'vehicles', 'status' => 'approved', 'featured' => false,
                'title' => 'Suzuki Alto 2021 — With Driver',
                'desc'  => 'Suzuki Alto 2021 available with experienced driver. Ideal for city tours, airport transfers, and daily use in Multan. AC, comfortable seating.',
                'price' => 3500, 'week' => 22000, 'month' => 80000, 'deposit' => 10000,
                'city'  => 'Multan', 'area' => 'Gulgasht Colony',
            ],
            // Electronics
            [
                'host' => 2, 'cat' => 'electronics', 'status' => 'approved', 'featured' => true,
                'title' => 'Sony A7 III Camera Kit',
                'desc'  => 'Professional Sony A7 III mirrorless camera with 24-70mm f/2.8 lens, 2 batteries, charger, and carrying case. Perfect for weddings, events, and commercial shoots.',
                'price' => 4500, 'week' => 28000, 'month' => null, 'deposit' => 15000,
                'city'  => 'Islamabad', 'area' => 'Blue Area',
            ],
            [
                'host' => 3, 'cat' => 'electronics', 'status' => 'approved', 'featured' => false,
                'title' => 'Dell XPS 15 Laptop',
                'desc'  => 'High-performance Dell XPS 15 with Intel i7, 16GB RAM, 512GB SSD. Ideal for developers, designers, and business professionals. Includes charger and bag.',
                'price' => 2500, 'week' => 15000, 'month' => 50000, 'deposit' => 10000,
                'city'  => 'Rawalpindi', 'area' => 'Bahria Town',
            ],
            [
                'host' => 4, 'cat' => 'electronics', 'status' => 'approved', 'featured' => false,
                'title' => 'Epson Projector 4K',
                'desc'  => 'Epson 4K projector with 3500 lumens. Includes HDMI cable, remote, and carry bag. Perfect for presentations, movie nights, and events.',
                'price' => 3000, 'week' => 18000, 'month' => null, 'deposit' => 8000,
                'city'  => 'Faisalabad', 'area' => 'Susan Road',
            ],
            // Shadi Wear
            [
                'host' => 5, 'cat' => 'shadi-wear', 'status' => 'approved', 'featured' => true,
                'title' => 'Bridal Lehenga — Crimson & Gold',
                'desc'  => 'Stunning hand-embroidered bridal lehenga in crimson and gold. Includes dupatta and blouse. Size: M-L adjustable. Dry-cleaned and ready to wear.',
                'price' => 8000, 'week' => null, 'month' => null, 'deposit' => 20000,
                'city'  => 'Multan', 'area' => 'Cantt',
            ],
            [
                'host' => 1, 'cat' => 'shadi-wear', 'status' => 'approved', 'featured' => false,
                'title' => 'Groom Sherwani — Navy Blue',
                'desc'  => 'Premium navy blue sherwani with gold embroidery. Includes matching khussa and turban. Size: 40-42. Perfect for nikah and barat ceremonies.',
                'price' => 5000, 'week' => null, 'month' => null, 'deposit' => 15000,
                'city'  => 'Karachi', 'area' => 'Nazimabad',
            ],
            // Tools
            [
                'host' => 0, 'cat' => 'tools', 'status' => 'approved', 'featured' => false,
                'title' => 'Bosch Power Drill Set',
                'desc'  => 'Professional Bosch cordless drill set with 20 drill bits, 2 batteries, and charger. Ideal for home renovation, construction, and carpentry work.',
                'price' => 1200, 'week' => 7000, 'month' => 22000, 'deposit' => 5000,
                'city'  => 'Lahore', 'area' => 'Gulberg III',
            ],
            [
                'host' => 2, 'cat' => 'tools', 'status' => 'approved', 'featured' => false,
                'title' => 'Concrete Mixer Machine',
                'desc'  => 'Heavy-duty electric concrete mixer, 200L capacity. Perfect for construction projects. Delivery available within Islamabad. Operator available on request.',
                'price' => 3500, 'week' => 20000, 'month' => 65000, 'deposit' => 12000,
                'city'  => 'Islamabad', 'area' => 'I-10 Industrial Area',
            ],
        ];

        foreach ($data as $d) {
            $cat = $categories->get($d['cat']);
            if (! $cat) continue;

            $existing = Listing::where('title', $d['title'])->first();
            if ($existing) {
                $listings[] = $existing;
                continue;
            }

            $listing = Listing::create([
                'user_id'          => $hosts[$d['host']]->id,
                'category_id'      => $cat->id,
                'title'            => $d['title'],
                'description'      => $d['desc'],
                'price_per_day'    => $d['price'],
                'price_per_week'   => $d['week'],
                'price_per_month'  => $d['month'],
                'security_deposit' => $d['deposit'],
                'location_city'    => $d['city'],
                'location_area'    => $d['area'],
                'images'           => [],
                'status'           => $d['status'],
                'is_featured'      => $d['featured'],
                'meta'             => ['condition' => 'excellent'],
            ]);
            $listings[] = $listing;
        }

        return $listings;
    }

    private function createFeaturedListings(array $listings): void
    {
        foreach ($listings as $listing) {
            if (! $listing->is_featured) continue;
            FeaturedListing::firstOrCreate(
                ['listing_id' => $listing->id],
                [
                    'starts_at' => now()->subDays(5),
                    'ends_at'   => now()->addDays(25),
                    'amount'    => 2500,
                    'is_active' => true,
                ]
            );
        }
    }

    private function createBookingsAndReviews(array $listings, array $renters, User $testUser): void
    {
        $approvedListings = collect($listings)->where('status', 'approved')->values();
        if ($approvedListings->isEmpty()) return;

        $scenarios = [
            // [listing_idx, renter_idx, status, payment_status, days_ago_start, duration, rating, review]
            [0, 0, 'completed', 'paid',    30, 5, 5, 'Absolutely amazing house! Spotless, well-furnished, and the host was incredibly responsive. Will definitely rent again.'],
            [0, 1, 'completed', 'paid',    15, 3, 4, 'Great location and comfortable stay. Minor issue with the AC but host fixed it quickly. Overall very good experience.'],
            [1, 2, 'completed', 'paid',    20, 7, 5, 'The sea view from this apartment is breathtaking. Everything was exactly as described. Highly recommended!'],
            [1, 3, 'active',    'paid',    -2, 5, null, null],
            [2, 4, 'completed', 'paid',    25, 4, 5, 'Perfect studio for a solo traveller. Clean, modern, and great WiFi. F-7 location is unbeatable.'],
            [5, 0, 'completed', 'paid',    10, 3, 4, 'Car was in great condition. Self-drive experience was smooth. Tracker gave peace of mind. Recommended!'],
            [5, 1, 'approved',  'pending', -1, 4, null, null],
            [6, 2, 'completed', 'paid',    8,  2, 5, 'Bike was perfect for Karachi traffic. Saved so much time. Helmet was clean and the owner was very helpful.'],
            [8, 3, 'completed', 'paid',    12, 2, 5, 'Sony A7 III is a beast! Photos came out stunning. Will rent again for my next event shoot.'],
            [8, 4, 'pending',   'pending', 5,  3, null, null],
            [9, 5, 'completed', 'paid',    18, 4, 4, 'Laptop worked perfectly. Fast and reliable. Good for remote work. Delivery was on time.'],
            [11, 6, 'completed','paid',    40, 1, 5, 'The bridal lehenga was absolutely gorgeous. Got so many compliments. Perfectly maintained and clean.'],
            [12, 7, 'completed','paid',    35, 1, 5, 'Sherwani fit perfectly and looked stunning. Host was very accommodating with the fitting. 10/10!'],
            [13, 0, 'completed','paid',    7,  3, 4, 'Drill set was complete and worked great. Saved me from buying one for a small renovation job.'],
            // Test user bookings
            [0, -1, 'approved', 'pending', -1, 5, null, null],
            [5, -1, 'pending',  'pending',  2, 3, null, null],
        ];

        $commissionRate = config('rentals.commission_rate', 0.12);

        foreach ($scenarios as $s) {
            [$listingIdx, $renterIdx, $status, $payStatus, $daysAgo, $duration, $rating, $comment] = $s;

            if (! isset($approvedListings[$listingIdx])) continue;
            $listing = $approvedListings[$listingIdx];
            $renter  = $renterIdx === -1 ? $testUser : ($renters[$renterIdx] ?? $renters[0]);
            $host    = $listing->host;

            if ($renter->id === $host->id) continue;

            // Skip if booking already exists for this renter+listing combo
            if (Booking::where('listing_id', $listing->id)->where('renter_id', $renter->id)->exists()) continue;

            $start  = now()->subDays($daysAgo)->startOfDay();
            $end    = $start->copy()->addDays($duration);
            $days   = $duration;
            $listingAmount   = round($days * $listing->price_per_day, 2);
            $commissionAmount = round($listingAmount * $commissionRate, 2);
            $total  = $listingAmount + $commissionAmount;

            $booking = Booking::create([
                'listing_id'       => $listing->id,
                'renter_id'        => $renter->id,
                'host_id'          => $host->id,
                'start_date'       => $start->toDateString(),
                'end_date'         => $end->toDateString(),
                'listing_amount'   => $listingAmount,
                'commission_amount'=> $commissionAmount,
                'delivery_fee'     => 0,
                'total_amount'     => $total,
                'status'           => $status,
                'payment_status'   => $payStatus,
            ]);

            // Payment record for paid bookings
            if ($payStatus === 'paid') {
                Payment::create([
                    'booking_id'     => $booking->id,
                    'amount'         => $total,
                    'gateway'        => collect(['jazzcash','easypaisa','bank-transfer'])->random(),
                    'transaction_id' => 'TXN-' . strtoupper(substr(md5($booking->id . time()), 0, 10)),
                    'status'         => 'success',
                    'payload'        => ['mode' => 'test-seed'],
                    'paid_at'        => $start->copy()->subDay(),
                ]);
            }

            // Review for completed bookings
            if ($status === 'completed' && $rating && $comment) {
                Review::firstOrCreate(
                    ['booking_id' => $booking->id, 'reviewer_id' => $renter->id],
                    [
                        'listing_id' => $listing->id,
                        'rating'     => $rating,
                        'comment'    => $comment,
                    ]
                );
            }
        }
    }

    private function createMessages(array $hosts, array $renters, array $listings, User $testUser): void
    {
        $approvedListings = collect($listings)->where('status', 'approved')->values();
        if ($approvedListings->isEmpty()) return;

        $threads = [
            [
                'listing' => 0,
                'host'    => 0,
                'renter'  => $renters[0] ?? null,
                'msgs'    => [
                    ['from'=>'renter', 'text'=>'Assalam o Alaikum! Is the house available from next Friday for 5 days?', 'read'=>true,  'ago'=>3],
                    ['from'=>'host',   'text'=>'Walaikum Assalam! Yes it is available. Please confirm your booking.', 'read'=>true,  'ago'=>3],
                    ['from'=>'renter', 'text'=>'Great! Is parking included? We have 2 cars.', 'read'=>true,  'ago'=>2],
                    ['from'=>'host',   'text'=>'Yes, parking for 2 cars is included. Generator backup also available.', 'read'=>true,  'ago'=>2],
                    ['from'=>'renter', 'text'=>'Perfect. I will book now. Thank you!', 'read'=>false, 'ago'=>1],
                ],
            ],
            [
                'listing' => 5,
                'host'    => 0,
                'renter'  => $renters[1] ?? null,
                'msgs'    => [
                    ['from'=>'renter', 'text'=>'Hi, is the Toyota Corolla available this weekend?', 'read'=>true,  'ago'=>5],
                    ['from'=>'host',   'text'=>'Yes it is! Full tank will be provided. Do you have a valid driving license?', 'read'=>true,  'ago'=>5],
                    ['from'=>'renter', 'text'=>'Yes I have a valid license. What documents do I need to bring?', 'read'=>true,  'ago'=>4],
                    ['from'=>'host',   'text'=>'Just your CNIC and driving license. Security deposit is Rs 20,000.', 'read'=>false, 'ago'=>4],
                ],
            ],
            [
                'listing' => 8,
                'host'    => 2,
                'renter'  => $testUser,
                'msgs'    => [
                    ['from'=>'renter', 'text'=>'Hello! I need the Sony camera for a wedding shoot on Saturday. Is it available?', 'read'=>true,  'ago'=>2],
                    ['from'=>'host',   'text'=>'Yes it is available! The kit includes 2 lenses and extra batteries. Perfect for weddings.', 'read'=>true,  'ago'=>2],
                    ['from'=>'renter', 'text'=>'Excellent! Can I pick it up Friday evening?', 'read'=>false, 'ago'=>1],
                ],
            ],
            [
                'listing' => 1,
                'host'    => 1,
                'renter'  => $testUser,
                'msgs'    => [
                    ['from'=>'renter', 'text'=>'Is the Clifton apartment available for 7 nights next month?', 'read'=>true,  'ago'=>1],
                    ['from'=>'host',   'text'=>'Yes! The view is stunning this time of year. Shall I block the dates for you?', 'read'=>false, 'ago'=>0],
                ],
            ],
        ];

        foreach ($threads as $thread) {
            if (! isset($approvedListings[$thread['listing']])) continue;
            $listing = $approvedListings[$thread['listing']];
            $host    = $hosts[$thread['host']] ?? null;
            $renter  = $thread['renter'];
            if (! $host || ! $renter) continue;
            if ($host->id === $renter->id) continue;

            foreach ($thread['msgs'] as $m) {
                $sender   = $m['from'] === 'host' ? $host   : $renter;
                $receiver = $m['from'] === 'host' ? $renter : $host;
                Message::create([
                    'sender_id'   => $sender->id,
                    'receiver_id' => $receiver->id,
                    'listing_id'  => $listing->id,
                    'message'     => $m['text'],
                    'read_at'     => $m['read'] ? now()->subHours($m['ago'] * 2) : null,
                    'created_at'  => now()->subHours($m['ago'] * 3 + rand(0, 5)),
                    'updated_at'  => now()->subHours($m['ago'] * 3),
                ]);
            }
        }
    }

    private function createReports(array $renters, array $listings): void
    {
        $approvedListings = collect($listings)->where('status', 'approved')->values();
        if ($approvedListings->isEmpty() || empty($renters)) return;

        $reports = [
            [
                'reporter' => $renters[0] ?? null,
                'listing'  => $approvedListings[0] ?? null,
                'type'     => 'listing_issue',
                'subject'  => 'Listing photos do not match actual property',
                'desc'     => 'The photos shown in the listing are from a different property. The actual house is much smaller and not as described.',
                'status'   => 'under_review',
            ],
            [
                'reporter' => $renters[1] ?? null,
                'listing'  => $approvedListings[5] ?? null,
                'type'     => 'fraud',
                'subject'  => 'Host asked for payment outside the platform',
                'desc'     => 'The host contacted me on WhatsApp and asked me to pay directly to his bank account instead of using the platform. This seems suspicious.',
                'status'   => 'open',
            ],
            [
                'reporter' => $renters[2] ?? null,
                'listing'  => $approvedListings[8] ?? null,
                'type'     => 'listing_issue',
                'subject'  => 'Camera returned with scratches not mentioned',
                'desc'     => 'When I returned the camera, the host claimed there were scratches that were already there before I rented it. I have photos proving it was already scratched.',
                'status'   => 'resolved',
                'note'     => 'Reviewed evidence from both parties. No fault found with renter. Case closed.',
            ],
        ];

        foreach ($reports as $r) {
            if (! $r['reporter'] || ! $r['listing']) continue;
            Report::firstOrCreate(
                ['reporter_id' => $r['reporter']->id, 'subject' => $r['subject']],
                [
                    'listing_id'  => $r['listing']->id,
                    'type'        => $r['type'],
                    'description' => $r['desc'],
                    'status'      => $r['status'],
                    'admin_note'  => $r['note'] ?? null,
                ]
            );
        }
    }
}
