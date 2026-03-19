<?php

namespace App\Models;

// IMPORTANT : On utilise le Model de MongoDB, pas celui de Laravel de base
use MongoDB\Laravel\Eloquent\Model;

class Recette extends Model
{
    // On précise la connexion définie dans config/database.php
    protected $connection = 'mongodb';

    // Le nom de la collection dans MongoDB Atlas
    protected $collection = 'recettes';

    /**
     * Les attributs qui peuvent être remplis massivement (Mass Assignment).
     * En NoSQL, tu es libre d'ajouter des champs ici sans modifier la base de données.
     */
    protected $fillable = [
        'titre',
        'description',
        'pays',
        'temps_preparation',
        'difficulte',
        'ingredients', // Ce sera un tableau (Array)
        'etapes',      // Ce sera un tableau (Array)
        'image_url',
        'categorie_id', // Pour lier à ton modèle Categorie
        'user_id'
    ];

    // AJOUTE CETTE FONCTION :
    public function commentaires()
    {
        // On lie la recette aux commentaires via le champ 'recette_id'
        return $this->hasMany(Commentaire::class);
    }

    /**
     * Relation avec la Catégorie
     * Même en NoSQL, on peut définir des relations.
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }
}