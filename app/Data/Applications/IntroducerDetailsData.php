<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Enums\Leads\Source;
use App\Models\Application\Application;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IntroducerDetailsData extends Data
{
    public function __construct(
        public ?IntroducerData $introducer = null,
        public ?IntroducerData $introducerSupport = null,
        public ?IntroducerData $organisation = null,
        public bool $isClosedWon = false,
        public bool $isFromAfx = false,
        public ?Source $leadSource = null,
    ) {}

    public static function tryFromApplication(Application $application): ?self
    {
        if (! $application->groupOrFail()->can_access_new_crm || is_null($owningBrokerGroup = $application->group)) {
            return null;
        }

        $referrer = $application->referredBy;
        $leadSource = $application->lead?->source;
        $isClosedWon = $application->status?->isClosedWon() ?? false;
        $isFromAfx = $referrer?->defaultGroup?->usesAfx() ?? false;

        if (is_null($referrer)) {
            return new self(
                isClosedWon: $isClosedWon,
                isFromAfx: $isFromAfx,
                leadSource: $leadSource,
            );
        }

        return new self(
            introducer: IntroducerData::fromIntroducerAndOwningBrokerGroup($referrer, $owningBrokerGroup),
            introducerSupport: filled($application->referredBySupport) ? IntroducerData::fromIntroducerSupportAndOwningBrokerGroup($application->referredBySupport, $owningBrokerGroup) : null,
            organisation: IntroducerData::fromGroupsAndSplit($referrer->defaultGroupOrFail(), $owningBrokerGroup, $application->actual_partner_split),
            isClosedWon: $isClosedWon,
            isFromAfx: $isFromAfx,
            leadSource: $leadSource,
        );
    }
}
