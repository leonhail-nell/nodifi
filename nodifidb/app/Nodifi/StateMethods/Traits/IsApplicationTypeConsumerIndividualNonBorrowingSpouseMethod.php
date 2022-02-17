<?php

namespace App\Nodifi\StateMethods\Traits;

trait IsApplicationTypeConsumerIndividualNonBorrowingSpouseMethod
{
    protected function isApplicationTypeConsumerIndividualNonBorrowingSpouse()
    {
        return $this->app->calculation()->first()->application_type ? 1 : 0;
    }
}
