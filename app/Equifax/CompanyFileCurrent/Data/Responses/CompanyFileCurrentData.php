<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Equifax\Concerns\FormatsArray;
use App\Equifax\Data\EquifaxResponseData;
use App\Equifax\Enums\YesNo;
use App\Equifax\Exceptions\CompanyFileCurrentException;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Vyuldashev\XmlToArray\XmlToArray;

class CompanyFileCurrentData extends EquifaxResponseData
{
    use FormatsArray;

    public function __construct(
        public ?string $equifaxId,
        public ?Carbon $searchDate,
        public YesNo $hasExternalAdminDocuments,
        public RegistrySummaryData $registrySummary,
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

        #[DataCollectionOf(DocumentData::class)]
        public DataCollection $externalAdminDocuments,

        #[DataCollectionOf(DocumentData::class)]
        public DataCollection $preAsicDocuments,

        #[DataCollectionOf(FinancialReportData::class)]
        public DataCollection $financialReports,

        #[DataCollectionOf(AnnualReturnData::class)]
        public DataCollection $annualReturns,

        #[DataCollectionOf(ChargeData::class)]
        public DataCollection $charges,

        public Collection $generalMessages,

        public bool $adversePresent,
    ) {}

    public static function fromCompanyFileCurrent(string $xml): self
    {
        $result = static::ensureValidResponse($xml);

        $company = Arr::get($result,
            'soap:Body.ns5:company-file-current-response.ns5:company-file') ?: [];
        $addresses = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:company-addresses.ns7:company-address') ?: [];
        $officers = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:company-officers.ns7:company-officer') ?: [];
        $shareHoldings = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:share-holdings.ns7:share-holding') ?: [];
        $documents = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:document-list.ns7:document') ?: [];
        $externalDocuments = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:external-administration-documents.ns7:adminstration-document-detail') ?: [];
        $preAsicDocuments = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:pre-asic-document-list.ns7:pre-asic-document') ?: [];
        $financialReports = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:financial-reports.ns7:financial-report') ?: [];
        $annualReturns = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:annual-returns.ns7:annual-return') ?: [];
        $charges = Arr::get($company,
            'ns5:asic-organisation-extract.ns7:charges.ns7:charge') ?: [];
        $generalMessages = Arr::get($company,
            'cfc:general-messages.cfc:general-message') ?: [];

        return new self(
            equifaxId: Arr::get($result, 'soapenv:Header.wsa:MessageID'),
            searchDate: Carbon::make(Arr::get($company, 'ns5:last-asic-search-date')),
            hasExternalAdminDocuments: filled($externalDocuments) ? YesNo::Yes : YesNo::No,
            registrySummary: RegistrySummaryData::fromArray(Arr::get($company, 'ns5:australian-business-registry-summary') ?: []),
            company: CompanyData::fromArray(Arr::get($company,
                'ns5:asic-organisation-extract.ns7:company-details') ?: []),
            organisation: OrganisationData::fromArray(Arr::get($company,
                'ns5:asic-organisation-extract.ns7:organisation-details.ns7:organisation-detail') ?: []),
            addresses: AddressData::collect(collect(self::toInnerArrayItem($addresses))->map(
                fn ($address) => AddressData::fromArray($address)
            ), DataCollection::class),
            officers: OfficerData::collect(collect(self::toInnerArrayItem($officers))->map(
                fn ($officer) => OfficerData::fromArray($officer)
            ), DataCollection::class),
            shareStructure: ShareStructureData::fromArray(Arr::get($company,
                'ns5:asic-organisation-extract.ns7:share-structure.ns7:share-capital') ?: []),
            shareHoldings: ShareHoldingData::collect(collect(self::toInnerArrayItem($shareHoldings))->map(
                fn ($shareHolding) => ShareHoldingData::fromArray($shareHolding)
            ), DataCollection::class),
            documents: DocumentData::collect(collect(self::toInnerArrayItem($documents))->map(
                fn ($document) => DocumentData::fromArray($document)
            ), DataCollection::class),
            externalAdminDocuments: DocumentData::collect(collect(self::toInnerArrayItem($externalDocuments))->map(
                fn ($externalDocument) => DocumentData::fromArray($externalDocument)
            ), DataCollection::class),
            preAsicDocuments: DocumentData::collect(collect(self::toInnerArrayItem($preAsicDocuments))->map(
                fn ($preAsicDocument) => DocumentData::fromArray($preAsicDocument)
            ), DataCollection::class),
            financialReports: FinancialReportData::collect(collect(self::toInnerArrayItem($financialReports))->map(
                fn ($financialReport) => FinancialReportData::fromArray($financialReport)
            ), DataCollection::class),
            annualReturns: AnnualReturnData::collect(collect(self::toInnerArrayItem($annualReturns))->map(
                fn ($annualReturn) => AnnualReturnData::fromArray($annualReturn)
            ), DataCollection::class),
            charges: ChargeData::collect(collect(self::toInnerArrayItem($charges))->map(
                fn ($charge) => ChargeData::fromArray($charge)
            ), DataCollection::class),
            generalMessages: collect(self::toInnerArrayItem($generalMessages))->map(
                fn ($generalMessage) => trim(Arr::get($generalMessage, 'cfc:message-string', ''))
            ),
            adversePresent: filter_var(Arr::get($company, 'ns5:credit-data.ns5:adverse-present') ?: false, FILTER_VALIDATE_BOOLEAN),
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
            CompanyFileCurrentException::unauthorized($result['soap:Body'] ?? [], Response::HTTP_UNAUTHORIZED, $xml),
        );

        throw_if(
            Arr::exists($result['soap:Body']['soapenv:Fault']['soapenv:Detail'] ?? [], 'l7:policyResult'),
            CompanyFileCurrentException::unauthorized($result['soap:Body'] ?? [], Response::HTTP_UNAUTHORIZED, $xml),
        );

        throw_if(
            Arr::exists($result['soap:Body']['company-file-current-response'] ?? [], 'error'),
            CompanyFileCurrentException::invalidRequest($result['soap:Body'] ?? [], Response::HTTP_BAD_REQUEST, $xml),
        );

        return $result;
    }
}
