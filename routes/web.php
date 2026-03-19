<?php

use Illuminate\Support\Facades\Route;
use App\Models\Recette;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    // On récupère toutes les recettes depuis MongoDB
    $recettes = Recette::all();
    
    // On les envoie à une vue nommée "welcome"
    return view('welcome', compact('recettes'));
});

// Route pour voir une seule recette
Route::get('/recette/{id}', function ($id) {
    // On cherche la recette par son ID, et on charge aussi ses commentaires
    $recette = Recette::with('commentaires.user')->findOrFail($id);
    return view('recette_details', compact('recette'));
})->name('recette.show');

Route::post('/recette/{id}/commentaire', function (\Illuminate\Http\Request $request, $id) {
    // On s'assure d'utiliser l'objet $request passé en argument
    $validated = $request->validate([
        'contenu' => 'required|min:5',
        'note' => 'required|integer|min:1|max:5',
    ]);

    \App\Models\Commentaire::create([
        'contenu' => $validated['contenu'],
        'note' => (int)$validated['note'],
        'recette_id' => $id,
        'user_id' => auth()->id() ?? null,
    ]);

    return back()->with('success', 'Votre avis a été ajouté !');
})->name('commentaires.store');

Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::get('/register', function () { return view('auth.register'); })->name('register');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');


// Afficher le formulaire
Route::get('/recettes/creer', function () {
    return view('recettes.create');
})->middleware('auth')->name('recettes.create');

// Enregistrer la recette
Route::post('/recettes', function (Request $request) {
    $request->validate([
        'titre' => 'required',
        'pays' => 'required',
        'temps_preparation' => 'required|numeric|min:1',
        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Gestion de l'image
    $imagePath = null;
    if ($request->hasFile('image')) {
        // Enregistre dans storage/app/public/recettes
        $path = $request->file('image')->store('recettes', 'public');
        $imagePath = '/storage/' . $path;
    }

    Recette::create([
        'titre' => $request->titre,
        'pays' => $request->pays,
        'temps_preparation' => (int)$request->temps_preparation,
        'description' => $request->description,
        'ingredients' => explode(',', $request->ingredients), // Transforme la chaîne en tableau
        'image_url' => $imagePath,
        'user_id' => auth()->id(),
    ]);

    return redirect('/')->with('success', 'Recette ajoutée avec succès !');
})->name('recettes.store');



Route::get('/', function (Request $request) {
    // 1. On prépare la requête sans l'exécuter encore
    $query = Recette::query();

    // 2. Si l'utilisateur a tapé quelque chose dans la barre
    if ($request->has('search') && $request->search != '') {
        $searchTerm = $request->search;
        
        // On cherche dans le titre OU dans le pays
        $query->where(function($q) use ($searchTerm) {
            $q->where('titre', 'like', '%' . $searchTerm . '%')
              ->orWhere('pays', 'like', '%' . $searchTerm . '%');
        });
    }

    // 3. On récupère les résultats (filtrés ou non)
    $recettes = $query->get();

    return view('welcome', compact('recettes'));
});


// Afficher le formulaire de modification
Route::get('/recettes/{id}/edit', function ($id) {
    $recette = Recette::findOrFail($id);
    
    // CORRECTION : Comparaison forcée en chaînes de caractères
    if (strval($recette->user_id) !== strval(auth()->id())) {
        return redirect('/')->with('error', 'Action non autorisée : ce n\'est pas votre recette.');
    }
    
    return view('recette_edit', compact('recette'));
})->name('recettes.edit')->middleware('auth');

// Traiter la mise à jour (UPDATE)
Route::put('/recettes/{id}', function (Request $request, $id) {
    $recette = Recette::findOrFail($id);

    // CORRECTION : Comparaison sécurisée
    if (strval($recette->user_id) !== strval(auth()->id())) {
        return abort(403, 'Action interdite');
    }

    $request->validate([
        'titre' => 'required',
        'pays' => 'required',
        'temps_preparation' => 'required|numeric|min:1',
    ]);

    $recette->titre = $request->titre;
    $recette->pays = $request->pays;
    $recette->temps_preparation = (int)$request->temps_preparation;
    $recette->description = $request->description;
    
    // Nettoyage des ingrédients : enlève les espaces inutiles autour des virgules
    $recette->ingredients = array_map('trim', explode(',', $request->ingredients));

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('recettes', 'public');
        $recette->image_url = '/storage/' . $path;
    }

    $recette->save();

    return redirect()->route('recette.show', $id)->with('success', 'La recette a été mise à jour !');
})->name('recettes.update')->middleware('auth');

// Supprimer la recette (DELETE)
Route::delete('/recettes/{id}', function ($id) {
    $recette = Recette::findOrFail($id);
    
    // CORRECTION : Comparaison sécurisée
    if (strval($recette->user_id) !== strval(auth()->id())) {
        return abort(403);
    }
    
    $recette->delete();
    return redirect('/')->with('success', 'Recette supprimée définitivement.');
})->name('recettes.destroy')->middleware('auth');