<?php

namespace App\Http\Controllers;

use App\Http\Resources\DishResource;
use App\Models\Dish;
use Illuminate\Http\Request;

class DishController extends Controller
{
    public function store(Request $request)
    {
        $dish = Dish::create($request->all());

        return response()->json([
            'message' => 'Dish created successfully',
            'data'    => new DishResource($dish),
        ], 201);
    }

    public function show(Dish $dish)
    {
        return response()->json([
            'message' => 'Dish has been fetched',
            'data'    => new DishResource($dish),
        ]);
    }

    public function update(Request $request, Dish $dish)
    {
        $dish->update($request->all());

        return response()->json([
            'message' => 'Dish updated successfully',
            'data'    => new DishResource($dish),
        ]);
    }

    public function destroy(Dish $dish)
    {
        $dish->delete();

        return response()->json([
            'message' => 'Dish deleted successfully',
            'data'    => new DishResource($dish),
        ]);
    }
}
