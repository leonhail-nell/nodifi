<?php

declare(strict_types=1);

namespace App\Equifax\Data\PreviousEnquiry\Responses;

use App\Data\Data;
use App\Equifax\Exceptions\EquifaxClientException;
use App\Equifax\Exceptions\ScoreSeekerClientException;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Spatie\ArrayToXml\ArrayToXml;

class PdfData extends Data
{
    public function __construct(
        public string $binaryId,
        public string $enquiryId,
        public string $enquiryTime,
    ) {}

    public static function fromArray(array $result)
    {
        static::ensureValidResponse($result);

        return new static(
            binaryId: Arr::get($result, 'pe:response.pe:binaryData._value') ?: '',
            enquiryId: Arr::get($result, 'pe:response.pe:enquiryId'),
            enquiryTime: Arr::get($result, 'pe:response.pe:enquiryTime'),
        );
    }

    /**
     * @throws ScoreSeekerClientException
     */
    private static function ensureValidResponse(array $result)
    {
        $xml = (new ArrayToXml($result))
            ->prettify()
            ->dropXmlDeclaration()
            ->toXml();

        if (Arr::exists($result, 'soapenv:Fault')) {
            throw_if(
                str_contains($result['soapenv:Fault']['faultstring'], 'Policy Falsified'),
                EquifaxClientException::invalidRequest($result, Response::HTTP_BAD_REQUEST, $xml),
            );

            throw_if(
                Str::contains($result['soapenv:Fault']['faultstring'], ['010031', '030003']),
                EquifaxClientException::notFound($result, Response::HTTP_NOT_FOUND, $xml)
            );
        }
    }
}
