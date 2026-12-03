<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerTransportParty extends Model
{
    protected $table = 'b0470_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'owner_name', 'window_start', 'window_end'];

    protected $casts = ['credit_ok' => 'boolean', 'window_start' => 'datetime', 'window_end' => 'datetime'];
}
