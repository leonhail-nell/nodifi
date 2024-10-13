<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Cpdd;

use App\Enablement\Http\Requests\Cpdd\UpdateCpddDetailsRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;

class UpdateCpddDetailsController
{
    #[Attributes\Operation(
        name: 'Update CPDD Details',
        description: 'Update CPDD Details for Consumer Application'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(Application $application, UpdateCpddDetailsRequest $request)
    {
        abort_unless(
            $application->requiresCpdd(),
            Response::HTTP_FORBIDDEN,
            'Application does not require a credit proposal disclosure document.'
        );

        $application->creditProposalDisclosure
            ? $application->creditProposalDisclosure->update([
                'tmd_client_recommendation_reason' => $request->input('recommendationReason'),
            ])
            : $application->creditProposalDisclosure()->create([
                'tmd_client_recommendation_reason' => $request->input('recommendationReason'),
            ]);

        return response()->noContent();
    }
}
