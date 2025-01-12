<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\PrivacyPolicyRecipientData;
use App\Models\Application\Application;

final readonly class GetPrivacyPolicyRecipientsController
{
    public function __invoke(
        Application $application,
    ) {
        return PrivacyPolicyRecipientData::collection(
            $application->people->map(PrivacyPolicyRecipientData::fromPerson(...))
        );
    }
}
