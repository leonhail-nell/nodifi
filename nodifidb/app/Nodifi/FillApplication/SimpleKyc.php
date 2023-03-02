<?php

declare(strict_types=1);

namespace App\Nodifi\FillApplication;

use App\Models\Application\Business;
use App\Models\Application\Kind;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Business as KindsBusiness;
use App\Nodifi\Enum\Kinds\Part as KindsPart;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\BusinessOverview;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\EntitiesDetail;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationDataResponse;
use Carbon\Carbon;
use Exception;
use Ramsey\Uuid\Uuid;

class SimpleKyc extends FillApplicationStrategy
{
    private ?Application $createApplicationResponse = null;

    private ?GetApplicationDataResponse $getApplicationDataResponse = null;

    public function __construct(private Client $client, string $applicationGuid, array $parameters)
    {
        parent::__construct($applicationGuid, $parameters);
    }

    protected function strategy(): void
    {
        $this
            ->validateCommercialCompany()
            ->retrieveData()
            ->logRequest()
            ->fillBusinessRole()
            ->fillPersonRoles();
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
            422,
            'Can only fill roles for applications with a loan.'
        );

        abort_unless(
            $this->application->applicationType() === (string) ApplicationType::commercialCompany(),
            422,
            'Can only fill roles for commercial company applications.'
        );

        return $this;
    }

    private function retrieveData(): self
    {
        $createApplicationRequest = new Application([
            'abn' => $this->getParameter('abn'),
            'acn' => $this->getParameter('acn'),
            'referenceId' => Uuid::uuid4()->toString(),
        ]);

        $this->createApplicationResponse = $this->client->createApplication($createApplicationRequest);

        $this->getApplicationDataResponse = retry(
            4,
            fn () => $this->client->getApplicationData($this->createApplicationResponse),
            20000,
            fn (Exception $ex) => $ex instanceof SimpleKycClientException
        );

        return $this;
    }

    private function logRequest(): self
    {
        return $this;
    }

    private function fillBusinessRole(): self
    {
        $business = $this->findOrCreateBusiness();

        $this->fillBusiness($business);

        $business->save();

        return $this;
    }

    private function fillPersonRoles(): self
    {
        return $this;
    }

    private function findOrCreateBusiness(): Business
    {
        $business = $this->application
            ->loan
            ->childParts
            ->firstWhere('kind_id', KindsPart::applicant()->value)
            ?->child;

        if (! $business) {
            $business = $this->application->businesses()->save(
                Business::create()
            );
            $business->kind()->associate(Kind::firstWhere('id', KindsBusiness::company()->value));

            /** @var \App\Models\Application\Part */
            $part = $this->application->parts()->save(Part::create());
            $part->parent()->associate($this->application->loan);
            $part->child()->associate($business);
            $part->kind()->associate(Kind::firstWhere('id', KindsPart::applicant()->value));
            $part->save();
        }

        return $business;
    }

    private function fillBusiness(Business $business): Business
    {
        $businessOverview = $this->businessOverview();

        $business->abn_number = $businessOverview->businessNumber;
        $business->acn_number = $businessOverview->companyNumber;
        $business->business_legal_name = $businessOverview->legalBusinessName;
        $business->registered_business_name = $this->entitiesDetail()->name;
        $business->nature_of_business = $businessOverview->lineOfBusiness;
        $business->deposit_available = 'No';
        $business->last_tax_return_available = 'No';
        $business->cash_flow_forecast_available = 'No';
        $business->business_phone_number = '';
        $business->date_registered_abn = $this->dateRegisteredAbn();
        $business->gst_registered = is_null($this->dateRegisteredGst()) ? 'No' : 'Yes';
        $business->date_registered_gst = $this->dateRegisteredGst();

        return $business;
    }

    private function businessOverview(): BusinessOverview
    {
        throw_if(
            is_null($this->getApplicationDataResponse->data->businessOverview ?? null),
            new Exception('cannot fill application as the data is not available.')
        );

        return $this->getApplicationDataResponse->data->businessOverview;
    }

    private function entitiesDetail(): EntitiesDetail
    {
        /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\EntitiesDetail */
        return tap(
            collect($this->getApplicationDataResponse->data->entitiesDetail)
                ->where('entityDetails.entityType', 'Company')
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

    private function dateRegisteredAbn(): ?Carbon
    {
        return collect($this->entitiesDetail()
                ->abrHistoricalDetails
                ->abnStatus)
            ->where('value', 'Active')
            ->first()
            ?->from;
    }

    private function dateRegisteredGst(): ?Carbon
    {
        return collect($this->entitiesDetail()
                ->abrHistoricalDetails
                ->gst)
            ->where('value', 'Registered')
            ->first()
            ?->effectiveFrom;
    }
}
