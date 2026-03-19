<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Categorie extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'categories';

    protected $fillable = [
        'nom',
        'description',
        'image_icon'
    ];

    // Relation : Une catégorie possède plusieurs recettes
    public function recettes()
    {
        return $this->hasMany(Recette::class);
    }
}