<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\Person;
use App\MyCRM\MyCrm;
use RuntimeException;

class CreditGuideAndQuote
{
    public function __construct(protected MyCrm $mycrm) {}

    public function __invoke(Person $person): Documents\CreditGuideAndQuote
    {
        throw_if(
            is_null($person->application?->loan_writer),
            new RuntimeException("Application {$person->application?->guid} has loan writer.")
        );

        return $this->createWithDataFromMyCRM($person);
    }

    protected function createWithDataFromMyCRM(Person $person): Documents\CreditGuideAndQuote
    {
        throw_if(
            is_null($person->application),
            DocumentGenerationFailed::noApplication()
        );

        throw_if(
            is_null($person->application->loan_writer),
            DocumentGenerationFailed::noLicensee($person->application)
        );

        throw_if(
            is_null($person->application->loan_writer->defaultGroup),
            DocumentGenerationFailed::noPartner($person->application)
        );

        $userId = (int) $person->application->loan_writer->mycrm_id;

        $connector = $this->mycrm->onBehalfOfUser($userId);

        $creditLicense = $connector->brokers()->license($userId);
        $topLenders = $connector->brokers()->topLenders($userId);

        return new Documents\MyCRMCreditGuideAndQuote(
            applicantName: (string) $person->name(),
            creditRep: $person->application->loan_writer->defaultGroup,
            loanWriter: $person->application->loan_writer,
            creditLicense: $creditLicense,
            topLenders: $topLenders,
        );
    }
}
