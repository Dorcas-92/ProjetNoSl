<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recette;
use Illuminate\Http\Request;

class RecetteController extends Controller
{
    /**
     * Nettoie une chaîne de caractères pour l'UTF-8
     */
    private function nettoyerUtf8($valeur)
    {
        if (is_null($valeur)) {
            return null;
        }
        
        if (is_string($valeur)) {
            if (!mb_check_encoding($valeur, 'UTF-8')) {
                $valeur = mb_convert_encoding($valeur, 'UTF-8', 'auto');
            }
            
            $valeur = iconv('UTF-8', 'UTF-8//IGNORE', $valeur);
            $valeur = preg_replace('/[\x00-\x1F\x7F]/', '', $valeur);
            
            return trim($valeur);
        }
        
        if (is_array($valeur)) {
            return array_map([$this, 'nettoyerUtf8'], $valeur);
        }
        
        return $valeur;
    }
    
    /**
     * Nettoie une recette complète
     */
    private function nettoyerRecette($recette)
    {
        if (!$recette) {
            return $recette;
        }
        
        if ($recette instanceof \Illuminate\Database\Eloquent\Collection) {
            return $recette->map(function($item) {
                return $this->nettoyerRecette($item);
            });
        }
        
        if ($recette instanceof Recette) {
            $recette->titre = $this->nettoyerUtf8($recette->titre);
            $recette->pays = $this->nettoyerUtf8($recette->pays);
            $recette->description = $this->nettoyerUtf8($recette->description ?? '');
            
            if (isset($recette->ingredients) && is_array($recette->ingredients)) {
                $recette->ingredients = $this->nettoyerUtf8($recette->ingredients);
            }
            
            if (isset($recette->etapes) && is_array($recette->etapes)) {
                $recette->etapes = $this->nettoyerUtf8($recette->etapes);
            }
            
            return $recette;
        }
        
        return $recette;
    }

    // =========================
    // API
    // =========================

    public function index()
    {
        $recettes = Recette::all();
        $recettesNettoyees = $this->nettoyerRecette($recettes);
        return response()->json($recettesNettoyees);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string',
            'pays' => 'required|string',
            'description' => 'nullable|string',
            'ingredients' => 'nullable|array',
            'etapes' => 'nullable|array',
            'temps_preparation' => 'nullable|integer'
        ]);

        $validated = $this->nettoyerUtf8($validated);
        
        $recette = Recette::create($validated);
        $recetteNettoyee = $this->nettoyerRecette($recette);

        return response()->json([
            'message' => 'Recette ajoutée au catalogue !',
            'recette' => $recetteNettoyee
        ], 201);
    }
    
    public function show($id)
    {
        $recette = Recette::find($id);
        if (!$recette) {
            return response()->json(['message' => 'Recette non trouvée'], 404);
        }
        
        return response()->json($this->nettoyerRecette($recette));
    }

    public function update(Request $request, $id)
    {
        $recette = Recette::find($id);
        if (!$recette) {
            return response()->json(['message' => 'Recette non trouvée'], 404);
        }
        
        // 🔒 Vérification propriétaire
        if ((string) auth()->id() !== (string) $recette->user_id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $donneesNettoyees = $this->nettoyerUtf8($request->all());
        $recette->update($donneesNettoyees);
        
        return response()->json($this->nettoyerRecette($recette));
    }

    public function destroy($id)
    {
        $recette = Recette::find($id);

        if (!$recette) {
            return redirect()->back()->with('error', 'Recette non trouvée');
        }

        // 🔒 Vérification propriétaire (IMPORTANT MongoDB)
        if ((string) auth()->id() !== (string) $recette->user_id) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à supprimer cette recette.');
        }

        $recette->delete();

        return redirect()->route('home')->with('success', 'Recette supprimée avec succès');
    }

    // =========================
    // WEB (Blade)
    // =========================

    public function showForWeb($id)
    {
        $recette = Recette::find($id);

        if (!$recette) {
            abort(404);
        }
        
        return view('recettes.show', [
            'recette' => $this->nettoyerRecette($recette)
        ]);
    }
}