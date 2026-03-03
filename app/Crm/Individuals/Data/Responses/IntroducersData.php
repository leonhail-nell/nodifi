<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Crm\Organisations\Data\Responses\OrganisationIntroducerData;
use App\Data\Data;
use App\Models\Crm\Individual;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IntroducersData extends Data
{
    public function __construct(
        public ?OrganisationIntroducerData $soleTraderIntroducerGroup,
        /** @var \App\Crm\Individuals\Data\Responses\IndividualIntroducerData[] */
        public array $introducerUsers,
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            soleTraderIntroducerGroup: $individual->is_sole_trader
                ? OrganisationIntroducerData::fromSoleTrader($individual)
                : null,
            introducerUsers: $individual
                ->introducerUsers
                ->filter(fn (User $user) => $user->defaultGroupOrFail()->introducerOrganisations->isNotEmpty())
                ->sortByDesc->created_at
                ->values()
                ->map(fn ($user) => IndividualIntroducerData::fromUser($user, $individual->owningBrokerGroup))
                ->sortByDesc->isActive
                ->values()
                ->all()
        );
    }
}
