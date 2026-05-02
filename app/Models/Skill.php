<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Skill model
 *
 * Represents a technical or professional skill owned by a user.
 * Level is an integer from 1 (beginner) to 5 (expert).
 */
class Skill extends Model
{
    use HasFactory;

    // No updated_at column — only created_at
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'name',
        'level',     // 1 = Beginner, 2 = Elementary, 3 = Intermediate, 4 = Advanced, 5 = Expert
    ];

    protected $casts = [
        'level' => 'integer',
    ];

    // ─── Relationship ───────────────────────────────────────────

    /** The user who owns this skill */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ─── Helpers ────────────────────────────────────────────────

    /**
     * Get a human-readable label for the skill level.
     * e.g. level 4 → "Advanced"
     */
    public function getLevelLabelAttribute(): string
    {
        return match ($this->level) {
            1 => 'Beginner',
            2 => 'Elementary',
            3 => 'Intermediate',
            4 => 'Advanced',
            5 => 'Expert',
            default => 'Unknown',
        };
    }

    /**
     * Get the level as a percentage for progress bars.
     * Level 4 → 80%
     */
    public function getLevelPercentAttribute(): int
    {
        return $this->level * 20; // 1→20%, 2→40%, 3→60%, 4→80%, 5→100%
    }

    /**
     * Get the Tailwind color class based on level.
     */
    public function getLevelColorAttribute(): string
    {
        return match ($this->level) {
            1       => 'bg-slate-400',
            2       => 'bg-blue-400',
            3       => 'bg-yellow-400',
            4       => 'bg-emerald-500',
            5       => 'bg-violet-600',
            default => 'bg-gray-400',
        };
    }

    // ─── Scopes ─────────────────────────────────────────────────

    /** Search skills by name (case-insensitive) */
    public function scopeSearch($query, string $term)
    {
        return $query->where('name', 'like', "%{$term}%");
    }

    /** Order by level descending (highest first) */
    public function scopeTopFirst($query)
    {
        return $query->orderByDesc('level')->orderBy('name');
    }
}
