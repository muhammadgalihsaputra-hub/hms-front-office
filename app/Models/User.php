<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'nidn_nim',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function attendances()
    {
        return $this->hasMany(LecturerAttendance::class);
    }

    public function isMaster(): bool
    {
        return $this->role === 'master';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isFrontOffice(): bool
    {
        return $this->role === 'front_office';
    }

    public function canManageUsers(): bool
    {
        return $this->role === 'master';
    }

    public function canManageRooms(): bool
    {
        return in_array($this->role, ['master', 'admin', 'front_office'], true);
    }

    public function canTeachAttendance(): bool
    {
        return in_array($this->role, ['master', 'admin'], true);
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'master' => 'Master (Dosen & Petinggi)',
            'admin' => 'Admin (Staff Poljan)',
            default => 'Front Office (Mahasiswa)',
        };
    }
}