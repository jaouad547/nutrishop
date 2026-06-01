<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_search_filters_products(): void
    {
        $category = Category::create([
            'name' => 'Vitamines',
            'description' => 'Produits pour le bien-être',
        ]);

        Product::create([
            'name' => 'Whey protéine',
            'description' => 'Poudre protéinée pour récupération',
            'benefits' => 'Aide à la prise de masse',
            'price' => 199.99,
            'stock' => 10,
            'category_id' => $category->id,
        ]);

        Product::create([
            'name' => 'Vitamine C',
            'description' => 'Renforce le système immunitaire',
            'benefits' => 'Énergie et défense',
            'price' => 49.99,
            'stock' => 15,
            'category_id' => $category->id,
        ]);

        $response = $this->get(route('catalog.index', ['search' => 'Whey']));

        $response->assertOk();
        $response->assertSee('Whey protéine');
        $response->assertDontSee('Vitamine C');
    }
}
