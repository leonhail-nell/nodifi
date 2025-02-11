<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data\Responses;

use App\Data\Data;
use App\Equifax\Ppsr\Exceptions\PpsrException;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Vyuldashev\XmlToArray\XmlToArray;

class SearchResultData extends Data
{
    public function __construct(
        public ?string $searchNumber,
        public ?string $searchCertificateNumber,
        public ?string $searchCertificateFile,
        public ?string $searchCertificateFileName,
        #[DataCollectionOf(PpsrRegistrationData::class)]
        public DataCollection $registrations,
    ) {}

    public static function fromString(string $xml): self
    {
        $array = XmlToArray::convert($xml)['env:Envelope']['env:Body'] ?? [];

        static::ensureValidResponse($array, $xml);

        $result = $array[self::resolvePpsrKey($array)] ?? [];

        return new static(
            searchNumber: Arr::get($result, 'ns5:SearchBySerialNumberResponseType.ns5:SearchSummary.ns5:SearchNumber') ??
                    Arr::get($result, 'ns5:SearchByRegistrationNumberResponseType.ns5:SearchSummary.ns5:SearchNumber'),
            searchCertificateNumber: Arr::get($result, 'ns5:RetrieveSearchCertificateResponseType.ns5:SearchCertificateNumber') ??
                    Arr::get($result, 'ns6:searchCertificateNumber'),
            searchCertificateFile: Arr::get($result, 'ns5:RetrieveSearchCertificateResponseType.ns5:SearchCertificateFile'),
            searchCertificateFileName: Arr::get($result, 'ns5:RetrieveSearchCertificateResponseType.ns5:SearchCertificateFileName'),
            registrations: PpsrRegistrationData::fromArray(self::resolveResultDetails($result)),
        );
    }

    private static function resolvePpsrKey(array $result): ?string
    {
        return match (true) {
            ! empty(Arr::get($result, 'v:serialNumberSearchResponse')) => 'v:serialNumberSearchResponse',
            ! empty(Arr::get($result, 'v:registrationNumberSearchResponse')) => 'v:registrationNumberSearchResponse',
            ! empty(Arr::get($result, 'v:obtainSearchCertificateResponse')) => 'v:obtainSearchCertificateResponse',
            ! empty(Arr::get($result, 'v:retrieveSearchCertificateResponse')) => 'v:retrieveSearchCertificateResponse',
            default => null
        };
    }

    /**
     * @throws \App\Equifax\Ppsr\Exceptions\PpsrException
     */
    private static function ensureValidResponse(array $result, string $xml)
    {
        throw_unless(
            is_null(Arr::get($result, 'env:Fault.Detail.ns11:VedaValidationFaultDetail')),
            PpsrException::invalidRequest($result, Response::HTTP_BAD_REQUEST, $xml),
        );
    }

    private static function resolveResultDetails(array $result): ?array
    {
        return match (true) {
            ! empty(Arr::get($result, 'ns5:SearchBySerialNumberResponseType')) => Arr::get($result, 'ns5:SearchBySerialNumberResponseType.ns5:SearchResult.ns5:ResultDetails'),
            ! empty(Arr::get($result, 'ns5:SearchByRegistrationNumberResponseType')) => Arr::get($result, 'ns5:SearchByRegistrationNumberResponseType.ns5:SearchResult.ns5:ResultDetails'),
            default => []
        };
    }
}
