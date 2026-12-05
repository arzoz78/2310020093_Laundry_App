<?php

namespace Tests\Feature;

use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentMethodTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_method_index_page_can_be_rendered(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();

        $response = $this->actingAs($owner)->get('/payment-methods');

        $response->assertStatus(200);
        $response->assertSee('Metode Bayar');
    }

    public function test_payment_method_can_be_searched_by_code(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();

        $response = $this->actingAs($owner)->get('/payment-methods?q=QRIS');

        $response->assertStatus(200);
        $response->assertSee('QRIS');
    }

    public function test_payment_method_can_be_created(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();

        $response = $this->actingAs($owner)->post('/payment-methods', [
            'code' => 'GOPAY',
            'name' => 'GoPay',
            'type' => 'ewallet',
        ]);

        $response->assertRedirect('/payment-methods');
        $this->assertDatabaseHas('payment_methods', ['code' => 'GOPAY', 'name' => 'GoPay']);
    }

    public function test_payment_method_code_must_be_unique(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();

        $response = $this->actingAs($owner)->post('/payment-methods', [
            'code' => 'CASH',
            'name' => 'Tunai Duplikat',
            'type' => 'cash',
        ]);

        $response->assertSessionHasErrors('code');
    }

    public function test_payment_method_can_be_updated(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();
        $paymentMethod = PaymentMethod::where('code', 'CASH')->first();

        $response = $this->actingAs($owner)->put("/payment-methods/{$paymentMethod->id}", [
            'code' => 'CASH',
            'name' => 'Tunai (Updated)',
            'type' => 'cash',
            'is_active' => 0,
        ]);

        $response->assertRedirect('/payment-methods');
        $this->assertDatabaseHas('payment_methods', ['id' => $paymentMethod->id, 'name' => 'Tunai (Updated)', 'is_active' => false]);
    }

    public function test_payment_method_can_be_deleted(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();
        $paymentMethod = PaymentMethod::where('code', 'EWALLET')->first();

        $response = $this->actingAs($owner)->delete("/payment-methods/{$paymentMethod->id}");

        $response->assertRedirect('/payment-methods');
        $this->assertDatabaseMissing('payment_methods', ['id' => $paymentMethod->id]);
    }
}
