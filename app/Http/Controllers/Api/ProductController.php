<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display a listing of products with vendor and category.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::query()->with(['vendor', 'category']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->input('vendor_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $products = $query->latest('id')->get();

        return response()->json([
            'data' => $products,
        ]);
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vendor_id' => ['nullable', 'integer', 'exists:vendors,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'product_name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('products', 'slug')],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')],
            'brand' => ['nullable', 'string', 'max:150'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'max:5120'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['nullable', 'integer', 'min:0'],
            'unit' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:100'],
            'size' => ['nullable', 'string', 'max:100'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive', 'out_of_stock'])],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['vendor_id'] = $validated['vendor_id'] ?? null;
        $validated['category_id'] = $validated['category_id'] ?? null;

        $validated['slug'] = filled($validated['slug'] ?? null)
            ? Product::generateUniqueSlug($validated['slug'])
            : Product::generateUniqueSlug($validated['product_name']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }

        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('products/gallery', 'public');
            }
            $validated['gallery'] = $galleryPaths;
        }

        $validated['quantity'] = $validated['quantity'] ?? 0;
        $validated['is_featured'] = $request->boolean('is_featured');

        $product = Product::create($validated)->load(['vendor', 'category']);

        return response()->json([
            'message' => 'Product created successfully.',
            'data' => $product,
        ], 201);
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'data' => $product->load(['vendor', 'category']),
        ]);
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'vendor_id' => ['nullable', 'integer', 'exists:vendors,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'product_name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($product->id),
            ],
            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],
            'brand' => ['nullable', 'string', 'max:150'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'max:5120'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['nullable', 'integer', 'min:0'],
            'unit' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:100'],
            'size' => ['nullable', 'string', 'max:100'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive', 'out_of_stock'])],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['vendor_id'] = $validated['vendor_id'] ?? null;
        $validated['category_id'] = $validated['category_id'] ?? null;

        if (filled($validated['slug'] ?? null)) {
            $validated['slug'] = Product::generateUniqueSlug($validated['slug'], $product->id);
        } elseif (blank($product->slug)) {
            $validated['slug'] = Product::generateUniqueSlug($validated['product_name'], $product->id);
        } else {
            unset($validated['slug']);
        }

        if ($request->hasFile('thumbnail')) {
            if (filled($product->thumbnail) && ! preg_match('/^https?:\/\//i', $product->thumbnail)) {
                Storage::disk('public')->delete(ltrim(preg_replace('/^\/?storage\/?/', '', $product->thumbnail), '/'));
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('products/thumbnails', 'public');
        } else {
            unset($validated['thumbnail']);
        }

        if ($request->hasFile('gallery')) {
            if (is_array($product->gallery)) {
                foreach ($product->gallery as $oldPath) {
                    if (is_string($oldPath) && filled($oldPath) && ! preg_match('/^https?:\/\//i', $oldPath)) {
                        Storage::disk('public')->delete(ltrim(preg_replace('/^\/?storage\/?/', '', $oldPath), '/'));
                    }
                }
            }
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('products/gallery', 'public');
            }
            $validated['gallery'] = $galleryPaths;
        } else {
            unset($validated['gallery']);
        }

        if ($request->has('is_featured')) {
            $validated['is_featured'] = $request->boolean('is_featured');
        }

        $product->update($validated);

        return response()->json([
            'message' => 'Product updated successfully.',
            'data' => $product->fresh()->load(['vendor', 'category']),
        ]);
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product): JsonResponse
    {
        if (filled($product->thumbnail) && ! preg_match('/^https?:\/\//i', $product->thumbnail)) {
            Storage::disk('public')->delete(ltrim(preg_replace('/^\/?storage\/?/', '', $product->thumbnail), '/'));
        }

        if (is_array($product->gallery)) {
            foreach ($product->gallery as $oldPath) {
                if (is_string($oldPath) && filled($oldPath) && ! preg_match('/^https?:\/\//i', $oldPath)) {
                    Storage::disk('public')->delete(ltrim(preg_replace('/^\/?storage\/?/', '', $oldPath), '/'));
                }
            }
        }

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully.',
        ]);
    }
}