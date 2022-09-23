<?php

namespace App\Nodifi\StateMethods\Traits;

use App\Nodifi\Enum\Values\MaritalStatus;

trait IsApplicationTypeConsumerIndividualNonBorrowingSpouseMethod
{
    protected function isApplicationTypeConsumerIndividualNonBorrowingSpouse()
    {
         return  in_array($this->app->primaryApplicant()->marital_status , [MaritalStatus::married()->value, MaritalStatus::deFacto()->value]);
    }
}
