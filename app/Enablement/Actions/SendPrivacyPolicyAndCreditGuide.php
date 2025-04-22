<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Documents\Jobs\SendPrivacyAndCreditGuideNotification;
use App\Enablement\Exceptions\PrivacyPolicyAndCreditGuideException;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use Exception;
use Illuminate\Support\Facades\Log;

class SendPrivacyPolicyAndCreditGuide
{
    public function __invoke(
        Application $application,
        Person $person,
    ): PrivacyDisclosure {
        throw_unless(
            $application->people->contains($person),
            PrivacyPolicyAndCreditGuideException::personNotAssociatedToApplication()
        );

        throw_unless(
            $person->hasPersonalDetails(),
            PrivacyPolicyAndCreditGuideException::insufficientPersonInformation()
        );

        $disclosure = $this->latestPrivacyDisclosure($application, $person);

        try {
            if ($disclosure->wasRecentlyCreated) {
                CreatePrivacyAndCreditGuide::dispatchSync($person->refresh());
            }

            SendPrivacyAndCreditGuideNotification::dispatchSync($disclosure);

            return $disclosure;
        } catch (Exception $e) {
            $disclosure->delete();

            Log::error('Unable to generate Privacy '.$e->getMessage());

            abort(400, 'Unable to generate Privacy, please contact your account manager');
        }
    }

    private function latestPrivacyDisclosure(Application $application, Person $person): PrivacyDisclosure
    {
        if (filled($person->privacyDisclosure) && ! $person->privacyDisclosure->willBeVoid([
            'loan_writer_id' => $application->loan_writer?->id,
            'first_name' => $person->first_name,
            'middle_name' => $person->middle_name,
            'last_name' => $person->last_name,
            'email' => $person->email,
            'phone' => $person->mobile_phone,
        ])) {
            return $person->privacyDisclosure;
        }

        $person->privacyDisclosure?->void();

        return $person->privacyDisclosures()->create([
            'application_id' => $application->id,
            'loan_writer_id' => $application->loan_writer?->id,
            'first_name' => $person->first_name,
            'middle_name' => $person->middle_name,
            'last_name' => $person->last_name,
            'email' => $person->email,
            'phone' => $person->mobile_phone,
        ]);
    }
}
