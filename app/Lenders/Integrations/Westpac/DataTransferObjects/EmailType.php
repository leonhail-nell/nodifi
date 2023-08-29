<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Models\Application\Person;

final class EmailType extends DataTransferObject
{
    public ?string $emailAddress;

    public ?string $confirmEmailAddress;

    public ?YesNo $preferredContactMethod;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'emailAddress' => $person->email,
            'confirmEmailAddress' => $person->email,
        ]);
    }

    public function toArray(): array
    {
        return array_filter(parent::toArray());
    }
}
