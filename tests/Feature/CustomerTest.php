<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_index_page_can_be_rendered(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();

        $response = $this->actingAs($owner)->get('/customers');

        $response->assertStatus(200);
    }

    public function test_customer_can_be_searched_by_phone(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();

        $response = $this->actingAs($owner)->get('/customers?q=081234567890');

        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
    }

    public function test_customer_can_be_created(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->first();

        $response = $this->actingAs($owner)->post('/customers', [
            'name' => 'Pelanggan Baru',
            'phone' => '081111111111',
            'type' => 'regular',
        ]);

        $response->assertRedirect('/customers');
        $this->assertDatabaseHas('customers', ['name' => 'Pelanggan Baru']);
    }
}
