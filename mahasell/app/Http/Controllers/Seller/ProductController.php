<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        return redirect()->route('seller.store.index');
    }

    public function create()
    {
        $store = auth()->user()->store;
        if (!$store) {
            return redirect()->route('seller.store.index')->with('error', 'Buat toko terlebih dahulu sebelum menambah produk.');
        }

        $categories = Category::all();
        return view('seller.product_form', compact('categories'));
    }

    public function store(Request $request)
    {
        $store = auth()->user()->store;
        if (!$store) {
            return redirect()->route('seller.store.index')->with('error', 'Toko belum dibuat.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:500',
            'stock' => 'required|integer|min:1',
            'condition' => 'required|in:baru,bekas,preorder',
            'description' => 'required|string|max:2000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'store_id' => $store->id,
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'condition' => $validated['condition'],
            'image' => $imagePath,
            'status' => 'active',
        ]);

        return redirect()->route('seller.store.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        if ($product->store_id !== auth()->user()->store?->id) {
            abort(403, 'Ini bukan produk milik toko Anda.');
        }

        $categories = Category::all();
        return view('seller.product_form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->store_id !== auth()->user()->store?->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:500',
            'stock' => 'required|integer|min:0',
            'condition' => 'required|in:baru,bekas,preorder',
            'status' => 'required|in:active,sold_out,hidden',
            'description' => 'required|string|max:2000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'condition' => $validated['condition'],
            'status' => $validated['stock'] == 0 ? 'sold_out' : $validated['status'],
        ];

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('seller.store.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        if ($product->store_id !== auth()->user()->store?->id) {
            abort(403);
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('seller.store.index')->with('success', 'Produk berhasil dihapus.');
    }
}