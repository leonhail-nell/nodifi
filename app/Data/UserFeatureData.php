<?php

declare(strict_types=1);

namespace App\Data;

use App\Features\Application;
use App\Features\ApplicationForms;
use App\Features\Equifax;
use App\Features\Integration;
use App\Features\InternalUser;
use App\Features\Quote;
use App\Features\Scenario;
use App\Features\TickNFlick;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class UserFeatureData
{
    public function __construct(
        public bool $applications,
        public bool $tickAndFlicks,
        public bool $quotes,
        public bool $scenarios,
        public bool $applicationForms,
        public bool $equifax,
        public bool $integrations,
        public bool $internalUserFeatures,
    ) {
    }

    public static function fromUser(User $user): self
    {
        return new static(
            applications: $user->features()->active(Application::class),
            tickAndFlicks: $user->features()->active(TickNFlick::class),
            quotes: $user->features()->active(Quote::class),
            scenarios: $user->features()->active(Scenario::class),
            applicationForms: $user->features()->active(ApplicationForms::class),
            equifax: $user->features()->active(Equifax::class),
            integrations: $user->features()->active(Integration::class),
            internalUserFeatures: $user->features()->active(InternalUser::class),
        );
    }
}
