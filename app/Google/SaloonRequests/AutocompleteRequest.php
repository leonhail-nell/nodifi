<?php

declare(strict_types=1);

namespace App\Google\SaloonRequests;

use App\Google\Connector\AutocompleteConnector;
use App\Google\Data\SimpleAddress;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\HasConnector;
use Spatie\LaravelData\DataCollection;

class AutocompleteRequest extends Request
{
    use HasConnector;

    protected string $connector = AutocompleteConnector::class;

    protected Method $method = Method::GET;

    public function __construct(protected string $addressFragment) {}

    public function resolveEndpoint(): string
    {
        return '/autocomplete/json';
    }

    public function createDtoFromResponse(Response $response): DataCollection
    {
        return SimpleAddress::collect($response->json('predictions'), DataCollection::class);
    }

    protected function defaultQuery(): array
    {
        return [
            'input' => $this->addressFragment,
            'type' => 'address',
        ];
    }
}
