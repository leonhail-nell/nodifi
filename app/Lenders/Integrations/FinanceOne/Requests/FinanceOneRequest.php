<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\FinanceOne\Credentials\FinanceOne;
use App\Lenders\Requests\AuthenticatedLenderRequest;

abstract class FinanceOneRequest extends AuthenticatedLenderRequest
{
    /** @var FinanceOne */
    protected Credentials $credentials;

    public function defaultHeaders(): array
    {
        return [
            'x-api-key' => config("services.finance-one.{$this->credentials->aggregator->value}.x-api-key"),
        ];
    }
}
