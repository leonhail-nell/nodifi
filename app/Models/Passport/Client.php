<?php

declare(strict_types=1);

namespace App\Models\Passport;

use App\Models\Application\Group;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Laravel\Passport\Client as PassportClient;

/**
 * @property array|null $scopes
 */
class Client extends PassportClient
{
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Group, $this>
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class);
    }

    protected function scopes(): Attribute
    {
        return Attribute::get(fn ($value) => $this->fromJson($value) ?: null);
    }
}
