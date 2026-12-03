<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Borrow;

class Book extends Model
{
    //titre auteur date de publication isbn
    protected $fillable = [
        'title',
        'author',
        'publication_date',
        'isbn'
    ];

    //Un livre peut être emprunté par un ou plusieurs utilisateurs

    public function borrows():HasMany
    {
        return $this->hasMany(Borrow::class);
    }

}