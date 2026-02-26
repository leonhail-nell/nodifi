<?php

declare(strict_types=1);

namespace App\Autograb\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

final class GetFacetsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $facet,
        protected readonly string $region = 'au',
        protected readonly ?string $make = null,
        protected readonly ?string $model = null,
        protected readonly ?string $badge = null,
        protected readonly ?string $series = null,
        protected readonly ?string $year = null,
        protected readonly ?string $transmission = null,
        protected readonly ?string $body = null,
        protected readonly ?string $bodyStyle = null,
        protected readonly ?string $fuel = null,
        protected readonly ?string $engine = null,
        protected readonly ?string $wheelbase = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/v2/vehicles/facets/';
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'region' => $this->region,
            'facet' => $this->facet,
            'make' => $this->make,
            'model' => $this->model,
            'badge' => $this->badge,
            'series' => $this->series,
            'year' => $this->year,
            'transmission' => $this->transmission,
            'body' => $this->body,
            'body_style' => $this->bodyStyle,
            'fuel' => $this->fuel,
            'engine' => $this->engine,
            'wheelbase' => $this->wheelbase,
        ], fn ($value) => filled($value));
    }
}
