<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\ChangeApplicationType;
use App\Enablement\Http\Requests\ChangeApplicationTypeRequest;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ChangeApplicationTypeController extends Controller
{
    #[Attributes\Operation('Change Application Type')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Request(ChangeApplicationTypeRequest::class)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        ChangeApplicationTypeRequest $request,
        Application $application,
        ChangeApplicationType $changeApplicationType,
    ) {
        Gate::denyIf($application->isClosed());

        $primaryPerson = $application->people->find($request->input('primaryPerson'));
        $secondaryPerson = $application->people->find($request->input('secondaryPerson'));

        $changeApplicationType(
            application: $application,
            toType: ApplicantType::tryFrom($request->input('type')),
            isForBusinessUse: $request->boolean('isForBusinessUse'),
            loanType: LoanType::from($request->input('loanType')),
            primaryPerson: $primaryPerson instanceof Person ? $primaryPerson : null,
            secondaryPerson: $secondaryPerson instanceof Person ? $secondaryPerson : null,
            secondaryPersonRole: Kinds\Part::tryFrom($request->input('secondaryPersonRole')),
        );

        return response()->noContent();
    }
}
