<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'market_price',
        'location_id',
    ];
    protected $primaryKey = 'id';
    public $incrementing = false; // karena string
    protected $keyType = 'string';
}
