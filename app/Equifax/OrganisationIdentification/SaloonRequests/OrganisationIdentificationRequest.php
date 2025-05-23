<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\SaloonRequests;

use App\Equifax\Connectors\EquifaxIdentificationConnector;
use App\Equifax\Enums\OrganisationSearchMethod;
use App\Equifax\OrganisationIdentification\Data\OrganisationResult;
use App\Equifax\OrganisationIdentification\Data\OrganisationSearch;
use App\Equifax\OrganisationIdentification\Data\OrganisationSearchConfig;
use App\Equifax\OrganisationIdentification\SaloonResponses\OrganisationIdentificationResponse;
use Illuminate\Support\Str;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Exceptions\Request\Statuses\InternalServerErrorException;
use Saloon\Exceptions\Request\Statuses\UnauthorizedException;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasXmlBody;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use Saloon\Traits\Request\HasConnector;
use Spatie\ArrayToXml\ArrayToXml;
use Throwable;

final class OrganisationIdentificationRequest extends Request implements HasBody
{
    use AlwaysThrowOnErrors;
    use HasConnector;
    use HasXmlBody;

    protected ?string $connector = EquifaxIdentificationConnector::class;

    protected Method $method = Method::POST;

    public function __construct(protected OrganisationSearchMethod $searchMethod, protected string $keyword) {}

    public function resolveEndpoint(): string
    {
        return '/sys1';
    }

    public function createDtoFromResponse(Response $response): OrganisationIdentificationResponse
    {
        return OrganisationIdentificationResponse::fromCollection($response->xmlReader()
            ->value('org-id-result')
            ->collect()
            ->map(OrganisationResult::fromArray(...)),
        );
    }

    public function hasRequestFailed(Response $response): ?bool
    {
        return $this->isMissingResponse($response)
            || $this->isMissingCredentials($response);
    }

    public function getRequestException(Response $response, ?Throwable $senderException): ?Throwable
    {
        return match (true) {
            $this->isMissingResponse($response) => new InternalServerErrorException($response),
            $this->isMissingCredentials($response) => new UnauthorizedException($response),
            default => null,
        };
    }

    protected function defaultBody(): string
    {
        return ArrayToXml::convert(
            OrganisationSearch::make(
                OrganisationSearchConfig::make(
                    username: config('equifax.credentials.default.username', ''),
                    password: config('equifax.credentials.default.password', ''),
                    clientCode: config('equifax.credentials.default.client_code', ''),
                    businessUnitCode: config('equifax.credentials.default.business_unit_code', ''),
                    securityCode: config('equifax.credentials.default.security_code', ''),
                    mode: config('app.env') === 'production' ? 'production' : 'test',
                ),
                $this->searchMethod,
                $this->keyword
            )->toArray(),
            [
                'rootElementName' => 'BCAmessage',
                '_attributes' => [
                    'type' => 'REQUEST',
                ],
            ]
        );
    }

    private function isMissingResponse(Response $response): bool
    {
        return ! Str::of($response->body())->contains('BCAmessage');
    }

    private function isMissingCredentials(Response $response): bool
    {
        return filled($response->xmlReader()->element('BCAerror')->first());
    }
}
