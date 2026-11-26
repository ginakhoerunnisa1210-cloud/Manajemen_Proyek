<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Role helpers (Tahap 8)
    public function isOwner(): bool { return $this->role === 'owner'; }
    public function isProjectManager(): bool { return $this->role === 'project_manager'; }
    public function isAdmin(): bool { return $this->role === 'admin'; }

    public function proyeks()
    {
        return $this->hasMany(Proyek::class, 'project_manager_id');
    }

    public function proyekSebagaiAdmin()
    {
        return $this->belongsToMany(Proyek::class, 'proyek_admin');
    }
}
