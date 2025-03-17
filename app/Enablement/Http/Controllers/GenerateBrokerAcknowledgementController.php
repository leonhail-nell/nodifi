<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\SendBrokerAcknowledgement;
use App\Enablement\Data\Responses\BrokerAcknowledgementData;
use App\Models\Application\Application;
use App\Models\Application\Person;

final readonly class GenerateBrokerAcknowledgementController
{
    public function __invoke(
        Application $application,
        Person $person,
        SendBrokerAcknowledgement $sendBrokerAcknowledgement,
    ) {
        return BrokerAcknowledgementData::fromBrokerAcknowledgement(
            $sendBrokerAcknowledgement($person)
        );
    }
}
