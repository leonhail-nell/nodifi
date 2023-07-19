<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\OtherAddress;
use App\Models\Application\Person;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Spatie\DataTransferObject\DataTransferObject;

final class BeneficialOwner extends DataTransferObject
{
    public OtherAddress $address;

    public CarbonInterface $dateOfBirth;

    public string $title;

    public string $firstName;

    public ?string $middleName;

    public string $surname;

    public string $email;

    public Stringable $mobile;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'mobile' => Str::of($parameters['mobile'] ?? null)->toAustralianPhoneNumber(),
            'dateOfBirth' => Date::parse($parameters['dateOfBirth']),
        ]));
    }

    public static function fromPerson(Person $person): self
    {
        return new self([
            'address' => OtherAddress::fromOccupancy($person->occupancies->first->isCurrent()),
            'dateOfBirth' => $person->date_of_birth,
            'title' => strtoupper($person->title),
            'firstName' => $person->first_name,
            'middleName' => $person->middle_name,
            'surname' => $person->last_name,
            'mobile' => $person->mobile_phone,
            'email' => $person->email,
        ]);
    }

    public function toArray(): array
    {
        return collect(DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray(), except: [
            'address',
            'mobile',
            'dateOfBirth',
        ]), [
            'dateOfBirth' => $this->dateOfBirth->format('d/m/Y'),
        ]), 'snake'))
            // ->unless(empty($this->mobile), fn (Collection $fields) => $fields->except('telephone'))
            ->toArray();
    }
}
