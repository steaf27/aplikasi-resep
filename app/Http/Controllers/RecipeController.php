<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    // ✅ GET ALL
    public function index()
    {
        $recipes = Recipe::all();

        return response()->json([
            'message' => 'Success',
            'data' => $recipes
        ]);
    }

    // ✅ GET BY ID
    public function show($id)
    {
        $recipe = Recipe::findOrFail($id);

        return response()->json([
            'message' => 'Success',
            'data' => $recipe
        ]);
    }

    // ✅ CREATE
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'ingredients' => 'required',
            'steps' => 'required'
        ]);

        $recipe = Recipe::create([
            'title' => $request->title,
            'description' => $request->description,
            'ingredients' => $request->ingredients,
            'steps' => $request->steps,
            'user_id' => 1 // sementara
        ]);

        return response()->json([
            'message' => 'Recipe created',
            'data' => $recipe
        ], 201);
    }

    // ✅ UPDATE
    public function update(Request $request, $id)
    {
        $recipe = Recipe::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'ingredients' => 'required',
            'steps' => 'required'
        ]);

        $recipe->update($request->all());

        return response()->json([
            'message' => 'Recipe updated',
            'data' => $recipe
        ]);
    }

    // ✅ DELETE
    public function destroy($id)
    {
        Recipe::destroy($id);

        return response()->json([
            'message' => 'Recipe deleted'
        ]);
    }
}