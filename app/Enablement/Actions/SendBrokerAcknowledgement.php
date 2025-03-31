<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Documents\Jobs\CreateBrokerAcknowledgement;
use App\Documents\Jobs\SendBrokerAcknowledgementNotification;
use App\Enablement\Exceptions\BrokerAcknowledgementException;
use App\Models\Application\BrokerAcknowledgement;
use App\Models\Application\Person;
use Exception;
use RuntimeException;

class SendBrokerAcknowledgement
{
    public function __invoke(
        Person $person,
    ): BrokerAcknowledgement {
        throw_unless(
            $person->application?->exists(),
            BrokerAcknowledgementException::personNotAssociatedToApplication()
        );

        throw_unless(
            $person->hasPersonalDetails(),
            BrokerAcknowledgementException::insufficientPersonInformation()
        );

        $brokerAcknowledgement = $this->latestBrokerAcknowledgement($person);

        try {
            if ($brokerAcknowledgement->wasRecentlyCreated || $brokerAcknowledgement->isVoid()) {
                CreateBrokerAcknowledgement::dispatchSync($person->refresh());
            }

            SendBrokerAcknowledgementNotification::dispatchSync($brokerAcknowledgement);

            return $brokerAcknowledgement;
        } catch (Exception $e) {
            $brokerAcknowledgement->delete();

            throw new RuntimeException('Unable to generate Broker Acknowledgement, please contact your account manager.');
        }
    }

    private function latestBrokerAcknowledgement(Person $person): BrokerAcknowledgement
    {
        $loan = $person->application?->loan;
        $primaryBusiness = $person->application?->primaryBusiness();

        if (filled($person->brokerAcknowledgement) && ! $person->brokerAcknowledgement->willBeVoid([
            'first_name' => $person->first_name,
            'last_name' => $person->last_name,
            'email' => $person->email,
            'phone' => $person->mobile_phone,
            'lender' => $loan?->actualLender?->name,
            'business_name' => $primaryBusiness?->name,
        ])) {
            return $person->brokerAcknowledgement;
        }

        $person->brokerAcknowledgement?->void();

        return $person->brokerAcknowledgements()->create([
            'application_id' => $person->application?->id,
            'first_name' => $person->first_name,
            'last_name' => $person->last_name,
            'email' => $person->email,
            'phone' => $person->mobile_phone,
            'lender' => $loan?->actualLender?->name,
            'business_name' => $primaryBusiness?->name,
        ]);
    }
}
