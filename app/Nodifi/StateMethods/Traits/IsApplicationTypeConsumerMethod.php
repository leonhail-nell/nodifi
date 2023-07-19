<?php

declare(strict_types=1);

namespace App\Nodifi\StateMethods\Traits;

trait IsApplicationTypeConsumerMethod
{
    protected function IsApplicationTypeConsumer()
    {
        return $this->app->isConsumer() ?: false;
    }
}
