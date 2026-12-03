<?php

namespace App\Models;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrow extends Model
{
    //Un emprunt a une date d'emprunt et une date de retour
    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'return_date'
    ];

    //Un emprunt est lié à un utilisateur et à un livre
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book():BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

}