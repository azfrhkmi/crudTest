<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CustomerController extends Controller
{
    public function index()
    {
        $products = Product::with('user')->get();
        return view('customer.dashboard', compact('products'));
    }

    public function buy(Product $product)
    {
        $product->increment('sold_quantity');
        return back()->with('success', "You successfully bought '{$product->name}'!");
    }
}
