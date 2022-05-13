<?php

namespace App\Nodifi;

use Illuminate\Support\Facades\App;

class NodifiData
{
    public function isInProduction(): bool
    {
        return App::isProduction();
    }
}
