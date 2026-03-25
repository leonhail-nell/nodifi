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
        public ?string $id,
        public IntroducerType $type,
        public string $name,
        public string $phone,
        public string $email,
        public ?string $crmId,
        public ?string $address = null,
        public ?float $partnerSplit = null,
        public ?string $abn = null,
    ) {}

    public static function fromIntroducerAndOwningBrokerGroup(User $introducer, Group $owningBrokerGroup): self
    {
        $crmIndividual = $introducer->introducerIndividualForBrokerGroup($owningBrokerGroup);

        return new self(
            id: $introducer->id,
            type: IntroducerType::Introducer,
            name: $introducer->name ?: '',
            phone: $introducer->userSetting?->introducer_phone?->value() ?: $introducer->phone ?: $crmIndividual?->phone?->value() ?: '',
            email: $introducer->userSetting?->introducer_email ?: $introducer->email ?: $crmIndividual?->email ?: '',
            crmId: $introducer->individuals()
                ->where('owning_broker_group_id', $owningBrokerGroup->id)
                ->first()
                ?->id,
        );
    }

    public static function fromIntroducerSupportAndOwningBrokerGroup(User $introducerSupport, Group $owningBrokerGroup): self
    {
        return new self(
            id: $introducerSupport->id,
            type: IntroducerType::IntroducerSupport,
            name: $introducerSupport->name ?: '',
            phone: $introducerSupport->userSetting?->introducer_phone?->value() ?: $introducerSupport->phone ?: '',
            email: $introducerSupport->userSetting?->introducer_email ?: $introducerSupport->email ?: '',
            crmId: $introducerSupport->individuals()
                ->where('owning_broker_group_id', $owningBrokerGroup->id)
                ->first()
                ?->id,
        );
    }

    public static function fromGroupsAndSplit(Group $referringGroup, Group $owningBrokerGroup, float $partnerSplit): self
    {
        $crmOrganisation = $referringGroup->introducerOrganisationForBrokerGroup($owningBrokerGroup);

        return new self(
            id: $referringGroup->id,
            type: IntroducerType::Organisation,
            name: $referringGroup->name ?: '',
            phone: $referringGroup->phone ?: $crmOrganisation?->phone?->value() ?: '',
            email: $referringGroup->email ?: '',
            address: $referringGroup->full_address ?: $crmOrganisation?->primaryBusinessLocation?->fullAddress() ?: null,
            crmId: $crmOrganisation?->id,
            partnerSplit: $referringGroup->usesAfx() ? $partnerSplit : null,
            abn: $crmOrganisation?->abn ?: $referringGroup->abn ?: '',
        );
    }
}
