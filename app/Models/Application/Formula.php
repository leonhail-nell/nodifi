<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Builder;

class Formula extends Model
{
    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }
}
