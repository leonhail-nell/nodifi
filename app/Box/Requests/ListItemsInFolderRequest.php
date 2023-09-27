<?php

namespace App\Box\Requests;

use App\Box\Connector\BoxConnector;
use App\Box\DataTransferObjects\File;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;

class ListItemsInFolderRequest extends BoxRequest
{
    protected ?string $connector = BoxConnector::class;

    protected Method $method = Method::GET;

    public function __construct(protected int $folderId)
    {
    }

    public function resolveEndpoint(): string
    {
        return "/folders/{$this->folderId}/items";
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return collect($response->json('entries'))
            ->filter(fn ($entry) => $entry['type'] == 'file')
            ->map(fn ($entry) => File::make(['id' => $entry['id'], 'name' => $entry['name']]));
    }
}
