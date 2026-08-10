<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PanicReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'incident_type',
        'description',
        'emergency_level',
        'latitude',
        'longitude',
        'location',
        'photo',
        'status',
        'priority',
        'reported_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'reported_at' => 'datetime',
    ];

    /**
     * User yang membuat laporan panic.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function logs(): HasMany
{
    return $this->hasMany(PanicLog::class);
}
public function currentAssignment(): HasOne
{
    return $this->hasOne(PanicAssignment::class)
                ->latestOfMany();
}
}