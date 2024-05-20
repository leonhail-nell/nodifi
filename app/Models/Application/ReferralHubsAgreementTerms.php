<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReferralHubsAgreementTerms extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    public function scopeAvailable(Builder $query): void
    {
        $query->where('available', true);
    }

    public function scopeMostRecent(Builder $query): void
    {
        $query
            ->latest()
            ->available()
            ->limit(1);
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(ReferralHubsAgreements::class);
    }
}
