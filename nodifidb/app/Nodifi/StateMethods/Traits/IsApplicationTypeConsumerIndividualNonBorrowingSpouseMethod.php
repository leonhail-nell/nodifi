<?php

namespace App\Nodifi\StateMethods\Traits;

trait IsApplicationTypeConsumerIndividualNonBorrowingSpouseMethod
{
    protected function isApplicationTypeConsumerIndividualNonBorrowingSpouse()
    {
        return $this->app->calculation()->first()->application_type === 'Consumer - Individual - Non Borrowing Spouse' ? 1 : 0;
    }
}
