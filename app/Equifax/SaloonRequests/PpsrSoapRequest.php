<?php

declare(strict_types=1);

namespace App\Equifax\SaloonRequests;

use App\Equifax\Ppsr\Data\BodyData;
use App\Equifax\Ppsr\Data\IdentityData;
use App\Equifax\Ppsr\Data\Responses\SearchResultData;
use App\Equifax\Ppsr\Exceptions\PpsrException;
use App\Models\Application\EquifaxReport;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Traits\Body\HasXmlBody;
use Saloon\Traits\Request\HasConnector;
use Spatie\ArrayToXml\ArrayToXml;

abstract class PpsrSoapRequest extends EquifaxSoapRequest implements HasBody
{
    use HasConnector;
    use HasXmlBody;

    public const NAMESPACE_SOAP = 'http://www.w3.org/2003/05/soap-envelope';

    public const NAMESPACE_V = 'http://vedaadvantage.com/v_ppsr-v0-1-0.xsd';

    public const NAMESPACE_DATA = 'http://vedaadvantage.com/data';

    public const NAMESPACE_VEDA = 'http://vedaadvantage.com/veda-ppsr-v0-1-0.xsd';

    protected string $clientCode;

    protected string $businessUnitCode;

    protected string $securityCode;

    public function __construct(
        public BodyData $request,
        public EquifaxReport $equifaxReport,
    ) {
        parent::__construct($this->equifaxReport->user->isInternal());

        [
            'client_code' => $this->clientCode,
            'business_unit_code' => $this->businessUnitCode,
            'security_code' => $this->securityCode,
        ] = $this->credentials;
    }

    public function resolveEndpoint(): string
    {
        return '/ppsr';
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

    protected function defaultBody(): ?string
    {
        return (new ArrayToXml([
            '_attributes' => [
                'xmlns:soap' => self::NAMESPACE_SOAP,
                'xmlns:v' => self::NAMESPACE_V,
                'xmlns:data' => self::NAMESPACE_DATA,
                'xmlns:veda' => self::NAMESPACE_VEDA,
                'xmlns:wsa' => self::NAMESPACE_WSA,
                'xmlns:wsse' => self::NAMESPACE_WSSE,
            ],
            'soap:Header' => $this->soapHeaders(),
            'soap:Body' => $this->defaultData(),
        ], rootElement: 'soap:Envelope'))
            ->dropXmlDeclaration()
            ->prettify()
            ->toXml();
    }

    public function soapHeaders(): array
    {
        return [
            'wsse:Security' => [
                'wsse:UsernameToken' => [
                    'wsse:Username' => $this->username,
                    'wsse:Password' => $this->password,
                ],
            ],
            'v:identity' => (new IdentityData(
                clientReference: $this->equifaxReport->id,
                clientCode: $this->clientCode,
                businessUnitCode: $this->businessUnitCode,
                securityCode: $this->securityCode,
            ))->toArray(),
        ];
    }

    public function hasRequestFailed(Response $response): ?bool
    {
        try {
            SearchResultData::fromString($response->body());
        } catch (PpsrException $e) {
            return true;
        }

        return false;
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return SearchResultData::fromString($response->body());
    }

    public function soapAction(): string
    {
        return '';
    }

    public function soapTo(): string
    {
        return '';
    }

    public function headerAttributes(): array
    {
        return [];
    }
}
