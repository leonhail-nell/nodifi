<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;

use App\Lenders\Integrations\FinanceOne\Enum\ContactMethods as ContactMethodEnum;
use App\Models\Application\Person;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObject;
use Stringable;

final class ContactMethod extends DataTransferObject
{
    public ContactMethodEnum $type;

    public Stringable $value;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => ContactMethodEnum::tryFrom($parameters['type'] ?? null),
            'value' => Str::of($parameters['value'])->toMobileNumber(),
        ]));
    }

    public static function fromPerson(Person $person): self
    {
        return new self([
            'type' => ContactMethodEnum::mobilePhone(),
            'value' => $person->mobile_phone,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'type' => (string) $this->type,
            'value' => $this->value,
        ]);
    }
}
