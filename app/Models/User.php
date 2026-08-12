<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'phone', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

   public function panicLogs(): HasMany
{
    return $this->hasMany(PanicLog::class);
}

public function maintenanceLogs(): HasMany
{
    return $this->hasMany(MaintenanceLog::class);
}

public function activityLogs(): HasMany
{
    return $this->hasMany(ActivityLog::class);
}
public function assignments()
{
    return $this->hasMany(
        PanicAssignment::class,
        'petugas_id'
    );
}
public function assignedPanicReports()
{
    return $this->hasMany(
        PanicAssignment::class,
        'assigned_by'
    );
}
public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function isPetugas(): bool
{
    return $this->role === 'petugas';
}

public function isUser(): bool
{
    return $this->role === 'user';
}

public function panicReports()
{
    return $this->hasMany(PanicReport::class);
}
}
