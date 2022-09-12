<?php

namespace App\Nodifi\StateMethods;

use App\Nodifi\StateMethods\Traits\AllPreviousStepsAreValidMethod;
use App\Nodifi\StateMethods\Traits\ApplicationTargetMethod;
use App\Nodifi\StateMethods\Traits\EvaluateConditionsMethod;
use App\Nodifi\StateMethods\Traits\IsApplicationTypeConsumerIndividualNonBorrowingSpouseMethod;
use App\Nodifi\StateMethods\Traits\B2bEnableSubmitMethod;

class StateMethod
{
    use EvaluateConditionsMethod;
    use AllPreviousStepsAreValidMethod;
    use IsApplicationTypeConsumerIndividualNonBorrowingSpouseMethod;
    use B2bEnableSubmitMethod;
    use ApplicationTargetMethod;

    const VALID_RESULTS = [0, 1];

    private $app;
    private $currentStep;
    private $currentStatus;

    // You can add global functionality throughout all methods here

    public function __construct($application, $currentStep, $currentStatus)
    {
        $this->app = $application;
        $this->currentStep = $currentStep;
        $this->currentStatus = $currentStatus;
    }

    public function run($method, $args)
    {
        if (! method_exists($this, $method)) {
            abort(500, "StateMethod Error: Method does not exist. [$method]");
        }

        $result = $this->$method($args);

        if (! in_array($result, self::VALID_RESULTS)) {
            abort(500, "StateMethod Error: Result is invalid for $method. [$result]");
        }

        return $result;
    }
}
