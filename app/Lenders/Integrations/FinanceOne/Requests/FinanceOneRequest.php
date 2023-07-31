<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Requests;

use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Models\Application\Application;

abstract class FinanceOneRequest extends BaseSubmitApplicationRequest
{
    protected string $apiKey;

    public function __construct(Application $application)
    {
        parent::__construct($application);

        $this->apiKey = config("services.finance-one.{$this->credentials->aggregator->value}.x-api-key");
    }

    public function defaultHeaders(): array
    {
        return [
            'x-api-key' => $this->apiKey,
        ];
    }
}
