<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\ChangeApplicationType;
use App\Enablement\Http\Requests\ChangeApplicationTypeRequest;
use App\Enums\Applications\ApplicationFormType;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ChangeApplicationTypeController extends Controller
{
    public function __invoke(
        ChangeApplicationTypeRequest $request,
        Application $application,
        ChangeApplicationType $changeApplicationType,
    ) {
        Gate::denyIf($application->isClosed());

        DB::transaction(fn () => $changeApplicationType(
            application: $application,
            type: $request->enum('type', ApplicationFormType::class),
            isForBusinessUse: $request->boolean('isForBusinessUse'),
            loanType: LoanType::from($request->input('loanType')),
            primaryPerson: $application->people()->find($request->input('primaryPerson')),
            secondaryPerson: $application->people()->find($request->input('secondaryPerson')),
            secondaryPersonRole: Kinds\Part::tryFrom($request->input('secondaryPersonRole')),
        ));

        return response()->noContent();
    }
}
