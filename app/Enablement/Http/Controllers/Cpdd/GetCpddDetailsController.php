<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Cpdd;

use App\Enablement\Data\Responses\CpddDetailsData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;

class GetCpddDetailsController
{
    #[Attributes\Operation(
        name: 'Get CPDD Details',
        description: 'Retrieve CPDD Details for Consumer Application'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(CpddDetailsData::class)]
    public function __invoke(Application $application)
    {
        abort_unless(
            $application->requiresCpdd(),
            Response::HTTP_FORBIDDEN,
            'Application does not require a credit proposal disclosure document.'
        );

        if (! $application->creditProposalDisclosure) {
            $application->creditProposalDisclosure()->create();
        }

        return CpddDetailsData::fromApplication($application);
    }
}
