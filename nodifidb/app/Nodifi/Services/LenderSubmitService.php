<?php

namespace App\Nodifi\Services;

use App\Http\Controllers\Api\LenderApiController;
use App\Models\Application\Lender;
use App\Nodifi\ApplicationSubmitService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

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
        $this->createLenderSubmission();

        App::make(LenderApiController::class, [
            'lenderSlug' => $this->data('data.lender'),
            'application' => $this->application,
            'class' => 'SubmitApplication',
        ])->run();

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

        $lenderName = $lenderSubmission->first()->lender->name ?? null;

        abort_if(
            $lenderSubmission->isNotEmpty(),
            422,
            "Cannot submit the application with existing active {$lenderName} lender submission."
        );

        $lenderSubmissionFromSelectedLender = $this->application->getActiveLenderSubmissionFromLenderSlug($this->application->loan->selected_lender_quote_algorithm_slug);

        abort_if(
            $lenderSubmissionFromSelectedLender->isNotEmpty(),
            422,
            'Cannot submit the application to lender. The lender field value must be equal to the selected lender.'
        );

        $this->application->lenderSubmissions()->active()->update([
            'active' => 0,
        ]);
    }
}
