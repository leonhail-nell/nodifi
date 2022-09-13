<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Service;
use Illuminate\Support\Facades\Validator;

class OtherSubmitService extends Service
{
    protected $name = 'other-submit';
    protected $allowedActions = ['update'];

    /**
     * The application to reference the service on.
     */
    protected Application $application;

    protected function runService()
    {
        $this->initialize();

        if ($this->application->target == ApplicationTarget::assister()) abort(422, "Can not change target from 'Assister' to 'Other'");
    
        // Use fill to modify the attributes only without saving.
        $this->application->fill([
            'status' => ApplicationStatus::submitted(),
            'stage'  => ApplicationStage::submittedToLender(),
            'submitted_to_lender_date' => now()
        ]);
        // Use direct modify of attribute since `target` is not fillable.
        $this->application->target = ApplicationTarget::other();
        $this->application->save();

        $data = $this->data('data');

        $this->application->loan()->update([
            'other_lender_name' => data_get($data, 'name'),
            'actual_lender_reference' => data_get($data, 'reference')
        ]);
    }

    private function initialize(): void
    {
        $data = $this->data('data');

        if (! $data) abort(422, 'No passed parameters');

        Validator::make($data, [
            'application' => 'required|exists:applications,guid',
            'name' => 'required',
            'reference' => 'sometimes|nullable'
        ])->validate();

        $applicationId      = data_get($data, 'application');
        $this->application  = Resources::getModel('applications')
                        ->where('guid', $applicationId)
                        ->firstOrFail();
    }
}
