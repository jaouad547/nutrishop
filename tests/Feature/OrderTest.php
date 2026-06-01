<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    protected function createClientUser(): User
    {
        return User::factory()->create([
            'role' => 'client',
        ]);
    }

    protected function createOrder(User $user): Order
    {
        $category = Category::create([
            'name' => 'Énergie',
            'description' => 'Boissons énergisantes',
        ]);

        $product = Product::create([
            'name' => 'Pre-Workout',
            'price' => 34.90,
            'stock' => 30,
            'category_id' => $category->id,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => 34.90,
            'status' => 'en attente',
            'payment_method' => 'en ligne',
            'shipping_address' => '5 Rue Atlas, Marrakech',
            'phone_number' => '0698765432',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 34.90,
        ]);

        return $order;
    }

    public function test_seeder_creates_admin_user_with_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@nutrishop.com',
            'role' => 'admin',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'client@nutrishop.com',
            'role' => 'client',
        ]);
    }

    public function test_guest_cannot_access_admin_orders(): void
    {
        $response = $this->get('/admin/orders');

        $response->assertRedirect('/login');
    }

    public function test_client_cannot_access_admin_orders(): void
    {
        $client = $this->createClientUser();

        $response = $this->actingAs($client)->get('/admin/orders');

        $response->assertStatus(403);
    }

    public function test_admin_can_view_orders_index(): void
    {
        $admin = $this->createAdminUser();
        $client = $this->createClientUser();
        $order = $this->createOrder($client);

        $response = $this->actingAs($admin)->get('/admin/orders');

        $response->assertOk();
        $response->assertSee((string) $order->id);
    }

    public function test_admin_can_update_order_status(): void
    {
        $admin = $this->createAdminUser();
        $client = $this->createClientUser();
        $order = $this->createOrder($client);

        $response = $this->actingAs($admin)->patch("/admin/orders/{$order->id}/status", [
            'status' => 'en cours de livraison',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'en cours de livraison',
        ]);
    }

    public function test_authenticated_user_sees_orders_on_dashboard(): void
    {
        $client = $this->createClientUser();
        $order = $this->createOrder($client);

        $response = $this->actingAs($client)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Pre-Workout');
    }
}
