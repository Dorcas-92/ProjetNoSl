@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 p-4">
            <h2 class="fw-bold text-success mb-4">Proposer une nouvelle recette</h2>
            
            <form action="{{ route('recettes.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nom du plat</label>
                        <input type="text" name="titre" class="form-control" placeholder="Ex: Poulet DG" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pays d'origine</label>
                        <input type="text" name="pays" class="form-control" placeholder="Ex: Cameroun" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Photo du plat</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ingrédients (séparés par des virgules)</label>
                    <textarea name="ingredients" class="form-control" rows="3" placeholder="Tomates, Oignons, Poulet..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description / Étapes</label>
                    <textarea name="description" class="form-control" rows="5" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="temps_preparation" class="form-label fw-bold">Temps de préparation (en minutes)</label>
                    <input type="number" name="temps_preparation" id="temps_preparation" class="form-control" placeholder="Ex: 45" required>
                </div>

                <button type="submit" class="btn btn-success w-100 py-2 fw-bold">Publier la recette</button>
            </form>
        </div>
    </div>
</div>
@endsection