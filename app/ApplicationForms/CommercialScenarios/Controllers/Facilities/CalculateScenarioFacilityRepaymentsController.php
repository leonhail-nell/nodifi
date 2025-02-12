<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers\Facilities;

use App\ApplicationForms\CommercialScenarios\Data\Facilities\CalculateScenarioFacilityRepaymentData;
use App\ApplicationForms\CommercialScenarios\Data\Facilities\CalculateScenarioFacilityRepaymentsData;
use App\ApplicationForms\CommercialScenarios\Requests\Facilities\CalculateScenarioFacilityRepaymentsRequest;
use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\RepaymentType;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\CommercialScenarioFacilityCalculation;
use Illuminate\Http\Response;

class CalculateScenarioFacilityRepaymentsController
{
    public function __invoke(
        CalculateScenarioFacilityRepaymentsRequest $request,
        Application $application,
        CommercialScenario $commercialScenario,
        CommercialScenarioEntity $commercialScenarioEntity,
    ): Response {
        /** @var FacilityType $type */
        $type = $request->enum('type', FacilityType::class);

        return response(
            CalculateScenarioFacilityRepaymentsData::make(
                $this->calculateAdditionalFunds($request),
                CalculateScenarioFacilityRepaymentData::tryFromCalculation($this->calculateFacilityRepayments($request, 'existing')),
                CalculateScenarioFacilityRepaymentData::tryFromCalculation($this->calculateFacilityRepayments($request, 'proposed')),
            )->toArray()
        );
    }

    private function calculateFacilityRepayments(CalculateScenarioFacilityRepaymentsRequest $request, string $key): ?CommercialScenarioFacilityCalculation
    {
        $repaymentType = $request->enum("{$key}.repaymentType", RepaymentType::class);

        if (is_null($repaymentType)) {
            return null;
        }

        return CommercialScenarioFacilityCalculation::make(
            amountFinanced: Money::make($request->float("{$key}.amountFinanced")),
            termInMonths: $request->integer("{$key}.term"),
            repaymentType: $repaymentType,
            interestRate: $request->float("{$key}.interestRate"),
            buffer: $request->float("{$key}.interestRateBuffer"),
        );
    }

    private function calculateAdditionalFunds(CalculateScenarioFacilityRepaymentsRequest $request): Money
    {
        /** @var FacilityType $type */
        $type = $request->enum('type', FacilityType::class);

        $existingAmountFinanced = Money::make($request->float('existing.amountFinanced'));

        $proposedAmountFinanced = Money::make($request->float('proposed.amountFinanced'));

        return match ($type) {
            FacilityType::New => $proposedAmountFinanced,
            FacilityType::ExistingToBeUpdated => $proposedAmountFinanced->minus($existingAmountFinanced),
            default => Money::make(0)
        };
    }
}
