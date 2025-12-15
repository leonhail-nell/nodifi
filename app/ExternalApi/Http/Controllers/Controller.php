<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Controllers;

use App\ExternalApi\Http\Concerns\HasTokenClient;

abstract class Controller
{
    use HasTokenClient;
}
