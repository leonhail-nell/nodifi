<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Data\PrivacyData;
use App\Enablement\Rules\Ruleset;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Validation\ValidationException;
use Validator;

class ValidatePrivacyAndCreditGuide
{
    public function __construct(
        private GetCreditGuideData $getCreditGuideData,
    ) {}

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function __invoke(Application $application, Person $person): true
    {
        throw_unless(
            filled($loanWriter = $application->loan_writer),
            ValidationException::withMessages(['loan_writer' => 'Application does not have a loan writer']),
        );

        throw_unless(
            filled($loanWriter->defaultGroup),
            ValidationException::withMessages(['group' => 'Application Loan Writer does not have a default Group']),
        );

        $data = PrivacyData::fromGroupAndPerson($loanWriter->defaultGroup, $person)->toArray();
        $rules = Ruleset::privacy();

        if ($application->isConsumer()) {
            $data = [...$data, ...$this->getCreditGuideData->__invoke($application, $application->loan_writer)->toArray()];
            $rules = [...$rules, ...Ruleset::creditGuide()];
        }

        Validator::make($data, $rules)->validate();

        return true;
    }
}
