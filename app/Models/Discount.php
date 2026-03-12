<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'discount',
        'start_date',
        'end_date',
    ];
}
