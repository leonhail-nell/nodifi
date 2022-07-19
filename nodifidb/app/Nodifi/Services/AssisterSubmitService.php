<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Jobs\Salesforce\FlowCompleted;
use App\Nodifi\Service;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use App\Models\Flex\Flow;


class AssisterSubmitService extends Service
{
    protected $name = 'assister-submit';

    protected $dispatchEvent = true;

    protected Application $application;

    const APP_DEFAULT_TARGET = 'Assister';
    const APP_SUBMITTING_TARGET = 'Submitting to Target';

    protected function runService()
    {
        $this->validate();
        
        $this->application = Resources::getClass('applications')::firstWhere('guid', $this->data('data.application'));

        $assister = Assister::firstWhere('slug', $this->data('data.assister'));
        
        abort_if($this->application->target != self::APP_DEFAULT_TARGET && is_null($this->application->target ), 422, 'Cannot submit the application to ' . $this->application->target);

        abort_if($this->hasActiveAssisterSub(), 422, 'Cannot re-submit the application with existing active '.$this->data('data.assister').' assister submission.');

        $assisterSub = $this->createAssisterSub($assister);

        $flow = $this->checkIfRelatedFlowExist($this->application);

        abort_if(is_null($flow), 422, 'Invalid related flow. Cannot submit the application to assister.');

        $this->updateApplicationTarget();

        switch ($this->data('data.assister')) {
            case 'nodifi-referral-hub':
                dispatch(new FlowCompleted($this->application, $flow, Auth::user(), request()->server('REMOTE_ADDR'), $assisterSub));
                break;
            default:
            break;
        }

        Log::info('Application submitted to assister', ['application' => $this->application->id, 'assister' => $this->data('data.assister'), 'flow' => $this->data('data.flow')]);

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
                Rule::exists(Assister::class, 'slug'),
            ],
            'flow' => [
                'required',
                Rule::exists(Flow::class, 'slug'),
            ]
        ])->validate();

        return $this;

    }

    private function checkIfRelatedFlowExist()
    {
        $flowStatuses = $this->application->flowStatuses;

        foreach ($flowStatuses as $flowStatus) {
            if ($flowStatus->flow->slug == $this->data('data.flow')) {
                return $flowStatus->flow;
            }
        }
    }

    private function updateApplicationTarget()
    {
        $this->application->stage = self::APP_SUBMITTING_TARGET;
        $this->application->save();
    }

    private function createAssisterSub($assister)
    {
        $assisterSub = App::make(AssisterSubmission::class);
        $assisterSub->active = 1;
        $assisterSub->application()->associate($this->application);
        $assisterSub->assister()->associate($assister);
        $assisterSub->save();
        return $assisterSub;
    }

    private function hasActiveAssisterSub()
    {
        return $this->application->assisterSubmission()
        ->with('assister')
        ->where('active', 1)
        ->exists();
    }
}
