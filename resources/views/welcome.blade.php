@extends('layouts.app')

@section('content')
<style>
    /* 1. STYLE DES CARTES (Le cadre se soulève au survol) */
    .recipe-card {
        border: 1px solid #eee;
        border-radius: 15px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background-color: white;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .recipe-card:hover {
        transform: translateY(-10px); /* Soulèvement uniquement du cadre */
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1) !important;
    }

    /* 2. IMAGE (Cadrage fixe et net, sans mouvement) */
    .recipe-img-container {
        height: 220px;
        width: 100%;
        background-color: #f8f9fa;
        overflow: hidden;
    }

    .recipe-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Remplit le cadre sans déformation */
    }

    /* 3. BOUTON ET BADGES */
    .btn-view {
        border: 2px solid #059669;
        color: #059669;
        font-weight: bold;
        border-radius: 8px;
        transition: 0.3s;
        text-decoration: none;
    }

    .btn-view:hover {
        background-color: #059669;
        color: white;
    }

    .badge-country {
        background-color: #e6fcf5;
        color: #065f46;
        font-weight: 600;
    }

    /* 4. SECTIONS (Hero et Recherche) */
    .hero-section {
        background: linear-gradient(135deg, #065f46 0%, #059669 100%);
        color: white;
        padding: 40px 0;
        border-radius: 0 0 25px 25px;
        margin-bottom: 20px;
    }

    .search-container {
        max-width: 600px;
        margin: -35px auto 40px auto;
        position: relative;
        z-index: 10;
    }

    .search-box {
        background: white;
        padding: 8px;
        border-radius: 50px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
</style>

<div class="hero-section text-center shadow-sm">
    <div class="container">
        <h1 class="fw-bold">🌍 Saveurs d'Afrique</h1>
        <p class="mb-0 opacity-75">Le meilleur de la gastronomie africaine en un clic</p>
    </div>
</div>

<div class="container search-container">
    <div class="search-box d-flex">
        <input type="text" id="searchInput" class="form-control border-0 rounded-pill ps-4" 
               placeholder="Rechercher un plat ou un pays...">
        <div class="btn btn-success rounded-pill px-4 ms-2 d-flex align-items-center" style="background-color: #059669;">
            🔍
        </div>
    </div>
</div>

<div class="container">
    <div id="recipeGrid" class="row">
        @forelse($recettes as $recette)
            <div class="col-md-4 mb-5 recipe-item"> 
                <div class="card recipe-card shadow-sm">
                    <div class="recipe-img-container">
                        <img src="{{ asset($recette->image_url ?? 'https://via.placeholder.com/400x250?text=Plat+Africain') }}" 
                             alt="">
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <div class="mb-2">
                            <span class="badge badge-country rounded-pill px-3 py-2">
                                📍 <span class="country-name">{{ $recette->pays }}</span>
                            </span>
                        </div>
                        
                        <h4 class="card-title fw-bold mb-3 text-dark">{{ $recette->titre }}</h4>
                        
                        <p class="text-muted mb-4 small">
                             ⏱ {{ $recette->temps_preparation ?? '30' }} minutes
                        </p>

                        <div class="mt-auto">
                            <a href="{{ route('recette.show', $recette->id) }}" class="btn btn-view w-100 py-2">
                                Voir la recette
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h3 class="text-muted">Aucune recette disponible pour le moment. 🥗</h3>
            </div>
        @endforelse
    </div>
    
    <div id="noResults" class="text-center py-5 d-none">
        <h3 class="text-muted">Désolé, aucune recette ne correspond à votre recherche. 🥘</h3>
        <button onclick="resetSearch()" class="btn btn-link text-success fw-bold">Afficher toutes les recettes</button>
    </div>
</div>

<script>
    function resetSearch() {
        const input = document.getElementById('searchInput');
        input.value = '';
        input.dispatchEvent(new Event('input'));
    }

    document.getElementById('searchInput').addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase().trim();
        const items = document.querySelectorAll('.recipe-item');
        let visibleCount = 0;

        items.forEach(item => {
            const title = item.querySelector('.card-title').textContent.toLowerCase();
            const country = item.querySelector('.country-name').textContent.toLowerCase();

            if (title.includes(term) || country.includes(term)) {
                item.style.display = "block";
                visibleCount++;
            } else {
                item.style.display = "none";
            }
        });

        const noResults = document.getElementById('noResults');
        if (visibleCount === 0) {
            noResults.classList.remove('d-none');
        } else {
            noResults.classList.add('d-none');
        }
    });
</script>
@endsection