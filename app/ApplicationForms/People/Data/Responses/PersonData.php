<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Equifax\Data\ProductData;
use App\Equifax\Enums\Product;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PersonData extends Data
{
    public function __construct(
        public ?string $id,
        public ?string $applicationGuid,
        public PersonalDetailsData $personalDetails,
        public DependantsData $dependants,
        public CitizenshipInformationData $citizenshipInformation,
        public IdInformationData $idInformation,
        public CreditInformationData $creditInformation,
        /** @var \App\Equifax\Data\ProductData[] $availableReports */
        public array $availableReports = [],
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person?->id,
            applicationGuid: $person?->application?->guid,
            personalDetails: PersonalDetailsData::from($person),
            dependants: DependantsData::from($person),
            citizenshipInformation: CitizenshipInformationData::from($person),
            idInformation: IdInformationData::from($person),
            creditInformation: CreditInformationData::from($person)
        );
    }

    public static function fromPersonApplicationAndUser(Person $person, Application $application, User $user): self
    {
        return static::fromPerson($person)->withUserContext($application, $user);
    }

    private function withUserContext(Application $application, User $user): self
    {
        return new self(
            id: $this->id,
            applicationGuid: $this->applicationGuid,
            personalDetails: $this->personalDetails,
            dependants: $this->dependants,
            citizenshipInformation: $this->citizenshipInformation,
            idInformation: $this->idInformation,
            creditInformation: $this->creditInformation,
            availableReports: ($user->defaultGroup?->settings?->canUseEquifax ?: false)
                ? collect(Product::availableProductsForApplication($application, isPerson: true))
                    ->map(ProductData::fromProduct(...))
                    ->all()
                : [],
        );
    }
}
