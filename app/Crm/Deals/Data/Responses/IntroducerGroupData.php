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
        public readonly string $name,
        public readonly string $abn,
        public bool $isAfx,
    ) {}

    public static function fromGroup(Group $introducerGroup, Group $brokerGroup): self
    {
        $organisation = $introducerGroup->introducerOrganisationForBrokerGroup($brokerGroup);

        // A sole trader will use the individual's name instead of an
        // organisation's name.
        $individual = $introducerGroup
            ->introducerIndividualsForBrokerGroup($brokerGroup)
            ->first();

        return new self(
            groupId: $introducerGroup->id,
            organisationId: $organisation?->id ?: '',
            name: $organisation?->display_name ?: $individual?->display_name ?: $introducerGroup->name,
            abn: $organisation?->abn ?: $individual?->abn ?: $introducerGroup->abn ?: '',
            isAfx: false,
        );
    }

    public function afx(): self
    {
        return new self(
            groupId: $this->groupId,
            organisationId: $this->organisationId,
            name: $this->name,
            abn: $this->abn,
            isAfx: true,
        );
    }
}
