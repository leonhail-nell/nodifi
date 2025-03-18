<?php

declare(strict_types=1);

namespace App\MyCRM;

use Saloon\Http\Response;

abstract class Resource
{
    public function __construct(
        protected MyCrm $connector,
    ) {}

    public function send(Request $request): Response
    {
        return $this->connector->send($request);
    }
}
