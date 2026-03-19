<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        return response()->json(Categorie::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|unique:categories,nom',
            'description' => 'nullable|string',
            'image_icon' => 'nullable|string'
        ]);

        $categorie = Categorie::create($validated);
        return response()->json($categorie, 201);
    }

    public function show($id)
    {
        $categorie = Categorie::with('recettes')->find($id); // On charge aussi les recettes associées
        if (!$categorie) {
            return response()->json(['message' => 'Catégorie non trouvée'], 404);
        }
        return response()->json($categorie);
    }
}