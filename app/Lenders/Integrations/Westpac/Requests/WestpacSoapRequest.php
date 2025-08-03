<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Soap\WsSecurityHeaders;
use App\Lenders\Integrations\Westpac\Connectors\WestpacConnector;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use App\Models\Application\LenderSubmission;
use Saloon\Enums\Method;
use Saloon\Http\PendingRequest;
use Spatie\ArrayToXml\ArrayToXml;

abstract class WestpacSoapRequest extends AuthenticatedLenderRequest implements ShouldTraceRequest
{
    public const NS_ENVELOPE = 'http://schemas.xmlsoap.org/soap/envelope/';

    public const NS_INTEGRATION = 'http://ef.infinitive.com.au/pub/integrationservice/2012/06';

    protected ?string $connector = WestpacConnector::class;

    protected Credentials $credentials;

    protected WsSecurityHeaders $header;

    protected Method $method = Method::POST;

    public function __construct(
        LenderSubmission $submission,
    ) {
        $this->header = WsSecurityHeaders::fromCredentials(
            config('services.westpac.api_key'),
            config('services.westpac.api_secret')
        );

        parent::__construct($submission);
    }

    abstract public function soapAction(): string;

    abstract public function defaultData(): array;

    public function boot(PendingRequest $pendingRequest): void
    {
        $pendingRequest->config()->add('body', $this->defineXmlBody());

        parent::boot($pendingRequest);
    }

    public function defaultHeaders(): array
    {
        return [
            'SOAPAction' => $this->soapAction(),
        ];
    }

    public function defineXmlBody(): ?string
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
}
