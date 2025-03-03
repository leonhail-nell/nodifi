<?php

namespace App\Quotes\Institutions\Latitude;

use App\Quotes\Helpers\Common as CommonHelper;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

class Calculations
{
    protected $inputs;

    protected $constants;

    public function __construct($inputs, $constants)
    {
        $this->inputs = $inputs;
        $this->constants = $constants;
    }

    public function getTotalActualFee()
    {
        return $this->constants['consumer_fee'] + $this->constants['ppsr'];
    }

    public function getNAFBeforeFees()
    {
        return (float) ($this->inputs['amount_required']);
    }

    public function getMaximumBrokerFee()
    {
        $nafBeforeFees = $this->getNAFBeforeFees();

        if ($nafBeforeFees < 5000) {
            return 0;
        } elseif ($nafBeforeFees <= 7500) {
            return 200;
        } elseif ($nafBeforeFees <= 10000) {
            return 650;
        } elseif ($nafBeforeFees <= 20000) {
            return 990;
        } elseif ($nafBeforeFees <= 50000) {
            return 2200;
        }

        return 2500;
    }

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->constants['requested_broker_fee']);
    }

    public function getRequestedResidual()
    {
        return (float) ($this->inputs['balloon_requested']);
    }

    public function getActualResidual()
    {
        return min((float) ($this->constants['max_residual']), $this->getRequestedResidual());
    }

    public function getNAF()
    {
        return $this->getNAFBeforeFees() + $this->getTotalActualFee() + $this->getActualBrokerFee();
    }

    public function getRequestedAgeAtEOT()
    {
        return $this->getTermYears() + $this->getVehicleAge();
    }

    public function getAdjustedAcceptableTermNotBikes()
    {
        $term = ($this->getRequestedAgeAtEOT() < $this->getMaxAgeAtEOTNotBikes())
                ? $this->inputs['term_requested']
                : ($this->getTermYears() - ($this->getRequestedAgeAtEOT() - $this->getMaxAgeAtEOTNotBikes())) * 12;

        return max(0, $term);
    }

    public function getAssetCategory()
    {
        if ($this->inputs['asset_type'] == 'Leisure Goods') {
            if (strpos(strtolower($this->inputs['sub_asset_type']), 'bike') !== false) {
                return 'Bike';
            } elseif ((strpos(strtolower($this->inputs['sub_asset_type']), 'boat') !== false) || ($this->inputs['sub_asset_type'] == 'Jetski')) {
                return 'Marine';
            } else {
                return 'Caravan';
            }
        }

        return 'Motor';
    }

    public function getActualTerm()
    {
        return $this->getAdjustedAcceptableTermNotBikes();
    }

    public function getApplicableLTV()
    {
        if ($this->getAssetCategory() == 'Motor') {
            if ($this->getRetailCarValue() > 1000) {
                return ($this->getRetailCarValue() != 0) ? $this->getNAF() / $this->getRetailCarValue() : 0;
            } else {
                return 1;
            }
        }

        return ($this->getVehiclePurchasePrice() != 0) ? $this->getNAF() / $this->getVehiclePurchasePrice() : 0;
    }

    public function getVehiclePurchasePrice()
    {
        return (float) ($this->inputs['vehicle_purchase_price']);
    }

    public function getRetailCarValue()
    {
        return $this->inputs['vehicle_condition'] == 'New'
            ? ($this->inputs['dealer_retail'] ? $this->inputs['dealer_retail'] : 0)
            : ($this->inputs['retail_value'] ? $this->inputs['retail_value'] : 0);
    }

    public function isAssetBroker()
    {
        return $this->inputs['asset_broker'] == 'Yes';
    }

    public function getCreditScoreRange()
    {
        if ($this->inputs['credit_score_range'] >= 1050) {
            return '1050+';
        } elseif ($this->inputs['credit_score_range'] > 979 && $this->inputs['credit_score_range'] < 1050) {
            return '980 - 1049';
        } elseif ($this->inputs['credit_score_range'] > 909 && $this->inputs['credit_score_range'] < 980) {
            return '910 - 979';
        } elseif ($this->inputs['credit_score_range'] > 859 && $this->inputs['credit_score_range'] < 910) {
            return '860 - 909';
        } elseif ($this->inputs['credit_score_range'] > 809 && $this->inputs['credit_score_range'] < 860) {
            return '810 - 859';
        } elseif ($this->inputs['credit_score_range'] > 789 && $this->inputs['credit_score_range'] < 810) {
            return '790 - 809';
        } elseif ($this->inputs['credit_score_range'] > 769 && $this->inputs['credit_score_range'] < 790) {
            return '770 - 789';
        } elseif ($this->inputs['credit_score_range'] > 754 && $this->inputs['credit_score_range'] < 770) {
            return '755 - 769';
        } elseif ($this->inputs['credit_score_range'] > 739 && $this->inputs['credit_score_range'] < 755) {
            return '740 - 754';
        } elseif ($this->inputs['credit_score_range'] > 724 && $this->inputs['credit_score_range'] < 740) {
            return '725 - 739';
        } elseif ($this->inputs['credit_score_range'] > 714 && $this->inputs['credit_score_range'] < 725) {
            return '715 - 724';
        } elseif ($this->inputs['credit_score_range'] > 699 && $this->inputs['credit_score_range'] < 715) {
            return '700 - 714';
        } elseif ($this->inputs['credit_score_range'] > 679 && $this->inputs['credit_score_range'] < 700) {
            return '680 - 699';
        } elseif ($this->inputs['credit_score_range'] > 654 && $this->inputs['credit_score_range'] < 680) {
            return '655 - 679';
        } elseif ($this->inputs['credit_score_range'] > 629 && $this->inputs['credit_score_range'] < 655) {
            return '360 - 654';
        } elseif ($this->inputs['credit_score_range'] > 609 && $this->inputs['credit_score_range'] < 630) {
            return '610 - 629';
        } elseif ($this->inputs['credit_score_range'] > 594 && $this->inputs['credit_score_range'] < 610) {
            return '595 - 609';
        } elseif ($this->inputs['credit_score_range'] > 579 && $this->inputs['credit_score_range'] < 595) {
            return '580 - 594';
        } elseif ($this->inputs['credit_score_range'] > 556 && $this->inputs['credit_score_range'] < 580) {
            return '557 - 579';
        } elseif ($this->inputs['credit_score_range'] > 529 && $this->inputs['credit_score_range'] < 557) {
            return '530 - 556';
        } elseif ($this->inputs['credit_score_range'] > 504 && $this->inputs['credit_score_range'] < 530) {
            return '505 - 529';
        } elseif ($this->inputs['credit_score_range'] > 479 && $this->inputs['credit_score_range'] < 505) {
            return '480 - 504';
        } elseif ($this->inputs['credit_score_range'] > 474 && $this->inputs['credit_score_range'] < 480) {
            return '475 - 479';
        } elseif ($this->inputs['credit_score_range'] == 0) {
            return '655 - 679';
        }

        return 0;
    }

    public function getRate()
    {
        $type = $this->isAssetBroker() ? 'Asset Broker' : 'Mortgage Broker';

        if (in_array($this->inputs['sub_asset_type'], ['Caravan', 'Camper Trailer'])) {
            if (($type === 'Asset Broker' && $this->inputs['credit_score_range'] < 724)
            || ($type === 'Mortgage Broker' && $this->inputs['credit_score_range'] < 700)
            || $this->inputs['credit_score_range'] == 0) {
                return 15;
            }
        }

        $credit_score_range = $this->getCreditScoreRange();
        $data = DB::connection('quotes')->table('latitude_base_rate')
            ->where('type', $type)
            ->where('credit_score', $this->getCreditScoreRange())
            ->first();

        if (! empty($data)) {
            return $data->rate;
        }

        return 0;
    }

    public function getBrokerRatesTable()
    {
        $rate = $this->getRate();

        if ($this->isAssetBroker()) {
            return [
                [
                    'rate' => $rate,
                    'percent' => 4.5,
                ],
                [
                    'rate' => $rate - .5,
                    'percent' => 3.5,
                ],
                [
                    'rate' => $rate - 1,
                    'percent' => 2.5,
                ],
                [
                    'rate' => $rate - 1.5,
                    'percent' => 1.5,
                ],
                [
                    'rate' => $rate - 2,
                    'percent' => .5,
                ],
            ];
        }

        return [
            [
                'rate' => $rate,
                'percent' => 2.5,
            ],
        ];
    }

    public function getRequestedRate()
    {
        if ($this->inputs['loan_product'] == 'Commercial Asset') {
            return $this->constants['requested_writing_rate'];
        } else {
            return $this->getRate() - $this->constants['customer_discount_rate'];
        }
    }

    public function getAPR()
    {
        $rates = [];

        $rawRate = $this->getRate();

        if (! $this->isAssetBroker()) {
            $rates['actual']['rate'] = $rawRate;
            $rates['actual']['naf_rate'] = 2.5;

            $rates['base']['rate'] = $rawRate;
            $rates['base']['naf_rate'] = 2.50;

            $rates['max']['naf_rate'] = 2.50;
        } else {
            $rates['base']['rate'] = $rawRate - 2;
            $rates['base']['naf_rate'] = 0.50;

            $rates['max']['naf_rate'] = 4.50;

            $assetBrokerRates = $this->getBrokerRatesTable();

            for ($i = 0; $i < count($assetBrokerRates); $i++) {
                if ($this->getRequestedRate() >= $assetBrokerRates[$i]['rate']) {
                    $rates['actual']['rate'] = $assetBrokerRates[$i]['rate'];
                    $rates['actual']['naf_rate'] = $assetBrokerRates[$i]['percent'];

                    break;
                } else {
                    $rates['actual']['rate'] = $rawRate - 2;
                    $rates['actual']['naf_rate'] = 0;
                }
            }
        }

        $rates['max']['rate'] = $rawRate;

        return $rates;
    }

    public function getMonthlyPayment($rate)
    {
        return round((CommonHelper::pmt(($rate / 12), $this->getActualTerm(), $this->getNAF(), $this->getActualResidual(), $this->getPaymentTerms()) + $this->constants['monthly_account_fee']), 2);
    }

    public function getComissionIncGST($naf)
    {
        return round((($this->getNAF() * ($naf / 100)) * 1.1), 2);
    }

    public function getPaymentTerms()
    {
        return ($this->inputs['payment_terms'] == 'In Arrears') ? 0 : 1;
    }

    public function getAssetAge()
    {
        return $this->getVehicleAge();
    }

    public function getVehicleAge()
    {
        return (int) (Date::now()->format('Y')) - (int) ($this->inputs['vehicle_year']);
    }

    public function getTermYears()
    {
        return (int) ($this->inputs['term_requested']) / 12;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    private function getMaxAgeAtEOTNotBikes()
    {
        return 25;
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->getTotalActualFee();

        return CommonHelper::pmt($this->getAPR()['actual']['rate'] / 12, 60, -$pv, 0, 0) + $this->constants['monthly_account_fee'];
    }
}
