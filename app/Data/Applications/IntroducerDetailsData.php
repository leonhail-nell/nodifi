<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Models\Application\Application;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IntroducerDetailsData extends Data
{
    public function __construct(
        public ?IntroducerData $introducer = null,
        public ?IntroducerData $introducerSupport = null,
        public ?IntroducerData $organisation = null,
    ) {}

    public static function tryFromApplication(Application $application): ?self
    {
        if (! $application->groupOrFail()->can_access_new_crm || is_null($referrer = $application->referredBy) || is_null($owningBrokerGroup = $application->group)) {
            return null;
        }

        return new self(
            introducer: IntroducerData::fromIntroducerAndOwningBrokerGroup($referrer, $owningBrokerGroup),
            introducerSupport: filled($application->referredBySupport) ? IntroducerData::fromIntroducerSupportAndOwningBrokerGroup($application->referredBySupport, $owningBrokerGroup) : null,
            organisation: IntroducerData::fromGroupsAndSplit($referrer->defaultGroupOrFail(), $owningBrokerGroup, $application->actual_partner_split)
        );
    }
}
