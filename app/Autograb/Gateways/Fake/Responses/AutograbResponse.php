<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Responses;

use App\Autograb\Gateways\Fake\Concerns\IdentifiesRequests;
use App\Autograb\Gateways\Fake\Concerns\InteractsWithRequest;
use App\Gateways\Response;

abstract class AutograbResponse extends Response
{
    use IdentifiesRequests;
    use InteractsWithRequest;

    protected array $headers = [
        'Content-Type' => 'application/json',
    ];

    protected int $priority = 100;

    protected int $status = 200;
}
