<?php

namespace App\Box\Requests;

use App\Box\Connector\BoxConnector;
use App\Box\DataTransferObjects\File;
use Illuminate\Support\Collection;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;

class ListItemsInFolderRequest extends BoxRequest
{
    use CastsToDto;

    protected ?string $connector = BoxConnector::class;

    protected ?string $method = 'GET';

    public function __construct(protected int $folderId)
    {
    }

    public function defineEndpoint(): string
    {
        return "/folders/{$this->folderId}/items";
    }

    protected function castToDto(SaloonResponse $response): Collection
    {
        return collect($response->json('entries'))
            ->filter(fn ($entry) => $entry['type'] == 'file')
            ->map(fn ($entry) => File::make(['id' => $entry['id'], 'name' => $entry['name']]));
    }
}
