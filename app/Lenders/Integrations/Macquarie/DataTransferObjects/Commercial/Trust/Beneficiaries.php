<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Trust;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\BeneficiaryType;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class Beneficiaries extends DataTransferObject
{
    public BeneficiaryType $beneficiaryType;

    public string $name;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'beneficiaryType' => $person->lender->macquarie->beneficiaryType,
            'name' => $person->lender->macquarie->name,
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray())), 'snake');
    }
}
