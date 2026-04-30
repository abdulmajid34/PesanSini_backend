<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\MenuItem;
use App\Models\Category;
use Laravel\Sanctum\Sanctum;

class OrderTest extends TestCase
{
    public function test_customer_can_create_order()
    {
        // Buat category dulu
        $category = Category::factory()->create();

        // Buat user dan login
        $user = User::factory()->create();
        $user->assignRole('customer');
        Sanctum::actingAs($user);

        // Buat menu item dengan category_id yang valid
        $menu = MenuItem::factory()->create([
            'category_id' => $category->id,
            'price' => 25000,
            'stock' => 10
        ]);

        $response = $this->postJson('/api/v1/order', [
            'type' => 'take_away',
            'customer_name' => 'Budi',
            'items' => [
                ['menu_item_id' => $menu->id, 'quantity' => 2]
            ]
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total', 50000);
    }

    public function test_order_fails_when_stock_insufficient()
    {
        $category = Category::factory()->create();
        $user = User::factory()->create();
        $user->assignRole('customer');
        Sanctum::actingAs($user);

        $menu = MenuItem::factory()->create([
            'category_id' => $category->id,
            'stock' => 1
        ]);

        $response = $this->postJson('/api/v1/order', [
            'type' => 'take_away',
            'customer_name' => 'Budi',
            'items' => [
                ['menu_item_id' => $menu->id, 'quantity' => 5]
            ]
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false);
    }
}
