<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceProduct extends Model
{
    use HasFactory;

    protected $table = 'invoice_products';

    protected $fillable = [
        'invoice_id', // Ensure this is included
        'product_name',
        'roll',
        'price',
        'weight',
        'total_amount',
        'custom_rate',
    ];

    public function invoiceInfo()
    {
        return $this->belongsTo(InvoiceInfo::class, 'invoice_id');
    }
}
