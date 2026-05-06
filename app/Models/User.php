<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Only these fields can be mass-assigned via User::create([...])
    // This prevents mass-assignment vulnerabilities
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    // Never expose these in JSON output
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed', // Laravel 10+ auto-hashes on assignment
    ];

    // Helper: returns true if this user is an admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Helper: returns true if this user is a regular user
    public function isUser(): bool
    {
        return $this->role === 'user';
    }
}