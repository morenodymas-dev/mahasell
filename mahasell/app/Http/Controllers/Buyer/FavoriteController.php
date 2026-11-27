<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = auth()->user()->favorites()->with(['store', 'category'])->latest()->get();
        return view('marketplace.favorites', compact('favorites'));
    }

    public function toggle(Product $product)
    {
        auth()->user()->favorites()->toggle($product->id);
        return back()->with('success', 'Daftar favorit berhasil diperbarui.');
    }
}