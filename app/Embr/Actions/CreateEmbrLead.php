<?php

declare(strict_types=1);

namespace App\Embr\Actions;

use App\Embr\Data\LeadData;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Models\Model;
use App\Nodifi\Enum\Values;
use Illuminate\Support\Str;

class CreateEmbrLead
{
    public function __invoke(LeadData $data): Lead
    {
        // We create the application without events, otherwise the status and stage are overridden
        $application = Model::withoutEvents(fn () => Application::forceCreate([
            // Because we create without events, we need to explicitly set the GUID.
            // Failing to do so triggers SF to try and create another application.
            'guid' => Str::uuid(),
            'owner_user_id' => $data->owner->id,
            'group_id' => $data->group->id,
            'status' => Values\ApplicationStatus::draft(),
            'stage' => Values\ApplicationStage::new(),
        ]));

        return $application->lead()->create([
            'application_type' => Values\ApplicationType::consumerIndividual()->value,
            'loan_type' => $data->type,
            'person_1_first_name' => $data->firstName,
            'person_1_last_name' => $data->lastName,
            'person_1_mobile' => Str::of($data->mobile)->toMobileNumber()->toString(),
            'person_1_email' => $data->email,
            'person_1_address_1_suburb' => $data->suburb,
            'person_1_address_1_state' => $data->state,
            'person_1_address_1_postcode' => $data->postcode,
            'purchase_1_purchase_price' => $data->amount->toFloat(),
            'purchase_1_make' => $data->purchase->make,
            'purchase_1_model' => $data->purchase->model,
            'purchase_1_variant' => $data->purchase->variant,
            'form' => Values\Form::embr(),
            'notes' => $data->notes,
        ]);
    }
}
