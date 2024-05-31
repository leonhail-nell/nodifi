<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\ApplicationForms\Incomes\Data\Responses\ApplicantData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetApplicantController
{
    #[Operation('Get Applicants with Incomes')]
    #[Tag(ApiGroup::Incomes->value)]
    #[Response(ApplicantData::class, isCollection: true)]
    public function __invoke(
        Application $application,
    ) {
        return $application
            ->loan
            ->childParts
            ->filter->isPeople()
            ->values()
            ->map(ApplicantData::fromPersonPart(...));
    }
}
