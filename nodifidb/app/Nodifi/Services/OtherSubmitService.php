<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class OtherSubmitService extends Service
{
    protected $name = 'other-submit';
    protected $allowedActions = ['update'];
    protected ?Application $application;

    protected function runService()
    {
        $this->initialise();
    
        // Use forceFill to modify the attributes that are not fillable without saving.
        $this->application->forceFill([
            'status' => ApplicationStatus::submitted(),
            'stage'  => ApplicationStage::submittedToLender(),
            'submitted_to_lender_date' => now(),
        ]);
            'target' => ApplicationTarget::other(),

        $this->application->loan()->update([
            'other_lender_name' => $this->data('data.name'),
            'actual_lender_reference' => $this->data('data.reference'),
        ]);

        $this->application->save();
    }

    private function initialise(): void
    {
        Validator::make($this->data('data'), [
            'application' => [
                'required',
                Rule::exists('applications', 'guid'),
            ],
            'name' => [
                'required',
            ],
            'reference' => [
                'sometimes',
                'nullable',
            ],
        ])->after(function ($validator) {
            $this->application = Resources::getModel('applications')->firstWhere('guid', $this->data('data.application'));

            if ($this->application && optional($this->application->target)->isAssister()) {
                $validator->errors()->add('application', "Can not change target from 'Assister' to 'Other'");
            }
        })->validate();

        abort_unless(
            $this->application->accessible('update'),
            Response::HTTP_FORBIDDEN,
            'Forbidden Access. You cannot submit this application. You do not own nor have access to this application.'
        );
    }
}
