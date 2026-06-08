<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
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
            'is_active' => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function dashboardRoute(): string
    {
        return match($this->role) {
            'super_admin'       => '/dashboard/super-admin',
            'admin_apotek'      => '/dashboard/apotek',
            'apoteker'          => '/dashboard/apoteker',
            'manager_apotek'    => '/dashboard/manager',
            'kasir'             => '/dashboard/kasir',
            'admin_klinik'      => '/dashboard/klinik',
            'dokter'            => '/dashboard/dokter',
            'petugas_klinik'    => '/dashboard/petugas',
            'epidemiolog'       => '/dashboard/epidemiolog',
            'petugas_lapangan'  => '/dashboard/lapangan',
            default             => '/dashboard',
        };
    }
}
