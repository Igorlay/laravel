<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return Inertia::render('CatalogPage', [
            'products' => $products,
        ]);
    }

    public function home()
    {
        $products = Product::take(6)->get(); // показати лише кілька моделей
        return Inertia::render('Welcome', [
            'products' => $products,
        ]);
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return Inertia::render('ProductPage', [
            'product' => $product,
        ]);
    }
}
