<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $recette->titre }} - Saveurs Africaines</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { background-color: #f8fafc; color: #1e293b; font-family: 'Plus Jakarta Sans', sans-serif; }
        .navbar-custom { background: linear-gradient(135deg, #065f46 0%, #059669 100%); padding: 1.2rem; }
        .recipe-header-img { width: 100%; height: 400px; object-fit: cover; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .btn-primary { background-color: #059669; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 600; }
        .btn-primary:hover { background-color: #047857; transform: translateY(-2px); transition: all 0.2s; }
        .badge-country { background-color: #d1fae5; color: #065f46; font-size: 0.9rem; padding: 8px 16px; }
        .prep-time { color: #64748b; font-weight: 500; }
        .ingredient-item { list-style: none; padding: 10px 15px; background: #fff; border-radius: 8px; margin-bottom: 8px; border-left: 4px solid #059669; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .comment-box { background-color: white; border-bottom: 1px solid #f1f5f9; padding: 15px 0; }
        .comment-box:last-child { border-bottom: none; }
        .instructions-text { line-height: 1.8; font-size: 1.1rem; white-space: pre-line; }
    </style>
</head>
<body>

    <nav class="navbar-custom mb-5 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="navbar-brand mb-0 h1 text-white fw-bold">🌍 Saveurs Africaines</span>
            <a href="/" class="btn btn-sm btn-outline-light rounded-pill px-4">Retour à l'accueil</a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row g-5">
            {{-- COLONNE GAUCHE (RECETTE) --}}
            <div class="col-lg-8">
                <img src="{{ asset($recette->image_url ?? 'https://via.placeholder.com/800x400?text=Savoureux+Plat') }}" 
                     alt="{{ $recette->titre }}" class="recipe-header-img mb-4">

                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="badge badge-country rounded-pill">📍 {{ $recette->pays }}</span>
                    <span class="prep-time">⏱ {{ $recette->temps_preparation ?? '30' }} minutes</span>
                </div>

                @auth
                    @if( (string)auth()->id() === (string)$recette->user_id || empty($recette->user_id) )
                        <div class="d-flex gap-2 mb-4 p-3 bg-light rounded-4 border">
                            
                            <a href="{{ route('recettes.edit', $recette->_id) }}" 
                            class="btn btn-sm btn-primary px-4 rounded-pill shadow-sm fw-bold">
                                ✏️ Modifier la recette
                            </a>

                            <form action="{{ route('recettes.destroy', $recette->_id) }}" 
                                method="POST" 
                                onsubmit="return confirm('Voulez-vous vraiment supprimer cette recette ?');">
                                
                                @csrf
                                @method('DELETE')

                                <button type="submit" 
                                        class="btn btn-sm btn-outline-danger px-4 rounded-pill fw-bold">
                                    🗑️ Supprimer
                                </button>
                            </form>

                        </div>
                    @endif
                @endauth

                <h1 class="display-5 fw-bold mb-4">{{ $recette->titre }}</h1>

                {{-- Ingrédients --}}
                <div class="card p-4 mb-4">
                    <h4 class="fw-bold mb-4 text-success d-flex align-items-center">
                        <span class="me-2">📋</span> Ingrédients
                    </h4>
                    <ul class="ps-0">
                        @if(isset($recette->ingredients) && is_array($recette->ingredients))
                            @foreach($recette->ingredients as $ingredient)
                                <li class="ingredient-item">{{ $ingredient }}</li>
                            @endforeach
                        @else
                            <li class="text-muted italic">Aucun ingrédient répertorié.</li>
                        @endif
                    </ul>
                </div>

                {{-- Préparation --}}
                <div class="card p-4 mb-4">
                    <h4 class="fw-bold mb-4 text-success d-flex align-items-center">
                        <span class="me-2">👨‍🍳</span> Préparation
                    </h4>
                    <div class="instructions-text">
                        {{ $recette->description ?? 'Les instructions détaillées arrivent bientôt...' }}
                    </div>
                </div>

                {{-- Partage Social (placé sous la recette) --}}
                <div class="mt-4 border-top pt-3">
                    <p class="text-muted mb-2 small fw-bold">PARTAGER CETTE RECETTE :</p>
                    <div class="d-flex gap-2">
                        <a href="https://api.whatsapp.com/send?text=Découvrez cette recette de {{ urlencode($recette->titre) }} : {{ url()->current() }}" 
                           target="_blank" class="btn btn-success btn-sm rounded-pill px-3">
                           <i class="fab fa-whatsapp me-1"></i> WhatsApp
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" 
                           target="_blank" class="btn btn-primary btn-sm rounded-pill px-3">
                           <i class="fab fa-facebook me-1"></i> Facebook
                        </a>
                    </div>
                </div>
            </div>

            {{-- COLONNE DROITE (AVIS) --}}
            <div class="col-lg-4">
                <div class="card p-4 mb-4 sticky-top" style="top: 20px;">
                    <h5 class="fw-bold mb-4 text-center text-dark">Laissez un avis</h5>
                    
                    @if(session('success'))
                        <div class="alert alert-success border-0 small mb-4">{{ session('success') }}</div>
                    @endif

                    @auth
                    <form action="{{ route('commentaires.store', $recette->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Note globale</label>
                            <select name="note" class="form-select border-light-subtle shadow-none">
                                <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                                <option value="4">⭐⭐⭐⭐ Très bon</option>
                                <option value="3">⭐⭐⭐ Bien</option>
                                <option value="2">⭐⭐ Moyen</option>
                                <option value="1">⭐ Décevant</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Votre expérience</label>
                            <textarea name="contenu" class="form-control border-light-subtle shadow-none" rows="4" placeholder="Qu'avez-vous pensé ?" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Publier mon avis</button>
                    </form>
                    @else
                    <div class="bg-light p-4 rounded text-center">
                        <p class="small text-muted mb-3">Envie de partager votre avis ?</p>
                        <a href="/login" class="btn btn-sm btn-outline-success rounded-pill px-4">Se connecter</a>
                    </div>
                    @endauth

                    <hr class="my-5">

                    <h5 class="fw-bold mb-4 text-dark">Avis des gourmets ({{ count($recette->commentaires ?? []) }})</h5>
                    <div class="reviews-list">
                        @forelse($recette->commentaires ?? [] as $com)
                            <div class="comment-box">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold small">{{ $com->user->name ?? 'Anonyme' }}</span>
                                    <span class="text-warning small">
                                        @for($i = 0; $i < 5; $i++)
                                            {{ $i < $com->note ? '★' : '☆' }}
                                        @endfor
                                    </span>
                                </div>
                                <p class="small text-muted mb-0">{{ $com->contenu }}</p>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <p class="text-muted small">Aucun avis pour le moment.</p>
                            </div>
                        @endforelse
                    </div>
                </div> {{-- Fin Card Sticky --}}
            </div> {{-- Fin Col-lg-4 --}}
        </div> {{-- Fin Row --}}
    </div> {{-- Fin Container --}}

</body>
</html>