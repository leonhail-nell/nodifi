<?php

declare(strict_types=1);

namespace App\Equifax\SaloonRequests;

use App\Equifax\Connectors\EquifaxConnector;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Request\HasConnector;
use Spatie\ArrayToXml\ArrayToXml;

abstract class EquifaxSoapRequest extends Request
{
    use HasConnector;

    public const NAMESPACE_WSSE = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';

    public const NAMESPACE_WSA = 'http://www.w3.org/2005/08/addressing';

    protected ?string $connector = EquifaxConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        public ScoreSeekerFormRequest $request,
    ) {
    }

    public static function forSubmission(ScoreSeekerFormRequest $submission): self
    {
        return tap(new static($submission), function (EquifaxSoapRequest $request) {
            $request->config()->add('body', $request->defineXmlBody());
        });
    }

    abstract public function soapTo(): string;

    abstract public function soapAction(): string;

    abstract public function defaultData(): array;

    abstract public function headerAttributes(): array;

    public function defineXmlBody(): ?string
    {
        return (new ArrayToXml([
            '_attributes' => $this->headerAttributes(),
            'soapenv:Header' => $this->soapHeaders(),
            'soapenv:Body' => $this->defaultData(),
        ], rootElement: 'soapenv:Envelope'))
            ->dropXmlDeclaration()
            ->prettify()
            ->toXml();
    }

    public function soapHeaders(): array
    {
        return [
            '_attributes' => [
                'xmlns:wsa' => static::NAMESPACE_WSA,
            ],
            'wsse:Security' => [
                '_attributes' => [
                    'xmlns:wsse' => static::NAMESPACE_WSSE,
                ],
                'wsse:UsernameToken' => [
                    'wsse:Username' => config('equifax.username'),
                    'wsse:Password' => config('equifax.password'),
                ],
            ],
            'wsa:To' => $this->soapTo(),
            'wsa:Action' => $this->soapAction(),
        ];
    }
}
