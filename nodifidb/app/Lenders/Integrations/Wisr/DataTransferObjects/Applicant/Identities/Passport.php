<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities;

use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObject;

final class Passport extends DataTransferObject
{
    public string $number;

    public Country $country;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'country' => Country::tryFrom($parameters['country']),
        ]));
    }

    public static function fromModel(Person $person): ?self
    {
        if (! $person->hasPassport()) {
            return null;
        }

        return new static([
            'country' => $person->primary_country_of_citizenship,
            'number' => $person->passport_number,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'country' => (string) Str::of((string) $this->country->value)->kebab(),
        ]);
    }
}
