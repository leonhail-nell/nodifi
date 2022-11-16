<?php

namespace App\Nodifi\StateMethods\Traits;

trait B2bEnableSubmitWithoutQuoteStepMethod
{
    use AllPreviousStepsAreValidMethod;

    protected function B2bEnableSubmitWithoutQuoteStep()
    {
        if (optional($this->app->target)->isAssister() ?: false) {
            return true;
        }

        return $this->allPreviousStepsAreValid();
    }
}
