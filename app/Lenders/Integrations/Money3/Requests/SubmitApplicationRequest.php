<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Money3\Connectors\Money3Connector;
use App\Lenders\Integrations\Money3\DataTransferObjects\Response\SubmitLoanApplication;
use App\Lenders\Integrations\Money3\DataTransferObjects\SubmitApplication;
use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\Auth\TokenAuthenticator;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitApplicationRequest extends BaseSubmitApplicationRequest
{
    use CastsToDto;
    use HasJsonBody;

    /** @var \App\Lenders\Integrations\Money3\Credentials\Money3 */
    protected Credentials $credentials;

    protected ?string $connector = Money3Connector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(Application $application)
    {
        parent::__construct($application);
    }

    protected function castToDto(SaloonResponse $response): SubmitLoanApplication
    {
        return SubmitLoanApplication::fromSaloon($response);
    }

    public function getAuthenticator(): ?AuthenticatorInterface
    {
        return new TokenAuthenticator(
            config('services.money-3.secret')
        );
    }

    public function defineEndpoint(): string
    {
        return 'loans';
    }

    public function payload(): array
    {
        return SubmitApplication::fromModel($this->application)
            ->withBroker(
                $this->application,
                $this->credentials->toArray()
            )->toArray();
    }
}
