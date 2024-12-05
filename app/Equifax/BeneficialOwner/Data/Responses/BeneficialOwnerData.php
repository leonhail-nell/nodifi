<?php

declare(strict_types=1);

namespace App\Equifax\BeneficialOwner\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use App\Equifax\Exceptions\BeneficialOwnerException;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Vyuldashev\XmlToArray\XmlToArray;

class BeneficialOwnerData extends EquifaxResponseData
{
    public function __construct(
        public ?string $equifaxId,
        public ?string $companyName,
    ) {}

    public static function fromBeneficialOwner(string $xml): self
    {
        $result = static::ensureValidResponse($xml);

        return new self(
            equifaxId: Arr::get($result, 'cbo:response.cbo:enquiry-id'),
            companyName: Arr::get($result, 'cbo:response.cbo:company-file.cbo:australian-business-registry-summary.abr:legal-name') ?:
                Arr::get($result, 'cbo:response.cbo:company-file.cbo:asic-organisation-extract.asic:company-details.asic:organisation-name'),
        );
    }

    /**
     * @throws \App\Equifax\Exceptions\BeneficialOwnerException
     */
    public static function ensureValidResponse(string $xml)
    {
        $result = XmlToArray::convert($xml)['soapenv:Envelope']['soapenv:Body'] ?? [];

        throw_if(
            Arr::exists($result['soapenv:Fault']['soapenv:Detail'] ?? [], 'l7:policyResult'),
            BeneficialOwnerException::unauthorized($result, Response::HTTP_UNAUTHORIZED, $xml),
        );

        throw_if(
            Arr::exists($result['cbo:response'] ?? [], 'cbo:error'),
            BeneficialOwnerException::invalidRequest($result, Response::HTTP_BAD_REQUEST, $xml),
        );

        return $result;
    }
}
