<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\SendPrivacyPolicyAndCreditGuide;
use App\Enablement\Data\Responses\PrivacyAndCreditGuideData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes;

class SendPrivacyPolicyController
{
    #[Attributes\Operation('Send Privacy Policy and Credit Guide to Person')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(PrivacyAndCreditGuideData::class)]
    public function __invoke(
        Application $application,
        Person $person,
        SendPrivacyPolicyAndCreditGuide $sendPrivacyPolicyAndCreditGuide,
    ) {
        return PrivacyAndCreditGuideData::fromPrivacyDisclosure(
            $sendPrivacyPolicyAndCreditGuide($application, $person)
        );
    }
}
