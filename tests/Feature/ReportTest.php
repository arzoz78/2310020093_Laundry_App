<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Services\PaymentService;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private Branch $bjm;
    private Branch $smd;
    private User $adminBjm;
    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->bjm = Branch::create(['name' => 'Balikpapan', 'code' => 'BJM']);
        $this->smd = Branch::create(['name' => 'Samarinda', 'code' => 'SMD']);

        $this->adminBjm = User::factory()->create(['role_id' => null, 'is_active' => true]);
        $this->adminBjm->branches()->attach($this->bjm->id, ['is_default' => true]);

        $this->owner = User::factory()->create(['role_id' => null, 'is_active' => true]);
        $ownerRole = \App\Models\Role::create(['name' => 'owner', 'description' => 'Pemilik']);
        $this->owner->update(['role_id' => $ownerRole->id]);

        // Buat order + pembayaran di masing-masing cabang
        $method = PaymentMethod::create(['code' => 'CASH', 'name' => 'Tunai', 'type' => 'cash', 'is_active' => true]);
        $service = app(PaymentService::class);

        foreach ([[$this->bjm, 30000], [$this->smd, 50000]] as $i => [$branch, $amount]) {
            $customer = Customer::create(['name' => 'Budi', 'phone' => '0812' . ($i + 1), 'type' => 'regular']);
            $order = Order::create([
                'branch_id' => $branch->id,
                'customer_id' => $customer->id,
                'order_number' => 'LDR-' . $branch->code . '-20261219-000001',
                'received_at' => now(),
                'status' => 'received', 'payment_status' => 'unpaid',
                'subtotal' => $amount, 'total_amount' => $amount,
                'created_by' => $this->owner->id,
            ]);
            $service->pay([
                'order_id' => $order->id,
                'payment_method_id' => $method->id,
                'amount' => $amount,
                'received_by' => $this->owner->id,
                'idempotency_key' => 'key-' . $branch->code,
            ]);
        }
    }

    public function test_owner_can_see_consolidated_all_branches(): void
    {
        $report = app(ReportService::class);
        $data = $report->ownerDashboard();

        // Owner melihat total omzet semua cabang (30000 + 50000 = 80000)
        $this->assertEquals(80000, (int) $data['totalOmzet']);
    }

    public function test_admin_branch_sales_limited_to_own_branch(): void
    {
        $this->actingAs($this->adminBjm)->withSession(['branch_id' => $this->bjm->id]);

        $report = app(ReportService::class);
        $sales = $report->sales('daily', now()->toDateString(), null);

        // Branch scope: admin BJM hanya melihat data BJM (bukan SMD)
        $this->assertCount(1, $sales);
        $this->assertEquals('Balikpapan', $sales->first()->name);
    }
}
