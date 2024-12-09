<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use App\Equifax\Exceptions\CompanyFileCurrentException;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Vyuldashev\XmlToArray\XmlToArray;

class CompanyFileCurrentData extends EquifaxResponseData
{
    public function __construct(
        public ?string $equifaxId,
        public ?string $searchDate,
        public ?string $registrySummary,
        public CompanyData $company,
        public OrganisationData $organisation,

        #[DataCollectionOf(AddressData::class)]
        public DataCollection $addresses,

        #[DataCollectionOf(OfficerData::class)]
        public DataCollection $officers,

        public ShareStructureData $shareStructure,

        #[DataCollectionOf(ShareHoldingData::class)]
        public DataCollection $shareHoldings,

        #[DataCollectionOf(DocumentData::class)]
        public DataCollection $documents,
    ) {}

    public static function fromCompanyFileCurrent(string $xml): self
    {
        $result = static::ensureValidResponse($xml);

        $company = Arr::get($result,
            'soapenv:Body.ns5:company-file-current-response.ns5:company-file', []);
        $addresses = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:company-addresses.ns7:company-address', []);
        $officers = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:company-officers.ns7:company-officer', []);
        $shareHoldings = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:share-holdings.ns7:share-holding', []);
        $documents = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:document-list.ns7:document', []);

        return new self(
            equifaxId: Arr::get($result, 'soapenv:Header.wsa:MessageID'),
            searchDate: Arr::get($company, 'ns5:last-asic-search-date'),
            registrySummary: Arr::get($company, 'ns5:australian-business-registry-summary.ns6:general-messages.ns6:general-message.ns6:message-string'),
            company: CompanyData::fromArray(Arr::get($company,
                'ns5:asic-organisation-extract.ns7:company-details', [])),
            organisation: OrganisationData::fromArray(Arr::get($company,
                'ns5:asic-organisation-extract.ns7:organisation-details.ns7:organisation-detail', [])),
            addresses: AddressData::collection(collect($addresses)->map(
                fn ($address) => AddressData::fromArray($address)
            )),
            officers: OfficerData::collection(collect($officers)->map(
                fn ($officer) => OfficerData::fromArray($officer)
            )),
            shareStructure: ShareStructureData::fromArray(Arr::get($company,
                'ns5:asic-organisation-extract.ns7:share-structure.ns7:share-capital', [])),
            shareHoldings: ShareHoldingData::collection(collect($shareHoldings)->map(
                fn ($shareHolding) => ShareHoldingData::fromArray($shareHolding)
            )),
            documents: DocumentData::collection(collect($documents)->map(
                fn ($document) => DocumentData::fromArray($document)
            )),
        );
    }

    /**
     * @throws \App\Equifax\Exceptions\CompanyFileCurrentException
     */
    public static function ensureValidResponse(string $xml)
    {
        $result = XmlToArray::convert($xml)['soapenv:Envelope'] ?? [];

        throw_if(
            Arr::exists($result['soapenv:Body']['soapenv:Fault']['soapenv:Detail'] ?? [], 'l7:policyResult'),
            CompanyFileCurrentException::unauthorized($result['soapenv:Body'], Response::HTTP_UNAUTHORIZED, $xml),
        );

        throw_if(
            Arr::exists($result['soapenv:Body']['company-file-current-response'] ?? [], 'error'),
            CompanyFileCurrentException::invalidRequest($result['soapenv:Body'], Response::HTTP_BAD_REQUEST, $xml),
        );

        return $result;
    }
}
