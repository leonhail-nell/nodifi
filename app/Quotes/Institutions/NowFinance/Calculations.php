<?php

namespace App\Quotes\Institutions\NowFinance;

use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Institutions\NowFinance\Enums\VehicleAge;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class Calculations implements Definitions
{
    public function __construct(protected Input $input) {}

    public function getActualBrokerFee()
    {
        return min($this->getMaximumBrokerFee(), $this->input['requested_broker_fee']);
    }

    public function getTotalActualFees()
    {
        return static::LENDER_FEE + static::PPSR;
    }

    public function getAssetType()
    {
        if ($this->input['asset_type'] == 'Motor Vehicle'
            || in_array($this->input['sub_asset_type'], ['Camper Trailer', 'Motorhome', 'Caravan', 'Boat - Trailered'])
        ) {
            return 1;
        } elseif ($this->input['sub_asset_type'] == 'Motorbike - Road Registered') {
            return 2;
        } elseif ($this->input['sub_asset_type'] == 'Jetski') {
            return 3;
        } elseif ($this->input['sub_asset_type'] == 'Tailer (Truck)') {
            return 4;
        } elseif ($this->input['sub_asset_type'] == 'Trail bike - Unregistered') {
            return 5;
        }
    }

    public function getActualTerm()
    {
        return min($this->getAdjustedTermRequested(), $this->getMaxAllowableTermVehicle());
    }

    public function getLTV()
    {
        return ($this->getRetailValue() < 1000) ? 0 : ($this->getNAF() / $this->getRetailValue()) * 100;
    }

    public function getNAF()
    {
        return $this->getTotalActualFees() + $this->getActualBrokerFee() + $this->input['amount_required'];
    }

    public function getVehicleAgeAtEOT()
    {
        return $this->input->securityAge() + ($this->getActualTerm() / 12);
    }

    public function getResidualAmount()
    {
        return min(($this->getMaxAllowableResidual() / 100), $this->input['balloon_requested']);
    }

    public function getMaxAgeEOT()
    {
        $assetType = $this->getAssetType();

        if (in_array($assetType, [1, 2, 3])) {
            return 20;
        } elseif ($assetType == 4) {
            return 12;
        } elseif ($assetType == 5) {
            return 7;
        }
    }

    public function getMaxAgeSOT()
    {
        $assetType = $this->getAssetType();

        if (in_array($assetType, [2, 3])) {
            return 15;
        } elseif ($assetType == 1) {
            return 17;
        } elseif ($assetType == 4) {
            return 5;
        } elseif ($assetType == 5) {
            return 3;
        }
    }

    public function getMaxLVR()
    {
        if ($this->getAssetType() == 1) {
            return ($this->getRatesRow() < 4) ? 150 : 130;
        }

        return 1000;
    }

    public function getMaxLoanAmount()
    {
        $assetType = $this->getAssetType();
        $rateRow = $this->getRatesRow();

        if ($assetType == 1) {
            return ($rateRow < 4) ? 150000 : 100000;
        } elseif ($assetType == 2) {
            return ($rateRow < 3)
                ? 60000
                : (($rateRow == 3) ? 50000 : 30000);
        } elseif ($assetType == 3) {
            return ($rateRow < 4) ? 40000 : 20000;
        } elseif ($assetType == 4) {
            return 20000;
        } elseif ($assetType == 5) {
            return ($rateRow < 4) ? 25000 : 15000;
        }
    }

    public function getMinimumLoanAmount()
    {
        $assetType = $this->getAssetType();

        if (in_array($assetType, [2, 4, 5])) {
            return 3000;
        } elseif ($assetType == 1) {
            return 15000;
        } elseif ($assetType == 3) {
            return 5000;
        }
    }

    public function getChartRate()
    {
        $row = $this->getRatesRow();
        $ratesColumn = $this->getRatesColumn();

        switch ($row) {
            case 1:
                $rateRow = 'Premium';

                break;

            case 2:
                $rateRow = 'Tier 1';

                break;

            case 3:
                $rateRow = 'Tier 2';

                break;

            case 4:
                $rateRow = 'Tier 3';

                break;

            case 5:
                $rateRow = 'Tier 4';

                break;

            default:
                $rateRow = null;

                break;
        }

        $result = DB::connection('quotes')->table('now_finance_base_rates')
            ->where('tier', $rateRow)
            ->where('vehicle_age', $ratesColumn->value)
            ->first();

        return ! (empty($result)) ? $result->rate : 0;
    }

    public function getBaseRate()
    {
        return $this->getChartRate() - 2;
    }

    public function getWritingRate()
    {
        return $this->getChartRate() - $this->getDiscount();
    }

    public function getRates()
    {
        return [
            'actual' => [
                'base-rate' => (float) ((! $this->input->isAssetBroker()) ? $this->getChartRate() - 1 : $this->getBaseRate()),
                'customer-rate' => (float) $this->getWritingRate(),
                'commission-inc-gst' => (float) $this->getBrokerageWithDiscount(),
            ],
            'base' => [
                'base-rate' => (float) ((! $this->input->isAssetBroker()) ? $this->getChartRate() - 1 : $this->getBaseRate()),
                'customer-rate' => (float) ((! $this->input->isAssetBroker()) ? $this->getChartRate() - 1 : $this->getBaseRate()),
                'commission-inc-gst' => (float) ((! $this->input->isAssetBroker()) ? $this->getDiscountBrokerageBy() : 0),
            ],
            'max' => [
                'base-rate' => (float) ((! $this->input->isAssetBroker()) ? $this->getChartRate() - 1 : $this->getChartRate()),
                'customer-rate' => (float) ((! $this->input->isAssetBroker()) ? $this->getChartRate() - 1 : $this->getChartRate()),
                'commission-inc-gst' => (float) ((! $this->input->isAssetBroker()) ? $this->getDiscountBrokerageBy() : $this->getMaxBrokerage()),
            ],
        ];
    }

    public function getMonthlyPayment($baseRate)
    {
        return CommonHelper::pmt($baseRate / 12, $this->getActualTerm(), $this->getNAF(), $this->getResidualAmount(), 0) + static::MONTHLY_ACCOUNT_FEE;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function getMaximumBrokerFee(): float
    {
        return (float) Arr::first([
            5_000 => 350,
            8_000 => 550,
            10_000 => 880,
            20_000 => 990,
            40_000 => 1990,
        ], fn ($_, $threshold) => $this->input->amountRequired < $threshold) ?: 2_500;
    }

    public function getRatesColumn(): VehicleAge
    {
        $age = $this->input->securityAge();

        return match (true) {
            $this->input->vehicleCondition?->isNew() => VehicleAge::New,
            $age < 2 => VehicleAge::LessThanTwoYears,
            $age < 5 => VehicleAge::TwoToFourYears,
            default => VehicleAge::FivePlusYears,
        };
    }

    private function getMaxAllowableTermVehicle()
    {
        $age = $this->input->securityAge();
        $assetType = $this->getAssetType();

        if (! in_array($assetType, [4, 5])) {
            if ($age <= 13) {
                return 84;
            } elseif ($age <= 14) {
                return 72;
            } elseif ($age <= 15) {
                return 60;
            } elseif ($age <= 16) {
                return 48;
            } elseif ($age <= 17) {
                return 36;
            } elseif ($age <= 18) {
                return 24;
            } elseif ($age <= 19) {
                return 12;
            }
        }

        if ($assetType == 4) {
            if ($age <= 5) {
                return 84;
            } elseif ($age <= 6) {
                return 72;
            } elseif ($age <= 7) {
                return 60;
            } elseif ($age <= 8) {
                return 48;
            } elseif ($age <= 9) {
                return 36;
            } elseif ($age <= 10) {
                return 24;
            } elseif ($age <= 11) {
                return 12;
            }
        }

        if ($assetType == 4) {
            if ($age <= 3) {
                return 48;
            } elseif ($age <= 4) {
                return 36;
            } elseif ($age <= 5) {
                return 24;
            } elseif ($age <= 6) {
                return 12;
            }
        }

        return 0;
    }

    private function getAdjustedTermRequested()
    {
        $nafBefore = ($this->input['amount_required'] < 5000) ? 24 : 12;

        return max($nafBefore, $this->input['term_requested']);
    }

    private function getRetailValue()
    {
        return $this->input['vehicle_condition'] == 'New' ? ($this->input['dealer_retail'] ?: 0) : ($this->input['retail_value'] ?: 0);
    }

    private function getMaxAllowableResidual()
    {
        return $this->getNAF() * $this->getMaxBalloon();
    }

    private function getMaxBalloon()
    {
        $actualTerm = $this->getActualTerm();

        if ($this->input['asset_type'] == 'Motor Vehicle'
            && $this->input['vehicle_condition'] == 'New'
            && $this->getLTV() <= 110
        ) {
            if ($actualTerm < 24) {
                return 0;
            } elseif ($actualTerm == 24) {
                return 50;
            } elseif ($actualTerm == 36) {
                return 40;
            } elseif ($actualTerm == 48) {
                return 35;
            } elseif ($actualTerm == 60) {
                return 30;
            } elseif ($actualTerm > 60) {
                return 0;
            }
        }

        return 0;
    }

    private function getMaxBrokerage()
    {
        return ($this->getNAF() * 4.4) / 100;
    }

    private function getDiscount()
    {
        $discount = ($this->input['customer_discount_rate'] > 2) ? 2 : $this->input['customer_discount_rate'];

        return (! $this->input->isAssetBroker()) ? 1 : $discount;
    }

    private function getDiscountPercent()
    {
        return $this->getDiscount() * 50;
    }

    private function getDiscountBrokerageBy()
    {
        return ($this->getMaxBrokerage() * $this->getDiscountPercent()) / 100;
    }

    private function getBrokerageWithDiscount()
    {
        return $this->getMaxBrokerage() - $this->getDiscountBrokerageBy();
    }

    private function getRatesRow()
    {
        $totalScore = $this->getTotalScore();

        if ($totalScore == 3) {
            return 1;
        } elseif ($totalScore == 4) {
            return 2;
        } elseif ($totalScore == 5) {
            return 3;
        } elseif ($totalScore > 5) {
            return 4;
        }

        return 0;
    }

    private function getTotalScore()
    {
        $total = 0;

        // Asset Age Score
        $total += ($this->input['vehicle_condition'] == 'New') ? 1 : 2;

        // Credit Score Range
        if ($this->input['credit_score_range'] > 1079) {
            $total += 1;
        } elseif ($this->input['credit_score_range'] > 799) {
            $total += 2;
        } elseif (empty($this->input['credit_score_range'])
            || $this->input['credit_score_range'] == 0
            || $this->input['credit_score_range'] > 659
        ) {
            $total += 3;
        } else {
            $total += 4;
        }

        // Resi Status Score
        if ($this->input['property_owner'] == 'Yes') {
            $total += 1;
        } elseif (in_array($this->input['residential_status'], ['Employer Provided', 'Boarder', 'Living With Parents'])) {
            $total += 2;
        } else {
            $total += 1;
        }

        return $total;
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->getTotalActualFees();

        return CommonHelper::pmt($this->getRates()['actual']['customer-rate'] / 12, 60, -$pv, 0, 0) + static::MONTHLY_ACCOUNT_FEE;
    }
}
