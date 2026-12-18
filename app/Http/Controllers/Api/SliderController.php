<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SliderController extends Controller
{
    /**
     * Display a listing of sliders.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Slider::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('slider_title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $sliders = $query
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'data' => $sliders,
        ]);
    }

    /**
     * Store a newly created slider in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'slider_title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('sliders', 'slug')],
            'image' => ['required', 'image', 'max:5120'],
            'link_url' => ['nullable', 'url', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'description' => ['nullable', 'string'],
        ]);

        $validated['slug'] = filled($validated['slug'] ?? null)
            ? Slider::generateUniqueSlug($validated['slug'])
            : Slider::generateUniqueSlug($validated['slider_title']);

        $validated['image'] = $request->file('image')->store('sliders', 'public');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $slider = Slider::create($validated);

        return response()->json([
            'message' => 'Slider created successfully.',
            'data' => $slider,
        ], 201);
    }

    /**
     * Display the specified slider.
     */
    public function show(Slider $slider): JsonResponse
    {
        return response()->json([
            'data' => $slider,
        ]);
    }

    /**
     * Update the specified slider in storage.
     */
    public function update(Request $request, Slider $slider): JsonResponse
    {
        $validated = $request->validate([
            'slider_title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('sliders', 'slug')->ignore($slider->id),
            ],
            'image' => ['nullable', 'image', 'max:5120'],
            'link_url' => ['nullable', 'url', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'description' => ['nullable', 'string'],
        ]);

        if (filled($validated['slug'] ?? null)) {
            $validated['slug'] = Slider::generateUniqueSlug($validated['slug'], $slider->id);
        } elseif (blank($slider->slug)) {
            $validated['slug'] = Slider::generateUniqueSlug($validated['slider_title'], $slider->id);
        } else {
            unset($validated['slug']);
        }

        if ($request->hasFile('image')) {
            if (filled($slider->image) && ! preg_match('/^https?:\/\//i', $slider->image)) {
                Storage::disk('public')->delete(ltrim(preg_replace('/^\/?storage\/?/', '', $slider->image), '/'));
            }
            $validated['image'] = $request->file('image')->store('sliders', 'public');
        } else {
            unset($validated['image']);
        }

        if (array_key_exists('sort_order', $validated) && $validated['sort_order'] === null) {
            $validated['sort_order'] = 0;
        }

        $slider->update($validated);

        return response()->json([
            'message' => 'Slider updated successfully.',
            'data' => $slider->fresh(),
        ]);
    }

    /**
     * Remove the specified slider from storage.
     */
    public function destroy(Slider $slider): JsonResponse
    {
        if (filled($slider->image) && ! preg_match('/^https?:\/\//i', $slider->image)) {
            Storage::disk('public')->delete(ltrim(preg_replace('/^\/?storage\/?/', '', $slider->image), '/'));
        }

        $slider->delete();

        return response()->json([
            'message' => 'Slider deleted successfully.',
        ]);
    }
}