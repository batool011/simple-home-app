<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;

class PropertyApiController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort_price' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Property::query();

        if (!empty($validated['search'])) {
            $search = trim($validated['search']);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if (!empty($validated['location'])) {
            $location = trim($validated['location']);
            $query->where('location', 'like', "%{$location}%");
        }

        if (isset($validated['min_price'])) {
            $query->where('price', '>=', $validated['min_price']);
        }

        if (isset($validated['max_price'])) {
            $query->where('price', '<=', $validated['max_price']);
        }

        if (
            isset($validated['min_price']) &&
            isset($validated['max_price']) &&
            $validated['min_price'] > $validated['max_price']
        ) {
            return response()->json([
                'message' => 'min_price must be less than or equal to max_price',
            ], 422);
        }

        if (!empty($validated['sort_price'])) {
            $query->orderBy('price', $validated['sort_price']);
        } else {
            $query->latest();
        }

        $perPage = $validated['per_page'] ?? 10;
        $properties = $query->paginate($perPage)->appends($request->query());

        return response()->json([
            'data' => $properties->items(),
            'meta' => [
                'current_page' => $properties->currentPage(),
                'last_page' => $properties->lastPage(),
                'per_page' => $properties->perPage(),
                'total' => $properties->total(),
            ],
        ]);
    }

    public function show($id)
    {
        $property = Property::findOrFail($id);

        return response()->json([
            'data' => $property
        ]);
    }
}