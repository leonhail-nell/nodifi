<?php

namespace App\Nodifi\Services;

use App\Http\Controllers\Api\LenderApiController;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Service;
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
    const SLUG_PREFIXES = ['nod-asset-','nod-personal-','api-asset-','api-personal-'];

    protected function runService()
    {
        $this->validate();

        $this->application = Application::firstWhere('guid', $this->data('data.application'));

        $lender = Lender::query()
                    ->whereHas('lenderQuoteAlgorithms', fn ($query) => $query->where('slug', $this->data('data.lender')))
                    ->first();

        abort_if($this->application->target != self::APP_DEFAULT_TARGET, 422, 'Cannot submit the application to lender.');

        $this->checkActiveLenderSubmission();

        $this->createLenderSubmission($lender);

        $this->application->update(['status' => self::APP_DEFAULT_STATUS, 'stage' => self::APP_DEFAULT_STAGE]);

        $lenderApiClass = new LenderApiController($this->data('data.lender'), $this->application, 'SubmitApplication');
        $lenderApiClass->run();

        Log::info('Application submitted to lender', ['application' => $this->application->id, 'lender' => $this->data('data.lender')]);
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

    private function createLenderSubmission($lender)
    {
        LenderSubmission::make(['active' => 1])
                ->application()->associate($this->application)
                ->lender()->associate($lender)
                ->save();
    }

    private function checkActiveLenderSubmission()
    {
        $slug = str_replace(self::SLUG_PREFIXES,'',$this->data('data.lender'));
        $searchLenderSlug = current(explode("-",$slug));
        
        $lenderSubmission = $this->application->lenderSubmissions()
                ->whereHas('lender', fn ($query) => $query->where('slug','like','%'.$searchLenderSlug.'%'))
                ->with('lender')
                ->where('active', 1);
        
        if ($lenderSubmission->exists()) {
            abort(422, 'Cannot submit the application with existing active '.$lenderSubmission->first()->lender->name.' lender submission.');
        } else {
            $this->application->lenderSubmissions()
                    ->where('active', 1)
                    ->update(['active' => 0]);
        }
    }
}
