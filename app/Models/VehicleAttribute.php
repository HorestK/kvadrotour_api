<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleAttribute extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'vehicle_attribute';

    public function vehicle(): belongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
