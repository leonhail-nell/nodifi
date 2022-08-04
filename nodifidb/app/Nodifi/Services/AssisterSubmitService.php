<?php

namespace App\Nodifi\Services;

use App\Jobs\Salesforce\FlowCompleted;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use App\Models\Flex\Flow;
use App\Nodifi\ApplicationSubmitService;
use Illuminate\Support\Facades\Auth;

class AssisterSubmitService extends ApplicationSubmitService
{
    protected $name = 'assister-submit';

    protected $dispatchEvent = true;

    protected ?Flow $flow;

    protected function qualify()
    {
        abort_if(
            is_null($this->getApplicableFlow($this->application)),
            422,
            'Invalid related flow. Cannot submit the application to assister.'
        );

        abort_if(
            $this->hasActiveAssisterSub(),
            422,
            'Cannot re-submit the application with existing active '.$this->data('data.assister').' assister submission.'
        );
    }

    protected function submit(): void
    {
        $this->createAssisterSub(Assister::firstWhere('slug', $this->data('data.assister')));

        switch ($this->data('data.assister')) {
            case 'nodifi-referral-hub':
                dispatch(new FlowCompleted($this->application, $this->flow, Auth::user(), request()->server('REMOTE_ADDR'), Auth::User()->token()->client->id ?? null )) ;
                break;
            default:
            break;
        }
    }

    private function getApplicableFlow(): ?Flow
    {
        $this->flow = $this
            ->application
            ->flowStatuses
            ->firstWhere('flow.slug', $this->data('data.flow'))
            ->flow ?? null;

        return $this->flow;
    }

    private function createAssisterSub($assister): void
    {
        AssisterSubmission::make(['active' => 1])
            ->application()->associate($this->application)
            ->assister()->associate($assister)
            ->save();
    }

    private function hasActiveAssisterSub(): bool
    {
        return $this->application->assisterSubmissions()
        ->with('assister')
        ->where('active', 1)
        ->exists();
    }
}
