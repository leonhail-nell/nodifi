<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Requests\Consumer;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Pepper\Connectors\PepperConnector;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\SubmitApplication;
use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\Auth\BasicAuthenticator;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitApplicationRequest extends BaseSubmitApplicationRequest
{
    use HasJsonBody;

    /** @var \App\Lenders\Integrations\Pepper\Credentials\Pepper */
    protected Credentials $credentials;

    protected ?string $connector = PepperConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(
        Application $application
    ) {
        parent::__construct($application);
    }

    public function getAuthenticator(): ?AuthenticatorInterface
    {
        return new BasicAuthenticator(
            config('services.pepper.consumer.client-id'),
            config('services.pepper.consumer.client-secret')
        );
    }

    public function defineEndpoint(): string
    {
        return 'applications/consumer';
    }

    public function payload(): array
    {
        return SubmitApplication::fromModel($this->application)
            ->withLoanWriter($this->credentials->loanWriter)
            ->withMerchant($this->credentials->merchant)
            ->toArray();
    }
}
