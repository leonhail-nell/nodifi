<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class Employment extends DataTransferObject
{
    public Current $current;

    public Previous $previous;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'current' => Current::fromPerson($person),
            'previous' => Previous::fromPerson($person),
        ]);
    }
}
