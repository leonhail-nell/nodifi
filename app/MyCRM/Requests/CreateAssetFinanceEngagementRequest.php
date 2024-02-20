<?php

declare(strict_types=1);

namespace App\MyCRM\Requests;

use App\Models\Application\Application;
use App\MyCRM\Connector\NodifiConnector;
use RuntimeException;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Request\HasConnector;

abstract class CreateAssetFinanceEngagementRequest extends Request implements HasBody
{
    use HasConnector;
    use HasJsonBody;

    protected ?string $connector = NodifiConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $applicationTitle,
        protected string $applicationId,
        protected string $applicationGuid,
        protected ?string $userId = null,
    ) {
    }

    abstract public static function fromApplication(Application $application): static;

    public function defaultHeaders(): array
    {
        throw_if(
            blank($this->userId),
            new RuntimeException('userId must be set for this request.'),
        );

        return [
            'X-On-Behalf-Of-User-Id' => $this->userId,
        ];
    }

    public function asUser(string $userId): self
    {
        $this->userId = $userId;

        return $this;
    }
}
