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
            'description' => 'nullable|string|max:1000',
            'area_name' => 'required|string|max:150',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'payment_method_type' => 'required|in:prepaid_only,cod_only,flexible',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_name' => 'nullable|string|max:100',
            'qris_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_danusan' => 'nullable|boolean',
            'danusan_purpose' => 'nullable|string|max:255',
        ]);

        $qrisPath = null;
        if ($request->hasFile('qris_image')) {
            $qrisPath = $request->file('qris_image')->store('qris', 'public');
        }

        Store::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . rand(100, 999),
            'description' => $validated['description'],
            'area_name' => $validated['area_name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'payment_method_type' => $validated['payment_method_type'],
            'bank_name' => $validated['bank_name'],
            'bank_account_number' => $validated['bank_account_number'],
            'bank_account_name' => $validated['bank_account_name'],
            'qris_image' => $qrisPath,
            'is_danusan' => $request->has('is_danusan'),
            'danusan_purpose' => $request->has('is_danusan') ? $validated['danusan_purpose'] : null,
        ]);

        return redirect()->route('seller.store.index')->with('success', 'Toko & pengaturan pembayaran berhasil dibuat!');
    }

    public function update(Request $request)
    {
        $store = auth()->user()->store;
        if (!$store) {
            return back()->with('error', 'Toko tidak ditemukan.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:stores,name,' . $store->id,
            'description' => 'nullable|string|max:1000',
            'area_name' => 'required|string|max:150',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'payment_method_type' => 'required|in:prepaid_only,cod_only,flexible',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_name' => 'nullable|string|max:100',
            'qris_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_danusan' => 'nullable|boolean',
            'danusan_purpose' => 'nullable|string|max:255',
        ]);

        $data = [
            'name' => $validated['name'],
            'description' => $validated['description'],
            'area_name' => $validated['area_name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'payment_method_type' => $validated['payment_method_type'],
            'bank_name' => $validated['bank_name'],
            'bank_account_number' => $validated['bank_account_number'],
            'bank_account_name' => $validated['bank_account_name'],
            'is_danusan' => $request->has('is_danusan'),
            'danusan_purpose' => $request->has('is_danusan') ? $validated['danusan_purpose'] : null,
        ];

        if ($request->hasFile('qris_image')) {
            if ($store->qris_image) {
                Storage::disk('public')->delete($store->qris_image);
            }
            $data['qris_image'] = $request->file('qris_image')->store('qris', 'public');
        }

        $store->update($data);

        return back()->with('success', 'Profil toko & pengaturan pembayaran berhasil diperbarui.');
    }
}