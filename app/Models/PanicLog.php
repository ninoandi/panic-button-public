<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PanicLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'panic_report_id',
        'user_id',
        'action',
        'description',
        'status',
    ];

    public function panicReport(): BelongsTo
    {
        return $this->belongsTo(PanicReport::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}