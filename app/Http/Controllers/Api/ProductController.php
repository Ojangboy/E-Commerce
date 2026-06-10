<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Get paginated products with optional search.
     *
     * @group Products
     * @authenticated
     * @queryParam search string optional Search by product name. Example: baju
     * @queryParam category_id int optional Filter by category ID. Example: 1
     * @queryParam per_page int optional Results per page (default: 10). Example: 15
     *
     * @response 200 {
     *   "message": "Data produk berhasil diambil.",
     *   "data": {
     *     "current_page": 1,
     *     "data": [
     *       {
     *         "id": 1,
     *         "name": "Kaos Polos",
     *         "price": 50000,
     *         "category": { "id": 1, "name": "Pakaian" }
     *       }
     *     ],
     *     "total": 30
     *   }
     * }
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        // Filtering by search keyword
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filtering by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $perPage = $request->get('per_page', 10);
        $products = $query->latest()->paginate($perPage);

        return response()->json([
            'message' => 'Data produk berhasil diambil.',
            'data'    => $products,
        ]);
    }

    /**
     * Create a new product with optional image upload.
     *
     * @group Products
     * @authenticated
     * @bodyParam category_id int required ID of the category. Example: 1
     * @bodyParam name string required Product name. Example: Kaos Polos Hitam
     * @bodyParam description string optional Product description. Example: Kaos polos bahan katun
     * @bodyParam price number required Price of the product. Example: 75000
     * @bodyParam stock int required Stock quantity. Example: 50
     * @bodyParam image file optional Product image (jpeg/png/jpg, max 2MB).
     * @bodyParam is_active boolean optional Whether product is active. Example: true
     *
     * @response 201 {
     *   "message": "Produk berhasil dibuat.",
     *   "data": { "id": 1, "name": "Kaos Polos Hitam", "price": 75000, "image": "products/kaos.jpg" }
     * }
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active'   => 'nullable|boolean',
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);
        $product->load('category');

        return response()->json([
            'message' => 'Produk berhasil dibuat.',
            'data'    => $product,
        ], 201);
    }

    /**
     * Show detail of a single product (with category nested).
     *
     * @group Products
     * @authenticated
     *
     * @response 200 {
     *   "message": "Detail produk.",
     *   "data": {
     *     "id": 1, "name": "Kaos Polos",
     *     "category": { "id": 1, "name": "Pakaian" }
     *   }
     * }
     */
    public function show(Product $product)
    {
        $product->load('category');

        return response()->json([
            'message' => 'Detail produk.',
            'data'    => $product,
        ]);
    }

    /**
     * Update a product (supports image replacement).
     *
     * @group Products
     * @authenticated
     * @bodyParam category_id int optional Category ID. Example: 2
     * @bodyParam name string optional Product name. Example: Kaos Polos Putih
     * @bodyParam description string optional Description. Example: Bahan premium
     * @bodyParam price number optional Price. Example: 85000
     * @bodyParam stock int optional Stock. Example: 30
     * @bodyParam image file optional New product image (jpeg/png/jpg, max 2MB).
     * @bodyParam is_active boolean optional Active status. Example: true
     *
     * @response 200 {
     *   "message": "Produk berhasil diperbarui.",
     *   "data": { "id": 1, "name": "Kaos Polos Putih" }
     * }
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'name'        => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'sometimes|numeric|min:0',
            'stock'       => 'sometimes|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active'   => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
        }

        $product->update($data);
        $product->load('category');

        return response()->json([
            'message' => 'Produk berhasil diperbarui.',
            'data'    => $product,
        ]);
    }

    /**
     * Delete a product (and its image from storage).
     *
     * @group Products
     * @authenticated
     *
     * @response 200 {
     *   "message": "Produk berhasil dihapus."
     * }
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus.']);
    }
}
