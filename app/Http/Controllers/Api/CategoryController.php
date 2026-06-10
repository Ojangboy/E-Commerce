<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Get all categories.
     *
     * @group Categories
     * @authenticated
     *
     * @response 200 {
     *   "message": "Data kategori berhasil diambil.",
     *   "data": [
     *     { "id": 1, "name": "Elektronik", "slug": "elektronik", "description": null }
     *   ]
     * }
     */
    public function index()
    {
        $categories = Category::withCount('products')->get();

        return response()->json([
            'message' => 'Data kategori berhasil diambil.',
            'data'    => $categories,
        ]);
    }

    /**
     * Create a new category.
     *
     * @group Categories
     * @authenticated
     * @bodyParam name string required Category name. Example: Elektronik
     * @bodyParam description string optional Short description. Example: Produk elektronik rumah tangga
     *
     * @response 201 {
     *   "message": "Kategori berhasil dibuat.",
     *   "data": { "id": 1, "name": "Elektronik", "slug": "elektronik" }
     * }
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $category = Category::create($data);

        return response()->json([
            'message' => 'Kategori berhasil dibuat.',
            'data'    => $category,
        ], 201);
    }

    /**
     * Show a single category.
     *
     * @group Categories
     * @authenticated
     *
     * @response 200 {
     *   "message": "Detail kategori.",
     *   "data": { "id": 1, "name": "Elektronik", "slug": "elektronik", "products_count": 5 }
     * }
     */
    public function show(Category $category)
    {
        return response()->json([
            'message' => 'Detail kategori.',
            'data'    => $category->loadCount('products'),
        ]);
    }

    /**
     * Update a category.
     *
     * @group Categories
     * @authenticated
     * @bodyParam name string required New name. Example: Elektronik & Gadget
     * @bodyParam description string optional Description. Example: Semua produk elektronik
     *
     * @response 200 {
     *   "message": "Kategori berhasil diperbarui.",
     *   "data": { "id": 1, "name": "Elektronik & Gadget" }
     * }
     */
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'        => 'sometimes|required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $category->update($data);

        return response()->json([
            'message' => 'Kategori berhasil diperbarui.',
            'data'    => $category,
        ]);
    }

    /**
     * Delete a category.
     *
     * @group Categories
     * @authenticated
     *
     * @response 200 {
     *   "message": "Kategori berhasil dihapus."
     * }
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus.']);
    }
}
