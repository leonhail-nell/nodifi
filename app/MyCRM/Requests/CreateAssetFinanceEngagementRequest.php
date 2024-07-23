<?php

declare(strict_types=1);

namespace App\MyCRM\Requests;

use App\Models\Application\Application;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

abstract class CreateAssetFinanceEngagementRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $applicationTitle,
        protected string $applicationId,
        protected string $applicationGuid,
    ) {}

    abstract public static function fromApplication(Application $application): static;
}
