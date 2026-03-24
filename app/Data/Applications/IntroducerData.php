<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Enums\Applications\IntroducerType;
use App\Models\Application\Group;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IntroducerData extends Data
{
    public function __construct(
        public IntroducerType $type,
        public string $name,
        public string $phone,
        public string $email,
        public ?string $crmId,
        public ?string $address = null,
        public ?float $partnerSplit = null,
    ) {}

    public static function fromIntroducerAndOwningBrokerGroup(User $introducer, Group $owningBrokerGroup): self
    {
        return new self(
            type: IntroducerType::Introducer,
            name: $introducer->name ?: '',
            phone: $introducer->userSetting?->introducer_phone?->formatted() ?: $introducer->phone ?: '',
            email: $introducer->userSetting?->introducer_email ?: $introducer->email ?: '',
            crmId: $introducer->individuals()
                ->where('owning_broker_group_id', $owningBrokerGroup->id)
                ->first()
                ?->id,
        );
    }

    public static function fromIntroducerSupportAndOwningBrokerGroup(User $introducerSupport, Group $owningBrokerGroup): self
    {
        return new self(
            type: IntroducerType::IntroducerSupport,
            name: $introducerSupport->name ?: '',
            phone: $introducerSupport->userSetting?->introducer_phone?->formatted() ?: $introducerSupport->phone ?: '',
            email: $introducerSupport->userSetting?->introducer_email ?: $introducerSupport->email ?: '',
            crmId: $introducerSupport->individuals()
                ->where('owning_broker_group_id', $owningBrokerGroup->id)
                ->first()
                ?->id,
        );
    }

    public static function fromGroupsAndSplit(Group $referringGroup, Group $owningBrokerGroup, float $partnerSplit): self
    {
        return new self(
            type: IntroducerType::Organisation,
            name: $referringGroup->name ?: '',
            phone: $referringGroup->phone ?: '',
            email: $referringGroup->email ?: '',
            address: $referringGroup->full_address ?: '',
            crmId: $referringGroup->introducerOrganisations()
                ->where('owning_broker_group_id', $owningBrokerGroup->id)
                ->first()
                ?->id,
            partnerSplit: $referringGroup->usesAfx() ? $partnerSplit : null,
        );
    }
}
