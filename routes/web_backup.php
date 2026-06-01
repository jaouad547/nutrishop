<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = [
        ['id' => 1, 'name' => 'Protéines', 'icon' => '💪'],
        ['id' => 2, 'name' => 'Vitamines', 'icon' => '💊'],
        ['id' => 3, 'name' => 'Énergie', 'icon' => '⚡'],
        ['id' => 4, 'name' => 'Bien-être', 'icon' => '🌿'],
    ];

    $products = [
        [
            'id' => 1,
            'name' => 'Whey Protein Isolate',
            'price' => 49.99,
            'category' => 'Protéines',
            'image' => 'https://images.unsplash.com/photo-1593095948071-474c5cc2989d?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Prise de masse musculaire rapide',
        ],
        [
            'id' => 2,
            'name' => 'Multi-Vitamines Premium',
            'price' => 24.50,
            'category' => 'Vitamines',
            'image' => 'https://images.unsplash.com/photo-1616671285416-2d3a1bb1e89b?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Renforce le système immunitaire',
        ],
        [
            'id' => 3,
            'name' => 'Pre-Workout Explosif',
            'price' => 34.90,
            'category' => 'Énergie',
            'image' => 'https://images.unsplash.com/photo-1550345332-09e3ac987658?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Booste l\'énergie et la concentration',
        ],
        [
            'id' => 4,
            'name' => 'Oméga 3 Haute Qualité',
            'price' => 19.99,
            'category' => 'Bien-être',
            'image' => 'https://images.unsplash.com/photo-1584308666744-24d5e4a4b2b6?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            'benefits' => 'Santé du cœur et du cerveau',
        ]
    ];

    return view('welcome', compact('categories', 'products'));
});
