<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $lat =$request->input('lat');
        $lng =$request->input('lng');
        $radius =$request->input('radius'); // dalam km

        $query = Product::with(['store', 'category'])
            ->where('products.status', 'active')
            ->where('products.stock', '>', 0)
            ->join('stores', 'products.store_id', '=', 'stores.id')
            ->where('stores.status', 'active')
            ->select('products.*');

        // Jika pembeli mengaktifkan lokasi (GPS/Peta), hitung jarak Haversine langsung di MySQL
        if ($lat && $lng) {$haversine = "(6371 * acos(cos(radians(?)) 
                * cos(radians(stores.latitude)) 
                * cos(radians(stores.longitude) - radians(?)) 
                + sin(radians(?)) 
                * sin(radians(stores.latitude))))";

            $query->selectRaw("{$haversine} AS distance", [$lat, $lng,$lat]);

            if ($radius) {
                $query->having('distance', '<=',$radius);
            }

            $query->orderBy('distance', 'asc');
        } else {
            $query->latest('products.created_at');
        }

        // Filter Pencarian Kata Kunci
        if ($request->filled('q')) {
            $keyword =$request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('products.name', 'like', "\%{$keyword}%")
                  ->orWhere('products.description', 'like', "%{$keyword}%")
                  ->orWhere('stores.area_name', 'like', "%{$keyword}%");
            });
        }

        // Filter Kategori
        if ($request->filled('category')) {
            $query->where('products.category_id',$request->category);
        }

        // Filter Kondisi
        if ($request->filled('condition')) {
            $query->where('products.condition',$request->condition);
        }

        // Filter Khusus Lapak Danusan
        if ($request->boolean('danusan')) {$query->where('stores.is_danusan', true);
        }

        $products =$query->paginate(12)->withQueryString();

        return view('marketplace.index', compact('products', 'categories', 'lat', 'lng', 'radius'));
    }

    public function show($slug)
    {
        $product = Product::with(['store.reviews.reviewer', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('marketplace.show', compact('product'));
    }

    public function storeProfile($slug)
    {
        $store = Store::with(['user', 'products' => function ($q) {$q->where('status', 'active')->latest();
        }, 'reviews.reviewer'])->where('slug', $slug)->firstOrFail();

        return view('marketplace.store_profile', compact('store'));
    }
}