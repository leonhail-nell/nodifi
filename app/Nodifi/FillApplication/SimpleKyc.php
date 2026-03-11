<?php

declare(strict_types=1);

namespace App\Nodifi\FillApplication;

use App\Events\SimpleKycRequestSent;
use App\Models\Application\Address;
use App\Models\Application\Business;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Business as KindsBusiness;
use App\Nodifi\Enum\Kinds\Income as KindsIncome;
use App\Nodifi\Enum\Kinds\Part as KindsPart;
use App\Nodifi\Enum\Kinds\Person as KindsPerson;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\FillApplication\Exceptions\FillApplicationHttpException;
use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use App\Nodifi\SimpleKyc\Verify\Resources\Address as ResourcesAddress;
use App\Nodifi\SimpleKyc\Verify\Resources\CreateApplicationApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\GetApplicationDataApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\OfficerRole;
use App\Nodifi\SimpleKyc\Verify\Resources\Shareholder;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;

class SimpleKyc extends FillApplicationStrategy
{
    protected GetApplicationDataApiResponse $getApplicationDataResponse;

    private CreateApplicationApiResponse $createApplicationResponse;

    public function __construct(
        protected Client $client,
        string $applicationGuid,
        array $parameters,
    ) {
        parent::__construct($applicationGuid, $parameters);
    }

    protected function strategy(): void
    {
        $this
            ->validateCommercialCompany()
            ->retrieveData()
            ->fillBusinessRole()
            ->fillPersonRoles()
            ->fillBeneficialOwnerRoles();
    }

    protected function log(): void
    {
        SimpleKycRequestSent::dispatch(
            $this->application,
            [$this->getParameter('abn') ?: '', $this->getParameter('acn') ?: ''],
            isset($this->createApplicationResponse) ? $this->createApplicationResponse->applicationId : '',
            isset($this->getApplicationDataResponse)
        );
    }

    protected function rules(): array
    {
        return [
            'abn' => [
                'required_without:acn',
                'abn',
            ],
            'acn' => [
                'required_without:abn',
                'acn',
            ],
        ];
    }

    protected function retrieveData(): self
    {
        try {
            $this->createApplicationResponse = $this->client->createApplication(
                $this->getParameter('abn') ?: '',
                $this->getParameter('acn') ?: ''
            );

            $this->getApplicationDataResponse = retry(
                Config::get('services.simplekyc.polling_attempts'),
                fn () => $this->client->getApplicationData($this->createApplicationResponse->applicationId),
                Config::get('services.simplekyc.polling_interval'),
                fn (Exception $ex) => $ex instanceof SimpleKycClientException && $ex->isIncompleteApplication()
            );
        } catch (SimpleKycClientException $ex) {
            throw FillApplicationHttpException::failed($ex);
        } catch (LoginFailedException $ex) {
            throw FillApplicationHttpException::failedLogin($ex);
        }

        return $this;
    }

    private function validateCommercialCompany(): self
    {
        throw_if(
            is_null($this->application->loan),
            FillApplicationHttpException::applicationMissingLoan()
        );

        throw_unless(
            $this->application->applicationType() === (string) ApplicationType::commercialCompany(),
            FillApplicationHttpException::applicationNotCommercialCompany()
        );

        return $this;
    }

    private function fillBusinessRole(): self
    {
        $businessOverview = $this->getApplicationDataResponse->businessOverview();

        $business = tap($this->findOrCreateRootBusiness())->update([
            'abn_number' => $businessOverview->sanitisedAbn(),
            'acn_number' => $businessOverview->sanitisedAcn(),
            'business_legal_name' => $businessOverview->sanitisedLegalBusinessName(),
            'registered_business_name' => $this->getApplicationDataResponse->entitiesDetail()?->sanitisedName(),
            'nature_of_business' => $businessOverview->sanitisedLineOfBusiness(),
            'deposit_available' => 'No',
            'last_tax_return_available' => 'No',
            'cash_flow_forecast_available' => 'No',
            'business_phone_number' => '',
            'date_registered_abn' => $this->getApplicationDataResponse->abnRegistered(),
            'gst_registered' => is_null($this->getApplicationDataResponse->gstRegistered()) ? 'No' : 'Yes',
            'date_registered_gst' => $this->getApplicationDataResponse->gstRegistered(),
        ]);

        if (filled($businessOverview->registeredOffice)) {
            $business->addresses()->save($this->createAddress($businessOverview->registeredOffice));
        }

        return $this;
    }

    private function fillPersonRoles(): self
    {
        $this->getApplicationDataResponse->directors()->each(
            fn (OfficerRole $director) => $this->createDirector($director, $this->findOrCreateRootBusiness())
        );

        return $this;
    }

    private function fillBeneficialOwnerRoles(): self
    {
        $this->getApplicationDataResponse->shareholders()->each(
            fn (Shareholder $shareholder) => $this->createBeneficialOwner($shareholder, $this->findOrCreateRootBusiness())
        );

        return $this;
    }

    private function findOrCreateRootBusiness(): Business
    {
        $business = $this->application
            ->loan
            ->childParts
            ->firstWhere('kind_id', KindsPart::applicant()->value)
            ?->child;

        if (filled($business)) {
            return $business;
        }

        return tap(
            $this->findOrCreateBusiness(),
            function (Business $business) {
                $business->kind()->associate(KindsBusiness::company()->value);
                $this->createPart(KindsPart::applicant(), $this->application->loan, $business, primary: true);
                $this->application->refresh();
            }
        );
    }

    private function createBeneficialOwner(Shareholder $shareholder, Business $business): Person|Business|null
    {
        return match (true) {
            $shareholder->isPerson() => $this->createIndividualBeneficialOwner($shareholder, $business),
            $shareholder->isCompany() => $this->createCompanyBeneficialOwner($shareholder, $business),
            default => null
        };
    }

    private function createCompanyBeneficialOwner(Shareholder $shareholder, Business $business): Business
    {
        return tap(
            $this->findOrCreateBusiness($shareholder->sanitisedName()),
            function (Business $childBusiness) use ($shareholder, $business) {
                $childBusiness->kind()->associate(KindsBusiness::company()->value);
                $this->createPart(KindsPart::beneficialOwner(), $business, $childBusiness);

                $childBusiness->update([
                    'business_legal_name' => $shareholder->sanitisedName(),
                ]);

                if (filled($shareholder->address)) {
                    $childBusiness->addresses()->save($this->createAddress($shareholder->address));
                }
            }
        );
    }

    private function createIndividualBeneficialOwner(Shareholder $shareholder, Business $business): Person
    {
        return tap(
            $this->findOrCreatePerson($shareholder->sanitisedFirstName(), $shareholder->sanitisedMiddleName(), $shareholder->sanitisedLastName()),
            function (Person $person) use ($shareholder, $business) {
                $person->kind()->associate(KindsPerson::individual()->value);
                $this->createPart(KindsPart::beneficialOwner(), $business, $person);

                $data = [
                    'first_name' => $shareholder->sanitisedFirstName(),
                    'middle_name' => $shareholder->sanitisedMiddleName(),
                    'last_name' => $shareholder->sanitisedLastName(),
                ];

                if (filled($shareholder->dateOfBirth)) {
                    $data['date_of_birth'] = $shareholder->dateOfBirth;
                }

                $person->update($data);

                if (filled($shareholder->address)) {
                    $this->createOccupancy($this->createAddress($shareholder->address), $person);
                }
            }
        );
    }

    private function createPart(KindsPart $kind, Model $parent, Model $child, bool $primary = false): Part
    {
        return tap($this->application->parts()->save(Part::make([
            'priority' => $primary ? 1 : null,
        ])), function (Part $part) use ($kind, $parent, $child) {
            $part->kind()->associate($kind->value);
            $part->parent()->associate($parent);
            $part->child()->associate($child);
            $part->save();
        });
    }

    private function createDirector(OfficerRole $officerRole, Business $business): Person
    {
        return tap(
            $this->findOrCreatePerson($officerRole->sanitisedFirstName(), $officerRole->sanitisedMiddleName(), $officerRole->sanitisedLastName()),
            function (Person $person) use ($officerRole, $business) {
                $person->kind()->associate(KindsPerson::individual()->value);
                $this->createPart(KindsPart::director(), $business, $person);
                $this->createDirectorIncome($person, $business, $officerRole);

                $person->update([
                    'first_name' => $officerRole->sanitisedFirstName(),
                    'middle_name' => $officerRole->sanitisedMiddleName(),
                    'last_name' => $officerRole->sanitisedLastName(),
                    'date_of_birth' => $officerRole->dateOfBirth,
                ]);

                if (filled($officerRole->residentialAddress)) {
                    $this->createOccupancy($this->createAddress($officerRole->residentialAddress), $person);
                }
            }
        );
    }

    private function createAddress(ResourcesAddress $kycAddress): Address
    {
        // If we have a valid Australian state, it will be returned by the closure.
        // Otherwise, we will have either an empty state, or international state.
        $state = rescue(
            fn (): ?string => State::fromAbbreviation($kycAddress->sanitisedState())?->__toString(),
            $kycAddress->sanitisedState() ?: null,
            report: false,
        );

        return tap(
            $this->findOrCreateAddress($kycAddress),
            fn (Address $address) => tap($address)->update([
                'street_number' => $kycAddress->sanitisedStreetNumber(),
                'street_type' => $kycAddress->sanitisedStreetType(),
                'street_name' => $kycAddress->sanitisedStreetName(),
                'suburb' => $kycAddress->sanitisedSuburb(),
                'state' => $state,
                'postcode' => $kycAddress->sanitisedPostcode(),
                'country' => $kycAddress->countryName,
            ])
        );
    }

    private function createOccupancy(Address $address, Person $person): Occupancy
    {
        return tap($this->findOrCreateOccupancy($address, $person), function (Occupancy $occupancy) use ($address, $person) {
            $occupancy->address()->associate($address);
            $occupancy->person()->associate($person);
            $occupancy->update([
                'occupancy_situation' => OccupancySituation::current()->value,
            ]);
        });
    }

    private function createDirectorIncome(Person $person, Business $business, OfficerRole $officerRole): Income
    {
        return tap($this->application->incomes()->save(Income::make()), function (Income $income) use ($person, $business, $officerRole) {
            $income->kind()->associate(KindsIncome::companyDirector());
            $income->people()->attach($person);
            $income->update([
                'start_date' => $officerRole->appointedDate,
                'business_name' => $business->business_legal_name,
                'income_situation' => IncomeSituation::current(),
                'employment_job_status' => EmploymentJobStatus::selfEmployedCompany(),
            ]);
        });
    }

    private function findOrCreatePerson($firstName, $middleName, $lastName): Person
    {
        return $this->application->refresh()->people->first(
            fn (Person $person) => $person->first_name === $firstName
                && $person->middle_name == $middleName
                && $person->last_name == $lastName
        ) ?: $this->application->people()->save(Person::make());
    }

    private function findOrCreateBusiness(string $legalName = ''): Business
    {
        return $this->application->refresh()->businesses->first(
            fn (Business $business) => $business->business_legal_name === $legalName
        ) ?: $this->application->businesses()->save(Business::make());
    }

    private function findOrCreateAddress(ResourcesAddress $kycAddress): Address
    {
        return $this->application->refresh()->addresses->first(
            fn (Address $address) => $kycAddress->sanitisedStreetNumber() === $address->street_number &&
                $kycAddress->sanitisedStreetType() === $address->street_type &&
                $kycAddress->sanitisedStreetName() === $address->street_name &&
                $kycAddress->sanitisedSuburb() === $address->suburb &&
                $kycAddress->sanitisedState() === $address->state &&
                $kycAddress->sanitisedPostcode() === $address->postcode &&
                $kycAddress->countryName === $address->country
        ) ?: $this->application->addresses()->save(Address::make());
    }

    private function findOrCreateOccupancy(Address $address, Person $person): Occupancy
    {
        return $this->application->refresh()->occupancies->first(
            fn (Occupancy $occupancy) => $occupancy->address_id === (string) $address->id
                && $occupancy->person_id === (string) $person->id
        ) ?: $this->application->occupancies()->save(Occupancy::make());
    }
}
