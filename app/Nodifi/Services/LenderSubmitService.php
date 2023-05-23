<?php

namespace App\Nodifi\Services;

use App\Jobs\LenderSubmitApplication as LenderSubmitApplicationJob;
use App\Lenders\Exceptions\LenderSubmissionException;
use App\Lenders\Integrations\MoneyPlace\SubmitApplication as MoneyPlaceSubmitApplication;
use App\Lenders\Integrations\Morris\SubmitApplication as MorrisSubmitApplication;
use App\Lenders\Integrations\NowFinance\SubmitApplication as NowFinanceSubmitApplication;
use App\Lenders\Integrations\Pepper\Commercial\SubmitApplication as PepperCommercialSubmitApplication;
use App\Lenders\Integrations\Pepper\Consumer\SubmitApplication as PepperConsumerSubmitApplication;
use App\Lenders\Integrations\Plenti\SubmitApplication as PlentiSubmitApplication;
use App\Lenders\Integrations\SocietyOne\SubmitApplicationFactory as SocietyOneSubmitApplicationFactory;
use App\Lenders\Integrations\Wisr\SubmitApplication as WisrSubmitApplication;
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
        $this->checkActiveLenderSubmission();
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
                'status' => ApplicationStatus::draft(),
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

                if (Str::of($flowStatus->flow?->slug)->startsWith('lender-submission')) {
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
        return $this->application->lenderSubmissions()->save(
            LenderSubmission::make()->forceFill([
                'lender_id' => $this->application->selectionLenderQuoteAlgorithm()->lender->id,
                'lender_quote_algorithm_slug' => $this->application->selectionLenderQuoteAlgorithm()->slug,
                'active' => 1,
            ])
        );
    }

    private function submitToLender(Application $application, LenderSubmission $lenderSubmission)
    {
        $lenderSlug = $this->application->selectionLenderQuoteAlgorithm()->slug;

        $submitApplicationClass = match ($lenderSlug) {
            'api-personal-now-finance' => NowFinanceSubmitApplication::class,
            'api-personal-society-one' => SocietyOneSubmitApplicationFactory::class,
            'nod-asset-morris' => MorrisSubmitApplication::class,
            'api-personal-plenti', 'nod-asset-plenti' => PlentiSubmitApplication::class,
            'nod-asset-pepper' => PepperCommercialSubmitApplication::class,
            'nod-asset-pepper-consumer' => PepperConsumerSubmitApplication::class,
            'nod-asset-wisr-auto', 'nod-personal-wisr' => WisrSubmitApplication::class,
            'api-secured-money-place' => MoneyPlaceSubmitApplication::class,
            default => throw LenderSubmissionException::unhandledLender($lenderSlug),
        };

        if (! $this->application->target?->equals(ApplicationTarget::assister())) {
            $lenderSubmission->update([
                'status' => LenderSubmissionStatus::lenderSubmissionDispatched(),
            ]);
        }

        LenderSubmitApplicationJob::dispatch($application, $lenderSlug, $submitApplicationClass, auth()->user());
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
