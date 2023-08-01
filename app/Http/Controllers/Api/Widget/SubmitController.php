<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Widget;

use App\Actions\Applications\InviteApplicant;
use App\Actions\Quotes\ConvertToApplication;
use App\Enums\Widget\Target;
use App\Events\Lead\Created;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Widget\SubmitRequest;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Widget\Secrets;

class SubmitController extends Controller
{
    public function __invoke(
        SubmitRequest $request,
        Secrets $secrets,
        ConvertToApplication $convertToApplication,
        InviteApplicant $inviteApplicant
    ) {
        $application = $convertToApplication(
            $request->quoteSetting(),
            $request->selected_lender_name
        );

        $application->owner()->associate($secrets->user());
        $application->users()->save($secrets->user());
        $application->group()->associate($secrets->group());
        $application->leads()->create([
            'application_type' => ApplicationType::consumerIndividual()->value,
            'loan_type' => LoanType::assetFinance()->value,
            'form' => Form::myLeadGeneratorAssetFinance()->value,
            'finance_for_business_purposes' => $application->loan->finance_for_business_purposes,
            'expanded' => 1,
            'person_1_first_name' => $request->first_name,
            'person_1_last_name' => $request->last_name,
            'person_1_email' => $request->email,
            'person_1_mobile' => $request->mobile_number,
            'name' => sprintf(
                'Lead Created From %s',
                config('widget.name')
            ),
        ]);
        $application->save();

        match ($secrets->settings()->target) {
            Target::Invite => $inviteApplicant($application, $request->email),
            default => Created::dispatch($application->leads->first()),
        };
    }
}
