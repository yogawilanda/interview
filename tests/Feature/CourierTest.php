<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_paginated_couriers_with_search_and_filter()
    {
        Courier::factory()->create(['name' => 'Budi Agung Santoso', 'level' => 2]);
        Courier::factory()->create(['name' => 'Joko Widodo', 'level' => 5]);

        // Test search
        $response = $this->getJson('/api/couriers?search=budi+agung');
        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonFragment(['name' => 'Budi Agung Santoso']);

        // Test filter level
        $responseLevel = $this->getJson('/api/couriers?level=5');
        $responseLevel->assertStatus(200)
                      ->assertJsonCount(1, 'data')
                      ->assertJsonFragment(['name' => 'Joko Widodo']);
    }

    public function test_can_store_courier_with_validation()
    {
        // Test validation error (kosong)
        $response = $this->postJson('/api/couriers', []);
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'phone', 'email', 'level']);

        // Test success store
        $payload = [
            'name'  => 'Ahmad',
            'phone' => '081234567890',
            'email' => 'ahmad@mail.com',
            'level' => 3,
        ];

        $response = $this->postJson('/api/couriers', $payload);
        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Ahmad']);

        $this->assertDatabaseHas('couriers', ['email' => 'ahmad@mail.com']);
    }

    public function test_can_show_courier()
    {
        $courier = Courier::factory()->create();

        $response = $this->getJson("/api/couriers/{$courier->id}");
        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $courier->id]);
    }

    public function test_can_update_courier()
    {
        $courier = Courier::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@mail.com'
        ]);

        $payload = [
            'name'  => 'New Name',
            'phone' => $courier->phone,
            'email' => 'new@mail.com',
            'level' => 4,
        ];

        $response = $this->putJson("/api/couriers/{$courier->id}", $payload);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'New Name']);

        $this->assertDatabaseHas('couriers', ['email' => 'new@mail.com']);
    }

    public function test_can_destroy_courier()
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");
        $response->assertStatus(200);

        $this->assertDatabaseMissing('couriers', ['id' => $courier->id]);
    }
}
