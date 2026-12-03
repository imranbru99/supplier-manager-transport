<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerTransportRecord extends Model
{
    protected $table = 'b0470_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'reference_code', 'tax_amount', 'source_name'];

    protected $casts = ['delivered' => 'boolean', 'tax_amount' => 'decimal:2'];
}
