<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hall extends Model
{
    protected $fillable = [
        'name',
        'floor',
        'capacity',
    ];

    public function exhibitions(): HasMany
    {
        return $this->hasMany(Exhibition::class);
    }
}
