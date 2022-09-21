<?php

namespace App\Nodifi\Services;

use App\Http\Controllers\Api\LenderApiController;
use App\Models\Application\Lender;
use App\Models\Application\Application;
use App\Nodifi\ApplicationSubmitService;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LenderSubmitService extends ApplicationSubmitService
{
    protected $name = 'lender-submit';
    protected $dispatchEvent = true;

    protected function qualify()
    {
        abort_unless(
            ($this->application->loan->selected_lender_quote_algorithm_slug == $this->data('data.lender')),
            422,
            'Cannot submit the application to lender. The lender field value must be equal to the selected lender.'
        );

        $this->checkActiveLenderSubmission();
    }

    protected function submit()
    {
        $this->application->lenderSubmissions()->active()->update([
            'active' => 0,
        ]);
        $this->application->forceFill([
            'target' => $this->application->target ?? ApplicationTarget::lender(),
        ])->save();

        if ($this->application->target->isLender()) {
            $this->application->update([
                'status' => ApplicationStatus::draft(),
                'stage' => ApplicationStage::submittingToTarget(),
            ]);
        }

        $this->createLenderSubmission();

        App::make(LenderApiController::class, [
            'lenderSlug' => $this->data('data.lender'),
            'application' => $this->application,
            'class' => 'SubmitApplication',
        ])->run();

        $lenderSubmission = $this->application->lenderSubmissions->last();

        if ($lenderSubmission->status->isLenderSubmissionSuccessful()) {
            $this->responseData = [
                'message' => $lenderSubmission->status,
                'data' => [
                    'lender-submission-id'=> $lenderSubmission->id,
                    'application-id'=> $this->application->id,
                    'lender-id'=> $lenderSubmission->lender->id,
                    'external-reference'=> $lenderSubmission->external_reference,
                ],
            ];
        } else {
            $this->responseData = [
                'message' => $lenderSubmission->status,
            ];
        }

        $this->responseStatus = 200;

        Log::info('Application submitted to lender', [
            'application' => $this->application->id,
            'lender' => $this->data('data.lender'),
        ]);
    }

    protected function validate(): self
    {
        Validator::make($this->data('data'), [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
        ])->validate();

        return $this;
    }
                'active' => 1,
            ])
            ->lender()->associate(Lender::fromQuoteAlgorithmSlug($this->data('data.lender')))
            ->save();
    }

    private function checkActiveLenderSubmission()
    {
        $lenderSubmission = $this->application->getActiveLenderSubmissionFromLenderSlug($this->data('data.lender'));

        if (empty($lenderSubmission)) {
            return;
        }

        abort_unless(
            $lenderSubmission->status->isLenderSubmissionFailed(),
            400,
            'Cannot submit the application with existing active '.data_get($lenderSubmission, 'lender.name').' lender submission.'
        );
    }
}
