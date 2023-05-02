<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Models\Application\Person;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

final class Passport extends DataTransferObject
{
    public Stringable $country;

    public ?CarbonInterface $expiry;

    public string $number;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'country' => Str::of($parameters['country'])->toCountryCode(),
            'expiry' => ($parameters['expiry'] ?? null) ? Date::parse($parameters['expiry']) : null,
        ]));
    }

    public static function fromModel(Person $person): self
    {
        return new self([
            'number' => $person->passport_number,
            'country' => $person->primary_country_of_citizenship,
            'expiry' => $person->passport_expiry,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'country' => (string) $this->country,
            'expiry' => (string) $this->expiry?->format('Y-m-d'),
        ]);
    }
}
