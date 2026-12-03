<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerTransportDiary extends Model
{
    protected $table = 'b0470_diary';

    protected $fillable = ['entry_title', 'happened_on', 'location_name', 'severity', 'witness_name', 'diary_note'];

    protected $casts = ['happened_on' => 'date'];
}
