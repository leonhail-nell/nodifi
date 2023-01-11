<?php

namespace App\Nodifi\Services;

use App\Http\Controllers\Api\LenderApiController;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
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
        $this->checkActiveLenderSubmission();
    }

    protected function submit()
    {
        // Deactivate any active lender submissions
        $this->application->lenderSubmissions()->active()->update([
            'active' => 0,
        ]);

        $this->application->forceFill([
            'target' => optional($this->application->target)->isAssister()
                ? $this->application->target
                : ApplicationTarget::lender(),
        ])->save();

        if ($this->application->target->isLender()) {
            $this->application->update([
                'status' => ApplicationStatus::draft(),
                'stage' => ApplicationStage::submittingToTarget(),
            ]);
        }

        $lenderSubmission = $this->createLenderSubmission();

        App::make(LenderApiController::class, [
            'lenderSlug' => $this->application->selectionLenderQuoteAlgorithm()->slug,
            'application' => $this->application,
            'class' => 'SubmitApplication',
        ])->run();

        if ($lenderSubmission->refresh()->status->isLenderSubmissionSuccessful()) {
            $this->responseData = [
                'message' => $lenderSubmission->status,
                'data' => [
                    'lender-submission-id' => $lenderSubmission->id,
                    'application-id' => $this->application->id,
                    'lender-id' => $lenderSubmission->lender->id,
                    'external-reference' => $lenderSubmission->external_reference,
                ],
            ];

            Log::info('Application submitted to lender', [
                'application' => $this->application->guid,
                'lender' => $this->application->selectionLenderQuoteAlgorithm()->slug,
            ]);
        } else {
            $this->responseData = [
                'message' => $lenderSubmission->status,
                'data' => [
                    'external-data' => $lenderSubmission->external_data,
                ],
            ];
        }

        $this->responseStatus = 200;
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

    private function createLenderSubmission(): LenderSubmission
    {
        return $this->application->lenderSubmissions()->save(
            Resources::getModel('lender-submissions')->make()->forceFill([
                'lender_id' => $this->application->selectionLenderQuoteAlgorithm()->lender->id,
                'lender_quote_algorithm_slug' => $this->application->selectionLenderQuoteAlgorithm()->lender->slug,
                'active' => 1,
            ])
        );
    }

    private function checkActiveLenderSubmission()
    {
        $lenderSubmission = $this->application->getActiveLenderSubmissionFromLenderSlug(
            $this->application->selectionLenderQuoteAlgorithm()->slug
        );

        if (empty($lenderSubmission) || empty($lenderSubmission->status)) {
            return;
        }

        abort_unless(
            $lenderSubmission->status, // status us always expected. if there is no status, it means the submission execution broke before being able to resolve (same as fail)
            400,
            'Cannot submit the application with existing active '.data_get($lenderSubmission, 'lender.name').' lender submission.'
        );

        abort_unless(
            $lenderSubmission->status->isLenderSubmissionFailed(),
            400,
            'Cannot submit the application with existing active '.data_get($lenderSubmission, 'lender.name').' lender submission.'
        );
    }
}
