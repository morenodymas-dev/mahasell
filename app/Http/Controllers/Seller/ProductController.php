<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function create()
    {
        $store = auth()->user()->store;
        if (!$store) {
            return redirect()->route('seller.store.index')->with('error', 'Buat toko terlebih dahulu sebelum menambah produk.');
        }
        if (($store->status ?? 'active') === 'suspended') {
            return redirect()->route('seller.store.index')->with('error', 'Lapak Anda tersuspend untuk sementara waktu. Tidak dapat menambah produk baru.');
        }

        $categories = Category::orderBy('name')->get();
        return view('seller.product_form', compact('store', 'categories'));
    }

    public function store(Request $request)
    {
        $store = auth()->user()->store;
        if (!$store) {
            return redirect()->route('seller.store.index')->with('error', 'Buat toko terlebih dahulu.');
        }
        if (($store->status ?? 'active') === 'suspended') {
            return redirect()->route('seller.store.index')->with('error', 'Lapak Anda tersuspend untuk sementara waktu.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:1',
            'condition' => 'required|in:baru,bekas,preorder',
            'description' => 'required|string|max:2000',
            'images' => 'required|array|min:1|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'images.required' => 'Upload minimal 1 foto produk.',
            'images.max' => 'Maksimal 10 foto produk yang dapat diunggah.',
        ]);

        $uploadedPaths = [];
        foreach ($request->file('images') as $file) {
            $uploadedPaths[] = $file->store('products', 'public');
        }

        $product = Product::create([
            'store_id' => $store->id,
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'condition' => $validated['condition'],
            'description' => $validated['description'],
            'image' => $uploadedPaths[0] ?? null,
            'status' => 'active',
        ]);

        foreach ($uploadedPaths as $idx => $path) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'sort_order' => $idx,
            ]);
        }

        return redirect()->route('seller.store.index')->with('success', 'Produk berhasil dipublikasikan dengan ' . count($uploadedPaths) . ' foto!');
    }

    public function edit(Product $product)
    {
        $store = auth()->user()->store;
        if (!$store || $product->store_id !== $store->id) {
            abort(403);
        }

        $product->load('images');
        $categories = Category::orderBy('name')->get();
        return view('seller.product_form', compact('store', 'categories', 'product'));
    }

    public function update(Request $request, Product $product)
    {
        $store = auth()->user()->store;
        if (!$store || $product->store_id !== $store->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'condition' => 'required|in:baru,bekas,preorder',
            'description' => 'required|string|max:2000',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:3072',
            'delete_image_ids' => 'nullable|array',
        ]);

        // Hapus foto lama yang ditandai dihapus
        if (!empty($validated['delete_image_ids'])) {
            $toDelete = ProductImage::where('product_id', $product->id)
                ->whereIn('id', $validated['delete_image_ids'])
                ->get();
            foreach ($toDelete as $img) {
                Storage::disk('public')->delete($img->image_path);
                if ($product->image === $img->image_path) {
                    $product->image = null;
                }
                $img->delete();
            }
        }

        // Tambah foto baru (batas total maksimal 10 foto)
        $existingCount = $product->images()->count();
        if ($request->hasFile('images')) {
            $remainingSlot = max(0, 10 - $existingCount);
            $files = array_slice($request->file('images'), 0, $remainingSlot);
            foreach ($files as $idx => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'sort_order' => $existingCount + $idx,
                ]);
            }
        }

        // Pastikan foto sampul utama selalu sinkron dengan foto urutan pertama
        $firstImage = $product->images()->orderBy('sort_order')->first();
        $mainImage = $firstImage ? $firstImage->image_path : $product->image;

        $product->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'condition' => $validated['condition'],
            'description' => $validated['description'],
            'image' => $mainImage,
            'status' => $validated['stock'] > 0 ? 'active' : 'sold_out',
        ]);

        return redirect()->route('seller.store.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $store = auth()->user()->store;
        if (!$store || $product->store_id !== $store->id) {
            abort(403);
        }

        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }
}