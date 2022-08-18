<?php

namespace App\Nodifi\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\App;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\ApplicationSubmitService;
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
        // dd($this->application->with('lenderSubmissions')->toArray());
        
        // Log::info('LS', $this->application->lenderSubmissions());

        $this->application->lenderSubmissions()->active()->update([
            'active' => 0,
        ]);
        
        $this->application->forceFill([
            'target' => $this->application->target ?? ApplicationTarget::lender(),
        ])->save();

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

        $lenderName = $lenderSubmission->lender->name ?? null;

        abort_unless(
            is_null($lenderSubmission),
            422,
            "Cannot submit the application with existing active {$lenderName} lender submission."
        );

        $lenderSubmissionFromSelectedLender = $this->application->getActiveLenderSubmissionFromLenderSlug($this->application->loan->selected_lender_quote_algorithm_slug);

        abort_unless(
            is_null($lenderSubmissionFromSelectedLender),
            422,
            'Cannot submit the application to lender. The lender field value must be equal to the selected lender.'
        );
    }
}
