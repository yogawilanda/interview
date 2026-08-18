<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    public function index(Request $request)
    {
        $query = Courier::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            // pecah tiap spasi biar kata per kata kebaca (misal "budi agung" cari "budi" dan "agung")
            $keywords = explode(' ', $search);

            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->where('name', 'like', '%' . $keyword . '%');
                }
            });
        }

        if ($request->filled('level')) {
            $levels = explode(',', $request->input('level'));
            $query->whereIn('level', $levels);
        }

        $sortBy = $request->input('sort_by', 'name');
        $sortOrder = $request->input('sort_order', 'asc');

        if (in_array($sortBy, ['name', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('name', 'asc');
        }

        return response()->json($query->paginate(10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|unique:couriers,phone|max:20',
            'email' => 'required|email|unique:couriers,email|max:255',
            'level' => 'required|integer|between:1,5',
        ]);

        $courier = Courier::create($validated);

        return response()->json([
            'message' => 'Courier created successfully',
            'data'    => $courier
        ], 201);
    }

    public function show(Courier $courier)
    {
        return response()->json($courier);
    }

    public function update(Request $request, Courier $courier)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:couriers,phone,' . $courier->id,
            'email' => 'required|email|max:255|unique:couriers,email,' . $courier->id,
            'level' => 'required|integer|between:1,5',
        ]);

        $courier->update($validated);

        return response()->json([
            'message' => 'Courier updated successfully',
            'data'    => $courier
        ]);
    }

    public function destroy(Courier $courier)
    {
        $courier->delete();

        return response()->json([
            'message' => 'Courier deleted successfully'
        ], 200);
    }
}
