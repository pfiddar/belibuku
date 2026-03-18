<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = [
        'book_id',
        'name',
        'discount',
        'desc',
        'start_date',
        'end_date',
    ];
}
