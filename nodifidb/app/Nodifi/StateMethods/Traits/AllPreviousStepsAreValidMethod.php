<?php

namespace App\Nodifi\StateMethods\Traits;

trait AllPreviousStepsAreValidMethod
{
    protected function allPreviousStepsAreValid()
    {
        /*
         *  will only get INCLUDED and ENALBED steps
         *  step-status.value MUST be 'valid'
         */
        $flowStatus = $this->currentStatus->flowStatus;
        $currentIndex = $this->currentStep->index;

        $stepStatuses = $flowStatus->stepStatuses()
                                   ->where(['included' => 1, 'enabled' => 1])
                                   ->whereHas('step', function ($query) use ($currentIndex) {
                                       $query->where('index', '<', $currentIndex);
                                   });

        $invalidFilter = function ($query) {
            $query->where('value', '!=', 'valid')->orWhereNull('value');
        };

        return $stepStatuses->where($invalidFilter)->exists() ? 0 : 1;
    }
}
