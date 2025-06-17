<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Enums;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Platform extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $connection = 'app';

    protected $guarded = [];

    protected $casts = [
        'id' => 'string',
    ];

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

    public function isNodifi(): bool
    {
        return $this->id === Enums\Platform::Nodifi->id();
    }
}
