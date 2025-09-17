<?php

declare(strict_types=1);

namespace App\Nodifi\Services;

use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\ReferralHub;
use App\Models\Flex\Flow;
use App\Nodifi\ApplicationSubmitService;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\Form;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AssisterSubmitService extends ApplicationSubmitService
{
    protected $name = 'assister-submit';

    protected $dispatchEvent = true;

    protected ?Flow $flow;

    protected function validate(): self
    {
        $rules = [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
        ];

        if (! $this->shouldSetTargetOnly()) {
            $rules = array_merge($rules, [
                'assister' => [
                    'sometimes',
                    Rule::exists(Assister::class, 'slug'),
                ],
                'flow' => [
                    'required',
                ],
            ]);
        }

        Validator::make($this->data('data'), $rules)->validate();

        return $this;
    }

    protected function qualify()
    {
        if ($this->shouldSetTargetOnly()) {
            return;
        }

        abort_if(
            $this->isInviteFlow() && ! $this->application?->hasTickFlick(),
            422,
            'Cannot submit to assister from b2c invite flow (when not invited from a tick n flick).'
        );

        abort_if(
            filled($this->application?->referredTo),
            422,
            'Cannot submit to assister when referral hub submission not supported'
        );

        abort_if(
            is_null($this->getApplicableFlow()),
            422,
            'Invalid related flow. Cannot submit the application to assister.'
        );

        abort_if(
            $this->assister->value != $this->data('data.assister') && ! blank($this->data('data.assister')),
            422,
            'Invalid selected assister for this tenant.'
        );

        abort_if(
            $this->hasActiveAssisterSub(),
            422,
            'Cannot re-submit the application with existing active '.data_get($this->application?->assisterSubmissions->firstWhere('active', 1), 'assister.slug').' assister submission.'
        );
    }

    protected function submit(): void
    {
        if (! $this->application) {
            return;
        }

        if ($this->shouldSetTargetOnly()) {
            $this->application->forceFill([
                'target' => ApplicationTarget::assister(),
            ])->save();

            Log::info('Application target updated', [
                'application' => $this->application->guid,
                'target' => ApplicationTarget::assister()->value,
            ]);

            return;
        }

        $this->application->forceFill([
            'target' => ApplicationTarget::assister(),
            'status' => ApplicationStatus::review(),
            'stage' => ApplicationStage::submittingToTarget(),
        ]);

        $this->flow = $this->application->flowStatuses->first()?->flow;

        if (! $this->isPushApplication()) {
            if ($this->application->leads->contains('form', Form::scenario()->value)) {
                $this->application->update([
                    'status' => ApplicationStatus::draft(),
                    'stage' => ApplicationStage::active(),
                ]);
            } else {
                $this->application->update([
                    'status' => ApplicationStatus::review(),
                    'stage' => ApplicationStage::applicationReview(),
                ]);
            }

            return;
        }

        $this->application->save();

        $this->createAssisterSub(Assister::firstWhere('slug', $this->data('data.assister') ?? getDefaultAssister()));

        $hub = ReferralHub::supportsCoPilot()->first();

        if (is_null($hub)) {
            return;
        }

        $this->application?->update([
            'owner_user_id' => $hub->group->groupAppManagers()->pluck('id')->first(),
            'group_id' => $hub->group_id,
            'referred_by_id' => $this->application->owner_user_id,
            'referred_to_id' => $hub->id,
        ]);

        if (filled($this->application)) {
            PushApplicationToNodifiCrm::dispatch($this->application);
        }

        Log::info('Application submitted', [
            'target' => $this->application?->target?->value,
            'request' => $this->data(),
        ]);
    }

    private function isPushApplication(): bool
    {
        if ($this->flow?->tags()->where('name', 'invite')->doesntExist()) {
            return true;
        }

        return $this->application?->hasTickFlick() ?? false;
    }

    private function isInviteFlow()
    {
        $flow = Flow::where('slug', $this->data('data.flow'))->first();

        if ($flow) {
            return optional($flow->tags->where('name', 'invite')->first())->exists();
        }

        return false;
    }

    private function getApplicableFlow(): ?Flow
    {
        $this->flow = $this
            ->application
            ?->flowStatuses()
            ->whereHas('flow', fn ($q) => $q->where('slug', 'like', '%'.$this->data('data.flow').'%'))->latest()->first()
            ->flow ?? null;

        return $this->flow;
    }

    private function createAssisterSub(?Assister $assister): void
    {
        if ($this->application?->assisterSubmissions->contains('active', 1)) {
            return;
        }

        AssisterSubmission::make(['active' => 1])
            ->application()->associate($this->application)
            ->assister()->associate($assister)
            ->save();
    }

    private function hasActiveAssisterSub(): bool
    {
        if (! $this->application) {
            return false;
        }

        if ($this->application->leads->isNotEmpty()) {
            return false;
        }

        return $this->application->assisterSubmissions->contains('active', 1);
    }

    private function shouldSetTargetOnly(): bool
    {
        return $this->data('data.set-target-only') == 1;
    }
}
