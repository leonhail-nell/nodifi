<?php

namespace App\Nodifi;

use Illuminate\Support\Facades\App;

class NodifiData
{
    public function isInProduction(): bool
    {
        return App::isProduction();
    }

    public function isInStaging(): bool
    {
        return App::environment('staging') === true;
    }
}
