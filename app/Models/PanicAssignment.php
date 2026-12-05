<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PanicAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'panic_report_id',
        'petugas_id',
        'assigned_by',
        'status',
        'notes',
        'assigned_at',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Panic yang ditangani.
     */
    public function panicReport(): BelongsTo
    {
        return $this->belongsTo(PanicReport::class);
    }

    /**
     * Petugas yang menerima tugas.
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /**
     * Admin yang melakukan assignment.
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}