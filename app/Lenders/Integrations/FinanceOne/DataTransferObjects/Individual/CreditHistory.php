<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;

use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class CreditHistory extends DataTransferObject
{
    public ?string $details;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'details' => $person->lender->financeOne?->creditHistory,
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'details',
        ]);
    }
}
