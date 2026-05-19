<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'designation',
        'description',
        'prix',
        'auteur',
        'annee',
        'cover',
        'type',
        'langue',
        'editeur',
        'categorie'
    ];

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
