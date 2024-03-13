<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Actions\SaveAddressForBusiness;
use App\ApplicationForms\Actions\SaveBusinessForApplication;
use App\ApplicationForms\Actions\SaveOccupancyForPerson;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateBusinessData;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Requests\AddBusinessToRoleTreeRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class AddBusinessToRoleTreeController extends Controller
{
    public function __construct(
        private SaveBusinessForApplication $saveBusiness,
        private SaveOccupancyForPerson $saveOccupancy,
        private SaveAddressForBusiness $saveAddress,
    ) {
    }

    #[Operation('Add Business to Role Tree')]
    #[Tag('Application Steps')]
    #[Response(NodeData::class, status: HttpResponse::HTTP_CREATED)]
    public function __invoke(
        AddBusinessToRoleTreeRequest $request,
        Application $application,
        Part $part,
    ) {
        $this->authorize('update', $application);

        $part = AddApplicationPart::make($application)
            ->add($this->saveFromRequest(
                business: $request->selectExisting ? Business::findOrFail($request->businessId) : null,
                application: $application,
                request: $request,
            ))
            ->to($part->child)
            ->as(Kinds\Part::from($request->partKindId))
            ->save();

        return NodeData::from($part);
    }

    private function saveFromRequest(
        Application $application,
        AddBusinessToRoleTreeRequest $request,
        Business $business = null,
    ): Business {
        $business = $this->saveBusiness->__invoke(
            $application,
            UpdateBusinessData::from($request),
            $business
        );

        $this->saveAddress->__invoke(
            $business,
            UpdateAddressData::from($request),
            $business->current_address
        );

        return $business;
    }
}
