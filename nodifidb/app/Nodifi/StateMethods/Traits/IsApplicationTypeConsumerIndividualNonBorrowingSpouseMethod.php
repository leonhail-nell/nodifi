<?php

namespace App\Nodifi\StateMethods\Traits;

use App\Nodifi\Enum\Values\MaritalStatus;

trait IsApplicationTypeConsumerIndividualNonBorrowingSpouseMethod
{
    protected function isApplicationTypeConsumerIndividualNonBorrowingSpouse()
    {
       // return $this->app->calculation()->first()->application_type === 'Consumer - Individual - Non Borrowing Spouse' ? 1 : 0;
         return  in_array($this->app->primaryApplicant()->marital_status , [MaritalStatus::married()->value, MaritalStatus::deFacto()->value]);
    }
}
