@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0 rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0 text-success">Modifier la recette</h2>
                    <a href="{{ route('recette.show', $recette->id) }}" class="btn btn-light rounded-pill">Annuler</a>
                </div>

                <form action="{{ route('recettes.update', $recette->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <div class="mb-3">
                        <label class="form-label fw-bold">Nom du plat</label>
                        <input type="text" name="titre" class="form-control form-control-lg border-light-subtle" 
                               value="{{ $recette->titre }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Pays d'origine</label>
                            <input type="text" name="pays" class="form-control border-light-subtle" 
                                   value="{{ $recette->pays }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Temps de préparation (min)</label>
                            <input type="number" name="temps_preparation" class="form-control border-light-subtle" 
                                   value="{{ $recette->temps_preparation }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Ingrédients (séparés par une virgule)</label>
                        <textarea name="ingredients" class="form-control border-light-subtle" rows="3" 
                                  placeholder="Ex: Poulet, Oignons, Piment...">{{ implode(',', $recette->ingredients) }}</textarea>
                        <small class="text-muted">Le système créera automatiquement la liste à puces.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Instructions de préparation</label>
                        <textarea name="description" class="form-control border-light-subtle" rows="6" 
                                  required>{{ $recette->description }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Remplacer l'image (laisser vide pour garder l'actuelle)</label>
                        <input type="file" name="image" class="form-control border-light-subtle">
                        @if($recette->image_url)
                            <div class="mt-2">
                                <small class="text-muted d-block mb-1">Image actuelle :</small>
                                <img src="{{ asset($recette->image_url) }}" style="height: 80px; border-radius: 8px;">
                            </div>
                        @endif
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg rounded-pill shadow-sm">
                            💾 Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8fafc; }
    .form-control:focus {
        border-color: #059669;
        box-shadow: 0 0 0 0.25rem rgba(5, 150, 105, 0.1);
    }
</style>
@endsection