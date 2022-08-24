<?php

namespace App\Nodifi\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\App;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\ApplicationSubmitService;
use App\Models\Application\LenderSubmission;
use App\Models\Application\Lender;
use App\Http\Controllers\Api\LenderApiController;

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
        $this->application->lenderSubmissions()->active()->update([
            'active' => 0,
        ]);
        $this->application->forceFill([
            'target' => $this->application->target ?? ApplicationTarget::lender(),
        ])->save();
        
        if($this->application->target->isLender()){
            $this->setApplicationStatusStage();
        }

        $this->createLenderSubmission();

        App::make(LenderApiController::class, [
            'lenderSlug' => $this->data('data.lender'),
            'application' => $this->application,
            'class' => 'SubmitApplication',
        ])->run();
        
        $lenderSubmission = $this->application->lenderSubmissions->last();

        $this->responseStatus = 200;
        
        if($lenderSubmission->status->isLenderSubmissionSuccessful()){
            $this->responseData = [
                "message" => $lenderSubmission->status,
                "data" => [
                    "lender-submission-id"=> $lenderSubmission->id,
                    "application-id"=> $this->application->id,
                    "lender-id"=> $lenderSubmission->lender->id,
                    "external-reference"=> $lenderSubmission->external_reference,
                ]
            ];
        } else {
            $this->responseData = [
                "message" => $lenderSubmission->status,
            ];
        }
        
        Log::info('Application submitted to lender', [
            'application' => $this->application->id,
            'lender' => $this->data('data.lender'),
        ]);
    }

    private function createLenderSubmission()
    {
        $this
            ->application
            ->lenderSubmissions()->make([
                'active' => 1,
            ])
            ->lender()->associate(Lender::fromQuoteAlgorithmSlug($this->data('data.lender')))
            ->save();
    }

    private function checkActiveLenderSubmission()
    {
        $lenderSubmission = $this->application->getActiveLenderSubmissionFromLenderSlug($this->data('data.lender'));
        
        if(empty($lenderSubmission)){
            return;
        }

        $lenderName = $lenderSubmission->lender->name ?? null;

        abort_unless(
            $lenderSubmission->status->isLenderSubmissionFailed() ?? false,
            400,
            "Cannot submit the application with existing active {$lenderName} lender submission."
        );

        $lenderSubmissionFromSelectedLender = $this->application->getActiveLenderSubmissionFromLenderSlug($this->application->loan->selected_lender_quote_algorithm_slug);

        if(empty($lenderSubmissionFromSelectedLender)){
            return;
        }
        
        abort_unless(
            $lenderSubmissionFromSelectedLender->status->isLenderSubmissionFailed() ?? false,
            422,
            'Cannot submit the application to lender. The lender field value must be equal to the selected lender.'
        );
    }
}
