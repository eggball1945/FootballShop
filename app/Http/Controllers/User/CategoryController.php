<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    private $brands = [
        ['name' => 'Nike', 'slug' => 'nike', 'image' => '/images/boots/nike_mercurial.png'],
        ['name' => 'Adidas', 'slug' => 'adidas', 'image' => '/images/boots/adidas_f50.png'],
        ['name' => 'Puma', 'slug' => 'puma', 'image' => '/images/boots/puma_future.png'],
        ['name' => 'Mizuno', 'slug' => 'mizuno', 'image' => '/images/boots/mizuno.png'],
    ];

    private $sizes = [39, 40, 41, 42, 43, 44, 45];

    private $products = [
        ['name' => 'Nike Air Zoom Mercurial', 'brand' => 'nike', 'sizes' => [40, 41, 42, 43], 'price' => 'Rp 4.299.000', 'image' => '/images/boots/nike_mercurial.png', 'category' => 'Sepatu'],
        ['name' => 'Adidas F50 Elite', 'brand' => 'adidas', 'sizes' => [39, 40, 41, 42, 44], 'price' => 'Rp 3.899.000', 'image' => '/images/boots/adidas_f50.png', 'category' => 'Sepatu'],
        ['name' => 'Puma Ultra Ultimate', 'brand' => 'puma', 'sizes' => [40, 42, 43, 45], 'price' => 'Rp 3.299.000', 'image' => '/images/boots/puma_future.png', 'category' => 'Sepatu'],
        ['name' => 'Mizuno Morelia Neo IV', 'brand' => 'mizuno', 'sizes' => [39, 40, 41, 42, 43], 'price' => 'Rp 4.599.000', 'image' => '/images/boots/mizuno.png', 'category' => 'Sepatu'],
    ];

    public function index()
    {
        $shuffledBrands = $this->brands;
        shuffle($shuffledBrands);

        $sortedSizes = $this->sizes;
        sort($sortedSizes);

        return view('user.categories.index', [
            'brands' => $shuffledBrands,
            'sizes' => $sortedSizes
        ]);
    }

    public function show($type, $slug)
    {
        $filteredProducts = [];
        $categoryName = '';

        if ($type === 'merek') {
            $brand = collect($this->brands)->firstWhere('slug', $slug);
            $categoryName = $brand['name'] ?? 'Merek Tidak Dikenal';
            $filteredProducts = collect($this->products)->where('brand', $slug)->toArray();
        } elseif ($type === 'ukuran') {
            $categoryName = "Ukuran: $slug";
            $filteredProducts = collect($this->products)->filter(function ($product) use ($slug) {
                return in_array((int)$slug, $product['sizes']);
            })->toArray();
        }

        return view('user.categories.show', [
            'type' => $type,
            'slug' => $slug,
            'categoryName' => $categoryName,
            'products' => $filteredProducts
        ]);
    }
}
