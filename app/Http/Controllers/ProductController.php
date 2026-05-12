<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

            if ($request->search) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }

            $products = $query->paginate(5);

            return response()->json([
                'message' => 'Data product berhasil diambil',
                'data' => $products
            ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required'],
            'description' => ['nullable'],
            'price' => ['required', 'integer'],
            'stock' => ['required', 'integer'],
            'internal_note' => ['required'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        $product = Product::create($validated);

        return response()->json(['message' => 'Product berhasil dibuat','data' => $product], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $product = Product::with('category')->findOrFail($id);

        return response()->json(['message' => 'Detail product berhasil diambil','data' => $product]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required'],
            'description' => ['nullable'],
            'price' => ['required', 'integer'],
            'stock' => ['required', 'integer'],
            'internal_note' => ['required'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        $product->update($validated);

        return response()->json(['message' => 'Product berhasil diperbarui','data' => $product]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return response()->json([
            'message' => 'Product berhasil dihapus'
        ]);
    }
}
