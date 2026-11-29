<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $lat = $request->query('lat');
        $lng = $request->query('lng');

        $query = Product::with(['store', 'category', 'images'])
            ->where('status', 'active')
            ->where('stock', '>', 0)
            ->whereHas('store', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('status', '!=', 'suspended')
                        ->orWhereNull('status');
                });
            });

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('store', fn($s) => $s->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn($c) => $c->where('slug', $request->category));
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        if ($request->boolean('danusan')) {
            $query->whereHas('store', fn($s) => $s->where('is_danusan', true));
        }

        if ($lat && $lng) {
            $query->join('stores', 'products.store_id', '=', 'stores.id')
                ->select('products.*')
                ->selectRaw(
                    '(6371 * acos(cos(radians(?)) * cos(radians(COALESCE(stores.latitude, 0))) * cos(radians(COALESCE(stores.longitude, 0)) - radians(?)) + sin(radians(?)) * sin(radians(COALESCE(stores.latitude, 0))))) AS distance',
                    [(float) $lat, (float) $lng, (float) $lat]
                )
                ->orderBy('distance', 'asc');
        } else {
            $query->latest('products.created_at');
        }

        $products = $query->paginate(12)->withQueryString();

        $totalProducts = Product::where('status', 'active')
            ->whereHas('store', fn($q) => $q->where('status', '!=', 'suspended')->orWhereNull('status'))
            ->count();

        $totalUsers = User::where('role', 'user')->count();

        $stats = [
            'products' => $totalProducts,
            'users' => $totalUsers,
        ];

        return view('marketplace.index', compact('products', 'categories', 'stats', 'totalProducts', 'totalUsers', 'lat', 'lng'));
    }

    public function show($slug)
    {
        if ($slug instanceof Product) {
            $product = $slug;
        } else {
            $product = Product::where('slug', $slug)
                ->orWhere('id', $slug)
                ->firstOrFail();
        }

        $product->load(['store.user', 'category', 'images']);

        $relatedProducts = Product::with(['store', 'category'])
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->where('stock', '>', 0)
            ->whereHas('store', fn($q) => $q->where('status', '!=', 'suspended')->orWhereNull('status'))
            ->where('category_id', $product->category_id)
            ->latest()
            ->take(4)
            ->get();

        return view('marketplace.show', compact('product', 'relatedProducts'));
    }

    public function storeProfile($slug)
    {
        if ($slug instanceof Store) {
            $store = $slug;
        } else {
            $store = Store::where('slug', $slug)
                ->orWhere('id', $slug)
                ->firstOrFail();
        }

        $store->load(['user']);
        $products = $store->products()
            ->with(['category', 'images'])
            ->where('status', 'active')
            ->latest()
            ->get();

        return view('marketplace.store', compact('store', 'products'));
    }
}