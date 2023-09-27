<?php

declare(strict_types=1);

namespace App\Box\Requests;

use App\Box\Connector\BoxUploadConnector;
use App\Box\DataTransferObjects\File;
use Illuminate\Support\Arr;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Data\MultipartValue;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasMultipartBody;

class UploadFile extends BoxRequest implements HasBody
{
    use HasMultipartBody;

    protected ?string $connector = BoxUploadConnector::class;

    protected Method $method = Method::POST;

    public function __construct(private string $fileName, private string $content, private int $folderId)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/files/content';
    }

    protected function defaultBody(): array
    {
        return [
            new MultipartValue(
                name: 'attributes',
                value: json_encode([
                    'name' => $this->fileName,
                    'parent' => [
                        'id' => $this->folderId,
                    ],
                ]),
            ),
            new MultipartValue(
                name: 'file',
                value: $this->content,
                filename: $this->fileName,
            ),
        ];
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return File::make(Arr::only($response->json('entries.0'), ['id', 'name']));
    }
}
