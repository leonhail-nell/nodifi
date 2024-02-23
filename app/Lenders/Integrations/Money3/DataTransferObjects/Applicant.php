<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address;
use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Employment;
use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Identification;
use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Reference;
use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Spouse;
use App\Lenders\Integrations\Money3\Enum\BankruptcyStatus;
use App\Lenders\Integrations\Money3\Enum\BestTimeToCall;
use App\Lenders\Integrations\Money3\Enum\ContactMethod;
use App\Lenders\Integrations\Money3\Enum\Gender;
use App\Lenders\Integrations\Money3\Enum\MaritalStatus;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\Reference as ApplicationReference;
use App\Nodifi\Enum\Values\Country;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

final class Applicant extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address[] */
    public array $addresses;

    public ?BankruptcyStatus $bankruptcyStatus;

    public ?BestTimeToCall $bestTimeToCall;

    public ?CarbonInterface $dateEnterBankruptcy;

    public CarbonInterface $dateOfBirth;

    public ?int $dependants;

    public ?string $dependantsAge;

    public ?string $email;

    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Employment[] */
    public array $employments;

    public ?string $fax;

    public string $firstName;

    public Gender $gender;

    public Stringable $homePhone;

    public string $id;

    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Identification[] */
    public array $identifications;

    public bool $isAustralianPermanentResident;

    public string $lastName;

    public MaritalStatus $maritalStatus;

    public ?string $middleName;

    public Stringable $mobile;

    public ?ContactMethod $preferredContactMethod;

    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Reference[] */
    public array $references;

    public ?Spouse $spouse;

    public string $title;

    public Stringable $workPhone;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'bankruptcyStatus' => BankruptcyStatus::tryFrom($parameters['bankruptcyStatus'] ?? null),
            'bestTimeToCall' => BestTimeToCall::tryFrom($parameters['bestTimeToCall'] ?? null),
            'dateEnterBankruptcy' => Date::parse($parameters['dateEnterBankruptcy'] ?? null),
            'dateOfBirth' => Date::parse($parameters['dateOfBirth']),
            'gender' => Gender::from($parameters['gender']),
            'homePhone' => Str::of($parameters['homePhone'])->toAustralianPhoneNumber(),
            'maritalStatus' => MaritalStatus::from($parameters['maritalStatus']),
            'mobile' => Str::of($parameters['mobile'])->toMobileNumber(),
            'preferredContactMethod' => ContactMethod::tryFrom($parameters['preferredContactMethod'] ?? null),
            'workPhone' => Str::of($parameters['workPhone'] ?? null)->toAustralianPhoneNumber(),
        ]));
    }

    public static function fromModel(Person $person): self
    {
        return new self([
            'id' => '{'.$person->external_identifier.'}',
            'title' => $person->title,
            'firstName' => $person->first_name,
            'middleName' => $person->middle_name,
            'lastName' => $person->last_name,
            'gender' => Gender::fromNodifi($person->gender),
            'dateOfBirth' => $person->date_of_birth,
            'isAustralianPermanentResident' => ! Country::outsideAustralia($person->primary_country_of_citizenship),
            'maritalStatus' => MaritalStatus::fromNodifi($person->marital_status),
            'dependants' => $person->number_of_dependants,
            'dependantsAge' => $person->age_of_dependants,
            'homePhone' => $person->other_phone,
            'workPhone' => $person->work_phone,
            'mobile' => $person->mobile_phone,
            'email' => $person->email,
            'bankruptcyStatus' => $person->bankruptcy_status?->value,
            'dateEnterBankruptcy' => $person->bankruptcy_declared_date,
            'spouse' => Spouse::fromModel($person->application),
            'identifications' => self::mapIdentifications($person),
            'addresses' => Address::fromPerson($person),
            'employments' => Employment::fromPerson($person),
            'references' => self::mapReferences($person->application),
        ]);
    }

    public function toArray(): array
    {
        return collect(array_merge(array_of_strings(parent::toArray(), except: [
            'addresses',
            'dateOfBirth',
            'dateEnterBankruptcy',
            'dependants',
            'employments',
            'identifications',
            'isAustralianPermanentResident',
            'references',
            'spouse',
        ]), [
            'dateEnterBankruptcy' => $this->dateEnterBankruptcy->format('Y-m-d'),
            'dateOfBirth' => $this->dateOfBirth->format('Y-m-d'),
        ]))
            ->when(empty($this->dependants), fn (Collection $fields) => $fields->except('dependantsAge'))
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Identification[]
     */
    private static function mapIdentifications(Person $person): array
    {
        return collect()
            ->when($person->hasDriversLicence(), fn (Collection $collection) => $collection->push(Identification::fromDriversLicense($person)))
            ->when($person->hasPassport(), fn (Collection $collection) => $collection->push(Identification::fromPassport($person)))
            ->when($person->hasMedicare(), fn (Collection $collection) => $collection->push(Identification::fromMedicareCard($person)))
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Reference[]
     */
    private static function mapReferences(Application $application): ?array
    {
        return $application->references
            ->map(fn (ApplicationReference $reference) => Reference::fromModel($reference))
            ->values()
            ->toArray();
    }
}
