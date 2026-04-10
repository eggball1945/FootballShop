<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    private $collections = [
        ['name' => 'Elite Precision Pack', 'slug' => 'elite-precision', 'image' => '/images/boots/puma_future.png', 'desc' => 'Dominasi lapangan dengan presisi maksimal. Koleksi eksklusif untuk playmaker sejati.'],
        ['name' => 'Speed Evolution', 'slug' => 'speed-evolution', 'image' => '/images/boots/nike_mercurial.png', 'desc' => 'Didesain untuk kecepatan eksplosif tak tertandingi.'],
        ['name' => 'Legacy Authentic', 'slug' => 'legacy-authentic', 'image' => '/images/boots/adidas_f50.png', 'desc' => 'Mengenang kejayaan masa lalu dengan sentuhan modern.'],
    ];

    private $products = [
        ['name' => 'Nike Air Zoom Mercurial', 'brand' => 'nike', 'sizes' => [40, 41, 42, 43], 'price' => 4299000, 'image' => '/images/boots/nike_mercurial.png', 'category' => 'Sepatu', 'collection' => 'speed-evolution'],
        ['name' => 'Adidas F50 Elite', 'brand' => 'adidas', 'sizes' => [39, 40, 41, 42, 44], 'price' => 3899000, 'image' => '/images/boots/adidas_f50.png', 'category' => 'Sepatu', 'collection' => 'speed-evolution'],
        ['name' => 'Puma Ultra Ultimate', 'brand' => 'puma', 'sizes' => [40, 42, 43, 45], 'price' => 3299000, 'image' => '/images/boots/puma_future.png', 'category' => 'Sepatu', 'collection' => 'elite-precision'],
        ['name' => 'Mizuno Morelia Neo IV', 'brand' => 'mizuno', 'sizes' => [39, 40, 41, 42, 43], 'price' => 4599000, 'image' => '/images/boots/mizuno.png', 'category' => 'Sepatu', 'collection' => 'legacy-authentic'],
    ];

    public function index()
    {
        return view('user.collections.index', [
            'collections' => collect($this->collections)
        ]);
    }

    public function show($slug)
    {
        $collection = collect($this->collections)->firstWhere('slug', $slug);
        
        if (!$collection) {
            abort(404);
        }

        $filteredProducts = collect($this->products)->where('collection', $slug)->toArray();

        return view('user.collections.show', [
            'collectionName' => $collection['name'],
            'collectionDesc' => $collection['desc'],
            'slug' => $slug,
            'products' => $filteredProducts
        ]);
    }
}
