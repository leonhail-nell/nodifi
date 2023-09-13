<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use Arr;
use Illuminate\Support\Str;

final class PersonNameType extends DataTransferObject
{
    public ?Enum\PersonName\Title $title;

    public ?string $otherTitle;

    public ?string $firstName;

    public ?string $middleName;

    public ?string $surname;

    public ?string $otherName;

    public ?string $alsoKnownAs;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'otherName' => trim(Arr::get($parameters, 'otherName') ?: '') ?: 'NIL',
        ]));
    }

    public static function fromPerson(Person $person): self
    {
        return new self([
            'title' => Enum\PersonName\Title::fromPerson($person),
            'firstName' => $person->first_name,
            'middleName' => $person->middle_name,
            'surname' => $person->last_name,
            'otherName' => Str::of(implode(' ', [
                $person->other_first_name,
                $person->other_middle_name,
                $person->other_last_name,
            ]))->squish()->toString() ?: null,
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
