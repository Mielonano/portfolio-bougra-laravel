<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Certification model
 *
 * Represents a professional certification or course completion
 * owned by a user.
 */
class Certification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',           // e.g. "Google Analytics Certification"
        'organization',    // e.g. "Google"
        'year',            // e.g. 2023
        'credential_url',  // Optional URL to verify the credential
    ];

    protected $casts = [
        'year' => 'integer',
    ];

    // ─── Relationship ───────────────────────────────────────────

    /** The user who owns this certification */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ─── Helpers ────────────────────────────────────────────────

    /** Check if this certification has a verification URL */
    public function hasUrl(): bool
    {
        return !empty($this->credential_url);
    }

    // ─── Scopes ─────────────────────────────────────────────────

    /** Order by year descending (most recent first) */
    public function scopeLatestFirst($query)
    {
        return $query->orderByDesc('year')->orderBy('title');
    }
}
