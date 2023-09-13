<?php

declare(strict_types=1);

namespace App\Actions\Scenarios;

use App\Exceptions\ScenarioException;
use App\Http\Requests\Pages\Scenarios\ConvertToApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Services\LeadExpandService;

class ConvertToApplication
{
    public function __invoke(ConvertToApplicationRequest $request, Application $scenario): Application
    {
        throw_if(
            $scenario->leads->isEmpty(),
            ScenarioException::hasNoLead($scenario)
        );

        $scenario->leads->first()->update([
            'person_1_first_name' => $request->string('first_name')->toString(),
            'person_1_last_name' => $request->string('last_name')->toString(),
            'person_1_mobile' => $request->string('mobile')->toString(),
            'person_1_email' => $request->string('email')->toString(),
            'person_1_part' => Part::tryFrom($request->string('person_part_kind'))?->value,
            'application_type' => ApplicationType::tryFrom($request->string('application_type'))?->value,
            'loan_type' => LoanType::assetFinance(),
        ]);

        (new LeadExpandService(
            data: $scenario,
            isQueryService: false,
        ))->expandTo($scenario->leads->first());

        return $scenario->refresh();
    }
}
