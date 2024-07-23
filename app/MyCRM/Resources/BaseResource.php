<?php

declare(strict_types=1);

namespace App\MyCRM\Resources;

use App\MyCRM\Connector\MyCRMConnector;

abstract class BaseResource
{
    public function __construct(protected MyCRMConnector $connector) {}
}
