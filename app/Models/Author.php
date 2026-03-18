<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $fillable = ['name', 'bio'];

    // One-to-Many
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
