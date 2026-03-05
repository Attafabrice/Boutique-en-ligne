<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_order_from_cart(): void
    {
        $user = User::factory()->create([
            'role' => 'client',
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Test',
            'description' => 'Catégorie de test',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Produit test',
            'description' => 'Description',
            'price' => 100,
            'stock' => 5,
            'image' => null,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('cart.add', $product), ['quantity' => 2])
            ->assertRedirect(route('cart.index'));

        $this->actingAs($user)
            ->post(route('orders.store'), [
                'shipping_address' => 'Adresse livraison',
                'billing_address' => 'Adresse facturation',
                'payment_method' => 'wave',
            ])
            ->assertRedirect();

        $order = Order::first();

        $this->assertNotNull($order);
        $this->assertEquals($user->id, $order->user_id);
        $this->assertEquals(200, (int) $order->total_amount);
        $this->assertEquals(Order::STATUS_EN_ATTENTE, $order->status);
        $this->assertEquals('wave', $order->payment_method);
        $this->assertEquals(Order::PAYMENT_STATUS_PAID, $order->payment_status);

        $product->refresh();
        $this->assertEquals(3, $product->stock);
    }
}

