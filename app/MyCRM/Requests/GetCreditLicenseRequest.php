<?php

declare(strict_types=1);

namespace App\MyCRM\Requests;

use App\MyCRM\Data\CreditLicense;
use Saloon\Contracts\Response as SaloonResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetCreditLicenseRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(protected int $brokerId) {}

    public function resolveEndpoint(): string
    {
        return "/credit-license/acl/broker/{$this->brokerId}";
    }

    public function createDtoFromResponse(SaloonResponse $response): CreditLicense
    {
        return CreditLicense::fromResponse($response->json());
    }
}
