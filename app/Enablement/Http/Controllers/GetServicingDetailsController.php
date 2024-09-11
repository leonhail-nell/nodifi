<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\ServicingDetailsData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use Illuminate\Http\Request;

class GetServicingDetailsController
{
    #[Attributes\Operation(
        name: 'Get Servicing Details',
        description: 'Retrieve data to display servicing details.'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(ServicingDetailsData::class)]
    public function __invoke(
        Request $request,
        Application $application,
    ): ServicingDetailsData {
        return ServicingDetailsData::fromApplication(
            $application
        );
    }
}
