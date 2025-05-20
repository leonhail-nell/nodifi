<?php

namespace App\Quotes\Institutions\Latitude;

use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use Illuminate\Support\Facades\DB;

class Calculations implements Definitions
{
    public function __construct(protected Input $input) {}

    public function getTotalActualFee()
    {
        return static::CONSUMER_FEE + static::PPSR;
    }

    public function getNAFBeforeFees()
    {
        return (float) ($this->input['amount_required']);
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
        return min($this->getMaximumBrokerFee(), $this->input['requested_broker_fee']);
    }

    public function getRequestedResidual()
    {
        return (float) ($this->input['balloon_requested']);
    }

    public function getActualResidual()
    {
        return min(static::MAX_RESIDUAL, $this->getRequestedResidual());
    }

    public function getNAF()
    {
        return $this->getNAFBeforeFees() + $this->getTotalActualFee() + $this->getActualBrokerFee();
    }

    public function getRequestedAgeAtEOT()
    {
        return $this->getTermYears() + $this->input->securityAge();
    }

    public function getAdjustedAcceptableTermNotBikes()
    {
        $term = ($this->getRequestedAgeAtEOT() < $this->getMaxAgeAtEOTNotBikes())
                ? $this->input['term_requested']
                : ($this->getTermYears() - ($this->getRequestedAgeAtEOT() - $this->getMaxAgeAtEOTNotBikes())) * 12;

        return max(0, $term);
    }

    public function getAssetCategory()
    {
        if ($this->input['asset_type'] == 'Leisure Goods') {
            if (strpos(strtolower($this->input['sub_asset_type']), 'bike') !== false) {
                return 'Bike';
            } elseif ((strpos(strtolower($this->input['sub_asset_type']), 'boat') !== false) || ($this->input['sub_asset_type'] == 'Jetski')) {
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
        return (float) ($this->input['vehicle_purchase_price']);
    }

    public function getRetailCarValue()
    {
        return $this->input['vehicle_condition'] == 'New'
            ? ($this->input['dealer_retail'] ? $this->input['dealer_retail'] : 0)
            : ($this->input['retail_value'] ? $this->input['retail_value'] : 0);
    }

    public function getCreditScoreRange()
    {
        if ($this->input['credit_score_range'] >= 1050) {
            return '1050+';
        } elseif ($this->input['credit_score_range'] > 979 && $this->input['credit_score_range'] < 1050) {
            return '980 - 1049';
        } elseif ($this->input['credit_score_range'] > 909 && $this->input['credit_score_range'] < 980) {
            return '910 - 979';
        } elseif ($this->input['credit_score_range'] > 859 && $this->input['credit_score_range'] < 910) {
            return '860 - 909';
        } elseif ($this->input['credit_score_range'] > 809 && $this->input['credit_score_range'] < 860) {
            return '810 - 859';
        } elseif ($this->input['credit_score_range'] > 789 && $this->input['credit_score_range'] < 810) {
            return '790 - 809';
        } elseif ($this->input['credit_score_range'] > 769 && $this->input['credit_score_range'] < 790) {
            return '770 - 789';
        } elseif ($this->input['credit_score_range'] > 754 && $this->input['credit_score_range'] < 770) {
            return '755 - 769';
        } elseif ($this->input['credit_score_range'] > 739 && $this->input['credit_score_range'] < 755) {
            return '740 - 754';
        } elseif ($this->input['credit_score_range'] > 724 && $this->input['credit_score_range'] < 740) {
            return '725 - 739';
        } elseif ($this->input['credit_score_range'] > 714 && $this->input['credit_score_range'] < 725) {
            return '715 - 724';
        } elseif ($this->input['credit_score_range'] > 699 && $this->input['credit_score_range'] < 715) {
            return '700 - 714';
        } elseif ($this->input['credit_score_range'] > 679 && $this->input['credit_score_range'] < 700) {
            return '680 - 699';
        } elseif ($this->input['credit_score_range'] > 654 && $this->input['credit_score_range'] < 680) {
            return '655 - 679';
        } elseif ($this->input['credit_score_range'] > 629 && $this->input['credit_score_range'] < 655) {
            return '360 - 654';
        } elseif ($this->input['credit_score_range'] > 609 && $this->input['credit_score_range'] < 630) {
            return '610 - 629';
        } elseif ($this->input['credit_score_range'] > 594 && $this->input['credit_score_range'] < 610) {
            return '595 - 609';
        } elseif ($this->input['credit_score_range'] > 579 && $this->input['credit_score_range'] < 595) {
            return '580 - 594';
        } elseif ($this->input['credit_score_range'] > 556 && $this->input['credit_score_range'] < 580) {
            return '557 - 579';
        } elseif ($this->input['credit_score_range'] > 529 && $this->input['credit_score_range'] < 557) {
            return '530 - 556';
        } elseif ($this->input['credit_score_range'] > 504 && $this->input['credit_score_range'] < 530) {
            return '505 - 529';
        } elseif ($this->input['credit_score_range'] > 479 && $this->input['credit_score_range'] < 505) {
            return '480 - 504';
        } elseif ($this->input['credit_score_range'] > 474 && $this->input['credit_score_range'] < 480) {
            return '475 - 479';
        } elseif ($this->input['credit_score_range'] == 0) {
            return '655 - 679';
        }

        return 0;
    }

    public function getRate()
    {
        $type = $this->input->isAssetBroker() ? 'Asset Broker' : 'Mortgage Broker';

        if (in_array($this->input['sub_asset_type'], ['Caravan', 'Camper Trailer'])) {
            if (($type === 'Asset Broker' && $this->input['credit_score_range'] < 724)
            || ($type === 'Mortgage Broker' && $this->input['credit_score_range'] < 700)
            || $this->input['credit_score_range'] == 0) {
                return 15;
            }
        }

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

        if ($this->input->isAssetBroker()) {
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
        if ($this->input['loan_product'] == 'Commercial Asset') {
            return $this->input['requested_writing_rate'];
        } else {
            return $this->getRate() - $this->input['customer_discount_rate'];
        }
    }

    public function getAPR()
    {
        $rates = [];

        $rawRate = $this->getRate();

        if (! $this->input->isAssetBroker()) {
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
        return round((CommonHelper::pmt(($rate / 12), $this->getActualTerm(), $this->getNAF(), $this->getActualResidual(), $this->getPaymentTerms()) + static::MONTHLY_ACCOUNT_FEE), 2);
    }

    public function getComissionIncGST($naf)
    {
        return round((($this->getNAF() * ($naf / 100)) * 1.1), 2);
    }

    public function getPaymentTerms()
    {
        return ($this->input['payment_terms'] == 'In Arrears') ? 0 : 1;
    }

    public function getAssetAge()
    {
        return $this->getVehicleAge();
    }

    public function getVehicleAge()
    {
        return $this->input->securityAge();
    }

    public function getTermYears()
    {
        return (int) ($this->input['term_requested']) / 12;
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

        return CommonHelper::pmt($this->getAPR()['actual']['rate'] / 12, 60, -$pv, 0, 0) + static::MONTHLY_ACCOUNT_FEE;
    }
}
