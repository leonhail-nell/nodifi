<?php

namespace App\Nodifi\Services;

use App\Exceptions\LenderSubmitException;
use App\Http\Controllers\Api\LenderApiController;
use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Service;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LenderSubmitService extends Service
{
    protected $name = 'lender-submit';
    protected $dispatchEvent = true;

    const APP_DEFAULT_TARGET = 'Lender';
    const APP_DEFAULT_STAGE = 'Submitting to Target';
    const APP_DEFAULT_STATUS = 'Draft';

    protected function runService()
    {
        $this->validate();

        $this->application = Application::firstWhere('guid', $this->data('data.application'));

        abort_if(! $this->application->accessible('update'), 403, 'Forbidden Access. You cannot submit this application to lender. You do not own nor have access to this application.');

        $lender = Lender::fromQuoteAlgorithmSlug($this->data('data.lender'));

        abort_if($this->application->target != self::APP_DEFAULT_TARGET, 422, 'Cannot submit the application to lender. The application target must be Lender.');

        $this->checkActiveLenderSubmission();

        $this->createLenderSubmission($lender);

        $this->application->update(['status' => self::APP_DEFAULT_STATUS, 'stage' => self::APP_DEFAULT_STAGE]);

        App::make(LenderApiController::class, [
            'lenderSlug' => $this->data('data.lender'),
            'application' => $this->application,
            'class' => 'SubmitApplication',
        ])->run();

        Log::info('Application submitted to lender', ['application' => $this->application->id, 'lender' => $this->data('data.lender')]);
    }

    private function validate()
    {
        $validator = Validator::make($this->data('data'), [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
            'lender' => [
                'required',
                Rule::exists(LenderQuoteAlgorithm::class, 'slug'),
            ],
        ]);

        if ($validator->fails()) {
            throw new LenderSubmitException($validator);
        }
    }

    private function createLenderSubmission($lender)
    {
        LenderSubmission::make(['active' => 1])
                ->application()->associate($this->application)
                ->lender()->associate($lender)
                ->save();
    }

    private function checkActiveLenderSubmission()
    {
        $searchLenderSlug = LenderHelpers::getKeyToSearchLenderSlug($this->data('data.lender'));

        $lenderSubmission = $this->application->getActiveLenderSubmissionFromLenderSlug($searchLenderSlug);

        if ($lenderSubmission->isNotEmpty()) {
            abort(422, 'Cannot submit the application with existing active '.$lenderSubmission->first()->lender->name.' lender submission.');
        } else {
            $this->application->lenderSubmissions()
                    ->where('active', 1)
                    ->update(['active' => 0]);
        }
    }
}
