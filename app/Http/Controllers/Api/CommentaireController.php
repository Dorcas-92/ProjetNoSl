<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commentaire;
use Illuminate\Http\Request;

class CommentaireController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'contenu' => 'required|string|min:3',
            'note' => 'required|integer|min:1|max:5',
            'recette_id' => 'required',
            'user_id' => 'required' // Plus tard, on récupérera l'ID de l'utilisateur connecté automatiquement
        ]);

        $commentaire = Commentaire::create($validated);
        return response()->json($commentaire, 201);
    }
}