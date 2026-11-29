<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function index()
    {
        $store = auth()->user()->store;
        $products = $store ? $store->products()->with('category')->latest()->get() : collect();
        
        return view('seller.store', compact('store', 'products'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->store) {
            return back()->with('error', 'Anda sudah memiliki toko.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:stores,name',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string|max:1000',
            'area_name' => 'required|string|max:150',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'is_danusan' => 'nullable|boolean',
            'danusan_purpose' => 'nullable|string|max:255',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('store-logos', 'public');
        }

        Store::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . rand(100, 999),
            'logo' => $logoPath,
            'description' => $validated['description'],
            'area_name' => $validated['area_name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'is_danusan' => $request->has('is_danusan'),
            'danusan_purpose' => $request->has('is_danusan') ? $validated['danusan_purpose'] : null,
        ]);

        return redirect()->route('seller.store.index')->with('success', 'Toko berhasil dibuat!');
    }

    public function update(Request $request)
    {
        $store = auth()->user()->store;
        if (!$store) {
            return back()->with('error', 'Toko tidak ditemukan.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:stores,name,' . $store->id,
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string|max:1000',
            'area_name' => 'required|string|max:150',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'is_danusan' => 'nullable|boolean',
            'danusan_purpose' => 'nullable|string|max:255',
        ]);

        $logoPath = $store->logo;
        if ($request->boolean('remove_logo')) {
            if ($store->logo) {
                Storage::disk('public')->delete($store->logo);
            }
            $logoPath = null;
        } elseif ($request->hasFile('logo')) {
            if ($store->logo) {
                Storage::disk('public')->delete($store->logo);
            }
            $logoPath = $request->file('logo')->store('store-logos', 'public');
        }

        $store->update([
            'name' => $validated['name'],
            'logo' => $logoPath,
            'description' => $validated['description'],
            'area_name' => $validated['area_name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'is_danusan' => $request->has('is_danusan'),
            'danusan_purpose' => $request->has('is_danusan') ? $validated['danusan_purpose'] : null,
        ]);

        return back()->with('success', 'Profil toko berhasil diperbarui.');
    }
}