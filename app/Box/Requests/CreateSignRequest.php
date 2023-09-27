<?php

declare(strict_types=1);

namespace App\Box\Requests;

use App\Box\Connector\BoxConnector;
use App\Box\DataTransferObjects\SignRequest;
use Ramsey\Uuid\Uuid;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

class CreateSignRequest extends BoxRequest implements HasBody
{
    use HasJsonBody;

    protected ?string $connector = BoxConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $email,
        private readonly array $fileIds,
        private readonly int $destinationFolderId,
        private array $recipients = ['integrations@nodifi.com.au'],
        private ?string $externalId = null
    ) {
        $this->externalId ??= Uuid::uuid4()->__toString();
    }
    public function resolveEndpoint(): string
    {
        return '/sign_requests';
    }

    protected function defaultBody(): array
    {
        return [
            'signers' => array_merge([
                [
                    'role' => 'signer',
                    'email' => $this->email,
                    'embed_url_external_user_id' => $this->externalId, // we set this so Box sign does not send an email
                ],
            ],
                array_map(fn ($recipient) => [
                    'role' => 'final_copy_reader',
                    'email' => $recipient,
                ], $this->recipients)),
            'source_files' => array_map(fn ($id) => [
                'type' => 'file',
                'id' => (string) $id,
            ], $this->fileIds),
            'parent_folder' => [
                'type' => 'folder',
                'id' => (string) $this->destinationFolderId,
            ],
        ];
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return new SignRequest(
            id: $response->json('id'),
            url: $response->json('signers.1.embed_url'),
            status: $response->json('status')
        );
    }
}
