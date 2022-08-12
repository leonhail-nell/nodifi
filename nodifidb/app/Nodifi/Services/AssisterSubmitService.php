<?php

namespace App\Nodifi\Services;

use App\Jobs\Salesforce\FlowCompleted;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use App\Models\Flex\Flow;
use App\Nodifi\ApplicationSubmitService;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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

    private function IsPushApplication(): bool
    {
        if($this->flow->tags()->where('name', 'invite')->exists())
        {
            if($this->application->leads()->where('form', 'Tick n Flick')->exists()){
                return true;
            }
            return false;
        }

        return true;
    }


    protected function submit(): void
    {
        if ( !$this->IsPushApplication() ) {

            if ($this->application->leads()->where('form', 'Scenario')->exists() ) {

                $this->application->update([
                    'stage' => ApplicationStage::active(),
                ]);

            }else{

                $this->application->update([
                    'stage' => ApplicationStage::applicationReview(),
                ]);
            }

            return;
        }

        $this->application->update([
            'target' => ApplicationTarget::assister()
        ]);

        $this->createAssisterSub(Assister::firstWhere('slug', $this->data('data.assister')));

        if ($this->data('data.assister') === 'nodifi-referral-hub') {
            FlowCompleted::dispatch(
                $this->application,
                $this->application->leads->first(),
                $this->flow,
                Auth::user(),
                request()->ip(),
                Auth::User()->token()->client->id ?? null
            );

            return;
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
        if($this->application->assisterSubmissions()->active()->exists()) return;

        AssisterSubmission::make(['active' => 1])
            ->application()->associate($this->application)
            ->assister()->associate($assister)
            ->save();
    }

    private function hasActiveAssisterSub(): bool
    {
        if($this->application->leads()->exists()) return false;

        return $this->application->assisterSubmissions()->active()->exists();
    }
}
