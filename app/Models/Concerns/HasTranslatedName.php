<?php

namespace App\Models\Concerns;

use Collator;
use Illuminate\Support\Collection;

/**
 * Cities and subjects are stored in English. The label is their name in the current
 * language; a name without a translation (e.g. a city added later) is shown as stored.
 */
trait HasTranslatedName
{
    public function getLabelAttribute(): string
    {
        return __($this->name);
    }

    /** Active rows, sorted alphabetically in the current language. */
    public static function options(): Collection
    {
        $collator = new Collator(app()->getLocale());

        return static::where('is_active', true)->get()
            ->sort(fn ($a, $b) => $collator->compare($a->label, $b->label))
            ->values();
    }
}
