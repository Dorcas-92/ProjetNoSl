<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌍 Saveurs Africaines</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    @php
        // Fonction de nettoyage UTF-8 robuste
        function nettoyerTexte($texte) {
            if (empty($texte)) return '';
            
            // Vérifier si c'est une chaîne
            if (!is_string($texte)) return '';
            
            // Détecter et corriger l'encodage
            if (!mb_check_encoding($texte, 'UTF-8')) {
                $texte = mb_convert_encoding($texte, 'UTF-8', 'auto');
            }
            
            // Supprimer les caractères invisibles/invalides
            $texte = preg_replace('/[^\x{0009}\x{000A}\x{000D}\x{0020}-\x{D7FF}\x{E000}-\x{FFFD}]+/u', ' ', $texte);
            
            // Nettoyer les espaces multiples
            $texte = preg_replace('/\s+/', ' ', $texte);
            
            // Supprimer les caractères de contrôle
            $texte = preg_replace('/[\x00-\x1F\x7F]/', '', $texte);
            
            return trim($texte);
        }
        
        // Nettoyer les données de la recette
        $titre = 'Saveurs Africaines';
        $description = 'Découvrez des recettes authentiques sur Saveurs Africaines !';
        $image = 'default-recipe.jpg';
        
        if (isset($recette)) {
            $titre = nettoyerTexte($recette->titre ?? '');
            $description = isset($recette->description) ? nettoyerTexte($recette->description) : 'Découvrez cette délicieuse recette sur Saveurs Africaines !';
            $image = $recette->image_url ?? 'default-recipe.jpg';
        }
        
        // Limiter la longueur des titres/descriptions pour les meta tags
        $titre = mb_substr($titre, 0, 60, 'UTF-8');
        $description = mb_substr($description, 0, 155, 'UTF-8');
    @endphp

    <meta property="og:title" content="{{ $titre }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ asset($image) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    
    <style>
        body { background-color: #f4f7f6; transition: background-color 0.3s; }
        .navbar-custom { background-color: #065f46; }
        .nav-link { color: rgba(255,255,255,0.8) !important; }
        .nav-link:hover { color: white !important; }

        /* Correction Mode Sombre */
        [data-bs-theme="dark"] body {
            background-color: #1a1d20;
            color: #dee2e6;
        }
        [data-bs-theme="dark"] .card {
            background-color: #2b3035;
            border-color: #495057;
        }
    </style>
</head>
<body class="min-vh-100"> 

    {{-- BARRE DE NAVIGATION --}}
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">🌍 Saveurs Africaines</a>
            
            <div class="navbar-nav ms-auto d-flex align-items-center">
                @auth
                    <span class="text-white me-3 small d-none d-md-inline">
                        Bonjour, {{ nettoyerTexte(auth()->user()->name ?? '') }}
                    </span>
                    
                    <a class="btn btn-light btn-sm fw-bold text-success me-3" href="{{ route('recettes.create') }}">
                        + Ajouter une recette
                    </a>
                
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            Déconnexion
                        </button>
                    </form>

                    <button id="darkModeToggle" class="btn btn-outline-light btn-sm rounded-pill px-3 ms-2">
                        🌙 Mode Sombre
                    </button>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                    <a class="nav-link btn btn-outline-light btn-sm ms-2" href="{{ route('register') }}">S'inscrire</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- MESSAGES D'ALERTE --}}
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="background-color: #d1fae5; color: #065f46;">
                {{ nettoyerTexte(session('success')) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm text-white" style="background-color: #ef4444;">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ nettoyerTexte($error) }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="container pb-5">
        @yield('content')
    </div>

    {{-- SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mode sombre - Pas de données PHP ici, donc pas de risque d'encodage
        (function() {
            const btn = document.getElementById('darkModeToggle');
            const html = document.documentElement;

            // Charger le thème au démarrage
            if (localStorage.getItem('theme') === 'dark') {
                html.setAttribute('data-bs-theme', 'dark');
                if(btn) btn.innerHTML = '☀️ Mode Clair';
            }

            if(btn) {
                btn.addEventListener('click', () => {
                    if (html.getAttribute('data-bs-theme') === 'dark') {
                        html.setAttribute('data-bs-theme', 'light');
                        localStorage.setItem('theme', 'light');
                        btn.innerHTML = '🌙 Mode Sombre';
                    } else {
                        html.setAttribute('data-bs-theme', 'dark');
                        localStorage.setItem('theme', 'dark');
                        btn.innerHTML = '☀️ Mode Clair';
                    }
                });
            }
        })();
    </script>

</body>
</html>