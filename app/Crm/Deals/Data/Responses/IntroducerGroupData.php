<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Models\Application\Group;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IntroducerGroupData extends Data
{
    public function __construct(
        public readonly string $groupId,
        public readonly string $organisationId,
        public readonly string $individualId,
        public readonly string $name,
        public readonly string $abn,
    ) {}

    public static function fromGroup(Group $introducerGroup, Group $brokerGroup): self
    {
        $organisation = $introducerGroup
            ->introducerOrganisations
            ->first(fn ($organisation) => $organisation->owning_broker_group_id === $brokerGroup->id);

        $individual = $introducerGroup
            ->users
            ->flatMap->individuals
            ->first(fn ($individual) => $individual->owning_broker_group_id === $brokerGroup->id);

        return new self(
            groupId: $introducerGroup->id,
            organisationId: $organisation?->id ?: '',
            individualId: $individual?->id ?: '',
            name: $organisation?->display_name ?: $individual?->display_name ?: $introducerGroup->name,
            abn: $organisation?->abn ?: $individual?->abn ?: $introducerGroup->abn ?: '',
        );
    }
}
