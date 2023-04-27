<?php

namespace App\Box\Requests;

use App\Box\Connector\BoxConnector;
use App\Box\DataTransferObjects\Folder;
use Exception;
use Illuminate\Http\Response;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class CreateFolder extends BoxRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = BoxConnector::class;

    protected ?string $method = 'POST';

    public function __construct(private string $name, private int $parentFolderId)
    {
    }

    public function defineEndpoint(): string
    {
        return '/folders';
    }

    public function defaultData(): array
    {
        return [
            'name' => $this->name,
            'type' => 'folder',
            'parent' => [
                'id' => $this->parentFolderId,
            ],
        ];
    }

    /**
     * We need to overwrite this method, we always want to try and set the DTO
     */
    public function bootCastsToDto(SaloonRequest $request): void
    {
        $this->addResponseInterceptor(function (SaloonRequest $request, SaloonResponse $response) {
            return $response->setDto($this->castToDto($response));
        });
    }

    protected function castToDto(SaloonResponse $response): Folder
    {
        if ($response->status() == Response::HTTP_CONFLICT) {
            return Folder::make(['id' => (int) $response->json('context_info.conflicts.0.id'), 'name' => $this->name]);
        }

        if ($response->successful()) {
            return Folder::make(['id' => (int) $response->json('id'), 'name' => $this->name]);
        }

        throw new Exception(sprintf('Unable to create Box folder. %s', $response->json()));
    }
}
