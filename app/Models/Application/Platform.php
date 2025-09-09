<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Enums;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read \App\Enums\Platform $type
 */
class Platform extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    protected $casts = [
        'id' => 'string',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\PlatformDomain, $this>
     */
    public function domains(): HasMany
    {
        return $this->hasMany(PlatformDomain::class);
    }

    public function isAfx(): bool
    {
        return $this->id === Enums\Platform::Afx->id();
    }

    public function isIntroducer(): bool
    {
        return $this->id === Enums\Platform::IntroducerPortal->id();
    }

    public function isCustomerPortal(): bool
    {
        return $this->id === Enums\Platform::CustomerPortal->id();
    }

    public function isNodifi(): bool
    {
        return $this->id === Enums\Platform::Nodifi->id();
    }

    protected function type(): Attribute
    {
        return Attribute::get(fn () => Enums\Platform::fromModel($this));
    }
}
