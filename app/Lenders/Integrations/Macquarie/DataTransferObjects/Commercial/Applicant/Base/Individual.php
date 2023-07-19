<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Base;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\IndividualApplicant as BaseApplicant;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\IndividualApplicant;
use App\Models\Application\Person;

final class Individual extends BaseApplicant
{
    public IndividualApplicant $individualApplicant;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'individualApplicant' => IndividualApplicant::fromPerson($person),
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(parent::toArray(), 'snake');
    }
}
