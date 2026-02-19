<?php

namespace App\Quotes\Institutions\AutopayCommercial;

use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use App\Quotes\Institutions\Autopay\Enums\CreditScoreRange;
use App\Quotes\Institutions\Autopay\Enums\LoanToValueRatio;
use App\Quotes\Institutions\Autopay\Enums\VehicleAgeRange;
use App\Quotes\Models\Rates\AutopayBaseRate;
use Illuminate\Support\Facades\DB;

class Calculations implements Definitions
{
    protected $actualBrokerFee;

    protected $naf;

    protected $actualTerm;

    protected $maxBrokerage;

    public function __construct(protected Input $input)
    {
        $this->actualBrokerFee = $this->getActualBrokerFee();
        $this->naf = $this->getNaf();
        $this->actualTerm = $this->getActualTerm();
        $this->maxBrokerage = $this->getMaxBrokerage();
    }

    public function getTotalActualFees()
    {
        return $this->actualBrokerFee + $this->lenderFee();
    }

    public function isSelfDeclaration()
    {
        if (! $this->input->isPropertyOwner() || $this->input->abnRegisteredTerm < 2) {
            return false;
        }

        return $this->input->creditScoreRange >= 650
            || $this->input->creditScoreRange === 0;
    }

    public function lenderFee()
    {
        if ($this->actualBrokerFee >= 550) {
            return 550;
        } elseif ($this->actualBrokerFee < 550 && $this->actualBrokerFee >= 350) {
            return $this->actualBrokerFee;
        }

        return 350;
    }

    public function getActualBrokerFee()
    {
        return min(self::MAXIMUM_BROKER_FEE, $this->input->requestedBrokerFee);
    }

    public function getNafBeforeFees()
    {
        return $this->input['amount_required'];
    }

    public function getNaf()
    {
        return $this->getTotalActualFees() + $this->getNafBeforeFees();
    }

    public function getMaxTerm()
    {
        $age = $this->input->securityAge();

        return match (true) {
            $age <= 13 => 84,
            $age == 14 => 72,
            $age <= 15 => 60,
            $age <= 16 => 48,
            $age <= 17 => 36,
            default => 0,
        };
    }

    public function getActualTerm()
    {
        return min(
            max(self::MINIMUM_TERM, $this->input->termRequested),
            $this->getMaxTerm()
        );
    }

    public function getActualAgeEOT()
    {
        return $this->input->securityAge() + ($this->actualTerm / 12);
    }

    public function getRetailValue()
    {
        return ($this->input['vehicle_condition'] == 'New') ? $this->input['dealer_retail'] : $this->input['retail_value'];
    }

    public function getLtvOffRetail()
    {
        $retail = $this->getRetailValue();

        return ($retail < 1000) ? 0 : $this->naf / $retail;
    }

    public function getMaxBrokerage()
    {
        return ($this->naf * 5) / 100;
    }

    public function getMaxRate()
    {
        return round($this->getBaseRate() + 2, 2);
    }

    public function getBaseRate()
    {
        return $this->getRate() + $this->rateLoadings();
    }

    public function getMonthlyPayment($rate)
    {
        return round(CommonHelper::pmt($rate / 12, $this->actualTerm, $this->naf, $this->getActualResidualAmount(), 0)
            + self::MONTHLY_ACCOUNT_FEE, 2);
    }

    public function getActualResidualAmount()
    {
        return min($this->getMaxAllowableResidual(), $this->input['balloon_requested']);
    }

    public function getActualRateWithBrokerage()
    {
        return $this->getBaseRate() + $this->getActualRateAddOn();
    }

    public function getCommissionIncGST()
    {
        return ! empty($this->input['requested_writing_rate']) ? $this->getBrokerageAmount() : $this->getBrokerage();
    }

    public function getCustomerRate()
    {
        $customerRate = ! empty($this->input['requested_writing_rate']) ? $this->getActualRateWithBrokerage() : $this->getCustomerRateAsPercentage();

        return round($customerRate ?: 0, 2);
    }

    public function rateLoadings(): float
    {
        return array_sum([
            'Age of Vehicle' => ($this->getActualAgeEOT() > 15)
                ? self::RATE_LOADING_VEHICLE_AGE
                : 0.0,
            'Private Sale' => ($this->input->vendorType?->isPrivateSale())
                ? self::RATE_LOADING_PRIVATE_SALE
                : 0.0,
            'Full Electric' => ($this->input->electricVehicle === 'Full Electric')
                ? self::RATE_DISCOUNT_FULL_ELECTRIC
                : 0.0,
        ]);
    }

    public function maxAllowableLtv(): float
    {
        return match (true) {
            $this->getNafBeforeFees() < 100_000,
            $this->input->isPropertyOwner() => self::MAX_ALLOWABLE_LTV_UNDER_100K,
            default => self::MAX_ALLOWABLE_LTV_NON_PROPERTY_OWNER,
        };
    }

    public function maxLendBeforeAdjustment(): float
    {
        return min([
            $this->maxLendLvrAndDeposit(),
            $this->maxLendAge(),
            $this->maxLendCreditScore(),
            $this->maxLendPropertyOwner(),
            $this->maxLendAgeVehicle(),
            $this->maxLendAbnGst(),
            $this->maxLendIncomeVerificationType(),
        ]);
    }

    public function maxLend(): float
    {
        return min($this->maxLendBeforeAdjustment(), $this->getMaxLendAdjustedCreditScore());
    }

    public function maxLendLvrAndDeposit(): float
    {
        $ltvOffRetail = $this->getLtvOffRetail() * 100;

        return match (true) {
            $this->input->isPropertyOwner() => self::MAXIMUM_LENDING_AMOUNT_PROPERTY_OWNER,
            $ltvOffRetail <= 90 && $ltvOffRetail > 5 => self::MAXIMUM_LENDING_AMOUNT_LVR_BETWEEN_90_AND_5_PERCENT,
            $this->deposit() >= 10 => self::MAXIMUM_LENDING_AMOUNT_DEPOSIT_OVER_10_PERCENT,
            default => self::MAXIMUM_LENDING_AMOUNT_DEPOSIT_UNDER_10_PERCENT,
        };
    }

    public function maxLendAge(): float
    {
        return match (true) {
            $this->input->applicantAge() < 22 => self::MAXIMUM_LENDING_AMOUNT_AGE_UNDER_22,
            $this->input->applicantAge() < 26 => self::MAXIMUM_LENDING_AMOUNT_AGE_UNDER_26,
            default => self::MAXIMUM_LENDING_AMOUNT_AGE_DEFAULT,
        };
    }

    public function maxLendCreditScore(): float
    {
        return match (true) {
            $this->input->creditScoreRange === 0 => self::MAXIMUM_LENDING_AMOUNT_CREDIT_SCORE_DEFAULT,
            $this->input->businessIncomeVerificationMethod()?->isSelfDeclaration() => $this->selfDeclarationCreditScoreLendingAmount(600),
            $this->input->creditScoreRange < 550 => self::MAXIMUM_LENDING_AMOUNT_CREDIT_SCORE_UNDER_650,
            default => self::MAXIMUM_LENDING_AMOUNT_CREDIT_SCORE_DEFAULT,
        };
    }

    public function maxLendPropertyOwner(): float
    {
        return match (true) {
            $this->input->isPropertyOwner(),
            $this->input->businessIncomeVerificationMethod()?->isSelfDeclaration() => self::MAXIMUM_LENDING_AMOUNT_PROPERTY_OWNER,
            default => self::MAXIMUM_LENDING_AMOUNT_NON_PROPERTY_OWNER,
        };
    }

    public function maxLendAgeVehicle(): float
    {
        return $this->getActualAgeEOT() <= 10 ? self::MAXIMUM_LENDING_AMOUNT_VEHICLE_AGE_UNDER_10 : self::MAXIMUM_LENDING_AMOUNT_VEHICLE_AGE_OVER_10;
    }

    public function maxLendAbnGst(): float
    {
        if ($this->input->businessIncomeVerificationMethod()?->isSelfDeclaration()) {
            return $this->input->abnRegisteredTerm >= 0.25 && $this->input->gstRegisteredTerm >= 0.25
            ? self::MAXIMUM_LENDING_AMOUNT_ABN_AND_GST_OVER_1
            : self::MAXIMUM_LENDING_AMOUNT_ABN_AND_GST_UNDER_1;
        }

        return $this->input->abnRegisteredTerm >= 0.25
            ? self::MAXIMUM_LENDING_AMOUNT_ABN_AND_GST_OVER_1
            : self::MAXIMUM_LENDING_AMOUNT_ABN_AND_GST_UNDER_1;
    }

    public function maxLendIncomeVerificationType(): float
    {
        return match (true) {
            $this->input->businessIncomeVerificationMethod()?->isSelfDeclaration() => $this->selfDeclarationCreditScoreLendingAmount(600),
            default => $this->selfDeclarationCreditScoreLendingAmount(550),
        };
    }

    private function getMaxLendAdjustedCreditScore(): float
    {
        if ($this->maxLendBeforeAdjustment() < 150000) {
            if ($this->input->creditScoreRange < 650) {
                return 75000;
            }

            return 100000;
        }

        return 150000;
    }

    private function selfDeclarationCreditScoreLendingAmount(int $creditScore): float
    {
        return $this->input->creditScoreRange >= $creditScore ? self::MAXIMUM_LENDING_AMOUNT_CREDIT_SCORE_OVER_700 : self::MAXIMUM_LENDING_AMOUNT_CREDIT_SCORE_UNDER_700;
    }

    private function deposit(): float
    {
        if ($this->input->vehiclePurchasePrice === 0.0) {
            return self::DEPOSIT_PERCENTAGE;
        }

        return (($this->input->deposit + $this->input->tradeInAmount - $this->input->payoutAmount) / $this->input->vehiclePurchasePrice) * 100.0;
    }

    private function getRate()
    {
        return AutopayBaseRate::assetBroker()
            ->hasProperty($this->input->isPropertyOwner())
            ->where([
                'credit_score' => CreditScoreRange::fromCreditScore($this->input->creditScoreRange),
                'age' => VehicleAgeRange::fromVehicleConditionAndAge(
                    $this->input->vehicleCondition,
                    $this->input->securityAge()
                ),
                'lvr' => LoanToValueRatio::fromLtvOffRetail(($this->getLtvOffRetail() * 100)),
            ])->value('rate') ?: 0.0;
    }

    private function getBalloonColumn()
    {
        return $this->actualTerm / 12;
    }

    private function getBalloonRow()
    {
        $vehicleAge = $this->input->securityAge();

        if ($this->input['vehicle_condition'] === 'New') {
            return 'New';
        } elseif ($vehicleAge <= 3) {
            return '0-3';
        } elseif ($vehicleAge >= 8) {
            return '8+';
        }

        return $vehicleAge;
    }

    private function getBalloon()
    {
        $result = DB::connection('quotes')->table('autopay_allowable_residuals')
            ->where('years', $this->getBalloonColumn())
            ->where('age', $this->getBalloonRow())
            ->first();

        if (! empty($result)) {
            return $result->rate;
        }

        return 0;
    }

    private function getMaxAllowableResidual()
    {
        return ($this->getBalloon() * $this->naf) / 100;
    }

    private function getRequestedRateAddOn()
    {
        return $this->input['requested_writing_rate'] - $this->getBaseRate();
    }

    private function getActualRateAddOn()
    {
        $addOn = $this->getRequestedRateAddOn();

        if ($addOn < 0.4) {
            return 0;
        } elseif ($addOn < 0.8) {
            return 0.4;
        } elseif ($addOn < 1.2) {
            return 0.8;
        } elseif ($addOn < 1.6) {
            return 1.2;
        } elseif ($addOn < 2) {
            return 1.6;
        } elseif ($addOn >= 2) {
            return 2;
        }

        return 0;
    }

    private function getBrokerageAmount()
    {
        return (($this->maxBrokerage * $this->getActualRateAddOn()) * 50) / 100;
    }

    private function getAdjustedRequested()
    {
        if (! InputHelper::checkInputValue($this->input, 'brokerage_amount')) {
            return 0;
        }
        $requested = (($this->input['brokerage_amount'] * 1.1) / $this->input['amount_required']) * 100;

        if ($requested > 5) {
            return 5;
        } elseif ($requested > 4) {
            return 4;
        } elseif ($requested > 3) {
            return 3;
        } elseif ($requested > 2) {
            return 2;
        } elseif ($requested > 1) {
            return 1;
        }

        return 0;
    }

    private function getActual()
    {
        return min(5, $this->getAdjustedRequested());
    }

    private function getBrokerage()
    {
        return ($this->naf * $this->getActual()) / 100;
    }

    private function getRateAddOn()
    {
        $actual = $this->getActual();

        if ($actual == 1) {
            return 0.4;
        } elseif ($actual == 2) {
            return 0.8;
        } elseif ($actual == 3) {
            return 1.2;
        } elseif ($actual == 4) {
            return 1.6;
        } elseif ($actual == 5) {
            return 2;
        }

        return 0;
    }

    private function getLenderRate()
    {
        return $this->getBaseRate();
    }

    private function getCustomerRateAsPercentage()
    {
        return $this->getRateAddOn() + $this->getLenderRate();
    }
}
