<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Contact;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\HouseholdDetails;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\InvestmentProperty;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\Wisr\Title;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Validator;
use Spatie\DataTransferObject\DataTransferObject;

abstract class Applicant extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\Address[] */
    public array $addresses;

    public Contact $contact;

    public string $doB;

    public string $firstName;

    public HouseholdDetails $householdDetails;

    public Identities $identities;

    public InvestmentProperty $investmentProperty;

    public string $lastName;

    public ?string $middleName;

    public ?Title $title;

    public Money $totalIncomeBeforeTax;

    public function __construct(array $parameters = [])
    {
        parent::__construct(tap(
            array_merge($parameters, [
                'title' => Title::tryFrom($parameters['title'] ?? null),
                'totalIncomeBeforeTax' => Money::make($parameters['totalIncomeBeforeTax'] ?? null),
            ]),
            fn ($parameters) => Validator::validate($parameters, static::rules())
        ));
    }

    abstract public static function fromModel(Person $person): self;

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'title' => (string) $this->title,
            'totalIncomeBeforeTax' => $this->totalIncomeBeforeTax->toFloat(),
        ]);
    }

    protected static function mapAddresses(Person $person): array
    {
        return $person->occupancies
            ->sortByDesc('start_date')
            ->map(fn (Occupancy $occupancy) => Address::fromModel($occupancy))
            ->values()
            ->toArray();
    }

    protected static function rules(): array
    {
        return [
            'firstName' => [
                'filled',
            ],
            'lastName' => [
                'filled',
            ],
        ];
    }
}
