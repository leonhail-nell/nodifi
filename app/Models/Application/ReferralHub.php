<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Enums\ReferralHubs\ReferralHubAvailability;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReferralHub extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    protected $casts = [
        'availability' => ReferralHubAvailability::class,
        'loan_types' => AsEnumCollection::class.':'.ReferralHubLoanType::class,
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    protected function logoPath(): Attribute
    {
        return Attribute::make(
            get: fn (?string $logoPath) => filled($logoPath) ? $logoPath : $this->group->logoPath()
        );
    }

    public function scopeHasOpenAvailability(Builder $query): void
    {
        $query->where('availability', ReferralHubAvailability::Open);
    }
}
