<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets;

use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\DevelopmentCostsTotal;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\IndividualCostTotal;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\IndividualSubtotal;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Output;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\ProfitCalculations;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\PropertyTotal;
use App\Nodifi\Money\Money;

class PropertyDevelopmentFundingWorksheet
{
    public function __invoke(Input $input): Output
    {
        return new Output(
            propertyTotal: $propertiesTotal = PropertyTotal::from($input->properties->toCollection()),
            developmentCostsTotal: $developmentCostsTotal = $this->createDevelopmentCosts($input, $propertiesTotal->totalProperties),
            profitCalculations: $this->createProfitCalculations($input, $propertiesTotal, $developmentCostsTotal),
        );
    }

    private function createDevelopmentCosts(Input $input, int $propertiesCount): DevelopmentCostsTotal
    {
        $acquisitionSubtotal = IndividualSubtotal::from(
            collect($input->developmentCosts->acquisition->all()),
            $propertiesCount
        );

        $developmentSubtotal = IndividualSubtotal::from(
            collect($input->developmentCosts->development->all()),
            $propertiesCount
        );

        return new DevelopmentCostsTotal(
            landValuation: IndividualCostTotal::from(
                $input->developmentCosts->acquisition->landValuation,
                $propertiesCount
            ),
            acquisitionCosts: IndividualCostTotal::from(
                $input->developmentCosts->acquisition->acquisitionCosts,
                $propertiesCount
            ),
            approvalCosts: IndividualCostTotal::from(
                $input->developmentCosts->acquisition->approvalCosts,
                $propertiesCount
            ),
            otherCosts: IndividualCostTotal::from(
                $input->developmentCosts->acquisition->otherCosts,
                $propertiesCount
            ),
            acquisitionSubtotal: $acquisitionSubtotal,
            constructionCosts: IndividualCostTotal::from(
                $input->developmentCosts->development->constructionCosts,
                $propertiesCount
            ),
            contingency: IndividualCostTotal::from(
                $input->developmentCosts->development->contingency,
                $propertiesCount
            ),
            councilFees: IndividualCostTotal::from(
                $input->developmentCosts->development->councilFees,
                $propertiesCount
            ),
            statutoryCosts: IndividualCostTotal::from(
                $input->developmentCosts->development->statutoryCosts,
                $propertiesCount
            ),
            consultants: IndividualCostTotal::from(
                $input->developmentCosts->development->consultants,
                $propertiesCount
            ),
            strataCosts: IndividualCostTotal::from(
                $input->developmentCosts->development->strataCosts,
                $propertiesCount
            ),
            managementFees: IndividualCostTotal::from(
                $input->developmentCosts->development->managementFees,
                $propertiesCount
            ),
            marketing: IndividualCostTotal::from(
                $input->developmentCosts->development->marketing,
                $propertiesCount
            ),
            sellingCosts: IndividualCostTotal::from(
                $input->developmentCosts->development->sellingCosts,
                $propertiesCount
            ),
            financingCosts: IndividualCostTotal::from(
                $input->developmentCosts->development->financingCosts,
                $propertiesCount
            ),
            openSpaceFees: IndividualCostTotal::from(
                $input->developmentCosts->development->openSpaceFees,
                $propertiesCount
            ),
            developmentSubtotal: $developmentSubtotal,
            gst: IndividualCostTotal::from(
                $input->developmentCosts->gst,
                $propertiesCount
            ),
            capitalisedInterest: IndividualCostTotal::from(
                $input->developmentCosts->capitalisedInterest,
                $propertiesCount
            ),
            totalDevelopmentCostsSubtotal: IndividualSubtotal::from(
                collect([
                    $input->developmentCosts->gst,
                    $input->developmentCosts->capitalisedInterest,
                    $acquisitionSubtotal,
                    $developmentSubtotal,
                ]),
                $propertiesCount
            ),
        );
    }

    private function createProfitCalculations(
        Input $input,
        PropertyTotal $propertiesTotal,
        DevelopmentCostsTotal $developmentCostsTotal,
    ): ProfitCalculations {
        $totalPresales = $input->totalPresales;
        $developmentCosts = $developmentCostsTotal->totalDevelopmentCostsSubtotal;
        $gst = $input->developmentCosts->gst;

        $totalDebt = $developmentCosts->bankFunding;

        $sellingCosts = $input->sellingPercentage > 0
            ? $propertiesTotal->grossRealisableValue->dividedBy(100)->multipliedBy($input->sellingPercentage)
            : Money::make(0);

        $totalDevelopmentCostsExcluding = $developmentCosts->totalCost->minus($gst->totalCost);
        $netRealisationAmount = $propertiesTotal->grossRealisableValue->minus($sellingCosts->add($gst->totalCost));

        $projectProfit = $netRealisationAmount->minus($totalDevelopmentCostsExcluding);

        return new ProfitCalculations(
            sellingCosts: $sellingCosts,
            netRealisationAmount: $netRealisationAmount,
            totalDebt: $totalDebt,
            breakevenSalePrice: $propertiesTotal->totalProperties ? $totalDebt->dividedBy($propertiesTotal->totalProperties) : Money::make(0),
            debtCover: $totalPresales->percentageOf($totalDebt)->toFloat(),
            totalDevelopmentCostsExcluding: $totalDevelopmentCostsExcluding,
            projectProfit: $projectProfit,
            returnOnTDC: $projectProfit->percentageOf($totalDevelopmentCostsExcluding)->toFloat(),
            returnOnEquity: $projectProfit->percentageOf(
                $developmentCosts->contributions->minus($gst->contributions)
            )->toFloat(),
            loanToDevelopmentCostRatio: $totalDebt->percentageOf($totalDevelopmentCostsExcluding)->toFloat(),
            lvr: $totalDebt->percentageOf($netRealisationAmount)->toFloat(),
        );
    }
}
