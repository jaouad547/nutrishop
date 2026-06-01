<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class AdvisorController extends Controller
{
    public function index()
    {
        return view('advisor.index');
    }

    public function recommend(Request $request)
    {
        $request->validate([
            'age' => 'required|integer',
            'gender' => 'required|string',
            'goal' => 'required|string',
            'activity_level' => 'required|string',
        ]);

        if ($request->input('age') < 18) {
            return redirect()->back()->with('error', __('Désolé, la recommandation de compléments alimentaires est réservée aux personnes majeures (18 ans et plus).'));
        }

        $goal = $request->input('goal');
        $gender = $request->input('gender');
        
        $query = Product::query();

        if ($goal === 'muscle') {
            $query->whereHas('category', function($q) {
                $q->where('name', 'like', '%Protéine%');
            })->orWhere('benefits', 'like', '%masse%');
        } elseif ($goal === 'energy') {
            $query->whereHas('category', function($q) {
                $q->where('name', 'like', '%Énergie%');
            })->orWhere('benefits', 'like', '%énergie%');
        } elseif ($goal === 'health') {
            $query->whereHas('category', function($q) {
                $q->where('name', 'like', '%Vitamines%')
                  ->orWhere('name', 'like', '%Bien-être%');
            });
        }

        $recommendedProduct = $query->inRandomOrder()->first();

        // Fallback
        if (!$recommendedProduct) {
            $recommendedProduct = Product::inRandomOrder()->first();
        }

        return view('advisor.result', compact('recommendedProduct'));
    }
}
