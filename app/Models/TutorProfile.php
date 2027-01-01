<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TutorProfile extends Model
{
    /** Education levels: stored value => English label (translated on screen). */
    public const LEVELS = [
        'primary' => 'Primary school',
        'secondary' => 'Secondary school',
        'high_school' => 'High school',
        'university' => 'University',
    ];

    public const TYPES = [
        'graduate' => 'University graduate',
        'university_student' => 'University student',
    ];

    protected $fillable = [
        'user_id',
        'city_id',
        'tutor_type',
        'bio',
        'university',
        'department',
        'hourly_price',
        'travels_other_cities',
        'home_lessons',
        'cv_path',
        'photo_path',
        'status',
        'rejection_reason',
        'is_active',
        'avg_rating',
        'review_count',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'travels_other_cities' => 'boolean',
            'home_lessons' => 'boolean',
            'is_active' => 'boolean',
            'hourly_price' => 'decimal:2',
            'avg_rating' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'subject_tutor_profile')->withPivot('level');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function contactRequests(): HasMany
    {
        return $this->hasMany(ContactRequest::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /** Verified badge: approved profile, and if a university student, an approved document (FR-04). */
    public function isVerified(): bool
    {
        if ($this->status !== 'approved') {
            return false;
        }

        if ($this->tutor_type === 'university_student') {
            return $this->documents()->where('status', 'approved')->exists();
        }

        return true;
    }

    public function scopeApprovedAndActive($query)
    {
        return $query->where('status', 'approved')->where('is_active', true);
    }
}
