<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use App\Services\OrderNumberGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_number_is_unique_and_sequential(): void
    {
        $this->seed();

        $bjm = Branch::where('code', 'BJM')->first();
        $gen = app(OrderNumberGenerator::class);

        $n1 = $gen->generate($bjm->id);
        $n2 = $gen->generate($bjm->id);
        $n3 = $gen->generate($bjm->id);

        // Format: LDR-XXX-YYYYMMDD-NNNNNN
        $this->assertMatchesRegularExpression('/^LDR-BJM-\d{8}-\d{6}$/', $n1);

        // Berurutan dan tidak duplikat
        $this->assertNotEquals($n1, $n2);
        $this->assertNotEquals($n2, $n3);
        $this->assertEquals(substr($n1, -6), '000001');
        $this->assertEquals(substr($n2, -6), '000002');
    }

    public function test_order_number_sequence_is_per_branch(): void
    {
        $this->seed();

        $bjm = Branch::where('code', 'BJM')->first();
        $smd = Branch::where('code', 'SMD')->first();
        $gen = app(OrderNumberGenerator::class);

        // Cabang SMD punya sequence sendiri
        $this->assertStringContainsString('LDR-SMD-', $gen->generate($smd->id));
        $this->assertEquals(substr($gen->generate($smd->id), -6), '000002');
        // BJM tidak terpengaruh urutan SMD
        $this->assertEquals(substr($gen->generate($bjm->id), -6), '000001');
    }

    public function test_order_item_keeps_price_snapshot_when_master_price_changes(): void
    {
        $this->seed();

        $bjm = Branch::where('code', 'BJM')->first();
        $csk = Service::where('code', 'CSK')->first();
        $gen = app(OrderNumberGenerator::class);

        $order = Order::create([
            'branch_id' => $bjm->id,
            'order_number' => $gen->generate($bjm->id),
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'created_by' => 1,
        ]);

        $item = OrderItem::create([
            'order_id' => $order->id,
            'service_id' => $csk->id,
            'service_name_snapshot' => $csk->name,
            'unit_snapshot' => $csk->unit,
            'quantity' => 5,
            'unit_price' => $csk->base_price,
            'subtotal' => 5 * (int) $csk->base_price,
        ]);

        $originalPrice = $item->unit_price;

        // Ubah harga master
        $csk->update(['base_price' => 99999]);

        // Harga di order item lama TIDAK boleh berubah
        $item->refresh();
        $this->assertEquals($originalPrice, $item->unit_price);
    }
}
