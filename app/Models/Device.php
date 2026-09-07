<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Device extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'serial_number', 
        'type', 
        'assigned_to', 
        'status', 
        'school_id'
    ];

    /**
     * The "booted" method of the model.
     * Use this to apply global logic like security filters.
     */
    protected static function booted()
    {
        static::addGlobalScope('school', function (Builder $builder) {
            // Check if a user is logged in
            if (auth()->check()) {
                // If they are NOT an admin, only show devices for their assigned school
                if (!auth()->user()->is_subcounty_admin) {
                    $builder->where('school_id', auth()->user()->school_id);
                }
            }
        });
    }

    /**
     * Define the relationship: A device belongs to a school.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}