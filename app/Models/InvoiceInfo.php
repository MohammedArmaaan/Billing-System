<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\client_info;

class InvoiceInfo extends Model
{
    use HasFactory;

    protected $table = 'invoice_infos';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $fillable = [
        'client_id',
        'invoice_date',
        'gst_invoice_no',
        'invoice_no',
        'knitting',
        'marking',
        'quality',
        'dc_number',
        'notes',
        'address_type',
        'shipping_name',
        'shipping_address',
        'shipping_city_name',
        'shipping_city_state',
        'shipping_gstNo',
        'shipping_phoneNumber',
        'diameter_name1',
        'diameter_name2',
        'daimeter1',   // from your form
        'daimeter2',   // from your form
        'quantity1',   // from your form
        'quantity2',   // from your form
        'options',     // used in your updateInvoice() logic
        'comp',
        'cal',
        'comp_cal_cm',
        'tax_invoice',
        'before_discount',
        'before_Tax_Amount',
        'after_Tax_Amount',
        'cgst',
        'sgst',
        'igst',
        'total_roll',
        'total_weight',
        'discount_rate'
    ];
    
    protected $casts = [
        'invoice_date' => 'date',
    ];

    // Relationship: each invoice belongs to one client
    public function client()
    {
        return $this->belongsTo(client_info::class, 'client_id');
    }

    // Relationship: each invoice has many products (more logical)
    public function products()
    {
        return $this->hasMany(InvoiceProduct::class, 'invoice_id');
    }
}
