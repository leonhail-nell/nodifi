<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Partner;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Request\HasConnector;

final class GetPartners extends Request
{
    use HasConnector;

    protected ?string $connector = WisrConnector::class;

    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $partnerCompanyId,
        private readonly string $email,
    ) {
    }

    public function defaultHeaders(): array
    {
        return [
            'partner-company-id' => $this->partnerCompanyId,
        ];
    }

    public function resolveEndpoint(): string
    {
        return 'partners';
    }

    public function defaultQuery(): array
    {
        return [
            'emailAddress' => $this->email,
        ];
    }

    /**
     * @return \App\Lenders\Integrations\Wisr\DataTransferObjects\Partner[]
     */
    public function createDtoFromResponse(Response $response): mixed
    {
        return collect(rescue(fn () => $response->json(), fn () => []))
            ->map(fn ($data) => new Partner(
                emailAddress: $data['emailAddress'],
                partnerId: $data['partnerId'],
                brokerageName: $data['brokerageName'],
                isSuspended: $data['isSuspended'],
                partnerCompanyId: $this->partnerCompanyId,
                bdm: $data['bdm'],
            ))
            ->toArray();
    }
}
