<?php

declare(strict_types=1);

namespace App\Box\Requests;

use App\Box\Connector\BoxUploadConnector;
use App\Box\DataTransferObjects\File;
use Illuminate\Support\Arr;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasMultipartBody;

class UploadFile extends BoxRequest
{
    use HasMultipartBody;
    use CastsToDto;

    protected ?string $connector = BoxUploadConnector::class;

    protected ?string $method = 'POST';

    public function __construct(private string $fileName, private string $content, private int $folderId)
    {
    }

    public function defineEndpoint(): string
    {
        return '/files/content';
    }

    public function defaultData(): array
    {
        return [
            [
                'name' => 'attributes',
                'contents' => json_encode([
                    'name' => $this->fileName,
                    'parent' => [
                        'id' => $this->folderId,
                    ],
                ]),
            ],
            [
                'name' => 'file',
                'contents' => $this->content,
                'filename' => $this->fileName,
            ],
        ];
    }

    protected function castToDto(SaloonResponse $response): File
    {
        return File::make(Arr::only($response->json('entries.0'), ['id', 'name']));
    }
}
