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
use App\Nodifi\FillApplication\Exceptions\FillApplicationHttpException;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use App\Nodifi\SimpleKyc\Verify\Resources\CreateApplicationApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\EntityDetail;
use App\Nodifi\SimpleKyc\Verify\Resources\EntityDetails;
use App\Nodifi\SimpleKyc\Verify\Resources\GetApplicationDataApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\OfficerRole;
use Carbon\CarbonInterface;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use League\ISO3166\ISO3166;
use Ramsey\Uuid\Uuid;

class SimpleKyc extends FillApplicationStrategy
{
    private CreateApplicationApiResponse $createApplicationResponse;

    private GetApplicationDataApiResponse $getApplicationDataResponse;

    private string $referenceId;

    public function __construct(private Client $client, string $applicationGuid, array $parameters)
    {
        $this->referenceId = Uuid::uuid4()->toString();

        parent::__construct($applicationGuid, $parameters);
    }

    protected function strategy(): void
    {
        $this
            ->validateCommercialCompany()
            ->retrieveData()
            ->fillBusinessRole()
            ->refreshApplication()
            ->fillPersonRoles();
    }

    protected function log(): void
    {
        SimpleKycRequestSent::dispatch(
            $this->application,
            $this->requestParameters(),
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
        $businessOverview = $this->businessOverview();

        $this->findOrCreateBusiness()->update([
            'abn_number' => Str::of($businessOverview->businessNumber)->trim(),
            'acn_number' => Str::of($businessOverview->companyNumber)->trim(),
            'business_legal_name' => Str::of($businessOverview->legalBusinessName)->trim()->substr(0, 255)->title(),
            'registered_business_name' => Str::of($this->entitiesDetail()->name)->trim()->substr(0, 255)->title(),
            'nature_of_business' => Str::of($businessOverview->lineOfBusiness)->trim()->substr(0, 80),
            'deposit_available' => 'No',
            'last_tax_return_available' => 'No',
            'cash_flow_forecast_available' => 'No',
            'business_phone_number' => '',
            'date_registered_abn' => $this->dateRegisteredAbn(),
            'gst_registered' => is_null($this->dateRegisteredGst()) ? 'No' : 'Yes',
            'date_registered_gst' => $this->dateRegisteredGst(),
        ]);

        return $this;
    }

    private function fillPersonRoles(): self
    {
        $this->directors()->each(function (OfficerRole $director) {
            /** @var \App\Models\Application\Person $person */
            $person = $this->application->people()->save(Person::create());
            $person->kind()->associate(KindsPerson::individual()->value);

            $person->first_name = Str::of($director->firstName)->trim()->substr(0, 40)->title();
            $person->middle_name = Str::of($director->middleName)->trim()->substr(0, 40)->title();
            $person->last_name = Str::of($director->lastName)->trim()->substr(0, 40)->title();
            $person->date_of_birth = $director->dateOfBirth;
            $person->save();

            /** @var \App\Models\Application\Part $part */
            $part = $this->application->parts()->save(Part::create());
            $part->kind()->associate(KindsPart::director()->value);
            $part->parent()->associate($this->findOrCreateBusiness());
            $part->child()->associate($person);
            $part->save();

            // Create an address record for each director.
            if (! is_null($director->residentialAddress)) {
                /** @var \App\Models\Application\Address $address */
                $address = $this->application->addresses()->save(Address::create());
                $address->street_number = Str::of($director->residentialAddress->number)->trim()->substr(0, 40)->upper();

                // Without a smart way of parsing the address, we must assume
                // the last word of the address is the street type.
                $address->street_type = Str::of($director->residentialAddress->street)->trim()->afterLast(' ')->substr(0, 50)->title();
                $address->street_name = Str::of($director->residentialAddress->street)->trim()->beforeLast(' ')->substr(0, 256)->title();

                $address->suburb = Str::of($director->residentialAddress->suburb)->trim()->substr(0, 256)->title();
                $address->state = Str::of($director->residentialAddress->state)->trim()->substr(0, 256)->upper();
                $address->postcode = Str::of($director->residentialAddress->postalCode)->trim()->substr(0, 20);
                $address->country = Str::of($director->residentialAddress->countryName)->toISO3166(ISO3166::KEY_NAME);
                $address->save();

                // Create occupancy.
                /** @var \App\Models\Application\Occupancy $occupancy */
                $occupancy = $this->application->occupancies()->save(Occupancy::create());
                $occupancy->occupancy_situation = Occupancy::OCCUPANCY_CURRENT;
                $occupancy->address()->associate($address);
                $occupancy->person()->associate($person);
                $occupancy->save();
            }

            // Create an income record for each director.
            /** @var \App\Models\Application\Income $income */
            $income = $this->application->incomes()->save(Income::create());
            $income->start_date = $director->appointedDate;
            $income->business_name = Str::of($this->businessOverview()->legalBusinessName)->trim()->substr(0, 256)->title();
            $income->income_situation = IncomeSituation::current();
            $income->employment_job_status = EmploymentJobStatus::selfEmployedCompany();
            $income->kind()->associate(KindsIncome::companyDirector());
            $income->people()->attach($person);
            $income->save();
        });

        return $this;
    }

    private function refreshApplication()
    {
        $this->application->refresh();

        return $this;
    }

    private function findOrCreateBusiness(): Business
    {
        $business = $this->application
            ->loan
            ->childParts
            ->firstWhere('kind_id', KindsPart::applicant()->value)
            ?->child;

        if (is_null($business)) {
            /** @var \App\Models\Application\Business $business */
            $business = $this->application->businesses()->save(
                Business::create()
            );
            $business->kind()->associate(KindsBusiness::company()->value);

            /** @var \App\Models\Application\Part $part */
            $part = $this->application->parts()->save(Part::create());
            $part->kind()->associate(KindsPart::applicant()->value);
            $part->parent()->associate($this->application->loan);
            $part->child()->associate($business);
            $part->save();
        }

        return $business;
    }

    private function businessOverview(): EntityDetails
    {
        return $this->getApplicationDataResponse->data->businessOverview;
    }

    private function entitiesDetail(): EntityDetail
    {
        return tap(
            collect($this->getApplicationDataResponse->data->entitiesDetail)
                ->where('entityDetails.legalBusinessName', $this->businessOverview()->legalBusinessName)
                ->first(),
            function ($entitiesDetail) {
                throw_if(
                    is_null($entitiesDetail),
                    FillApplicationHttpException::dataUnavailable()
                );
            }
        );
    }

    private function dateRegisteredAbn(): ?CarbonInterface
    {
        return collect($this->entitiesDetail()->abrHistoricalDetails->abnStatus)
            ->where('value', 'Active')
            ->first()
            ?->effectiveFrom;
    }

    private function dateRegisteredGst(): ?CarbonInterface
    {
        return collect($this->entitiesDetail()->abrHistoricalDetails->gst)
            ->where('value', 'Registered')
            ->first()
            ?->effectiveFrom;
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Nodifi\SimpleKyc\Verify\Resources\OfficerRole>
     */
    private function directors(): Collection
    {
        return collect($this->entitiesDetail()->officerRoles)
            ->filter(fn (OfficerRole $officer) => $officer->officerRole->contains('Director'));
    }

    private function requestParameters(): array
    {
        return [
            'abn' => $this->getParameter('abn'),
            'acn' => $this->getParameter('acn'),
            'referenceId' => $this->referenceId,
        ];
    }
}
