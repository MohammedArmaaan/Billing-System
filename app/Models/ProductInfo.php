<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductInfo extends Model
{
    use HasFactory;

    protected $table = 'product_infos';

    protected $fillable = [
        'product_name',
        'product_description',
        'hsn_code',
        'product_amount',
    ];
}
