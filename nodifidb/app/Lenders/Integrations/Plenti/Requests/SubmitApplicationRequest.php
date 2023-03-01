<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Requests;

use App\Lenders\Integrations\Plenti\DataTransferObjects\PlentiSecured;
use App\Lenders\Integrations\Plenti\DataTransferObjects\PlentiUnsecured;
use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class SubmitApplicationRequest extends BaseSubmitApplicationRequest
{
    use HasJsonBody;

    protected ?string $connector = PlentiConnector::class;

    protected ?string $method = Saloon::POST;

    public function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'experience' => $this->credentials->experience,
            'partnerId' => $this->credentials->partnerId,
        ];
    }

    public function defineEndpoint(): string
    {
        return '/lenderApplication';
    }

    public function defaultQuery(): array
    {
        if ($this->application->loan->isUnsecured()) {
            return [];
        }

        return ['version' => 2];
    }

    public function payload(): array
    {
        if ($this->application->loan->isUnsecured()) {
            return PlentiUnsecured::fromModel($this->application)->toArray();
        }

        return PlentiSecured::fromModel($this->application)->toArray();
    }
}
