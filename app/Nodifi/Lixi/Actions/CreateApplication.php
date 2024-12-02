<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\User;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateApplication extends LixiAction
{
    public function execute(): void
    {
        $application = tap(Application::make(), function (Application $application) {
            $application->source_external_reference = $this->sourceExternalReference();
            $application->target = $this->applicationTarget();
            $application->hybrid_tnf = $this->notHybridTnf();
            $application->tnf = $this->isTickNFlick();
            $application->type = $this->request->input('loans.application_type');

            if ($referralHub = $this->getReferralHub()) {
                throw_if(
                    $referralHub->group->groupAppManagers()->isEmpty(),
                    ValidationException::withMessages([
                        'Referral hub owners should be a group app manager for the group, but no group app managers exist. Unable to associate this referral.',
                    ]),
                );

                // Attach the referring user
                $application->referredTo()->associate($referralHub);
                $application->referredBy()->associate(User::findOrFail($this->request->input('users.id')));
            }
            $this->assignApplicationGroupAndOwner($application, $referralHub);

            $application->save();
        });

        // Attach the request user to the application
        $application->users()->attach($this->request->input('users.id'));

        if ($this->request->user()->userSetting->attach_to_users_on_applications_created === 1) {
            $application->users()->attach($this->request->user());
        }

        $this->setApplication($application);
    }

    protected function isTickNFlick(): ?int
    {
        if ($this->getReferralType()->isMyCrmCoPilot() || $this->getReferralType()->isMyCrmHybrid()) {
            return null;
        }

        return $this->applicationTarget()?->isAssister() ? 1 : 0;
    }

    protected function notHybridTnf(): ?int
    {
        if ($this->applicationTarget()?->isLender()) {
            return 0;
        }

        if ($this->getReferralType()->isMyCrmCoPilot()) {
            return 0;
        }

        return null;
    }

    private function sourceExternalReference(): string
    {
        $reference = 'Lixi-'.request()->header('X-Request-ID');

        if (! blank($uniqueId = $this->getPackage()->application()->uniqueID)) {
            $reference .= " ({$uniqueId})";
        }

        return $reference;
    }

    private function applicationTarget(): ?ApplicationTarget
    {
        $haystack = Str::of($this->sourceExternalReference());

        return match (true) {
            $haystack->contains('AssetFinanceReferral') => ApplicationTarget::assister(),
            $haystack->contains('AssetFinance') => ApplicationTarget::lender(),
            default => null,
        };
    }

    private function assignApplicationGroupAndOwner(Application $application, ?ReferralHub $referralHub): void
    {
        if (is_null($referralHub) || $referralHub->trigger_assister_submission) {
            $application->group()->associate($this->request->input('groups.id'));
            $application->owner()->associate(
                User::query()
                    ->active()
                    ->firstWhere('email', $this->getPackage()->getBroker()->email)
            );

            return;
        }

        $application->group()->associate($referralHub->group);
        $application->owner()->associate($referralHub->group->groupAppManagers()->first());
    }
}
