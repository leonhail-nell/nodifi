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
use App\Nodifi\Enum\Values\Form;

class AssisterSubmitService extends ApplicationSubmitService
{
    protected $name = 'assister-submit';

    protected $dispatchEvent = true;

    private bool $isAssisterSubmitToSetTargetOnly = false;

    protected ?Flow $flow;

    public function run() {
        $this->isAssisterSubmitToSetTargetOnly = $this->isQualifiedToSetTargetOnly();
        // update the base class to process target only ignore other process
        $this->setProcessToTargetOnly($this->isAssisterSubmitToSetTargetOnly);

        $this->runService();
        $this->serviceTriggered();
        return true;
    }

    protected function qualify()
    {
        if ($this->isAssisterSubmitToSetTargetOnly) return;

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

    private function isPushApplication(): bool
    {
        if ($this->flow->tags()->where('name', 'invite')->doesntExist()) {
            return true;
        }

        return $this->application->leads()->form(Form::tickNFlick())->exists();
    }

    protected function submit(): void
    {
       
        if ($this->isAssisterSubmitToSetTargetOnly) {
            $this->application->forceFill([
                'target' => ApplicationTarget::assister()
            ]);
            $this->application->save();     
            return;
        }

        $this->application->forceFill([
            'target' => ApplicationTarget::assister(),
            'status' => ApplicationStatus::draft(),
            'stage' => ApplicationStage::submittingToTarget(),
        ]);

        if (! $this->isPushApplication()) {
            if ($this->application->leads->contains('form', Form::scenario()->value)) {
                $this->application->fill([
                    'stage' => ApplicationStage::active(),
                ]);
            } else {
                $this->application->fill([
                    'stage' => ApplicationStage::applicationReview(),
                ]);
            }

            $this->application->save();

            return;
        }

        $this->application->save();

        $this->createAssisterSub(Assister::firstWhere('slug', $this->data('data.assister')));

        if ($this->data('data.assister') === 'nodifi-referral-hub') {
            FlowCompleted::dispatch(
                $this->application,
                $this->application->leads->first(),
                $this->flow,
                ($user = request()->user()),
                request()->ip(),
                $user->token()->client->id ?? null
            );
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
        if ($this->application->assisterSubmissions->contains('active', 1)) {
            return;
        }

        AssisterSubmission::make(['active' => 1])
            ->application()->associate($this->application)
            ->assister()->associate($assister)
            ->save();
    }

    private function hasActiveAssisterSub(): bool
    {
        if ($this->application->leads->isNotEmpty()) {
            return false;
        }

        return $this->application->assisterSubmissions->contains('active', 1);
    }

    private function isQualifiedToSetTargetOnly() {
        return count($this->data('data')) == 2 && $this->data('data.set-target-only') == 1 && !empty($this->data('data.application'));
    }
}
