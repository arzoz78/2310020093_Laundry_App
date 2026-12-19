<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Branch $branch;
    private Customer $customer;
    private Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->branch = Branch::create(['name' => 'Balikpapan', 'code' => 'BJM']);
        $this->user = User::factory()->create(['role_id' => null, 'is_active' => true]);
        $this->user->branches()->attach($this->branch->id, ['is_default' => true]);

        $category = ServiceCategory::create(['name' => 'Kiloan']);
        $this->service = Service::create([
            'service_category_id' => $category->id,
            'code' => 'CSK',
            'name' => 'Cuci Setrika Kiloan',
            'unit' => 'kg',
            'base_price' => 8000,
            'minimum_quantity' => 1,
            'quantity_step' => 0.5,
            'estimated_hours' => 24,
            'is_active' => true,
        ]);
        $this->customer = Customer::create([
            'name' => 'Budi',
            'phone' => '081234567890',
            'type' => 'regular',
        ]);
    }

    private function actingAsCashier()
    {
        return $this->actingAs($this->user)
            ->withSession(['branch_id' => $this->branch->id]);
    }

    public function test_order_multi_item_can_be_saved(): void
    {
        $service2 = Service::create([
            'service_category_id' => $this->service->service_category_id,
            'code' => 'STS',
            'name' => 'Setrika Saja',
            'unit' => 'kg',
            'base_price' => 5000,
            'minimum_quantity' => 1,
            'quantity_step' => 0.5,
            'estimated_hours' => 12,
            'is_active' => true,
        ]);

        $this->actingAsCashier()->post('/orders', [
            'customer_id' => $this->customer->id,
            'items' => [
                ['service_id' => $this->service->id, 'quantity' => 2],
                ['service_id' => $service2->id, 'quantity' => 1],
            ],
        ])->assertRedirect();

        $order = \App\Models\Order::first();
        $this->assertNotNull($order);
        $this->assertCount(2, $order->items);
        // 2*8000 + 1*5000 = 21000
        $this->assertEquals(21000, $order->total_amount);
    }

    public function test_order_keeps_price_snapshot_when_master_price_changes(): void
    {
        $this->actingAsCashier()->post('/orders', [
            'customer_id' => $this->customer->id,
            'items' => [
                ['service_id' => $this->service->id, 'quantity' => 1],
            ],
        ])->assertRedirect();

        $order = \App\Models\Order::first();
        $item = $order->items->first();
        $this->assertEquals(8000, $item->unit_price);
        $this->assertEquals('Cuci Setrika Kiloan', $item->service_name_snapshot);

        // Ubah harga master
        $this->service->update(['base_price' => 99999]);

        // Order lama tidak berubah
        $item->refresh();
        $this->assertEquals(8000, $item->unit_price);
    }

    public function test_inactive_service_is_rejected(): void
    {
        $this->service->update(['is_active' => false]);

        $this->actingAsCashier()->post('/orders', [
            'customer_id' => $this->customer->id,
            'items' => [
                ['service_id' => $this->service->id, 'quantity' => 1],
            ],
        ])->assertSessionHasErrors('items');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_negative_quantity_is_rejected(): void
    {
        $this->actingAsCashier()->post('/orders', [
            'customer_id' => $this->customer->id,
            'items' => [
                ['service_id' => $this->service->id, 'quantity' => -2],
            ],
        ])->assertSessionHasErrors();

        $this->assertDatabaseCount('orders', 0);
    }
}
