<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'condition',
        'image',
        'status',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function allImageUrls(): array
    {
        $urls = [];
        if ($this->image) {
            $urls[] = asset('storage/' . $this->image);
        }
        foreach ($this->images as $img) {
            $url = asset('storage/' . $img->image_path);
            if (!in_array($url, $urls)) {
                $urls[] = $url;
            }
        }
        if (empty($urls)) {
            $urls[] = 'https://placehold.co/600x600?text=Produk+Mahasell';
        }
        return $urls;
    }
}