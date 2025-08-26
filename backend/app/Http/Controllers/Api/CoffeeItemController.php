<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CoffeeItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class CoffeeItemController extends Controller
{
    /**
     * Display a listing of coffee items.
     */
    public function index(Request $request): JsonResponse
    {
        $query = CoffeeItem::query();

        // Filter by category
        if ($request->has('category')) {
            $query->byCategory($request->category);
        }

        // Filter by availability
        if ($request->boolean('available_only', true)) {
            $query->available();
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $items = $query->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $items
        ]);
    }

    /**
     * Store a newly created coffee item.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => ['required', Rule::in(['coffee', 'tea', 'snacks', 'desserts'])],
            'image' => 'nullable|string',
            'is_available' => 'boolean'
        ]);

        $coffeeItem = CoffeeItem::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Coffee item created successfully',
            'data' => $coffeeItem
        ], 201);
    }

    /**
     * Display the specified coffee item.
     */
    public function show(CoffeeItem $coffeeItem): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $coffeeItem
        ]);
    }

    /**
     * Update the specified coffee item.
     */
    public function update(Request $request, CoffeeItem $coffeeItem): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric|min:0',
            'category' => ['sometimes', 'required', Rule::in(['coffee', 'tea', 'snacks', 'desserts'])],
            'image' => 'sometimes|nullable|string',
            'is_available' => 'sometimes|boolean'
        ]);

        $coffeeItem->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Coffee item updated successfully',
            'data' => $coffeeItem
        ]);
    }

    /**
     * Remove the specified coffee item.
     */
    public function destroy(CoffeeItem $coffeeItem): JsonResponse
    {
        // Check if item is used in any orders
        if ($coffeeItem->orderItems()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete coffee item that has been ordered'
            ], 422);
        }

        $coffeeItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Coffee item deleted successfully'
        ]);
    }

    /**
     * Get coffee items by category.
     */
    public function byCategory(string $category): JsonResponse
    {
        $items = CoffeeItem::byCategory($category)
            ->available()
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $items
        ]);
    }

    /**
     * Toggle availability of a coffee item.
     */
    public function toggleAvailability(CoffeeItem $coffeeItem): JsonResponse
    {
        $coffeeItem->update([
            'is_available' => !$coffeeItem->is_available
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Availability updated successfully',
            'data' => $coffeeItem
        ]);
    }
}
