<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerTransportSupply extends Model
{
    protected $table = 'b0470_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'contract_until', 'quality_ok', 'currency_code'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
