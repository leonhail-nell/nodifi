<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Documents\BrokerAcknowledgement;
use App\Documents\Documents;
use App\Enablement\Actions\SendPrivacyPolicyAndCreditGuide;
use App\Models\Application\Application;
use App\Models\Application\Person;

final readonly class GenerateBrokerAcknowledgementController
{
    public function __construct(
        private Documents $documents,
    ) {}

    public function __invoke(
        Application $application,
        Person $person,
        SendPrivacyPolicyAndCreditGuide $sendPrivacyPolicyAndCreditGuide,
    ) {
        return $this->documents->generatePdf(new BrokerAcknowledgement($person))->download();
    }
}
