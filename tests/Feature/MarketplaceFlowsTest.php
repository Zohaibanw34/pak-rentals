<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MarketplaceFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_host_cannot_approve_booking(): void
    {
        $host = User::factory()->create();
        $otherUser = User::factory()->create();
        $renter = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Vehicles',
            'slug' => 'vehicles',
            'is_active' => true,
        ]);

        $listing = Listing::query()->create([
            'user_id' => $host->id,
            'category_id' => $category->id,
            'title' => 'Test Listing',
            'description' => 'Test description for listing approval flow.',
            'price_per_day' => 1000,
            'location_city' => 'Bahawalpur',
            'status' => 'approved',
        ]);

        $booking = Booking::query()->create([
            'listing_id' => $listing->id,
            'renter_id' => $renter->id,
            'host_id' => $host->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'listing_amount' => 1000,
            'commission_amount' => 120,
            'delivery_fee' => 0,
            'total_amount' => 1120,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        $this->actingAs($otherUser)
            ->post(route('bookings.approve', $booking))
            ->assertForbidden();
    }

    public function test_authenticated_user_can_submit_report(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('reports.store'), [
                'type' => 'other',
                'subject' => 'General issue',
                'description' => 'I want to report a platform problem.',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('reports', [
            'reporter_id' => $user->id,
            'subject' => 'General issue',
            'status' => 'open',
        ]);
    }

    public function test_admin_can_update_report_status(): void
    {
        Role::findOrCreate('admin');

        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $reporter = User::factory()->create();

        $report = Report::query()->create([
            'reporter_id' => $reporter->id,
            'type' => 'other',
            'subject' => 'Need review',
            'description' => 'Please review this issue.',
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.reports.status', $report), [
                'status' => 'resolved',
                'admin_note' => 'Issue resolved by admin.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => 'resolved',
        ]);
        $this->assertDatabaseHas('admin_logs', [
            'admin_id' => $admin->id,
            'target_type' => 'report',
            'target_id' => $report->id,
        ]);
    }
}
