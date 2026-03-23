<?php

declare(strict_types=1);

namespace App\Leads\Actions;

use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Lead\Created as LeadCreated;
use App\Leads\Data\LeadData;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values;
use App\Nodifi\Enum\Values\LoanType;
use App\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CreateLead
{
    public function __invoke(LeadData $leadData): ?Lead
    {
        $group = Group::find($leadData->groupId);

        if (! $group) {
            Log::error('Unable to Create Lead - No Group Found', ['data' => $leadData]);

            return null;
        }

        $owner = $leadData->ownerId ? User::find($leadData->ownerId) : $group->groupAppManagers()->first();

        if (! $owner) {
            Log::error('Unable to Create Lead - No Owner', ['data' => $leadData]);

            return null;
        }

        $application = Application::forceCreate([
            'owner_user_id' => $owner->id,
            'group_id' => $group->id,
        ]);

        $application->update([
            'status' => Values\ApplicationStatus::new(),
            'stage' => Values\ApplicationStage::new(),
        ]);

        $application->lead()->create([
            'application_type' => Values\ApplicationType::consumerIndividual()->value,
            'person_1_first_name' => $leadData->person->firstName,
            'person_1_last_name' => $leadData->person->lastName,
            'person_1_mobile' => Str::of($leadData->person->mobile ?? '')->toMobileNumber()->toString(),
            'person_1_other_phone' => $leadData->person->phone,
            'person_1_email' => $leadData->person->email,
            'person_1_address_1_postcode' => $leadData->address->postcode,
            'person_1_address_1_suburb' => $leadData->address->suburb,
            'person_1_address_1_state' => $leadData->address->state,
            'purchase_1_purchase_price' => $leadData->purchase->amount->toFloat(),
            'purchase_1_make' => $leadData->purchase->make,
            'purchase_1_model' => $leadData->purchase->model,
            'purchase_1_variant' => $leadData->purchase->variant,
            'business_1_name' => $leadData->business?->name,
            'business_1_abn' => $leadData->business?->abn,
            'source' => $leadData->form->toLeadSource(),
            'form' => $leadData->form,
            'notes' => $leadData->notes,
            'finance_for_business_purposes' => (YesNo::fromBooleanValue($leadData->forBusinessUse) ?: YesNo::No)->value,
            'loan_type' => LoanType::assetFinance(),
            'external_id' => $leadData->externalId,
            'utm_content' => $leadData->utm?->content,
            'utm_medium' => $leadData->utm?->medium,
            'utm_campaign' => $leadData->utm?->campaign,
            'utm_term' => $leadData->utm?->term,
            'utm_source' => $leadData->utm?->source,
            'introducer_first_name' => $leadData->introducer?->firstName,
            'introducer_last_name' => $leadData->introducer?->lastName,
            'introducer_email' => $leadData->introducer?->email,
            'introducer_phone' => $leadData->introducer?->phone,
            'introducer_business_name' => $leadData->introducer?->businessName,
            'introducer_business_abn' => $leadData->introducer?->businessAbn,
        ]);

        event(new ApplicationCreated($application));
        event(new LeadCreated($application->lead));

        return $application->lead;
    }
}
