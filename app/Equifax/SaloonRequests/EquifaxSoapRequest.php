<?php

declare(strict_types=1);

namespace App\Equifax\SaloonRequests;

use App\Equifax\Connectors\EquifaxConnector;
use Illuminate\Support\Arr;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasXmlBody;
use Saloon\Traits\Request\HasConnector;
use Spatie\ArrayToXml\ArrayToXml;

abstract class EquifaxSoapRequest extends Request implements HasBody
{
    use HasConnector;
    use HasXmlBody;

    public const NAMESPACE_WSSE = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';

    public const NAMESPACE_WSA = 'http://www.w3.org/2005/08/addressing';

    protected ?string $connector = EquifaxConnector::class;

    protected Method $method = Method::POST;

    abstract public function soapTo(): string;

    abstract public function soapAction(): string;

    abstract public function defaultData(): array;

    abstract public function headerAttributes(): array;

    protected readonly array $credentials;

    protected string $password;

    protected string $username;

    public function __construct(
        protected bool $isInternalUser = false,
    ) {
        $this->resolveCredentials();

        [
            'username' => $this->username,
            'password' => $this->password,
        ] = $this->credentials;
    }

    private function resolveCredentials(): void
    {
        $this->credentials = Arr::get(
            config('equifax.credentials'),
            $this->isInternalUser === true ? 'internal' : 'default',
        );
    }

    protected function defaultBody(): ?string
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
                    'wsse:Username' => $this->username,
                    'wsse:Password' => $this->password,
                ],
            ],
            'wsa:To' => $this->soapTo(),
            'wsa:Action' => $this->soapAction(),
        ];
    }
}
