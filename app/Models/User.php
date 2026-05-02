<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User model — the portfolio owner.
 * Has many Skills and Certifications.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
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
            'password'          => 'hashed',
        ];
    }

    // ─── Relationships ──────────────────────────────────────────

    /** All skills belonging to this user */
    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    /** All certifications belonging to this user */
    public function certifications()
    {
        return $this->hasMany(Certification::class);
    }
}
