<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

use App\Gateways\Response;
use App\Gateways\Salesforce\Fake\Concerns\IdentifiesRequests;
use App\Gateways\Salesforce\Fake\Concerns\InteractsWithRequest;

abstract class SalesforceResponse extends Response
{
    use IdentifiesRequests;
    use InteractsWithRequest;

    protected array $headers = [
        'Content-Type' => 'application/json',
    ];

    protected int $priority = 100;

    protected int $status = 200;

    /**
     * Generate a Salesforce-like ID using the same faker instance for consistency.
     */
    protected function generateId(): string
    {
        return implode('', $this->faker->randomElements(
            str_split('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'),
            18,
        ));
    }
}
