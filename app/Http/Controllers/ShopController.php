<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Menampilkan katalog seluruh produk.
     */
    public function index(Request $request)
    {
        // Mengambil kategori dari parameter URL.
        $activeCategory = $request->query('category');

        // Membuat query produk.
        $query = Product::query();

        // Mengambil daftar kategori dari model.
        $categories = Product::CATEGORIES;

        // Memfilter produk berdasarkan kategori.
        if (
            !empty($activeCategory) &&
            array_key_exists($activeCategory, $categories)
        ) {
            $query->where('category', $activeCategory);
        } else {
            $activeCategory = null;
        }

        // Mengambil produk dengan pagination.
        $products = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        // Menampilkan halaman katalog.
        return view('shop.index', [
            'products' => $products,
            'activeCategory' => $activeCategory,
        ]);
    }

    /**
     * Menampilkan detail produk.
     */
    public function show(Product $product)
    {
        return view('shop.show', [
            'product' => $product,
        ]);
    }
}
