<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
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

    protected function createCategory(): Category
    {
        return Category::create([
            'name' => 'Protéines',
            'description' => 'Produits protéinés',
        ]);
    }

    protected function createProduct(Category $category): Product
    {
        return Product::create([
            'name' => 'Whey Protein',
            'description' => 'Poudre protéinée',
            'benefits' => 'Prise de masse',
            'price' => 49.99,
            'stock' => 100,
            'category_id' => $category->id,
        ]);
    }

    public function test_guest_cannot_access_products_management(): void
    {
        $response = $this->get('/admin/products');

        $response->assertRedirect('/login');
    }

    public function test_client_cannot_access_products_management(): void
    {
        $client = $this->createClientUser();

        $response = $this->actingAs($client)->get('/admin/products');

        $response->assertStatus(403);
    }

    public function test_admin_can_access_products_index(): void
    {
        $admin = $this->createAdminUser();
        $category = $this->createCategory();
        $product = $this->createProduct($category);

        $response = $this->actingAs($admin)->get('/admin/products');

        $response->assertOk();
        $response->assertSee($product->name);
    }

    public function test_admin_can_create_product(): void
    {
        $admin = $this->createAdminUser();
        $category = $this->createCategory();

        $response = $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Créatine Monohydrate',
            'description' => 'Supplément de créatine',
            'benefits' => 'Force et performance',
            'price' => 29.99,
            'stock' => 50,
            'category_id' => $category->id,
        ]);

        $response->assertRedirect('/admin/products');
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', [
            'name' => 'Créatine Monohydrate',
            'price' => 29.99,
            'stock' => 50,
            'category_id' => $category->id,
        ]);
    }

    public function test_admin_can_update_product(): void
    {
        $admin = $this->createAdminUser();
        $category = $this->createCategory();
        $product = $this->createProduct($category);

        $response = $this->actingAs($admin)->put("/admin/products/{$product->id}", [
            'name' => 'Whey Protein Premium',
            'description' => 'Nouvelle description',
            'benefits' => 'Nouveaux bénéfices',
            'price' => 59.99,
            'stock' => 80,
            'category_id' => $category->id,
        ]);

        $response->assertRedirect('/admin/products');
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Whey Protein Premium',
            'price' => 59.99,
            'stock' => 80,
        ]);
    }

    public function test_admin_can_delete_product(): void
    {
        $admin = $this->createAdminUser();
        $category = $this->createCategory();
        $product = $this->createProduct($category);

        $response = $this->actingAs($admin)->delete("/admin/products/{$product->id}");

        $response->assertRedirect('/admin/products');

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_admin_can_upload_product_image(): void
    {
        Storage::fake('public');

        $admin = $this->createAdminUser();
        $category = $this->createCategory();

        $response = $this->actingAs($admin)->post('/admin/products', [
            'name' => 'BCAA',
            'description' => 'Acides aminés',
            'benefits' => 'Récupération',
            'price' => 39.99,
            'stock' => 20,
            'category_id' => $category->id,
            'image' => UploadedFile::fake()->image('bcaa.jpg'),
        ]);

        $response->assertRedirect('/admin/products');
        $response->assertSessionHasNoErrors();

        $product = Product::where('name', 'BCAA')->first();

        $this->assertNotNull($product);
        $this->assertStringStartsWith('/storage/', $product->image);
        Storage::disk('public')->assertExists('products/'.basename($product->image));
    }
}
