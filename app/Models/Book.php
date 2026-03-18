<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['title', 'author_id', 'publisher_id'];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    // Belongs-To
    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }
}
