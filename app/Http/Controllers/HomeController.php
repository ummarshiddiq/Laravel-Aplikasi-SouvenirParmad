<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $featured = Product::latest()
            ->take(4)
            ->get();

        $counts = DB::table('products')
            ->select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();

        return view('home', compact(
            'totalProducts',
            'featured',
            'counts'
        ));
    }
}
