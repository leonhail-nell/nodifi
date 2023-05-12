<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Requests\Commercial;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Pepper\Connectors\PepperConnector;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\SubmitApplication;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\SubmitApplicationResponse;
use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\Auth\BasicAuthenticator;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitApplicationRequest extends BaseSubmitApplicationRequest
{
    use CastsToDto;
    use HasJsonBody;
    use Makeable;

    /** @var \App\Lenders\Integrations\Pepper\Credentials\Pepper */
    protected Credentials $credentials;

    protected ?string $connector = PepperConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(
        Application $application
    ) {
        parent::__construct($application);
    }

    protected function castToDto(SaloonResponse $response): SubmitApplicationResponse
    {
        return SubmitApplicationResponse::fromSaloonResponse($response);
    }

    public function getAuthenticator(): ?AuthenticatorInterface
    {
        return new BasicAuthenticator(
            config('services.pepper.client-id'),
            config('services.pepper.client-secret')
        );
    }

    public function defineEndpoint(): string
    {
        return 'applications/commercial';
    }

    public function payload(): array
    {
        return SubmitApplication::fromApplication($this->application)
            ->withLoanWriter($this->credentials->loanWriter)
            ->withMerchant($this->credentials->merchant)
            ->toArray();
    }
}
