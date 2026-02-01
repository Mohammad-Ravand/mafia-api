<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'firstname',
        'lastname',
        'mobile',
        'password',
        'active',
        'image',
        'is_superadmin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'active' => 'boolean',
        'is_superadmin' => 'boolean',
        'password' => 'hashed',
    ];

    /**
     * Check if the admin is a superadmin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->is_superadmin === true;
    }
}
