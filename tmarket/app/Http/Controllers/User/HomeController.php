<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::query()->where('is_active', true)->latest()->paginate(10);
        return view('home.index', compact('products'));
    }

    public function show(Product $product)
    {
        return view('home.show', compact('product'));
    }
}
