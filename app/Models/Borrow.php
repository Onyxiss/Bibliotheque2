<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrow extends Model
{
    //Un emprunt a une date d'emprunt, une date de retour et est associé à un livre et un utilisateur
    protected $fillable = [
        'borrow_date',
        'return_date',
        'book_id',
        'user_id'
    ];

    //Un emprunt appartient à un utilisateur
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    //Un emprunt appartient à un livre
    public function book():BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
