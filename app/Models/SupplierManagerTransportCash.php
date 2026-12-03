<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerTransportCash extends Model
{
    protected $table = 'b0470_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'method_name', 'late_fee', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
