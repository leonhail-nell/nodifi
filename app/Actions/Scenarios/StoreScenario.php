<?php

declare(strict_types=1);

namespace App\Actions\Scenarios;

use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Lead\Created as LeadCreated;
use App\Http\Requests\Pages\Scenarios\StoreScenarioRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Form;
use Illuminate\Support\Str;

class StoreScenario
{
    public function __invoke(StoreScenarioRequest $request): Application
    {
        $application = Application::forceCreate([
            'guid' => Str::orderedUuid()->toString(),
            'owner_user_id' => $request->input('owner'),
            'group_id' => $request->input('group'),
        ]);

        $lead = $application->leads()->forceCreate([
            'form' => Form::scenario(),
            'form_version' => 1,
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'strengths' => $request->input('strengths'),
            'concerns' => $request->input('concerns'),
            'notes' => $request->input('notes'),
            'finance_for_business_purposes' => YesNo::fromBooleanValue($request->isCommercial())->value,
            'financials_available' => $request->isCommercial() ? $request->input('financialsAvailable') : null,
            'business_1_abn_number' => $request->isCommercial() ? $request->input('abn') : null,
            'business_1_gst_registered' => $request->isCommercial() ? YesNo::fromBooleanValue($request->boolean('gst'))->value : null,
        ]);

        event(new ApplicationCreated($application));
        event(new LeadCreated($lead));

        return $application;
    }
}
