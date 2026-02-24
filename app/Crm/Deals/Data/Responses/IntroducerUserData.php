<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Models\Application\Group;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IntroducerUserData extends Data
{
    public function __construct(
        public string $userId,
        public string $individualId,
        public string $name,
        public string $email,
        public bool $isIntroducer,
        public bool $isIntroducerSupport,
    ) {}

    public static function fromUser(User $user, Group $brokerGroup): self
    {
        $individual = $user->introducerIndividualForBrokerGroup($brokerGroup);

        return new self(
            userId: $user->id,
            individualId: $individual?->id ?: '',
            name: $individual?->display_name
                ?: $user->name
                ?: '',
            email: $user->userSetting?->introducer_email
                ?: $individual?->email
                ?: $user->email,
            isIntroducer: (bool) $user->userSetting?->introducer,
            isIntroducerSupport: (bool) $user->userSetting?->introducer_support,
        );
    }
}
