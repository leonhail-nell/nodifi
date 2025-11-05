<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\ApplicantIdentifiers;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Models\Application\Person;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;

final class Passport extends DataTransferObject
{
    public ?string $country;

    public ?CarbonInterface $expiry;

    public ?string $number;

    public static function fromModel(Person $person): self
    {
        return new self([
            'number' => $person->passport_number,
            'country' => Str::of((string) $person->passport_country_of_issue)->toCountryCode()->toString(),
            'expiry' => $person->passport_expiry,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'expiry' => $this->expiry?->format('Y-m-d'),
        ]);
    }
}
