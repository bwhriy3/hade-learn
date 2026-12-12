<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchingModelWeight extends Model
{
    protected $fillable = [
        'intercept',
        'weight_distance',
        'weight_budget',
        'weight_rating',
        'training_samples',
        'training_accuracy',
    ];

    protected function casts(): array
    {
        return [
            'intercept' => 'float',
            'weight_distance' => 'float',
            'weight_budget' => 'float',
            'weight_rating' => 'float',
            'training_accuracy' => 'float',
        ];
    }

    public static function current(): self
    {
        return static::query()->latest('id')->first() ?? static::create([]);
    }
}
