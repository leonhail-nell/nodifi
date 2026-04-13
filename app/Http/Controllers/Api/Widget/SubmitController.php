<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Widget;

use App\Actions\Quotes\ConvertToApplication;
use App\Actions\Widget\UpdateLeadFromTarget;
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
        UpdateLeadFromTarget $updateLeadFromTarget,
    ) {
        $application = $convertToApplication(
            $request->quoteSetting(),
            $request->input('selected_lender_name')
        );

        $application->owner()->associate($secrets->user());
        $application->users()->save($secrets->user());
        $application->group()->associate($secrets->group());
        $lead = $application->leads()->create([
            'application_type' => ApplicationType::consumerIndividual()->value,
            'loan_type' => LoanType::assetFinance()->value,
            'form' => Form::nodifiCx()->value,
            'finance_for_business_purposes' => $application->loan->finance_for_business_purposes,
            'person_1_first_name' => $request->input('first_name'),
            'person_1_last_name' => $request->input('last_name'),
            'person_1_email' => $request->input('email'),
            'person_1_mobile' => $request->input('mobile_number'),
            'name' => sprintf(
                'Lead Created From %s',
                Form::nodifiCx()->value
            ),
        ]);
        $application->save();

        $updateLeadFromTarget($lead, $secrets->settings()->target);
    }
}
