<?php

declare(strict_types=1);

namespace App\Box\Requests;

use App\Box\Connector\BoxConnector;
use App\Box\DataTransferObjects\SignRequest;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

class CreateSignRequest extends BoxRequest implements HasBody
{
    use HasJsonBody;

    protected ?string $connector = BoxConnector::class;

    protected Method $method = Method::POST;

    private readonly array $emails;

    public function __construct(
        array|string $email,
        private readonly array $fileIds,
        private readonly int $destinationFolderId,
        private array $recipients = ['integrations@nodifi.com.au'],
        private ?string $externalId = null,
    ) {
        $this->emails = Arr::wrap($email);
    }

    public function resolveEndpoint(): string
    {
        return '/sign_requests';
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        if ($response->successful()) {
            return new SignRequest(
                id: $response->json('id'),
                url: $response->json('signers.1.embed_url'),
                status: $response->json('status')
            );
        }

        throw new Exception(sprintf('Unable to create sign request. %s', json_encode($response->json('context_info')['errors'])));
    }

    protected function defaultBody(): array
    {
        $data = [
            'signers' => $this->signers()->merge($this->recipients())->all(),
            'source_files' => array_map(fn ($id) => [
                'type' => 'file',
                'id' => (string) $id,
            ], $this->fileIds),
            'parent_folder' => [
                'type' => 'folder',
                'id' => (string) $this->destinationFolderId,
            ],
        ];

        return $data;
    }

    private function signers(): Collection
    {
        return collect($this->emails)->unique()->map(fn ($email, $key) => [
            'order' => $key,
            'role' => 'signer',
            'email' => $email,
            'embed_url_external_user_id' => $this->externalId,
        ]);
    }

    private function recipients(): Collection
    {
        return collect($this->recipients)->unique()->map(fn ($recipient) => [
            'role' => 'final_copy_reader',
            'email' => $recipient,
        ]);
    }
}
