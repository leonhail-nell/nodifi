<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\StandardEmployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\CreditHistory;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Other;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Personal;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class Director extends DataTransferObject
{
    public Personal $personal;

    public Residential $residential;

    public StandardEmployment $employment;

    public CreditHistory $creditHistory;

    public Other $other;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'personal' => Personal::fromPerson($person),
            'residential' => Residential::fromPerson($person),
            'employment' => StandardEmployment::fromPerson($person),
            'creditHistory' => CreditHistory::fromPerson($person),
            'other' => Other::fromPerson($person),
        ]);
    }
}
