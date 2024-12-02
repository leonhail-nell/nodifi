<?php

declare(strict_types=1);

namespace App\Equifax\BeneficialOwner\SaloonRequests;

use App\Equifax\BeneficialOwner\Data\BeneficialOwnerData;
use App\Equifax\BeneficialOwner\Data\Responses\BeneficialOwnerData as BeneficialOwnerDataResponse;
use App\Equifax\Exceptions\BeneficialOwnerException;
use App\Equifax\SaloonRequests\EquifaxSoapRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;

class BeneficialOwnerRequest extends EquifaxSoapRequest implements HasBody
{
    public const NS_ENVELOPE = 'http://www.w3.org/2003/05/soap-envelope';

    public const NS_INTEGRATION = 'http://vedaxml.com/soap/header/v-header-v1-10.xsd';

    public const NS_COM = 'http://vedaxml.com/vxml2/company-beneficial-ownership-v1-0.xsd';

    public const NS_ADDRESSING = 'http://www.w3.org/2005/08/addressing';

    public function __construct(
        public BeneficialOwnerData $request,
        bool $isInternalUser = false,
    ) {
        parent::__construct($isInternalUser);
    }

    public function resolveEndpoint(): string
    {
        return '/company-beneficial-ownership-v1-2';
    }

    public function defaultData(): array
    {
        return $this->request->toArray();
    }

    public function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/soap+xml',
            'Content-Type' => 'application/soap+xml',
        ];
    }

    public function soapAction(): string
    {
        return 'http://vedaxml.com/company-beneficial-ownership/EnquiryRequest';
    }

    public function soapTo(): string
    {
        return 'http://vedaxml.com/sys2/company-beneficial-ownership-v1-2';
    }

    public function headerAttributes(): array
    {
        return [
            'xmlns:soapenv' => static::NS_ENVELOPE,
            'xmlns:vh' => static::NS_INTEGRATION,
            'xmlns:com' => static::NS_COM,
            'xmlns' => static::NS_ADDRESSING,
        ];
    }

    public function hasRequestFailed(Response $response): ?bool
    {
        try {
            BeneficialOwnerDataResponse::fromBeneficialOwner($response->body());
        } catch (BeneficialOwnerException $e) {
            return true;
        }

        return false;
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return BeneficialOwnerDataResponse::fromBeneficialOwner($response->body());
    }
}
