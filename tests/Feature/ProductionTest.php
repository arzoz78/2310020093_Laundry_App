<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Services\ProductionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Branch $branch;
    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        $this->branch = Branch::create(['name' => 'Balikpapan', 'code' => 'BJM']);
        $this->user = User::factory()->create(['role_id' => null, 'is_active' => true]);
        $this->user->branches()->attach($this->branch->id, ['is_default' => true]);

        $category = ServiceCategory::create(['name' => 'Kiloan']);
        $service = Service::create([
            'service_category_id' => $category->id,
            'code' => 'CSK', 'name' => 'Cuci Setrika Kiloan', 'unit' => 'kg',
            'base_price' => 8000, 'minimum_quantity' => 1, 'quantity_step' => 0.5,
            'estimated_hours' => 24, 'is_active' => true,
        ]);
        $customer = Customer::create(['name' => 'Budi', 'phone' => '081234567890', 'type' => 'regular']);

        $this->order = Order::create([
            'branch_id' => $this->branch->id,
            'customer_id' => $customer->id,
            'order_number' => 'LDR-BJM-20261219-000001',
            'received_at' => now(),
            'status' => 'received',
            'payment_status' => 'unpaid',
            'subtotal' => 16000, 'total_amount' => 16000,
            'created_by' => $this->user->id,
        ]);

        // 2 item
        foreach ([2, 1] as $i => $qty) {
            $this->order->items()->create([
                'service_id' => $service->id,
                'service_name_snapshot' => $service->name,
                'unit_snapshot' => $service->unit,
                'quantity' => $qty,
                'unit_price' => 8000,
                'discount_amount' => 0, 'additional_fee' => 0,
                'subtotal' => 8000 * $qty,
                'status' => 'received',
            ]);
        }
    }

    private function actingAsOperator()
    {
        return $this->actingAs($this->user)->withSession(['branch_id' => $this->branch->id]);
    }

    public function test_change_item_status_records_history(): void
    {
        $item = $this->order->items->first();
        $service = app(ProductionService::class);

        $service->changeItemStatus($item, 'washing', 'Mulai cuci', $this->user->id);

        $item->refresh();
        $this->assertEquals('washing', $item->status);

        // Histori tercatat
        $history = $item->statusHistories()->first();
        $this->assertNotNull($history);
        $this->assertEquals('received', $history->from_status);
        $this->assertEquals('washing', $history->to_status);
        $this->assertEquals('Mulai cuci', $history->note);
    }

    public function test_all_items_ready_makes_order_ready(): void
    {
        $service = app(ProductionService::class);

        // Set semua item ke ready
        foreach ($this->order->items as $item) {
            $service->changeItemStatus($item, 'ready', null, $this->user->id);
        }

        $this->order->refresh();
        $this->assertEquals('ready', $this->order->status);
    }

    public function test_order_stays_process_if_not_all_ready(): void
    {
        $service = app(ProductionService::class);

        // Hanya 1 item ready, 1 masih washing
        $items = $this->order->items;
        $service->changeItemStatus($items[0], 'ready', null, $this->user->id);
        $service->changeItemStatus($items[1], 'washing', null, $this->user->id);

        $this->order->refresh();
        $this->assertEquals('process', $this->order->status);
    }

    public function test_complete_order_via_qc(): void
    {
        // Semua ready dulu
        $service = app(ProductionService::class);
        foreach ($this->order->items as $item) {
            $service->changeItemStatus($item, 'ready', null, $this->user->id);
        }

        // Serahkan via route
        $this->actingAsOperator()->post("/production/{$this->order->id}/complete")
            ->assertRedirect();

        $this->order->refresh();
        $this->assertEquals('completed', $this->order->status);
    }
}
