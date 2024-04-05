<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply\Responses;

use App\Data\Data;
use App\Equifax\Exceptions\EquifaxClientException;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Vyuldashev\XmlToArray\XmlToArray;

class EquifaxApplyData extends Data
{
    public function __construct(
        public ?string $equifaxId,
    ) {
    }

    public static function fromEquifaxApply(string $xml): static
    {
        $result = static::ensureValidResponse($xml);

        return new static(
            equifaxId: Arr::get($result, 'vs:response.vs:product-header.vs:enquiry-id'),
        );
    }

    /**
     * @throws \App\Equifax\Exceptions\EquifaxClientException
     */
    private static function ensureValidResponse(string $xml)
    {
        $result = XmlToArray::convert(
            preg_replace("/>[\\s\r\n]*</", '><', $xml)
        )['soapenv:Envelope']['soapenv:Body'] ?? [];

        throw_if(
            Arr::exists($result, 'soapenv:Fault'),
            EquifaxClientException::invalidRequest($result, Response::HTTP_BAD_REQUEST, $xml),
        );

        throw_if(
            Arr::exists($result['vs:response'], 'vs:general-messages'),
            EquifaxClientException::notFound($result, Response::HTTP_NOT_FOUND, $xml)
        );

        throw_if(
            Arr::exists($result['vs:response'], 'vs:errors'),
            EquifaxClientException::unsupportedScorecardId($result, Response::HTTP_BAD_REQUEST, $xml)
        );

        throw_if(
            Arr::exists($result['vs:response']['vs:product-data'] ?? [], 'vs:file-ban-report'),
            EquifaxClientException::bannedFile($result, Response::HTTP_BAD_REQUEST, $xml)
        );

        return $result;
    }
}
