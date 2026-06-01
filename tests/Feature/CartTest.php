<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected function createClientUser(): User
    {
        return User::factory()->create([
            'role' => 'client',
            'address' => '10 Avenue Mohammed V, Rabat',
            'phone' => '0612345678',
        ]);
    }

    protected function createProduct(int $stock = 10): Product
    {
        $category = Category::create([
            'name' => 'Vitamines',
            'description' => 'Compléments vitaminiques',
        ]);

        return Product::create([
            'name' => 'Vitamine C',
            'description' => 'Renforce le système immunitaire',
            'benefits' => 'Énergie et défense',
            'price' => 49.99,
            'stock' => $stock,
            'category_id' => $category->id,
        ]);
    }

    public function test_guest_can_view_empty_cart(): void
    {
        $response = $this->get(route('cart.index'));

        $response->assertOk();
        $response->assertSee('Your cart is currently empty');
    }

    public function test_guest_can_add_product_to_cart(): void
    {
        $product = $this->createProduct();

        $response = $this->post(route('cart.add', $product));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('success');

        $this->assertEquals(1, session('cart')[$product->id]['quantity']);
    }

    public function test_guest_can_remove_product_from_cart(): void
    {
        $product = $this->createProduct();

        $this->post(route('cart.add', $product));

        $response = $this->delete(route('cart.remove', $product->id));

        $response->assertRedirect(route('cart.index'));
        $this->assertEmpty(session('cart'));
    }

    public function test_cannot_add_out_of_stock_product(): void
    {
        $product = $this->createProduct(stock: 0);

        $response = $this->post(route('cart.add', $product));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertEmpty(session('cart', []));
    }

    public function test_checkout_requires_authentication(): void
    {
        $product = $this->createProduct();

        $this->post(route('cart.add', $product));

        $response = $this->post(route('cart.checkout'), [
            'shipping_address' => '10 Avenue Mohammed V, Rabat',
            'phone_number' => '0612345678',
            'payment_method' => 'à la livraison',
        ]);

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_checkout(): void
    {
        Mail::fake();

        $user = $this->createClientUser();
        $product = $this->createProduct(stock: 5);

        $this->actingAs($user)->post(route('cart.add', $product));

        $response = $this->actingAs($user)->post(route('cart.checkout'), [
            'shipping_address' => '10 Avenue Mohammed V, Rabat',
            'phone_number' => '0612345678',
            'payment_method' => 'à la livraison',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total_price' => 49.99,
            'status' => 'en attente',
            'payment_method' => 'à la livraison',
            'shipping_address' => '10 Avenue Mohammed V, Rabat',
            'phone_number' => '0612345678',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 49.99,
        ]);

        $this->assertEquals(4, $product->fresh()->stock);
        $this->assertEmpty(session('cart', []));

        Mail::assertSent(\App\Mail\OrderConfirmedMail::class);
    }

    public function test_checkout_fails_with_empty_cart(): void
    {
        $user = $this->createClientUser();

        $response = $this->actingAs($user)->post(route('cart.checkout'), [
            'shipping_address' => '10 Avenue Mohammed V, Rabat',
            'phone_number' => '0612345678',
            'payment_method' => 'en ligne',
        ]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error');
        $this->assertEquals(0, Order::count());
    }
}
