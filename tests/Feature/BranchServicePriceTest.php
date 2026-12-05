<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BranchServicePriceTest extends TestCase
{
    use RefreshDatabase;

    public function test_branch_price_index_page_can_be_rendered(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();

        $response = $this->actingAs($owner)->get('/branch-prices');

        $response->assertStatus(200);
    }

    public function test_branch_price_can_be_created(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();
        $bjm = \App\Models\Branch::where('code', 'BJM')->first();
        $kmj = \App\Models\Service::where('code', 'KMJ')->first();

        $response = $this->actingAs($owner)->post('/branch-prices', [
            'branch_id' => $bjm->id,
            'service_id' => $kmj->id,
            'price' => 9500,
            'effective_from' => now()->toDateString(),
        ]);

        $response->assertRedirect('/branch-prices');
        $this->assertDatabaseHas('branch_service_prices', [
            'branch_id' => $bjm->id,
            'service_id' => $kmj->id,
            'price' => 9500,
        ]);
    }

    public function test_branch_price_rejects_invalid_date_range(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();
        $bjm = \App\Models\Branch::where('code', 'BJM')->first();
        $kmj = \App\Models\Service::where('code', 'KMJ')->first();

        $response = $this->actingAs($owner)->post('/branch-prices', [
            'branch_id' => $bjm->id,
            'service_id' => $kmj->id,
            'price' => 9500,
            'effective_from' => '2026-12-10',
            'effective_until' => '2026-12-01', // sebelum effective_from -> tidak valid
        ]);

        $response->assertSessionHasErrors('effective_until');
    }
}
