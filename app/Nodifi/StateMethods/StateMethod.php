<?php

namespace App\Nodifi\StateMethods;

use App\Models\Application\Application;
use App\Nodifi\StateMethods\Traits\AllPreviousStepsAreValidMethod;
use App\Nodifi\StateMethods\Traits\ApplicationTargetMethod;
use App\Nodifi\StateMethods\Traits\B2bEnableSubmitMethod;
use App\Nodifi\StateMethods\Traits\B2bEnableSubmitWithoutQuoteStepMethod;
use App\Nodifi\StateMethods\Traits\DoesApplicantHaveAccountantReferenceMethod;
use App\Nodifi\StateMethods\Traits\DoesApplicantHaveCreditCardOrPersonalLoanMethod;
use App\Nodifi\StateMethods\Traits\EvaluateConditionsMethod;
use App\Nodifi\StateMethods\Traits\includeIndicativeQuoteForB2BCommercialMethod;
use App\Nodifi\StateMethods\Traits\includeIndicativeQuoteForB2BConsumerMethod;
use App\Nodifi\StateMethods\Traits\includePreferenceAndPrioritiesForB2BConsumerMethod;
use App\Nodifi\StateMethods\Traits\includeReferencesForB2BConsumerBidMethod;
use App\Nodifi\StateMethods\Traits\IsApplicationLoanTypeSecuredMethod;
use App\Nodifi\StateMethods\Traits\IsApplicationTypeCommercialMethod;
use App\Nodifi\StateMethods\Traits\IsApplicationTypeConsumerIndividualNonBorrowingSpouseMethod;
use App\Nodifi\StateMethods\Traits\IsApplicationTypeConsumerMethod;
use App\Nodifi\StateMethods\Traits\IsDebtConsolidationMethod;

class StateMethod
{
    use AllPreviousStepsAreValidMethod;
    use ApplicationTargetMethod;
    use B2bEnableSubmitMethod;
    use B2bEnableSubmitWithoutQuoteStepMethod;
    use DoesApplicantHaveAccountantReferenceMethod;
    use DoesApplicantHaveCreditCardOrPersonalLoanMethod;
    use EvaluateConditionsMethod;
    use includeIndicativeQuoteForB2BCommercialMethod;
    use includeIndicativeQuoteForB2BConsumerMethod;
    use includePreferenceAndPrioritiesForB2BConsumerMethod;
    use includeReferencesForB2BConsumerBidMethod;
    use IsApplicationLoanTypeSecuredMethod;
    use IsApplicationTypeCommercialMethod;
    use IsApplicationTypeConsumerIndividualNonBorrowingSpouseMethod;
    use IsApplicationTypeConsumerMethod;
    use IsDebtConsolidationMethod;

    const VALID_RESULTS = [0, 1];

    private $app;

    private $currentStep;

    private $currentStatus;

    // You can add global functionality throughout all methods here

    public function __construct(Application $application, $currentStep, $currentStatus)
    {
        $this->app = $application;
        $this->currentStep = $currentStep;
        $this->currentStatus = $currentStatus;
    }

    public function run($method, $args)
    {
        if (! method_exists($this, $method)) {
            abort(500, "StateMethod Error: Method does not exist. [{$method}]");
        }

        $result = $this->$method($args);

        if (! in_array($result, self::VALID_RESULTS)) {
            abort(500, "StateMethod Error: Result is invalid for {$method}. [{$result}]");
        }

        return $result;
    }
}
