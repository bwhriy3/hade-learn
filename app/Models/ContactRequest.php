<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ContactRequest extends Model
{
    protected $fillable = [
        'student_id',
        'tutor_profile_id',
        'subject_id',
        'level',
        'message',
        'status',
        'distance_score',
        'budget_score',
        'rating_score',
        'composite_score',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'responded_at' => 'datetime',
            'distance_score' => 'float',
            'budget_score' => 'float',
            'rating_score' => 'float',
            'composite_score' => 'float',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }
}
