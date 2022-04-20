<?php

namespace App\Nodifi;

use Illuminate\Support\Facades\App;

class Flex
{
    public function isInProduction(): bool
    {
        return App::isProduction();
    }
}
