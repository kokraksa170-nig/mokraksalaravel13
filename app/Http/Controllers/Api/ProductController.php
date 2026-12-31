<?php

// Location: app/Http/Controllers/Api/ProductController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /api/products
    public function index()
    {
        $products = Product::with('category')->get();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        $product = Product::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully!',
            'data' => $product->load('category'),
        ], 201);
    }

    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $data = $this->validateProduct($request);

        $product->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully!',
            'data' => $product->load('category'),
        ]);
    }

    public function destroy(string $id)
    {
        Product::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully!',
        ]);
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'productname' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'categoryid' => 'required|integer|exists:categories,categoryid',
        ]);
    }

        public function search(Request $request)
    {
        $keyword = $request->query('q', '');

        $products = Product::with('category')
            ->where('productname', 'like', "%{$keyword}%")
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }
}