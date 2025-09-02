<?php

declare(strict_types=1);

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ApplicationUser extends Pivot
{
    public $timestamps = true;

    protected $casts = [
        'fact_find_enabled' => 'boolean',
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }
}
