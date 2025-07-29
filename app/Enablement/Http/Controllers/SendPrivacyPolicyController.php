<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\SendPrivacyPolicyAndCreditGuide;
use App\Enablement\Data\Responses\PrivacyAndCreditGuideData;
use App\Models\Application\Application;
use App\Models\Application\Person;

final readonly class SendPrivacyPolicyController
{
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
