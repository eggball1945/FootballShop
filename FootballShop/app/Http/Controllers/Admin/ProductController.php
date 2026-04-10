<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        // Mock some products if empty, for initial demo
        if (Product::count() == 0) {
            $initialProducts = [
                [
                    'name' => 'Nike Air Zoom Mercurial',
                    'brand' => 'Nike',
                    'category' => 'Elite Pro',
                    'price' => 4299000,
                    'stock' => 15,
                    'image' => '/images/hero.png',
                    'slug' => Str::slug('Nike Air Zoom Mercurial'),
                ],
                [
                    'name' => 'Adidas F50 Elite',
                    'brand' => 'Adidas',
                    'category' => 'Speed Pro',
                    'price' => 3899000,
                    'stock' => 5,
                    'image' => '/images/adidas.png',
                    'slug' => Str::slug('Adidas F50 Elite'),
                ],
                [
                    'name' => 'Puma Future Ultimate',
                    'brand' => 'Puma',
                    'category' => 'Control Elite',
                    'price' => 3599000,
                    'stock' => 0,
                    'image' => '/images/puma.png',
                    'slug' => Str::slug('Puma Future Ultimate'),
                ],
            ];

            foreach ($initialProducts as $p) {
                Product::create($p);
            }
        }

        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $slug = Str::slug($request->name);
        $existingProduct = Product::where('slug', $slug)->first();

        if ($existingProduct) {
            $existingProduct->stock += $request->stock;
            // Update harga jika diinput berbeda: 
            $existingProduct->price = $request->price;
            $existingProduct->save();

            return redirect()->route('admin.products.index')->with('success', "Stok sebesar {$request->stock} berhasil ditambahkan ke produk lama: {$existingProduct->name}.");
        }

        $data = $request->all();
        $data['slug'] = $slug;
        
        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
