<?php

namespace App\Box\Requests;

use App\Box\Connector\BoxConnector;
use Saloon\Http\Request;
use Saloon\Traits\Auth\AuthenticatesRequests;
use Saloon\Traits\Request\HasConnector;

abstract class BoxRequest extends Request
{
    use AuthenticatesRequests;
    use HasConnector;

    protected ?string $connector = BoxConnector::class;
}
