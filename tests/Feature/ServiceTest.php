<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_index_page_can_be_rendered(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();

        $response = $this->actingAs($owner)->get('/services');

        $response->assertStatus(200);
        $response->assertSee('Cuci Setrika Kiloan');
    }

    public function test_service_can_be_created(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();
        $kategori = \App\Models\ServiceCategory::first();

        $response = $this->actingAs($owner)->post('/services', [
            'service_category_id' => $kategori->id,
            'code' => 'TST',
            'name' => 'Layanan Test',
            'unit' => 'kg',
            'base_price' => 10000,
            'minimum_quantity' => 1,
            'quantity_step' => 1,
            'is_active' => 1,
        ]);

        $response->assertRedirect('/services');
        $this->assertDatabaseHas('services', ['code' => 'TST']);
    }

    public function test_branch_price_differs_from_center_price(): void
    {
        $this->seed();

        $pricing = app(\App\Services\PricingService::class);
        $smd = \App\Models\Branch::where('code', 'SMD')->first();
        $csk = Service::where('code', 'CSK')->first();

        // Harga pusat CSK = 8000, harga khusus SMD = 9000
        $this->assertEquals(9000, $pricing->priceFor($smd->id, $csk->id));
        $this->assertEquals(8000, (int) $csk->base_price);
    }
}
