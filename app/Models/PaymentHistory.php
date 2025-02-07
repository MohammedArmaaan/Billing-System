<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
{
    protected $table = 'payment_histories';

    protected $fillable = [
        'client_id',
        'payment_date_time',
        'billing_date',
        'payment_mode',
        'payment_mode_description',
        'invoice_amount',
        'remaining_total_amount',
        'pay_amount',
        'total_payment_amount',
        'revies_amount',
        'description',
    ];

    public function client()
    {
        return $this->belongsTo(client_info::class, 'client_id');
    }
}
