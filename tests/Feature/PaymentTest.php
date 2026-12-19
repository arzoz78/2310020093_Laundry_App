<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Branch $branch;
    private Order $order;
    private PaymentMethod $method;

    protected function setUp(): void
    {
        parent::setUp();

        $this->branch = Branch::create(['name' => 'Balikpapan', 'code' => 'BJM']);
        $this->user = User::factory()->create(['role_id' => null, 'is_active' => true]);
        $this->user->branches()->attach($this->branch->id, ['is_default' => true]);

        $this->method = PaymentMethod::create(['code' => 'CASH', 'name' => 'Tunai', 'type' => 'cash', 'is_active' => true]);
        $customer = Customer::create(['name' => 'Budi', 'phone' => '081234567890', 'type' => 'regular']);

        $this->order = Order::create([
            'branch_id' => $this->branch->id,
            'customer_id' => $customer->id,
            'order_number' => 'LDR-BJM-20261219-000001',
            'received_at' => now(),
            'status' => 'received',
            'payment_status' => 'unpaid',
            'subtotal' => 50000, 'total_amount' => 50000,
            'created_by' => $this->user->id,
        ]);
    }

    private function pay(array $overrides = [], ?string $key = null)
    {
        return app(PaymentService::class)->pay(array_merge([
            'order_id' => $this->order->id,
            'payment_method_id' => $this->method->id,
            'amount' => 20000,
            'received_by' => $this->user->id,
            'idempotency_key' => $key ?? (string) \Illuminate\Support\Str::uuid(),
        ], $overrides));
    }

    public function test_dp_makes_order_partial(): void
    {
        $this->pay(['amount' => 20000]); // DP sebagian dari 50000

        $this->order->refresh();
        $this->assertEquals('partial', $this->order->payment_status);
    }

    public function test_full_payment_makes_order_paid(): void
    {
        $this->pay(['amount' => 50000]); // Pelunasan

        $this->order->refresh();
        $this->assertEquals('paid', $this->order->payment_status);
    }

    public function test_retry_payment_does_not_duplicate(): void
    {
        $key = 'idem-key-retry-123';
        $this->pay(['amount' => 20000], $key);
        $this->pay(['amount' => 20000], $key); // retry dengan key sama

        // Harusnya hanya 1 pembayaran tersimpan (tidak ganda)
        $this->assertEquals(1, $this->order->payments()->count());
    }
}
