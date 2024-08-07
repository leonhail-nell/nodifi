<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Application;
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
            $application->hybrid_tnf = $this->applicationTarget()?->isLender() ? false : null;
            $application->tnf = ($this->applicationTarget()?->isAssister() && $this->isReferral()) ? true : null;

            if ($referralHub = $this->getReferralHub()) {
                $groupAppManagers = $referralHub->group->groupAppManagers();

                throw_if(
                    $groupAppManagers->isEmpty(),
                    ValidationException::withMessages([
                        'Referral hub owners should be the a group app manager of the group, but no group app managers exist. Unable to associate this referral.',
                    ]),
                );

                $application->group()->associate($referralHub->group);

                // Attach the referring user
                $application->referredBy()->associate(User::findOrFail($this->request->input('users.id')));

                $application->owner()->associate($groupAppManagers->first());

                $application->save();

                return;
            }

            $application->group()->associate($this->request->input('groups.id'));

            $this->attachOwner($application);

            $application->save();

            // Attach the request user to the application
            $application->users()->attach($this->request->input('users.id'));

            if ($this->request->user()->userSetting->attach_to_users_on_applications_created === 1) {
                $application->users()->attach($this->request->user());
            }
        });

        $this->setApplication($application);
    }

    private function sourceExternalReference(): string
    {
        $reference = 'Lixi-'.request()->header('X-Request-ID');

        if (! blank($uniqueId = $this->getPackage()->application()->uniqueID)) {
            $reference .= " ({$uniqueId})";
        }

        return $reference;
    }

    private function isReferral(): bool
    {
        return Str::of($this->sourceExternalReference())->contains('AssetFinanceReferral');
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

    private function attachOwner(Application $application)
    {
        $application->owner()->associate(
            User::query()
                ->active()
                ->firstWhere('email', $this->getPackage()->getBroker()->email)
        );
    }
}
