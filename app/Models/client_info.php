<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class client_info extends Model
{
    use HasFactory;

    protected $table = 'client_infos'; // Corrected table name
    protected $fillable = [
        'client_name', 'client_address','client_city','client_state', 'client_gstNo', 'client_phoneNumber', 'client_firmName',
    ];
}
