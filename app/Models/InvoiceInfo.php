<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\client_info;

class InvoiceInfo extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'invoice_infos';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id'; // Specify 'invoice_id' as the primary key

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'invoice_date',
        'knitting',
        'marking',
        'quality',
        'dc_number',
        'notes',
        'total_roll',
        'total_weight',
        'address_type',
        // 'address_option',
        'shipping_name',
        'shipping_address',
        'shipping_city_name',
        'shipping_city_state',
        'shipping_gstNo',
        'shipping_phoneNumber',
        'diameter_name1',
        'diameter_name2',
        'diameter',
        'quantity',
        'comp',
        'cal',
        'comp_cal_cm',
        'tax_invoice',
        'before_Tax_Amount',
        'after_Tax_Amount',
        'cgst',
        'sgst',
        'igst',
    ];

    /**
     * Define the relationship with ClientInfo.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client()
    {
        return $this->belongsTo(client_info::class, 'client_id');
    }

    /**
     * Define the relationship with ProductInfo.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(ProductInfo::class, 'product_id');
    }
}
