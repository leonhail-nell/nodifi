<?php

namespace App\Box\Requests;

use App\Box\Connector\BoxUploadConnector;
use Sammyjo20\Saloon\Traits\Plugins\HasMultipartBody;

class UploadFile extends BoxRequest
{
    use HasMultipartBody;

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
}
