<?php

namespace App\Models;

use App\Models\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Route extends Model
{
    use HasFactory;
    use Filterable;

    public $timestamps = false;

    public function category(): belongsTo
    {
        return $this->belongsTo(RouteCategory::class, 'category_id', 'id');
    }

    public function difficulty(): belongsTo
    {
        return $this->belongsTo(Difficulty::class);
    }

    public function attributes(): hasMany
    {
        return $this->hasMany(RouteAttribute::class, 'route_id', 'id');
    }

    public function photos(): morphMany
    {
        return $this->morphMany(Photo::class, 'photoable');
    }
}
