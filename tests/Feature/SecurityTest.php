<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_user_cannot_login(): void
    {
        $this->seed();
        $kasir = User::where('email', 'kasir.bjm@laundry.test')->first();
        $kasir->update(['is_active' => false]);

        $response = $this->post('/login', [
            'email' => 'kasir.bjm@laundry.test',
            'password' => 'password',
        ]);

        $this->assertGuest();
    }

    public function test_kasir_branch_a_cannot_access_branch_b_order(): void
    {
        $this->seed();
        $kasirBjm = User::where('email', 'kasir.bjm@laundry.test')->first();
        $smd = Branch::where('code', 'SMD')->first();

        // Kasir BJM coba switch ke cabang SMD → 403
        $response = $this->actingAs($kasirBjm)
            ->post('/branch/switch', ['branch_id' => $smd->id]);

        $response->assertStatus(403);
    }

    public function test_gate_permissions_defined(): void
    {
        $this->seed();
        $owner = User::where('email', 'owner@laundry.test')->first();

        $this->actingAs($owner);
        $this->assertTrue(\Illuminate\Support\Facades\Gate::allows('orders.view'));
        $this->assertTrue(\Illuminate\Support\Facades\Gate::allows('orders.create'));
        $this->assertTrue(\Illuminate\Support\Facades\Gate::allows('payments.create'));
        $this->assertTrue(\Illuminate\Support\Facades\Gate::allows('reports.export'));
        $this->assertTrue(\Illuminate\Support\Facades\Gate::allows('users.manage'));
    }
}
