<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\SaloonRequests;

use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\Data\Responses\CompanyFileCurrentData as CompanyFileCurrentDataResponse;
use App\Equifax\Exceptions\CompanyFileCurrentException;
use App\Equifax\SaloonRequests\EquifaxSoapRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;

class CompanyFileCurrentRequest extends EquifaxSoapRequest implements HasBody
{
    public const NS_ENVELOPE = 'http://www.w3.org/2003/05/soap-envelope';

    public const NS_CFC = 'http://vedaxml.com/vxml2/company-file-current-v1.xsd';

    public const NS_ADDRESSING = 'http://www.w3.org/2005/08/addressing';

    public function __construct(
        public CompanyFileCurrentData $request,
        bool $isInternalUser = false,
    ) {
        parent::__construct($isInternalUser);
    }

    public function resolveEndpoint(): string
    {
        return '/company-file-current-v1';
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
        return 'http://vedaxml.com/cfc/GetCompanyFileCurrent';
    }

    public function soapTo(): string
    {
        return 'https://vedaxml.com/sys2/company-file-current-v1';
    }

    public function headerAttributes(): array
    {
        return [
            'xmlns:soapenv' => static::NS_ENVELOPE,
            'xmlns:cfc' => static::NS_CFC,
            'xmlns:wsa' => static::NS_ADDRESSING,
        ];
    }

    public function hasRequestFailed(Response $response): ?bool
    {
        try {
            CompanyFileCurrentDataResponse::fromCompanyFileCurrent($response->body());
        } catch (CompanyFileCurrentException $e) {
            return true;
        }

        return false;
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return CompanyFileCurrentDataResponse::fromCompanyFileCurrent($response->body());
    }
}
