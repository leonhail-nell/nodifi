<?php

namespace App\Nodifi\Services;

use App\Http\Controllers\Api\LenderApiController;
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
    const APP_SUBMITTING_TARGET = 'Submitting to Target';

    protected function runService()
    {
        $this->validate();

        $this->application = Application::firstWhere('guid', $this->data('data.application'));

        $lender = Lender::query()
                    ->whereHas('lenderQuoteAlgorithms', fn ($query) => $query->where('slug', $this->data('data.lender')))
                    ->first();

        abort_if($this->application->target != self::APP_DEFAULT_TARGET, 422, 'Cannot submit the application to lender.');

        if (! $this->application->lenderSubmissions()->exists()) {
            $this->createLenderSubmission($lender);
        }

        abort_if($this->canResubmit($lender), 422, 'Cannot re-submit the application with existing active '.$this->data('data.lender').' lender submission.');

        // $this->updateApplicationTarget();

        // $lenderApiClass = new LenderApiController($lenderSlug, $application, 'SubmitApplication');
        // $lenderApiClass->run();

        // Log::info('Application submitted to lender', ['application' => $this->application->id, 'lender' => $this->data('data.lender')]);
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

    private function updateApplicationTarget()
    {
        $this->application->stage = self::APP_SUBMITTING_TARGET;
        $this->application->save();
    }

    private function createLenderSubmission($lender)
    {
        $lenderSub = App::make(LenderSubmission::class);
        $lenderSub->active = 1;
        $lenderSub->application()->associate($this->application);
        $lenderSub->lender()->associate($lender);
        $lenderSub->save();
    }

    private function canResubmit($assister)
    {
        return $this->application->lenderSubmissions()
        ->with('lender')
        ->where('active', 1)
        ->exists();
    }
}
