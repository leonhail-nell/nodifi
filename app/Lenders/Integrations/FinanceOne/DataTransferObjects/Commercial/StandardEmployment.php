<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class StandardEmployment extends DataTransferObject
{
    public GuarantorEmployment $guarantorEmployment;

    public Employment $standardEmployments;

    public bool $receivesPaygIncome;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'guarantorEmployment' => GuarantorEmployment::fromPerson($person),
            'standardEmployments' => Employment::fromPerson($person),
            'receivesPaygIncome' => false,
        ]);
    }
}
