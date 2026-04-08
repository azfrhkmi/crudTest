<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ClientController extends Controller
{
    public function index()
    {
        $products = auth()->user()->products;
        $totalSoldQuantity = $products->sum('sold_quantity');
        
        return view('client.dashboard', compact('products', 'totalSoldQuantity'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sold_quantity' => 'nullable|integer|min:0',
        ]);

        auth()->user()->products()->create([
            'name' => $request->name,
            'sold_quantity' => $request->sold_quantity ?? 0,
        ]);

        return back()->with('success', 'Product added successfully.');
    }
}
