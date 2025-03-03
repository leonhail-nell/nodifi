<?php

namespace App\Quotes\Institutions\WisrPL;

use App\Quotes\Helpers\Common as CommonHelper;
use Illuminate\Support\Facades\DB;

class Calculations
{
    protected $inputs;

    protected $constants;

    protected $cardedMaxNafExfees;

    public function __construct($inputs, $constants)
    {
        $this->inputs = $inputs;
        $this->constants = $constants;
    }

    // J23
    public function getActualTerm()
    {
        if ($this->inputs['term_requested'] > 60) {
            return 84;
        } elseif ($this->inputs['term_requested'] > 36) {
            return 60;
        } else {
            return 36;
        }
    }

    // J15
    public function getLenderFee()
    {
        if ($this->inputs['amount_required'] < 20000) {
            return 475;
        } elseif ($this->inputs['amount_required'] < 35000) {
            return 525;
        } else {
            return 795;
        }
    }

    // J17
    public function getTotalActualFees()
    {
        return $this->constants['risk_fee'] + $this->getLenderFee();
    }

    // J26
    public function getMaximumBrokerFee()
    {
        return ($this->inputs['amount_required'] >= 20000) ? 2000 : 990;
    }

    // J28
    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->inputs['requested_broker_fee']);
    }

    // J32
    public function getNAF()
    {
        return $this->inputs['amount_required'] + $this->getTotalActualFees() + $this->getActualBrokerFee();
    }

    // D31
    public function getRow()
    {
        $rows = [];
        $rows['comprehensive'] = '706';
        $rows['credit_score'] = '729';

        if ($this->inputs['credit_score_range'] >= 1050) {
            $rows['comprehensive'] = '1050';
            $rows['credit_score'] = 'PLUS';
        } elseif ($this->inputs['credit_score_range'] >= 1000) {
            $rows['comprehensive'] = '1000';
            $rows['credit_score'] = '1049';
        } elseif ($this->inputs['credit_score_range'] >= 985) {
            $rows['comprehensive'] = '985';
            $rows['credit_score'] = '999';
        } elseif ($this->inputs['credit_score_range'] >= 920) {
            $rows['comprehensive'] = '920';
            $rows['credit_score'] = '984';
        } elseif ($this->inputs['credit_score_range'] >= 880) {
            $rows['comprehensive'] = '880';
            $rows['credit_score'] = '919';
        } elseif ($this->inputs['credit_score_range'] >= 835) {
            $rows['comprehensive'] = '835';
            $rows['credit_score'] = '879';
        } elseif ($this->inputs['credit_score_range'] >= 800) {
            $rows['comprehensive'] = '800';
            $rows['credit_score'] = '834';
        } elseif ($this->inputs['credit_score_range'] >= 765) {
            $rows['comprehensive'] = '765';
            $rows['credit_score'] = '799';
        } elseif ($this->inputs['credit_score_range'] >= 730) {
            $rows['comprehensive'] = '730';
            $rows['credit_score'] = '764';
        } elseif ($this->inputs['credit_score_range'] >= 706) {
            $rows['comprehensive'] = '706';
            $rows['credit_score'] = '729';
        } elseif ($this->inputs['credit_score_range'] >= 685) {
            $rows['comprehensive'] = '685';
            $rows['credit_score'] = '705';
        } elseif ($this->inputs['credit_score_range'] >= 640) {
            $rows['comprehensive'] = '640';
            $rows['credit_score'] = '684';
        } elseif ($this->inputs['credit_score_range'] >= 611) {
            $rows['comprehensive'] = '611';
            $rows['credit_score'] = '639';
        } elseif ($this->inputs['credit_score_range'] >= 590) {
            $rows['comprehensive'] = '590';
            $rows['credit_score'] = '610';
        } elseif ($this->inputs['credit_score_range'] >= 540) {
            $rows['comprehensive'] = '540';
            $rows['credit_score'] = '589';
        } elseif ($this->inputs['credit_score_range'] >= 500) {
            $rows['comprehensive'] = '500';
            $rows['credit_score'] = '539';
        } elseif ($this->inputs['credit_score_range'] >= 450) {
            $rows['comprehensive'] = '450';
            $rows['credit_score'] = '499';
        } elseif ($this->inputs['credit_score_range'] > 0 || $this->inputs['credit_score_range'] < 0) {
            return false;
        }

        return $rows;
    }

    // D32
    public function getCardedRateNAFFees()
    {
        $rows = $this->getRow();

        if (is_array($rows)) {
            $result = DB::connection('quotes')->table('wisrpl_base_rates')
                ->where('comprehensive', $rows['comprehensive'])
                ->where('credit_score', $rows['credit_score'])
                ->first();

            if ($result) {
                $this->cardedMaxNafExfees = $result->max_naf;

                return $result->rate + $this->getAddOnAndDiscounts();
            }
        }

        return 0;
    }

    // J35
    public function getBrokeragePayableInGST()
    {
        return $this->inputs['amount_required'] * 0.015;
    }

    // OUTPUT PAGE INFO
    public function getRates($carded_rate)
    {
        return [
            'actual' => [
                'base_rate' => $carded_rate,
                'customer_rate' => $carded_rate,
            ],
            'base' => [
                'base_rate' => $carded_rate,
                'customer_rate' => $carded_rate,
            ],
            'max' => [
                'base_rate' => $carded_rate,
                'customer_rate' => $carded_rate,
            ],
        ];
    }

    public function getMonthlyPayment($rate, $monthly_account_fee)
    {
        $nper = $this->getActualTerm();
        $pv = $this->getNAF();
        $fv = 0;

        return CommonHelper::pmt($rate / 12, $nper, $pv, $fv, $this->getPaymentTerms()) + $monthly_account_fee;
    }

    public function getPaymentTerms()
    {
        return CommonHelper::getPaymentTermsType($this->inputs['payment_terms']);
    }

    public function getCardedMaxNafFees()
    {
        $this->getCardedRateNAFFees();

        return $this->cardedMaxNafExfees;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    private function getAddOnAndDiscounts()
    {
        $total = 0;
        $band = $this->getBand();
        $isPropertyOwner = $this->isPropertyOwner();
        $NAFbeforeFees = $this->inputs['amount_required'];

        // Diamond $0 to $30,000
        $total += ($band == 'Diamond' && $NAFbeforeFees < 30001) ? -0.25 : 0;

        // Diamond >$45k
        $total += ($band == 'Diamond' && $NAFbeforeFees > 45000) ? 0.35 : 0;

        // Platinum $0 - $30k
        $total += ($band == 'Platinum' && $NAFbeforeFees < 30001) ? -0.15 : 0;

        // Platinum >$45k
        $total += ($band == 'Platinum' && $NAFbeforeFees > 45000) ? 0.35 : 0;

        // Gold $0 - $20k
        $total += ($band == 'Gold' && $NAFbeforeFees < 20001) ? -0.15 : 0;

        // Gold >$35k
        $total += ($band == 'Gold' && $NAFbeforeFees > 35000) ? 0.35 : 0;

        // Silver $0 - $15k
        $total += ($band == 'Silver' && $NAFbeforeFees < 15001) ? -0.15 : 0;

        // Silver >$20k
        $total += ($band == 'Silver' && $NAFbeforeFees > 20000) ? 0.35 : 0;

        // Bronze >$0 - $15k
        $total += ($band == 'Bronze' && $NAFbeforeFees < 15001) ? -0.15 : 0;

        // Bronze >$20k
        $total += ($band == 'Bronze' && $NAFbeforeFees > 20000) ? 0.35 : 0;

        // Homeowner
        $total += ($isPropertyOwner == 'Yes') ? -0.20 : 0;

        // Non Homeowner
        $total += ($isPropertyOwner == 'No') ? 0.20 : 0;

        return $total;
    }

    private function isPropertyOwner()
    {
        return (in_array($this->inputs['residential_status'], ['Mortgage', 'Own Outright']) || $this->inputs['property_owner'] == 'Yes')
                ? 'Yes' : 'No';
    }

    private function getBand()
    {
        if ($this->inputs['credit_score_range'] > 834) {
            return 'Diamond';
        } elseif ($this->inputs['credit_score_range'] < 835 && $this->inputs['credit_score_range'] > 729) {
            return 'Platinum';
        } elseif ($this->inputs['credit_score_range'] < 730 && $this->inputs['credit_score_range'] > 639) {
            return 'Gold';
        } elseif ($this->inputs['credit_score_range'] < 640 && $this->inputs['credit_score_range'] > 539) {
            return 'Silver';
        } elseif ($this->inputs['credit_score_range'] >= 450) {
            return 'Bronze';
        } elseif ($this->inputs['credit_score_range'] == 0) {
            return 'Gold';
        }

        return 0;
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->getTotalActualFees();

        return CommonHelper::pmt($this->getCardedRateNAFFees() / 12, 60, -$pv, 0, 0) + $this->constants['monthly_account_fee'];
    }
}
