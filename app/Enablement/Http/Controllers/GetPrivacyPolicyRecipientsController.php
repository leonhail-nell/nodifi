<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\PrivacyPolicyRecipientData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;

final readonly class GetPrivacyPolicyRecipientsController
{
    #[Attributes\Operation('Get Available Recipients for Privacy Policy')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(PrivacyPolicyRecipientData::class, isCollection: true)]
    public function __invoke(
        Application $application,
    ) {
        return PrivacyPolicyRecipientData::collection(
            $application->people->map(PrivacyPolicyRecipientData::fromPerson(...))
        );
    }
}
