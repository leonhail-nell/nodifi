<?php

declare(strict_types=1);

namespace App\Actions\TickFlick;

use App\Events\Application\Created;
use App\Events\Lead\Created as LeadCreated;
use App\Http\Requests\Pages\CreateTickFlickRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Form;

class CreateTickFlick
{
    public function __invoke(CreateTickFlickRequest $request)
    {
        /** @var \App\Models\Application\Application */
        $application = Application::forceCreate([
            'group_id' => $request->input('group_id'),
            'owner_user_id' => $request->input('owner_user_id'),
        ]);

        /** @var \App\Models\Application\Lead */
        $lead = $application->leads()->forceCreate([
            'application_id' => $application->id,
            'application_type' => $request->input('application_type'),
            'loan_type' => $request->input('loan_type'),
            'form' => Form::tickNFlick(),
            'form_version' => 1,
            'finance_for_business_purposes' => $request->input('finance_for_business_purposes'),
            'person_1_first_name' => $request->input('person_1_first_name'),
            'person_1_last_name' => $request->input('person_1_last_name'),
            'person_1_email' => $request->input('person_1_email'),
            'person_1_mobile' => $request->input('person_1_mobile'),
            'person_1_other_phone' => $request->input('person_1_other_phone'),
            'notes' => $request->input('notes'),
        ]);

        event(new Created($application));
        event(new LeadCreated($lead));
    }
}
