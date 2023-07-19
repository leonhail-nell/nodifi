<?php

declare(strict_types=1);

namespace App\Nodifi\StateMethods\Traits;

trait IsApplicationTypeCommercialMethod
{
    protected function IsApplicationTypeCommercial()
    {
        return $this->app->isCommercial() ?: false;
    }
}
