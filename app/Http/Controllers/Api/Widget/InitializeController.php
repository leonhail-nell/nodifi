<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Widget;

use App\Data\Widget\InitialData;
use App\Http\Controllers\Controller;
use App\Nodifi\Widget\Secrets;

class InitializeController extends Controller
{
    public function __invoke(Secrets $secrets)
    {
        return response(InitialData::from(
            $secrets->user(),
            $secrets->group(),
            $secrets->tenant()
        ), 200);
    }
}
