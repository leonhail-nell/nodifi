<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Brokers;

use App\MyCRM\Request;
use Saloon\Enums\Method;

class GetBrokerLicenseRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(private int $brokerId) {}

    public function resolveEndpoint(): string
    {
        return "/credit-license/acl/broker/{$this->brokerId}";
    }
}
