<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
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

    public function test_guest_cannot_access_categories_management(): void
    {
        $response = $this->get('/admin/categories');

        $response->assertRedirect('/login');
    }

    public function test_client_cannot_access_categories_management(): void
    {
        $client = $this->createClientUser();

        $response = $this->actingAs($client)->get('/admin/categories');

        $response->assertStatus(403);
    }

    public function test_admin_can_access_categories_index(): void
    {
        $admin = $this->createAdminUser();
        $category = Category::create([
            'name' => 'Protéines',
            'description' => 'Produits protéinés pour le sport',
        ]);

        $response = $this->actingAs($admin)->get('/admin/categories');

        $response->assertOk();
        $response->assertSee($category->name);
    }

    public function test_admin_can_create_category(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Nouveau Supplements',
            'description' => 'Description pour supplements',
        ]);

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHasNoErrors();
        
        $this->assertDatabaseHas('categories', [
            'name' => 'Nouveau Supplements',
            'description' => 'Description pour supplements',
        ]);
    }

    public function test_admin_can_update_category(): void
    {
        $admin = $this->createAdminUser();
        $category = Category::create([
            'name' => 'Vitamines',
            'description' => 'Description ancienne',
        ]);

        $response = $this->actingAs($admin)->put("/admin/categories/{$category->id}", [
            'name' => 'Vitamines Modifiées',
            'description' => 'Nouvelle description',
        ]);

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Vitamines Modifiées',
            'description' => 'Nouvelle description',
        ]);
    }

    public function test_admin_can_delete_category(): void
    {
        $admin = $this->createAdminUser();
        $category = Category::create([
            'name' => 'Énergie',
            'description' => 'Boissons énergisantes',
        ]);

        $response = $this->actingAs($admin)->delete("/admin/categories/{$category->id}");

        $response->assertRedirect('/admin/categories');
        
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }
}
