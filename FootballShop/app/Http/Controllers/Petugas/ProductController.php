<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Petugas view to manage stock
        $products = Product::orderBy('name', 'asc')->paginate(15);
        return view('petugas.products.index', compact('products'));
    }

    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock' => 'required|integer|min:0'
        ]);

        $product->update([
            'stock' => $request->stock
        ]);

        return redirect()->back()->with('success', "Stok untuk produk {$product->name} berhasil diperbarui.");
    }
}
