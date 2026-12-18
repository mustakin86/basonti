<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;

use App\Models\Vendor;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VendorController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Vendor::query()->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('shop_name', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        return response()->json(
            $query->paginate($request->integer('per_page', 15))
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:vendors,slug'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'string', 'max:255'],
            'banner' => ['nullable', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:vendors,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'Facebook' => ['nullable', 'string', 'max:255'],
            'twitter' => ['nullable', 'string', 'max:255'],
            'google_plus' => ['nullable', 'string', 'max:255'],
            'linkedin' => ['nullable', 'string', 'max:255'],
            'business_type' => ['nullable', 'string', 'max:100'],
            'registration_number' => ['nullable', 'string', 'max:120'],
            'tax_id' => ['nullable', 'string', 'max:120'],
            'nid_or_id_document' => ['nullable', 'string', 'max:255'],
            'is_verified' => ['nullable', 'boolean'],
            'commission_rate' => ['nullable', 'numeric', 'between:0,100'],
            'balance' => ['nullable', 'numeric'],
            'payout_method' => ['nullable', 'string', 'max:100'],
            'bank_name' => ['nullable', 'string', 'max:150'],
            'account_holder_name' => ['nullable', 'string', 'max:150'],
            'account_number' => ['nullable', 'string', 'max:150'],
            'routing_number' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(['pending', 'active', 'suspended', 'rejected'])],
            'rejection_reason' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $rawSlug = trim((string) ($validated['slug'] ?? ''));
        $validated['slug'] = $rawSlug !== ''
            ? Str::slug($rawSlug)
            : Str::slug($validated['shop_name']) . '-' . Str::lower(Str::random(4));

        $validated['status'] = $validated['status'] ?? 'pending';
        $validated['balance'] = $validated['balance'] ?? 0;
        $validated['is_verified'] = (bool) ($validated['is_verified'] ?? false);
        $validated['is_featured'] = (bool) ($validated['is_featured'] ?? false);

        if ($validated['is_verified']) {
            $validated['verified_at'] = now();
        }
        if ($validated['status'] === 'active') {
            $validated['approved_at'] = now();
        }

        try {
            $vendor = Vendor::create($validated);

            return response()->json([
                'message' => 'Vendor created successfully.',
                'data' => $vendor,
            ], 201);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Database error while creating vendor.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function show(Vendor $vendor): JsonResponse
    {
        return response()->json(['data' => $vendor]);
    }

    public function update(Request $request, Vendor $vendor): JsonResponse
    {
        $validated = $request->validate([
            'shop_name' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('vendors', 'slug')->ignore($vendor->id)],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'string', 'max:255'],
            'banner' => ['nullable', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('vendors', 'email')->ignore($vendor->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'Facebook' => ['nullable', 'string', 'max:255'],
            'twitter' => ['nullable', 'string', 'max:255'],
            'google_plus' => ['nullable', 'string', 'max:255'],
            'linkedin' => ['nullable', 'string', 'max:255'],
            'business_type' => ['nullable', 'string', 'max:100'],
            'registration_number' => ['nullable', 'string', 'max:120'],
            'tax_id' => ['nullable', 'string', 'max:120'],
            'nid_or_id_document' => ['nullable', 'string', 'max:255'],
            'is_verified' => ['nullable', 'boolean'],
            'commission_rate' => ['nullable', 'numeric', 'between:0,100'],
            'balance' => ['nullable', 'numeric'],
            'payout_method' => ['nullable', 'string', 'max:100'],
            'bank_name' => ['nullable', 'string', 'max:150'],
            'account_holder_name' => ['nullable', 'string', 'max:150'],
            'account_number' => ['nullable', 'string', 'max:150'],
            'routing_number' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(['pending', 'active', 'suspended', 'rejected'])],
            'rejection_reason' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        if (array_key_exists('slug', $validated)) {
            $rawSlug = trim((string) ($validated['slug'] ?? ''));
            $baseName = $validated['shop_name'] ?? $vendor->shop_name;
            $validated['slug'] = $rawSlug !== ''
                ? Str::slug($rawSlug)
                : Str::slug($baseName) . '-' . $vendor->id;
        }

        if (!empty($validated['is_verified']) && !$vendor->verified_at) {
            $validated['verified_at'] = now();
        }
        if (($validated['status'] ?? null) === 'active' && !$vendor->approved_at) {
            $validated['approved_at'] = now();
        }

        try {
            $vendor->update($validated);

            return response()->json([
                'message' => 'Vendor updated successfully.',
                'data' => $vendor->fresh(),
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Database error while updating vendor.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function destroy(Vendor $vendor): JsonResponse
    {
        $vendor->delete();

        return response()->json([
            'message' => 'Vendor deleted successfully.',
        ]);
    }
}