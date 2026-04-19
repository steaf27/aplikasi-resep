<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::where('user_id', Auth::id())->get();

        return response()->json([
            'message' => 'Success',
            'data' => $favorites
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipe_id' => 'required|exists:recipes,id'
        ]);

        $exists = Favorite::where('user_id', Auth::id())
            ->where('recipe_id', $request->recipe_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Sudah difavoritkan'
            ], 400);
        }

        $favorite = Favorite::create([
            'user_id' => Auth::id(),
            'recipe_id' => $request->recipe_id
        ]);

        return response()->json([
            'message' => 'Added to favorites',
            'data' => $favorite
        ]);
    }

    public function destroy($id)
    {
        $favorite = Favorite::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$favorite) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $favorite->delete();

        return response()->json([
            'message' => 'Removed from favorites'
        ]);
    }
}