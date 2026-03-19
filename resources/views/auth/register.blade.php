@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5">
                <h2 class="text-center fw-bold mb-4" style="color: #065f46;">Créer un compte</h2>
                <form action="/register" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nom complet</label>
                        <input type="text" name="name" class="form-control" placeholder="Ex: Jean Dupont" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nom@exemple.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-bold" style="background-color: #059669;">S'inscrire</button>
                </form>
                <div class="text-center mt-4">
                    <p class="small text-muted">Déjà un compte ? <a href="/login" class="text-success fw-bold">Se connecter</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection