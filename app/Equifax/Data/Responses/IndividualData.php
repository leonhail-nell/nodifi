<?php

declare(strict_types=1);

namespace App\Equifax\Data\Responses;

use App\Data\Data;
use App\Equifax\Enums\Gender;
use App\Nodifi\Enum\Values\Gender as NodifiGender;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IndividualData extends Data
{
    public function __construct(
        public string $firstName,
        public string $middleName,
        public string $lastName,
        public NodifiGender $gender,
        public string $dateOfBirth,
        public string $driversLicenceNumber,
        public string $employerName,
        public string $fullName,
    ) {}

    public static function fromArray(array $array): self
    {
        $firstName = $array['firstGivenName'] ?? '';
        $middleName = $array['otherGivenName'] ?? '';
        $lastName = $array['familyName'] ?? '';

        return new self(
            firstName: $firstName,
            middleName: $middleName,
            lastName: $lastName,
            gender: Gender::tryFrom($array['gender'] ?? '')?->toNodifiGender() ?? NodifiGender::other(),
            dateOfBirth: filled($array['dateOfBirth'] ?? '') ? CarbonImmutable::parse($array['dateOfBirth'])->format('Y-m-d') : '',
            driversLicenceNumber: $array['driversLicenceNumber'] ?? '',
            employerName: $array['employerName'] ?? '',
            fullName: Str::of("{$firstName} {$middleName} {$lastName}")
                ->squish()
                ->toString()
        );
    }
}
