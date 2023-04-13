<?php

namespace App\Nodifi\StateMethods\Traits;

use App\Models\Flex\StepStatus;

trait AllPreviousStepsAreValidMethod
{
    protected function allPreviousStepsAreValid()
    {
        /*
         *  will only get INCLUDED and ENALBED steps
         *  step-status.value MUST be 'valid'
         */
        return $this->currentStatus->flowStatus->stepStatuses->filter(function (StepStatus $status) {
            return $status->included === 1
                && $status->enabled === 1
                && $status->step->index < $this->currentStep->index
                && ($status->value != 'valid' || is_null($status->value));
        })->isNotEmpty() ? 0 : 1;
    }
}
