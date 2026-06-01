<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin and test users
        User::factory()->create([
            'name' => 'Admin NutriShop',
            'email' => 'admin@nutrishop.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'address' => 'Casablanca, Morocco',
            'phone' => '+212612345678',
        ]);

        User::factory()->create([
            'name' => 'Jean Dupont',
            'email' => 'jean@example.com',
            'password' => bcrypt('password'),
            'role' => 'client',
            'address' => '123 Rue de la Fitness, Casablanca',
            'phone' => '+212698765432',
        ]);

        User::factory()->create([
            'name' => 'Marie Ahmed',
            'email' => 'marie@example.com',
            'password' => bcrypt('password'),
            'role' => 'client',
            'address' => '456 Avenue Santé, Rabat',
            'phone' => '+212687654321',
        ]);

        // Create product categories with descriptions
        $cat1 = \App\Models\Category::create([
            'name' => 'Proteins',
            'description' => 'High-quality protein supplements for muscle building and recovery'
        ]);
        $cat2 = \App\Models\Category::create([
            'name' => 'Vitamins',
            'description' => 'Essential vitamins and minerals for overall health'
        ]);
        $cat3 = \App\Models\Category::create([
            'name' => 'Energy',
            'description' => 'Pre-workout and energy boosting supplements'
        ]);
        $cat4 = \App\Models\Category::create([
            'name' => 'Wellness',
            'description' => 'Supplements for general wellness and recovery'
        ]);

        // Create proteins products
        \App\Models\Product::create([
            'name' => 'Whey Protein Isolate',
            'price' => 49.99,
            'category_id' => $cat1->id,
            'stock' => 150,
            'image' => 'https://images.unsplash.com/photo-1593095948071-474c5cc2989d?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Fast muscle gain and recovery',
            'description' => 'Premium whey protein isolate with 25g protein per serving. Ideal for post-workout recovery.'
        ]);

        \App\Models\Product::create([
            'name' => 'Casein Protein 1kg',
            'price' => 39.99,
            'category_id' => $cat1->id,
            'stock' => 75,
            'image' => 'https://images.unsplash.com/photo-1599599810694-b5ac4dd94378?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Slow-release protein for overnight muscle building',
            'description' => 'Slow-digesting casein protein perfect for nighttime supplementation.'
        ]);

        \App\Models\Product::create([
            'name' => 'Vegan Protein Blend',
            'price' => 44.99,
            'category_id' => $cat1->id,
            'stock' => 60,
            'image' => 'https://images.unsplash.com/photo-1609899753519-e4c95d85c91b?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Plant-based complete protein',
            'description' => 'Complete plant-based protein combining pea, rice, and hemp proteins.'
        ]);

        // Create vitamins products
        \App\Models\Product::create([
            'name' => 'Premium Multivitamins',
            'price' => 24.50,
            'category_id' => $cat2->id,
            'stock' => 120,
            'image' => 'https://images.unsplash.com/photo-1616671285416-2d3a1bb1e89b?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Supports immune system and overall health',
            'description' => 'Complete daily multivitamin formula with essential micronutrients.'
        ]);

        \App\Models\Product::create([
            'name' => 'Vitamin D3 5000IU',
            'price' => 19.99,
            'category_id' => $cat2->id,
            'stock' => 200,
            'image' => 'https://images.unsplash.com/photo-1599599810947-83deba5b0c7f?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Supports bone health and immune function',
            'description' => 'High-potency Vitamin D3 for strong bones and immune support.'
        ]);

        \App\Models\Product::create([
            'name' => 'Zinc + C Immunity',
            'price' => 17.99,
            'category_id' => $cat2->id,
            'stock' => 90,
            'image' => 'https://images.unsplash.com/photo-1599599810832-d3ef90e0e1ba?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Boost immune system naturally',
            'description' => 'Combination of Zinc and Vitamin C for maximum immune support.'
        ]);

        // Create energy products
        \App\Models\Product::create([
            'name' => 'Explosive Pre-Workout',
            'price' => 34.90,
            'category_id' => $cat3->id,
            'stock' => 85,
            'image' => 'https://images.unsplash.com/photo-1550345332-09e3ac987658?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Boosts energy and focus',
            'description' => 'High-impact pre-workout formula with caffeine and L-citrulline.'
        ]);

        \App\Models\Product::create([
            'name' => 'Caffeine 200mg Tablets',
            'price' => 14.99,
            'category_id' => $cat3->id,
            'stock' => 300,
            'image' => 'https://images.unsplash.com/photo-1599599810694-b5ac4dd94378?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Pure energy and focus enhancement',
            'description' => 'Pure caffeine tablets for quick energy boost anytime.'
        ]);

        \App\Models\Product::create([
            'name' => 'Beta-Alanine Powder',
            'price' => 29.99,
            'category_id' => $cat3->id,
            'stock' => 40,
            'image' => 'https://images.unsplash.com/photo-1599599810867-e4d5c8e1d3a5?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Enhances endurance and performance',
            'description' => 'Pharmaceutical-grade Beta-Alanine for improved athletic performance.'
        ]);

        // Create wellness products
        \App\Models\Product::create([
            'name' => 'High-Quality Omega 3',
            'price' => 19.99,
            'category_id' => $cat4->id,
            'stock' => 200,
            'image' => 'https://images.unsplash.com/photo-1584308666744-24d5e4a4b2b6?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Heart and brain health',
            'description' => 'Premium fish oil Omega-3 for cardiovascular and cognitive health.'
        ]);

        \App\Models\Product::create([
            'name' => 'Glucosamine Chondroitin',
            'price' => 27.99,
            'category_id' => $cat4->id,
            'stock' => 110,
            'image' => 'https://images.unsplash.com/photo-1599599810753-4edda6c4b1a8?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Joint health and mobility support',
            'description' => 'Supports joint flexibility and reduces stiffness.'
        ]);

        \App\Models\Product::create([
            'name' => 'Magnesium 400mg',
            'price' => 22.99,
            'category_id' => $cat4->id,
            'stock' => 130,
            'image' => 'https://images.unsplash.com/photo-1599599811001-a9c28c6c6df9?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Relaxation and muscle recovery',
            'description' => 'Supports muscle relaxation, sleep quality, and recovery.'
        ]);
    }
}
