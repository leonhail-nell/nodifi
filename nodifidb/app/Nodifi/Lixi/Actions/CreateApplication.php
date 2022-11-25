<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;

class CreateApplication extends LixiAction
{
    public function execute(): void
    {
        $application = tap(Resources::getModel('applications'), function (Application $application) {
            $application->source_external_reference = $this->sourceExternalReference($application);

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

    private function attachOwner(Application $application)
    {
        $application->owner()->associate(
            Resources::users()
                ->active()
                ->firstWhere('email', $this->getPackage()->application()->salesChannel->loanWriter->contact->email)
        );
    }
}
