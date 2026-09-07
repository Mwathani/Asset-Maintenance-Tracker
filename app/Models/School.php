<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    use HasFactory;
    
    // Add this array to allow these fields to be saved via ::create()
    protected $fillable = [
        'name',
        'code',
        'level',
        'sub_county',
        'zone',
        'ward'
    ];

    /**
     * A school has many devices.
     */
    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    /**
     * A school has many users (teachers).
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
