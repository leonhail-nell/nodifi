<?php

namespace App\Nodifi\Services;

use App\Http\Controllers\Api\LenderApiController;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Service;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LenderSubmitService extends Service
{
    protected $name = 'lender-submit';
    protected $dispatchEvent = true;
    protected ?Application $application;

    protected function runService()
    {
        $this->validate();

        $this->application = Application::guid($this->data('data.application'));

        abort_unless(
            $this->application->accessible('update'),
            403,
            'Forbidden Access. You cannot submit this application to lender. You do not have access to this application.'
        );

        $this->checkActiveLenderSubmission();

        $this->application->update([
            'status' => ApplicationStatus::draft()->value,
            'stage' => ApplicationStage::submittingToTarget()->value,
            'target' => ApplicationTarget::lender()->value,
        ]);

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

    private function validate()
    {
        Validator::make($this->data('data'), [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
            'lender' => [
                'required',
                Rule::exists(LenderQuoteAlgorithm::class, 'slug'),
            ],
        ])->validate();

        return $this;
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
