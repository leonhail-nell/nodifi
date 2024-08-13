<?php

namespace Tests\Feature\Postman\Application\Resources;

class Savings
{
    public Asset $asset;

    public function __construct()
    {
        $this->asset = new Asset();
    }
}
