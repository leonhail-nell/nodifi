<?php

declare(strict_types=1);

namespace App\Equifax\SaloonRequests;

use App\Equifax\Connectors\EquifaxConnector;
use App\Equifax\Ppsr\Data\BodyData;
use App\Equifax\Ppsr\Data\IdentityData;
use App\Equifax\Ppsr\Data\Responses\SearchResultData;
use App\Equifax\Ppsr\Exceptions\PpsrException;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasXmlBody;
use Saloon\Traits\Request\HasConnector;
use Spatie\ArrayToXml\ArrayToXml;

abstract class PpsrSoapRequest extends Request implements HasBody
{
    use HasConnector;
    use HasXmlBody;

    public const NAMESPACE_SOAP = 'http://www.w3.org/2003/05/soap-envelope';

    public const NAMESPACE_V = 'http://vedaadvantage.com/v_ppsr-v0-1-0.xsd';

    public const NAMESPACE_DATA = 'http://vedaadvantage.com/data';

    public const NAMESPACE_VEDA = 'http://vedaadvantage.com/veda-ppsr-v0-1-0.xsd';

    public const NAMESPACE_WSA = 'http://www.w3.org/2005/08/addressing';

    public const NAMESPACE_WSSE = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';

    protected ?string $connector = EquifaxConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        public BodyData $request,
        public IdentityData $identity,
        public bool $isInternalUser = false,
    ) {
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
                    'wsse:Username' => $this->isInternalUser === true ? config('equifax.internal_username') : config('equifax.username'),
                    'wsse:Password' => $this->isInternalUser === true ? config('equifax.internal_password') : config('equifax.password'),
                ],
            ],
            'v:identity' => $this->identity->toArray(),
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
}
