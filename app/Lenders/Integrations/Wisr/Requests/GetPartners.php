<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Partner;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;

final class GetPartners extends SaloonRequest
{
    use CastsToDto;

    protected ?string $connector = WisrConnector::class;

    protected ?string $method = Saloon::GET;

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

    public function defineEndpoint(): string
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
     * @return Partner[]
     */
    protected function castToDto(SaloonResponse $response): array
    {
        return collect($response->json())
            ->map(fn ($data) => new Partner(...array_values(array_merge($data, [
                $this->partnerCompanyId,
            ]))))
            ->toArray();
    }
}
