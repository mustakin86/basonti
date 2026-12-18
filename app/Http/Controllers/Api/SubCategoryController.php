<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubCategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = SubCategory::query()
            ->with('category:id,name,slug')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->string('search')->toString();
                $q->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%")
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$term}%"));
                });
            })
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->integer('category_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->orderBy('sort_order')
            ->orderByDesc('id');

        $subCategories = $query->paginate($request->integer('per_page', 50));
        $categories = Category::query()->orderBy('name')->get(['id', 'name', 'slug']);

        return response()->json([
            'data' => $subCategories,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('sub_categories', 'slug')
                    ->where(fn ($q) => $q->where('category_id', $request->input('category_id')))
                    ->whereNull('deleted_at'),
            ],
            'description' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['pending', 'active', 'suspended', 'rejected'])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['slug'] = $this->uniqueSlug(
            $data['slug'] ?: $data['name'],
            (int) $data['category_id']
        );
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $subCategory = SubCategory::create($data);
        $subCategory->load('category:id,name,slug');

        return response()->json([
            'message' => 'Sub-category created successfully.',
            'data' => $subCategory,
        ], 201);
    }

    public function show(SubCategory $subCategory): JsonResponse
    {
        $subCategory->load('category:id,name,slug');

        return response()->json(['data' => $subCategory]);
    }

    public function update(Request $request, SubCategory $subCategory): JsonResponse
    {
        $categoryId = (int) $request->input('category_id', $subCategory->category_id);

        $data = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('sub_categories', 'slug')
                    ->where(fn ($q) => $q->where('category_id', $categoryId))
                    ->ignore($subCategory->id)
                    ->whereNull('deleted_at'),
            ],
            'description' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['pending', 'active', 'suspended', 'rejected'])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['slug'] = $this->uniqueSlug(
            $data['slug'] ?: $data['name'],
            $categoryId,
            $subCategory->id
        );
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $subCategory->update($data);
        $subCategory->load('category:id,name,slug');

        return response()->json([
            'message' => 'Sub-category updated successfully.',
            'data' => $subCategory,
        ]);
    }

    public function destroy(SubCategory $subCategory): JsonResponse
    {
        $subCategory->delete();

        return response()->json([
            'message' => 'Sub-category deleted successfully.',
        ]);
    }

    private function uniqueSlug(string $source, int $categoryId, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'sub-category';
        $slug = $base;
        $counter = 1;

        while (
            SubCategory::withTrashed()
                ->where('category_id', $categoryId)
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}