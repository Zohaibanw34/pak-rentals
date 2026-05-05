<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Listing;
use App\Models\ListingAvailability;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ApiMobileCompatibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_listing_reviews_and_availability_endpoints_return_data(): void
    {
        $host = User::factory()->create();
        $reviewer = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Vehicles',
            'slug' => 'vehicles',
            'is_active' => true,
        ]);

        $listing = Listing::query()->create([
            'user_id' => $host->id,
            'category_id' => $category->id,
            'title' => 'Honda City',
            'description' => 'Well maintained rental car.',
            'price_per_day' => 5000,
            'location_city' => 'Bahawalpur',
            'status' => 'approved',
        ]);

        $booking = Booking::query()->create([
            'listing_id' => $listing->id,
            'renter_id' => $reviewer->id,
            'host_id' => $host->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'listing_amount' => 5000,
            'commission_amount' => 600,
            'delivery_fee' => 0,
            'total_amount' => 5600,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        Review::query()->create([
            'booking_id' => $booking->id,
            'reviewer_id' => $reviewer->id,
            'listing_id' => $listing->id,
            'rating' => 5,
            'comment' => 'Great experience.',
        ]);

        ListingAvailability::query()->create([
            'listing_id' => $listing->id,
            'date' => now()->addDays(2)->toDateString(),
            'is_available' => true,
            'note' => 'Available all day',
        ]);

        $this->getJson("/api/listings/{$listing->id}/reviews")
            ->assertOk()
            ->assertJsonPath('data.0.rating', 5);

        $this->getJson("/api/listings/{$listing->id}/availability")
            ->assertOk()
            ->assertJsonPath('data.0.note', 'Available all day');
    }

    public function test_owner_can_update_and_delete_listing_via_api(): void
    {
        $host = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'is_active' => true,
        ]);

        $listing = Listing::query()->create([
            'user_id' => $host->id,
            'category_id' => $category->id,
            'title' => 'Projector',
            'description' => 'Portable projector.',
            'price_per_day' => 2500,
            'location_city' => 'Bahawalpur',
            'status' => 'draft',
        ]);

        Sanctum::actingAs($host);

        $this->putJson("/api/listings/{$listing->id}", [
            'title' => '4K Projector',
            'location_tehsil' => 'City Center',
        ])->assertOk()
            ->assertJsonPath('data.title', '4K Projector');

        $this->deleteJson("/api/listings/{$listing->id}")
            ->assertOk();

        $this->assertDatabaseMissing('listings', [
            'id' => $listing->id,
        ]);
    }

    public function test_admin_report_status_and_payout_routes_work(): void
    {
        Role::findOrCreate('admin');

        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $reporter = User::factory()->create();
        $host = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Tools',
            'slug' => 'tools',
            'is_active' => true,
        ]);

        $listing = Listing::query()->create([
            'user_id' => $host->id,
            'category_id' => $category->id,
            'title' => 'Drill Machine',
            'description' => 'Heavy duty drill.',
            'price_per_day' => 1500,
            'location_city' => 'Bahawalpur',
            'status' => 'approved',
        ]);

        $booking = Booking::query()->create([
            'listing_id' => $listing->id,
            'renter_id' => $reporter->id,
            'host_id' => $host->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'listing_amount' => 1500,
            'commission_amount' => 180,
            'delivery_fee' => 0,
            'total_amount' => 1680,
            'status' => 'active',
            'payment_status' => 'paid',
        ]);

        $report = Report::query()->create([
            'reporter_id' => $reporter->id,
            'booking_id' => $booking->id,
            'listing_id' => $listing->id,
            'type' => 'other',
            'subject' => 'Need admin review',
            'description' => 'Please check this booking.',
            'status' => 'open',
        ]);

        Sanctum::actingAs($admin);

        $this->postJson("/api/admin/reports/{$report->id}/status", [
            'status' => 'resolved',
            'admin_note' => 'Resolved successfully.',
        ])->assertOk()
            ->assertJsonPath('data.status', 'resolved');

        $this->getJson('/api/admin/payouts')
            ->assertOk();
    }
}
