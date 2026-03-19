<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Commentaire extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'commentaires';

    protected $fillable = [
        'contenu',
        'note', // ex: de 1 à 5
        'user_id',
        'recette_id'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function recette() {
        return $this->belongsTo(Recette::class);
    }
}