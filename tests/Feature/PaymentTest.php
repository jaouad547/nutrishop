<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmedMail;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PaymentTest extends TestCase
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
            'price' => 49.99,
            'stock' => $stock,
            'category_id' => $category->id,
        ]);
    }

    protected function checkoutOnline(User $user, Product $product): Order
    {
        config(['services.stripe.secret' => null]);

        $this->actingAs($user)->post(route('cart.add', $product));

        $this->actingAs($user)->post(route('cart.checkout'), [
            'shipping_address' => '10 Avenue Mohammed V, Rabat',
            'phone_number' => '0612345678',
            'payment_method' => 'en ligne',
        ]);

        return Order::first();
    }

    public function test_online_checkout_redirects_to_demo_payment_without_stripe(): void
    {
        config(['services.stripe.secret' => null]);

        $user = $this->createClientUser();
        $product = $this->createProduct();

        $this->actingAs($user)->post(route('cart.add', $product));

        $response = $this->actingAs($user)->post(route('cart.checkout'), [
            'shipping_address' => '10 Avenue Mohammed V, Rabat',
            'phone_number' => '0612345678',
            'payment_method' => 'en ligne',
        ]);

        $order = Order::first();

        $response->assertRedirect(route('payment.demo', $order));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'en attente de paiement',
            'payment_method' => 'en ligne',
        ]);
    }

    public function test_demo_payment_marks_order_as_paid(): void
    {
        Mail::fake();

        $user = $this->createClientUser();
        $product = $this->createProduct();
        $order = $this->checkoutOnline($user, $product);

        $response = $this->actingAs($user)->post(route('payment.demo.confirm', $order));

        $response->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'payée',
        ]);

        Mail::assertSent(OrderConfirmedMail::class, fn ($mail) => $mail->order->id === $order->id);
    }

    public function test_demo_payment_cancel_restores_stock_and_cancels_order(): void
    {
        $user = $this->createClientUser();
        $product = $this->createProduct(stock: 10);
        $order = $this->checkoutOnline($user, $product);

        $this->assertEquals(9, $product->fresh()->stock);

        $response = $this->actingAs($user)->post(route('payment.demo.cancel', $order));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'annulée',
        ]);

        $this->assertEquals(10, $product->fresh()->stock);
    }

    public function test_stripe_cancel_restores_stock_and_cancels_order(): void
    {
        $user = $this->createClientUser();
        $product = $this->createProduct(stock: 10);
        $order = $this->checkoutOnline($user, $product);

        $response = $this->actingAs($user)->get(route('payment.stripe.cancel', $order));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'annulée',
        ]);

        $this->assertEquals(10, $product->fresh()->stock);
    }

    public function test_user_cannot_access_another_users_payment_page(): void
    {
        $owner = $this->createClientUser();
        $other = User::factory()->create(['role' => 'client']);

        $order = Order::create([
            'user_id' => $owner->id,
            'total_price' => 49.99,
            'status' => 'en attente de paiement',
            'payment_method' => 'en ligne',
            'shipping_address' => '10 Avenue Mohammed V, Rabat',
            'phone_number' => '0612345678',
        ]);

        $response = $this->actingAs($other)->get(route('payment.demo', $order));

        $response->assertStatus(403);
    }
}
