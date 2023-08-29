<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Soap\WsSecurityHeaders;
use App\Lenders\Integrations\Westpac\Connectors\WestpacConnector;
use App\Lenders\Integrations\Westpac\Credentials\Westpac;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Clients\MockClient;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Spatie\ArrayToXml\ArrayToXml;

abstract class WestpacSoapRequest extends SaloonRequest
{
    public const NS_ENVELOPE = 'http://schemas.xmlsoap.org/soap/envelope/';

    public const NS_INTEGRATION = 'http://ef.infinitive.com.au/pub/integrationservice/2012/06';

    protected Application $application;

    protected ?string $connector = WestpacConnector::class;

    protected Westpac $credentials;

    protected WsSecurityHeaders $header;

    protected ?string $method = Saloon::POST;

    public function __construct()
    {
        $this->header = WsSecurityHeaders::fromCredentials(
            config('services.westpac.api_key'),
            config('services.westpac.api_secret')
        );
    }

    public static function forApplication(Application $application): self
    {
        return (new static)->withApplication($application);
    }

    abstract public function soapAction(): string;

    public function defaultHeaders(): array
    {
        return [
            'SOAPAction' => $this->soapAction(),
        ];
    }

    public function defineXMLBody(): ?string
    {
        return (new ArrayToXml([
            '_attributes' => [
                'xmlns:ns' => static::NS_INTEGRATION,
                'xmlns:soapenv' => static::NS_ENVELOPE,
            ],
            'soapenv:Header' => $this->header->toArray(),
            'soapenv:Body' => $this->defaultData(),
        ], rootElement: 'soapenv:Envelope'))
            ->dropXmlDeclaration()
            ->prettify()
            ->toXml();
    }

    public function send(?MockClient $mockClient = null, bool $asynchronous = false): SaloonResponse
    {
        $this->addConfig('body', $this->defineXMLBody());

        return parent::send(...func_get_args());
    }

    public function withApplication(Application $application): self
    {
        $this->application = $application;
        $this->credentials = Credentials::forApplication($application);

        return $this;
    }
}
