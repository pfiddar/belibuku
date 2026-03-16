<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookDetail extends Model
{
    protected $fillable = [
        'book_id',
        'publisher',
        'released',
        'language',
        'isbn',
        'pages',
        'width',
        'height',
        'weight'
    ];
}
