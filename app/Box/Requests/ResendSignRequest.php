<?php

declare(strict_types=1);

namespace App\Box\Requests;

use App\Box\Connector\BoxConnector;
use Saloon\Enums\Method;

class ResendSignRequest extends BoxRequest
{
    protected ?string $connector = BoxConnector::class;

    protected Method $method = Method::POST;

    public function __construct(protected string $signRequestId) {}

    public function resolveEndpoint(): string
    {
        return "/sign_requests/{$this->signRequestId}/resend";
    }
}
