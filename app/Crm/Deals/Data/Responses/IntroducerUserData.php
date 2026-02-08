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
        public readonly string $id,
        public readonly string $name,
        public readonly string $email,
    ) {}

    public static function fromUser(User $user, Group $brokerGroup): self
    {
        return new self(
            id: $user->id,
            name: ($user->individual?->owning_broker_group_id === $brokerGroup->id
                ? $user->individual->display_name
                : $user->name) ?: '',
            email: $user->userSetting?->introducer_email ?: $user->email,
        );
    }
}
