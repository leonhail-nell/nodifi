<?php

declare(strict_types=1);

namespace App\Nodifi\FillApplication;

use App\Events\SimpleKycRequestSent;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Business as KindsBusiness;
use App\Nodifi\Enum\Kinds\Part as KindsPart;
use App\Nodifi\Enum\Kinds\Person as KindsPerson;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\BusinessOverview;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\EntitiesDetail;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\InterestedPersons;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationDataResponse;
use App\Nodifi\Support\FullName;
use Carbon\CarbonInterface;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpKernel\Exception\HttpException;

class SimpleKyc extends FillApplicationStrategy
{
    private Application $createApplicationResponse;

    private GetApplicationDataResponse $getApplicationDataResponse;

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
        abort_if(
            is_null($this->application->loan),
            Response::HTTP_BAD_REQUEST,
            'Can only fill roles for applications with a loan.'
        );

        abort_unless(
            $this->application->applicationType() === (string) ApplicationType::commercialCompany(),
            Response::HTTP_BAD_REQUEST,
            'Can only fill roles for commercial company applications.'
        );

        return $this;
    }

    private function retrieveData(): self
    {
        $createApplicationRequest = new Application($this->requestParameters());

        try {
            $this->createApplicationResponse = $this->client->createApplication($createApplicationRequest);

            $this->getApplicationDataResponse = retry(
                Config::get('services.simplekyc.polling_attempts'),
                fn () => $this->client->getApplicationData($this->createApplicationResponse),
                Config::get('services.simplekyc.polling_interval'),
                fn (Exception $ex) => $ex instanceof SimpleKycClientException
            );
        } catch (SimpleKycClientException $ex) {
            throw new HttpException(400, 'Failed to fill application.', $ex);
        }

        return $this;
    }

    private function fillBusinessRole(): self
    {
        $business = $this->findOrCreateBusiness();
        $businessOverview = $this->businessOverview();

        $business->abn_number = $businessOverview->businessNumber;
        $business->acn_number = $businessOverview->companyNumber;
        $business->business_legal_name = Str::substr($businessOverview->legalBusinessName, 0, 255);
        $business->registered_business_name = Str::substr($this->entitiesDetail()->name, 0, 255);
        $business->nature_of_business = Str::substr($businessOverview->lineOfBusiness, 0, 80);
        $business->deposit_available = 'No';
        $business->last_tax_return_available = 'No';
        $business->cash_flow_forecast_available = 'No';
        $business->business_phone_number = '';
        $business->date_registered_abn = $this->dateRegisteredAbn();
        $business->gst_registered = is_null($this->dateRegisteredGst()) ? 'No' : 'Yes';
        $business->date_registered_gst = $this->dateRegisteredGst();
        $business->save();

        return $this;
    }

    private function fillPersonRoles(): self
    {
        $this->directors()->each(function (InterestedPersons $director) {
            /** @var \App\Models\Application\Person $person */
            $person = $this->application->people()->save(Person::create());
            $person->kind()->associate(KindsPerson::individual()->value);

            $name = FullName::make($director->name);
            $person->first_name = $name->firstName();
            $person->middle_name = $name->middleNames();
            $person->last_name = $name->lastName();
            $person->date_of_birth = $director->dob;
            $person->save();

            /** @var \App\Models\Application\Part $part */
            $part = $this->application->parts()->save(Part::create());
            $part->kind()->associate(KindsPart::director()->value);
            $part->parent()->associate($this->findOrCreateBusiness());
            $part->child()->associate($person);
            $part->save();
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

    private function businessOverview(): BusinessOverview
    {
        return $this->getApplicationDataResponse->data->businessOverview;
    }

    private function entitiesDetail(): EntitiesDetail
    {
        return tap(
            collect($this->getApplicationDataResponse->data->entitiesDetail)
                ->where('entityDetails.businessNumber', $this->businessOverview()->businessNumber)
                ->first(),
            function ($entitiesDetail) {
                throw_if(
                    is_null($entitiesDetail),
                    new Exception('cannot fill application as the data is not available.')
                );
            }
        );
    }

    private function dateRegisteredAbn(): ?CarbonInterface
    {
        return collect($this->entitiesDetail()
                ->abrHistoricalDetails
                ->abnStatus)
            ->where('value', 'Active')
            ->first()
            ?->from;
    }

    private function dateRegisteredGst(): ?CarbonInterface
    {
        return collect($this->entitiesDetail()
                ->abrHistoricalDetails
                ->gst)
            ->where('value', 'Registered')
            ->first()
            ?->effectiveFrom;
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\InterestedPersons>
     */
    private function directors(): Collection
    {
        return collect($this->getApplicationDataResponse->data->interestedPersons)
            ->filter(fn (InterestedPersons $person) => Str::of($person->roles)
                ->explode(', ')
                ->contains('Director'));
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
