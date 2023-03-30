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
use App\Nodifi\FillApplication\Exceptions\FillApplicationHttpException;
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
use Illuminate\Support\Str;

class SimpleKyc extends FillApplicationStrategy
{
    private CreateApplicationApiResponse $createApplicationResponse;

    private GetApplicationDataApiResponse $getApplicationDataResponse;

    public function __construct(private Client $client, string $applicationGuid, array $parameters)
    {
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

    private function retrieveData(): self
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
        }

        return $this;
    }

    private function fillBusinessRole(): self
    {
        $businessOverview = $this->getApplicationDataResponse->businessOverview();

        $business = tap($this->findOrCreateRootBusiness())->update([
            'abn_number' => Str::of($businessOverview->businessNumber)->trim(),
            'acn_number' => Str::of($businessOverview->companyNumber)->trim(),
            'business_legal_name' => Str::of($businessOverview->legalBusinessName)->trim()->substr(0, 255)->title(),
            'registered_business_name' => Str::of($this->getApplicationDataResponse->entitiesDetail()?->name)->trim()->substr(0, 255)->title(),
            'nature_of_business' => Str::of($businessOverview->lineOfBusiness)->trim()->substr(0, 80),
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
            function ($business) {
                $business->kind()->associate(KindsBusiness::company()->value);
                $this->createPart(KindsPart::applicant(), $this->application->loan, $business);
                $this->application->refresh();
            }
        );
    }

    private function createBeneficialOwner(Shareholder $shareholder, Business $business): Person|Business|null
    {
        if ($shareholder->isPerson()) {
            return $this->createIndividualBeneficialOwner($shareholder, $business);
        } elseif ($shareholder->isCompany()) {
            return $this->createCompanyBeneficialOwner($shareholder, $business);
        }

        return null;
    }

    private function createCompanyBeneficialOwner(Shareholder $shareholder, Business $business): Business
    {
        return tap(
            $this->findOrCreateBusiness($shareholder->nameUnstructured),
            function (Business $childBusiness) use ($shareholder, $business) {
                $childBusiness->kind()->associate(KindsBusiness::company()->value);
                $this->createPart(KindsPart::beneficialOwner(), $business, $childBusiness);

                $childBusiness->update([
                    'business_legal_name' => Str::of($shareholder->nameUnstructured)->trim()->substr(0, 256)->title(),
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
            $this->findOrCreatePerson($shareholder->firstName, $shareholder->middleName, $shareholder->lastName),
            function (Person $person) use ($shareholder, $business) {
                $person->kind()->associate(KindsPerson::individual()->value);
                $this->createPart(KindsPart::beneficialOwner(), $business, $person);

                $data = [
                    'first_name' => Str::of($shareholder->firstName)->trim()->substr(0, 40)->title(),
                    'middle_name' => Str::of($shareholder->middleName)->trim()->substr(0, 40)->title(),
                    'last_name' => Str::of($shareholder->lastName)->trim()->substr(0, 40)->title(),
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

    private function createPart(KindsPart $kind, Model $parent, Model $child): Part
    {
        return tap($this->application->parts()->save(Part::make()), function (Part $part) use ($kind, $parent, $child) {
            $part->kind()->associate($kind->value);
            $part->parent()->associate($parent);
            $part->child()->associate($child);
            $part->save();
        });
    }

    private function createDirector(OfficerRole $officerRole, Business $business): Person
    {
        return tap($this->application->people()->save(Person::make()), function (Person $person) use ($officerRole, $business) {
            $person->kind()->associate(KindsPerson::individual()->value);
            $this->createPart(KindsPart::director(), $business, $person);
            $this->createDirectorIncome($person, $business, $officerRole);

            $person->update([
                'first_name' => Str::of($officerRole->firstName)->trim()->substr(0, 40)->title(),
                'middle_name' => Str::of($officerRole->middleName)->trim()->substr(0, 40)->title(),
                'last_name' => Str::of($officerRole->lastName)->trim()->substr(0, 40)->title(),
                'date_of_birth' => $officerRole->dateOfBirth,
            ]);

            if (filled($officerRole->residentialAddress)) {
                $this->createOccupancy($this->createAddress($officerRole->residentialAddress), $person);
            }
        });
    }

    private function createAddress(ResourcesAddress $kycAddress): Address
    {
        return tap(
            $this->findOrCreateAddress($kycAddress),
            fn (Address $address) => tap($address)->update([
                'street_number' => Str::of($kycAddress->number)->trim()->substr(0, 40)->upper(),
                'street_type' => Str::of($kycAddress->street)->trim()->afterLast(' ')->substr(0, 50)->title(),
                'street_name' => Str::of($kycAddress->street)->trim()->beforeLast(' ')->substr(0, 256)->title(),
                'suburb' => Str::of($kycAddress->suburb)->trim()->substr(0, 256)->title(),
                'state' => Str::of($kycAddress->state)->trim()->substr(0, 256)->upper(),
                'postcode' => Str::of($kycAddress->postalCode)->trim()->substr(0, 20),
                'country' => Str::of($kycAddress->countryName),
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
            fn ($person) => strtoupper($person->first_name) === trim(strtoupper($firstName))
                && strtoupper($person->middle_name) == trim(strtoupper($middleName))
                && strtoupper($person->last_name) == trim(strtoupper($lastName))
        ) ?: $this->application->people()->save(Person::make());
    }

    private function findOrCreateBusiness(string $legalName = ''): Business
    {
        $sanitisedName = Str::of($legalName)->trim()->substr(0, 256)->title();

        return $this->application->refresh()->businesses->first(
            fn ($business) => $business->business_legal_name === $sanitisedName
        ) ?: $this->application->people()->save(Business::make());
    }

    private function findOrCreateAddress(ResourcesAddress $kycAddress): Address
    {
        return $this->application->refresh()->addresses->first(
            function ($address) use ($kycAddress) {
                return Str::of($kycAddress->number)->trim()->substr(0, 40)->upper()->exactly($address->street_number) &&
                Str::of($kycAddress->street)->trim()->afterLast(' ')->substr(0, 50)->title()->exactly($address->street_type) &&
                Str::of($kycAddress->street)->trim()->beforeLast(' ')->substr(0, 256)->title()->exactly($address->street_name) &&
                Str::of($kycAddress->suburb)->trim()->substr(0, 256)->title()->exactly($address->suburb) &&
                Str::of($kycAddress->state)->trim()->substr(0, 256)->upper()->exactly($address->state) &&
                Str::of($kycAddress->postalCode)->trim()->substr(0, 20)->exactly($address->postcode) &&
                Str::of($kycAddress->countryName)->exactly($address->country);
            }
        ) ?: $this->application->addresses()->save(Address::make());
    }

    private function findOrCreateOccupancy(Address $address, Person $person): Occupancy
    {
        return $this->application->refresh()->occupancies->first(
            fn ($occupancy) => $occupancy->address_id === $address->id && $occupancy->person_id === $person->id
        ) ?: $this->application->occupancies()->save(Occupancy::make());
    }
}
