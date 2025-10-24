<?php

namespace App\Nodifi\Services;

use App\Features\DirectIntegrations;
use App\Lender\Submit;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use App\Nodifi\ApplicationSubmitService;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LenderSubmitService extends ApplicationSubmitService
{
    protected $name = 'lender-submit';

    protected $dispatchEvent = true;

    protected function qualify()
    {
        /** @var \App\User $user */
        $user = static::$request->user();

        if ($user->features()->inactive(DirectIntegrations::class)) {
            $this->checkActiveLenderSubmission();
        }
    }

    protected function submit()
    {
        // Deactivate any active lender submissions
        $this->application->lenderSubmissions()->active()->update([
            'active' => 0,
        ]);

        $this->application->forceFill([
            'target' => ($this->application->target?->equals(ApplicationTarget::assister()) ?: false)
                ? $this->application->target
                : ApplicationTarget::lender(),
        ])->save();

        if ($this->application->target?->equals(ApplicationTarget::lender()) ?: false) {
            $this->application->update([
                'status' => ApplicationStatus::review(),
                'stage' => ApplicationStage::submittingToTarget(),
            ]);
        }

        $lenderSubmission = $this->createLenderSubmission();

        abort_if(
            is_null($lenderSubmission), // if we fail to create the submission record we need to abort
            400,
            'Failed to create lender submission record for Application '.$this->application->id
        );

        $this->submitToLender($this->application, $lenderSubmission);

        if ($lenderSubmission->refresh()?->status?->equals(LenderSubmissionStatus::lenderSubmissionSuccessful())) {
            $this->responseData = [
                'message' => $lenderSubmission->status,
                'data' => [
                    'lender-submission-id' => $lenderSubmission->id,
                    'application-id' => $this->application->id,
                    'lender-id' => $lenderSubmission->lender->id,
                    'external-reference' => $lenderSubmission->external_reference,
                ],
            ];
        } else {
            if ($this->application->target?->equals(ApplicationTarget::assister())) {
                $flowStatus = $this->application->flowStatuses?->sortByDesc('flow_id')->first();

                if (Str::of($flowStatus->flow?->slug ?: '')->startsWith('lender-submission')) {
                    $flowStatus->update(['completed' => 0]);
                }
            }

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

    private function createLenderSubmission(): ?LenderSubmission
    {
        /** @var \App\User $user */
        $user = static::$request->user();

        return $this->application->lenderSubmissions()->save(
            LenderSubmission::make()->forceFill([
                'lender_id' => $this->application->loan->actualLender->id,
                'active' => 1,
                'submitted_by' => $user->id,
            ])
        );
    }

    private function submitToLender(Application $application, LenderSubmission $lenderSubmission)
    {
        Submit::loan($application)
            ->withLenderSubmission($lenderSubmission)
            ->forUser(static::$request->user())
            ->now();
    }

    private function checkActiveLenderSubmission()
    {
        $lenderSubmission = $this->application->getActiveLenderSubmissionFromLender(
            $this->application->loan->actualLender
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
