<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Sale;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_car_is_listed()
    {
        $sale = Sale::factory()->create([
            'manufacturer' => 'BMW',
            'country' => 'Germany',
        ]);

        $response = $this->getJson('/api/sales');

        $response->assertStatus(200)
                 ->assertJsonFragment(['manufacturer' => 'BMW']);
    }

    public function test_car_is_updated()
    {
        $sale = Sale::factory()->create();

        $response = $this->putJson('/api/sales/' . $sale->id, [
            'manufacturer' => 'UpdatedCar',
            'country' => 'UpdatedLand',
            'introduced' => 2012,
            'quantity' => 9876
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['manufacturer' => 'UpdatedCar']);
    }
}
