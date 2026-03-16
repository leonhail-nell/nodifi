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

    /**
     * Determine whether the client has the given scope.
     *
     * Overrides the Passport base implementation to use the scopes accessor
     * result rather than the raw attribute, keeping the isset guard and the
     * scope check consistent. The accessor normalises empty arrays/strings to
     * null (no restriction), so we check for null here rather than using
     * isset() against the raw DB value.
     */
    public function hasScope(string $scope): bool
    {
        $scopes = $this->scopes;

        return $scopes === null || $this->scopeExistsIn($scope, $scopes);
    }

    /**
     * Normalise null, empty string, and empty array all to null, which means
     * "no scope restriction". A non-empty array is an explicit allow-list.
     */
    protected function scopes(): Attribute
    {
        return Attribute::get(fn ($value) => $this->fromJson($value) ?: null);
    }
}
