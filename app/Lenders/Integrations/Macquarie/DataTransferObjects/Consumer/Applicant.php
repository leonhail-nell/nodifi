<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant as BaseApplicant;
use App\Models\Application\Person;

final class Applicant extends BaseApplicant
{
    public IndividualApplicant $individualApplicant;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'individualApplicant' => IndividualApplicant::fromPerson($person),
        ]);
    }
}
