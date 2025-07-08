<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\SendPrivacyPolicyAndCreditGuide;
use App\Enablement\Data\Responses\PrivacyAndCreditGuideData;
use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Models\Application\Person;
use RuntimeException;

final readonly class SendPrivacyPolicyController
{
    public function __invoke(
        Application $application,
        Person $person,
        SendPrivacyPolicyAndCreditGuide $sendPrivacyPolicyAndCreditGuide,
    ) {
        throw_if(
            $application->application_form_type === ApplicationFormType::Commercial,
            new RuntimeException('Cannot send privacy policy on commercial applications.')
        );

        return PrivacyAndCreditGuideData::fromPrivacyDisclosure(
            $sendPrivacyPolicyAndCreditGuide($application, $person)
        );
    }
}
