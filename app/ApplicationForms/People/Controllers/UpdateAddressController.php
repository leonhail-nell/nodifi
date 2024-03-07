<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Actions\CreateOrUpdateAddressDetails;
use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class UpdateAddressController extends Controller
{
    #[Operation('Update Address')]
    #[Tag('Application Forms')]
    #[Request(UpdateAddressRequest::class)]
    #[Response(OccupancyData::class)]
    public function __invoke(
        UpdateAddressRequest $request,
        Application $application,
        Person $person,
        Occupancy $occupancy,
        CreateOrUpdateAddressDetails $updateAddress,
    ) {
        $this->authorize('update', $application);

        return response(
            status: HttpResponse::HTTP_OK,
            content: OccupancyData::from($updateAddress(
                $request,
                $application,
                $person,
                $occupancy
            ))
        );
    }
}
