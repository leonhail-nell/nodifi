<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

/**
 * By default, the feature is `null` meaning that it will be coalesced to a `false` value and thus turned off.
 *
 * When setting the ENV var to `true` this will turn it on for everyone regardless of existing settings stored in the DB
 * When setting the ENV var to `false` this will turn it off for everyone regardless of existing settings stored in the DB
 * Unsetting the EVN var will mean that it will use the stored value for the User
 *
 * With the `array` `PENNANT_STORE` set this will just use the config option, but in the case of the
 * `database` driver there could be stored values in the database.
 */
class CommercialScenarios2025
{
    public function before(User $user): ?bool
    {
        return config('features.commercial_scenarios_2025.enabled');
    }

    public function resolve(User $user): bool
    {
        return config('features.commercial_scenarios_2025.enabled') ?: false;
    }
}
