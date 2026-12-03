<?php

namespace App\Models;

use App\Models\Borrow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'publication_date',
        'isbn'
    ];

    //Un livre peut etre emprunté par un ou plusieurs utilisateurs
    public function borrows():HasMany
    {
        return $this->hasMany(Borrow::class);
    }
}
