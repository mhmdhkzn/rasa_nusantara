<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use App\Models\Subscriber;

class LandingController extends Controller
{
    public function index(Request $request)
{
    $featured = Recipe::inRandomOrder()->limit(6)->get();

    // 🔥 WAJIB LOAD RELASI
    $query = Recipe::with('category');

    if ($request->filled('search')) {
        $query->whereRaw(
            "MATCH(title, description) AGAINST (? IN BOOLEAN MODE)",
            [$request->search . '*']
        );
    }

    if ($request->filled('category')) {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('slug', $request->category);
        });
    }

    $latest = $query
        ->latest()
        ->paginate(9)
        ->withQueryString();

    return view('home', compact('featured', 'latest'));
}
    
}