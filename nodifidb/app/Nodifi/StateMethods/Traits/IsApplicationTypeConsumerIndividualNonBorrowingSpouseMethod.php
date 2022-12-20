<?php

namespace App\Nodifi\StateMethods\Traits;

trait IsApplicationTypeConsumerIndividualNonBorrowingSpouseMethod
{
    protected function isApplicationTypeConsumerIndividualNonBorrowingSpouse()
    {
        return optional($this->app->calculation->application_type)->isConsumerIndividualNonBorrowingSpouse() ?: false;
    }
}
