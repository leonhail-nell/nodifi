<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Actions\SaveAddressForOccupancy;
use App\ApplicationForms\Actions\SaveOccupancyForPerson;
use App\ApplicationForms\Actions\SavePersonForApplication;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Requests\AddPersonToRoleTreeRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class AddPersonToRoleTreeController extends Controller
{
    public function __construct(
        private SavePersonForApplication $savePerson,
        private SaveOccupancyForPerson $saveOccupancy,
        private SaveAddressForOccupancy $saveAddress,
    ) {
    }

    #[Operation('Add Person to Role Tree')]
    #[Tag('Application Steps')]
    #[Response(NodeData::class, status: HttpResponse::HTTP_CREATED)]
    public function __invoke(
        AddPersonToRoleTreeRequest $request,
        Application $application,
        Part $part,
    ) {
        $this->authorize('update', $application);

        $part = AddApplicationPart::make($application)
            ->add($this->saveFromRequest(
                person: $request->selectExisting ? Person::findOrFail($request->personId) : null,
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
        AddPersonToRoleTreeRequest $request,
        Person $person = null,
    ): Person {
        $person = $this->savePerson->__invoke(
            $application,
            UpdatePersonData::from($request),
            $person
        );

        $occupancy = $this->saveOccupancy->__invoke(
            occupancy: $person->occupancies->first->isCurrent(),
            application: $application,
            person: $person,
            occupancyData: UpdateOccupancyData::defaultOptional([
                'occupancy_situation' => OccupancySituation::current(),
            ])
        );

        $this->saveAddress->__invoke(
            $occupancy,
            UpdateAddressData::from($request),
        );

        return $person;
    }
}
