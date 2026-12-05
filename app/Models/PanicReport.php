<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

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

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'reported_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}