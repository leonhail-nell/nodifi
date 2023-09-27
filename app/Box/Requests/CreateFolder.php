<?php

namespace App\Box\Requests;

use App\Box\Connector\BoxConnector;
use App\Box\DataTransferObjects\Folder;
use Exception;
use Illuminate\Http\Response as IlluminateResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Request\HasConnector;

class CreateFolder extends BoxRequest implements HasBody
{
    use HasConnector;
    use HasJsonBody;

    protected ?string $connector = BoxConnector::class;

    protected Method $method = Method::POST;

    public function __construct(private string $name, private int $parentFolderId)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/folders';
    }

    protected function defaultBody(): array
    {
        return [
            'name' => $this->name,
            'type' => 'folder',
            'parent' => [
                'id' => $this->parentFolderId,
            ],
        ];
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        if ($response->status() == IlluminateResponse::HTTP_CONFLICT) {
            return Folder::make(['id' => (int) $response->json('context_info.conflicts.0.id'), 'name' => $this->name]);
        }

        if ($response->successful()) {
            return Folder::make(['id' => (int) $response->json('id'), 'name' => $this->name]);
        }

        throw new Exception(sprintf('Unable to create Box folder. %s', $response->json()));
    }
}
