<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Jobs\Salesforce\FlowCompleted;
use App\Nodifi\Service;
use Illuminate\Support\Facades\App;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

use App\Models\Application\Application;
use App\Models\Application\Assister;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AssisterSubmissionService extends Service
{
    protected $name = 'assister-submit';

    protected $dispatchEvent = true;

    protected Application $application;

    protected function runService()
    {
        $this->validate();
        
        $application = Resources::getClass('applications')::firstWhere('guid', $this->data('data.application'));
        
        abort_if($application->target != 'Assister', 422, 'Cannot submit the application to assister.');

        //check if this is resubmission?
        $assister = Assister::find($this->data('data.assister'));
        $assisterSub = $application->assisterSubmissions;

        foreach ($assisterSub as $sub) {
            abort_if($sub->active == 1, 422, 'Cannot re-submit the application with existing active '.$assister->slug.' submission.');
        }

        //update application target
        $application->stage = 'Submitting to Target';
        $application->save();

        $flow = $application->getMostRecentFlowStatus();
        $auth = Auth::user();
        $ip = request()->server('REMOTE_ADDR');

        switch ($assister->slug) {
            case 'nodifi':
                dispatch(new FlowCompleted($application, $flow, $auth, $ip));
                break;
            default:

            break;
        }

        Log::info('Application Id ' .$application->id.' submitted to assister '. $assister->slug);

        // dd($this->application);
    }

    private function validate()
    {
        Validator::make($this->data('data'), [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
            'assister' => [
                'required',
                Rule::exists(Assister::class, 'id'),
            ]
        ])->validate();

        return $this;

    }
}
