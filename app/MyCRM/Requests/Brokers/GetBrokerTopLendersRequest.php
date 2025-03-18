<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Brokers;

use App\MyCRM\Request;
use Saloon\Enums\Method;

class GetBrokerTopLendersRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(private int $brokerId) {}

    public function resolveEndpoint(): string
    {
        return "/broker/{$this->brokerId}/top-lenders";
    }
}
