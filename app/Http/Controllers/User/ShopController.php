<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    private $brands = [
        ['name' => 'Nike', 'slug' => 'nike'],
        ['name' => 'Adidas', 'slug' => 'adidas'],
        ['name' => 'Puma', 'slug' => 'puma'],
        ['name' => 'Mizuno', 'slug' => 'mizuno'],
    ];

    private $categories = ['Sepatu'];

    private $sizes = [39, 40, 41, 42, 43, 44, 45];

    private $products = [
        ['name' => 'Nike Air Zoom Mercurial', 'brand' => 'nike', 'sizes' => [40, 41, 42, 43], 'price' => 4299000, 'image' => '/images/boots/nike_mercurial.png', 'category' => 'Sepatu'],
        ['name' => 'Adidas F50 Elite', 'brand' => 'adidas', 'sizes' => [39, 40, 41, 42, 44], 'price' => 3899000, 'image' => '/images/boots/adidas_f50.png', 'category' => 'Sepatu'],
        ['name' => 'Puma Ultra Ultimate', 'brand' => 'puma', 'sizes' => [40, 42, 43, 45], 'price' => 3299000, 'image' => '/images/boots/puma_future.png', 'category' => 'Sepatu'],
        ['name' => 'Mizuno Morelia Neo IV', 'brand' => 'mizuno', 'sizes' => [39, 40, 41, 42, 43], 'price' => 4599000, 'image' => '/images/boots/mizuno.png', 'category' => 'Sepatu'],
    ];

    public function index(Request $request)
    {
        $products = collect($this->products);

        // Filter by Category
        if ($request->has('category')) {
            $products = $products->where('category', $request->category);
        }

        // Filter by Brand
        if ($request->has('brand')) {
            $products = $products->where('brand', $request->brand);
        }

        // Filter by Size
        if ($request->has('size')) {
            $products = $products->filter(function ($p) use ($request) {
                return in_array((int)$request->size, $p['sizes']);
            });
        }

        // Sorting
        if ($request->sort === 'price_low') {
            $products = $products->sortBy('price');
        } elseif ($request->sort === 'price_high') {
            $products = $products->sortByDesc('price');
        }

        return view('user.shop.index', [
            'products' => $products,
            'categories' => $this->categories,
            'brands' => $this->brands,
            'sizes' => $this->sizes
        ]);
    }
}
