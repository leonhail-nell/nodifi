<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Actions;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Partner;
use App\Lenders\Integrations\Wisr\Requests;
use Illuminate\Support\Collection;
use Saloon\Http\Response;

final readonly class GetPartners
{
    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Lenders\Integrations\Wisr\DataTransferObjects\Partner>
     */
    public function __invoke(string $email): Collection
    {
        return collect(config('services.wisr.partner-company-ids'))
            ->map(fn (string $partnerCompanyId) => (new Requests\GetPartners(
                partnerCompanyId: $partnerCompanyId,
                email: $email
            ))->send())
            ->filter(fn (Response $response) => $response->ok())
            ->map(fn (Response $response) => $response->dto())
            ->flatten(1)
            ->filter()
            ->reject(fn (Partner $partner) => $partner->isSuspended)
            ->values();
    }
}
