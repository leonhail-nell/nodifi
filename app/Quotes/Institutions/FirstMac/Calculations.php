<?php

namespace App\Quotes\Institutions\FirstMac;

use App\Enums\Quote\ElectricVehicle;
use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use Illuminate\Support\Facades\DB;

class Calculations implements Definitions
{
    public function __construct(protected Input $input) {}

    public function getMonthlyPayment($rate)
    {
        return round((CommonHelper::pmt((($rate) / 12), $this->getRequestActualTerm(), $this->getNAF(), $this->getActualResidualAmount(), $this->getPaymentTerms()) + static::MONTHLY_ACCOUNT_FEE), 2);
    }

    public function getComissionIncGST($type = null)
    {
        if ($type == 'max') {
            return $this->input->isAssetBroker()
                ? round(($this->getConsumerMaxEarn() * 1.1), 2)
                : 0;
        }

        return round(($this->getActualBrokerageExGST() * .011), 2);
    }

    // D21
    public function getCarLoanColumn()
    {
        $age = $this->input->securityAge();

        if ($age < 1 && $this->input['vehicle_condition'] == 'New') {
            return 'New';
        } elseif ($age <= 3) {
            return '0-3 years';
        } elseif ($age == 4 || $age == 5) {
            return '4-5 years';
        } elseif ($age == 6 || $age == 7) {
            return '6-7 years';
        } else {
            return '8-12 years';
        }
    }

    // D22
    public function getCarLoanCardedRate()
    {
        $from = '5000';
        $to = 'plus';
        $term = $this->getCarLoanColumn();

        $result = DB::connection('quotes')->table('firstmac_base_rates')
            ->where('category', 'a')
            ->where('amount_financed_from', $from)
            ->where('amount_financed_to', $to)
            ->where('term', $term)
            ->first();

        return (! empty($result)) ? $result->rate : 0;
    }

    public function getConsumerMaxEarn()
    {
        $maxCommsConst['naf'] = $this->getNAF();
        $maxCommsConst['term'] = $this->getRequestActualTerm();
        $maxCommsConst['customer_rate'] = $this->getConsumerMaxRate();
        $maxCommsConst['base_rate'] = $this->getConsumerBaseRate();
        $maxCommsConst['residual_value'] = $this->getActualResidualAmount();
        $maxCommsConst['payment_terms'] = $this->getPaymentTerms();

        $firstMac = new MaxComms($maxCommsConst);

        return $firstMac->getCommissionSplitExGST();
    }

    // D25
    public function getConsumerMaxRate()
    {
        return $this->getCarLoanCardedRate() + $this->getRateLoadings();
    }

    // D27
    public function getRequestedRate()
    {
        return $this->input->isAssetBroker()
            ? ($this->getConsumerMaxRate() - $this->input->customerDiscountRate)
            : ($this->getConsumerMaxRate() - 1);
    }

    // D28
    public function getConsumerBaseRate()
    {
        return $this->getConsumerMaxRate() - 2;
    }

    // D29
    public function getActualRate()
    {
        return max(min($this->getConsumerMaxRate(), $this->getRequestedRate()), $this->getConsumerBaseRate());
    }

    // D31
    public function getDiscountApplied()
    {
        return $this->getConsumerMaxRate() - $this->getActualRate();
    }

    // D32
    public function getCommissionRate()
    {
        return 100 - (($this->getDiscountApplied() / 2) * 100);
    }

    // D34
    public function getActualBrokerageExGST()
    {
        return $this->getCommissionRate() * $this->getConsumerMaxEarn();
    }

    // D38
    public function getStartLoan()
    {
        return ($this->input->securityAge() >= 8) ? 4 : 0;
    }

    // D39
    public function getGreenCar()
    {
        return ($this->isGreenCar() && $this->input['vehicle_condition']) ? -0.2 : 0;
    }

    // D40
    public function getNonHomeOwner()
    {
        return ! $this->input->isPropertyOwner() ? self::NON_HOMEOWNER_LOADING : 0.0;
    }

    // D43
    public function getTermOver60Months()
    {
        return ($this->getRequestActualTerm() > 60) ? .5 : 0;
    }

    public function getElectricVehicleDiscount(): float
    {
        return $this->input->vehicleCondition?->isNew() && $this->input->electricVehicle === ElectricVehicle::FullElectric->value
            ? self::ELECTRIC_VEHICLE_DISCOUNT
            : 0;
    }

    // D37
    public function getRateLoadings()
    {
        return array_sum([$this->getNonHomeOwner(), $this->getElectricVehicleDiscount()]);
    }

    // I25
    public function getTotalActualFees()
    {
        $establishmentFee = $this->input->isPrivateSale()
            ? static::PRIVATE_SALE_ESTABLISHMENT_FEE
            : static::ESTABLISHMENT_FEE;

        return $establishmentFee + static::PPSR;
    }

    // I28
    public function getMaxAcceptableTerm()
    {
        $age = $this->input->securityAge();

        if ($age >= 12) {
            return 36;
        } elseif ($age >= 11) {
            return 48;
        } elseif ($age >= 8) {
            return 60;
        }

        return 84;
    }

    // I29
    public function getRequestActualTerm()
    {
        return min($this->input['term_requested'], $this->getMaxAcceptableTerm());
    }

    // I30
    public function getPaymentTerms()
    {
        return ($this->input['payment_terms'] == 'In Arrears') ? 0 : 1;
    }

    // I32
    public function isGreenCar()
    {
        $result = DB::connection('quotes')->table('firstmac_green_car')
            ->where('nvic', $this->input['nvic'])
            ->get();

        return (count($result) > 0) ? true : false;
    }

    public function maximumBrokerFee()
    {
        return match (true) {
            $this->input->amountRequired < 50_000 => self::MAXIMUM_BROKER_FEE_LOW,
            $this->input->amountRequired < 100_000 => self::MAXIMUM_BROKER_FEE_STANDARD,
            default => self::MAXIMUM_BROKER_FEE_HIGH,
        };
    }

    // I37
    public function getActualBrokerFee()
    {
        return min($this->maximumBrokerFee(), $this->input['requested_broker_fee']);
    }

    // I42
    public function getMaxAllowableResidual()
    {
        return ($this->getRequestActualTerm() <= 60) ? ((float) ($this->input['amount_required']) * (float) ($this->getResidualAllowedPercentage())) : 0;
    }

    // I44
    public function getActualResidualAmount()
    {
        return min((float) ($this->input['balloon_requested']), $this->getMaxAllowableResidual());
    }

    // I49
    public function getNAF()
    {
        return $this->getTotalActualFees() + $this->getActualBrokerFee() + (float) ($this->input['amount_required']);
    }

    // I50
    public function getMaxAllowableNAF()
    {
        return ($this->input->securityAge() >= 8) ? 50000 : 150000;
    }

    // I53
    public function getRetailValue()
    {
        return ($this->input['vehicle_condition'] == 'New') ? $this->input['dealer_retail'] : $this->input['retail_value'];
    }

    // I55
    public function getLTVoffTrade()
    {
        return ($this->input['trade_value'] != 0) ? ($this->getNAF() / $this->input['trade_value']) : 0;
    }

    // I56
    public function getLTVoffRetail()
    {
        $retailValue = (float) $this->getRetailValue();

        return ($retailValue != 0) ? ($this->getNAF() / $retailValue) : 0;
    }

    // for table L50
    // N56
    public function getRow()
    {
        return ($this->input['vehicle_condition'] == 'New') ? 'New Assets' : 'Used Assets';
    }

    // N57
    public function getTermColumn()
    {
        $term = $this->getRequestActualTerm();

        return ($term <= 60) ? $term : '>60';
    }

    // N59
    public function getResidualAllowedPercentage()
    {
        if ($this->input->securityAge() > 4) {
            return 0;
        }

        $result = DB::connection('quotes')->table('firstmac_allowable_residuals')
            ->where('type', $this->getRow())
            ->where('term', $this->getTermColumn())
            ->first();

        return (! empty($result)) ? $result->residual : 0;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function getNegativeEquity()
    {
        return $this->input['payout_amount'] - $this->input['trade_in_amount'] - $this->input['deposit'];
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->getTotalActualFees();

        return CommonHelper::pmt($this->getActualRate() / 12, 60, -$pv, 0, 0) + static::MONTHLY_ACCOUNT_FEE;
    }
}
