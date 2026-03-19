<?php

namespace App\Quotes\Institutions\FirstMac;

class KnockOuts
{
    protected $term = false;

    protected $credit_history = false;

    protected $employment = false;

    protected $ltv = false;

    protected $sale_buyback = false;

    protected $max_loan_size = false;

    protected $asset_knockout = false;

    protected $loan_type = false;

    protected $max_vehicle_age = false;

    protected $credit_score = false;

    protected $negative_equity = false;

    protected $previous_bankrupt = false;

    protected $minimum_loan_amount = false;

    public function __construct(protected Calculations $calc) {}

    public function proceed()
    {
        if ($this->term && $this->credit_history && $this->employment && $this->ltv && $this->sale_buyback
            && $this->max_loan_size && $this->asset_knockout && $this->loan_type && $this->max_vehicle_age && $this->credit_score
            && $this->negative_equity && $this->previous_bankrupt && $this->minimum_loan_amount) {
            return true;
        }

        return false;
    }

    public function summary()
    {
        return [
            'term' => $this->term ? 'Pass' : 'Fail',
            'credit_history' => $this->credit_history ? 'Pass' : 'Fail',
            'employment' => $this->employment ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'sale_buyback' => $this->sale_buyback ? 'Pass' : 'Fail',
            'max_loan_size' => $this->max_loan_size ? 'Pass' : 'Fail',
            'asset_knockout' => $this->asset_knockout ? 'Pass' : 'Fail',
            'loan_type' => $this->loan_type ? 'Pass' : 'Fail',
            'max_vehicle_age' => $this->max_vehicle_age ? 'Pass' : 'Fail',
            'credit_score' => $this->credit_score ? 'Pass' : 'Fail',
            'negative_equity' => $this->negative_equity ? 'Pass' : 'Fail',
            'previous_bankrupt' => $this->previous_bankrupt ? 'Pass' : 'Fail',
            'minimum_loan_amount' => $this->minimum_loan_amount ? 'Pass' : 'Fail',
        ];
    }

    public function assessTerm($request_actual_term)
    {
        $this->term = ($request_actual_term < 36) ? false : true;
    }

    public function assessCreditHistory($credit_history)
    {
        $this->credit_history = ($credit_history == 'Unpaid Infringements') ? false : true;
    }

    public function assessEmployment($hasCurrentTerm, $curr_term, $employment_type, $prev_term, $gap_bet_jobs)
    {
        if (! $hasCurrentTerm) {
            $this->employment = true;
        } else {
            if ($employment_type == 'Full Time' || $employment_type == 'Part Time') {
                $this->employment = $this->fullPartTime($curr_term, $prev_term, $gap_bet_jobs);
            } elseif ($employment_type == 'Casual') {
                $this->employment = $this->casual($curr_term, $prev_term, $gap_bet_jobs);
            } else {
                $this->employment = $this->selfEmployedConsumer($curr_term, $prev_term, $gap_bet_jobs);
            }
        }
    }

    public function assessLTV($asset_type, $retail_value, $trade_value, $ltv_applicable, $max_allowable_ltv)
    {
        if ($asset_type == 'Motor Vehicle') {
            if ($retail_value == 0 && $trade_value == 0) {
                $this->ltv = true;
            } elseif ($ltv_applicable < ($max_allowable_ltv + 0.01)) {
                $this->ltv = true;
            } else {
                $this->ltv = false;
            }
        } else {
            $this->ltv = true;
        }
    }

    public function assessSaleBuyBack($vendor_type)
    {
        $this->sale_buyback = ($vendor_type != 'Sales & Buy Back');
    }

    public function assessMaxLoanSize($naf, $maxNaf)
    {
        if ($naf <= $maxNaf) {
            $this->max_loan_size = true;
        } else {
            $this->max_loan_size = false;
        }
    }

    public function assessAssetKnockout($vendor_type)
    {
        if ($vendor_type == 'Motor Vehicle') {
            $this->asset_knockout = true;
        } else {
            $this->asset_knockout = false;
        }
    }

    public function assessLoanType($loan_product)
    {
        if ($loan_product == 'Consumer Asset') {
            $this->loan_type = true;
        } else {
            $this->loan_type = false;
        }
    }

    public function assessMaxVehicleAge($vehicle_age)
    {
        if ($vehicle_age >= 13) {
            $this->max_vehicle_age = false;
        } else {
            $this->max_vehicle_age = true;
        }
    }

    public function assessCreditScore($credit_score_range)
    {
        if ($credit_score_range > 500 || $credit_score_range == 0) {
            $this->credit_score = true;
        } else {
            $this->credit_score = false;
        }
    }

    public function assessNegativeEquity($negative_equity)
    {
        $this->negative_equity = ! ($negative_equity > 6000);
    }

    public function assessBankrupt($previousBankrupt)
    {
        $this->previous_bankrupt = $previousBankrupt !== 'Yes';
    }

    public function assesMinimumLoanAmount(): void
    {
        $this->minimum_loan_amount = $this->calc->getNAF() >= 10_000;
    }

    private function fullPartTime($curr_term, $prev_term, $gap_bet_jobs)
    {
        if ($curr_term >= 6) {
            return true;
        } else {
            if ($prev_term >= 12 && $gap_bet_jobs < 5) {
                return true;
            } else {
                return false;
            }
        }
    }

    private function casual($curr_term, $prev_term, $gap_bet_jobs)
    {
        if ($curr_term >= 12) {
            return true;
        } else {
            if ($prev_term >= 12 && $gap_bet_jobs < 5) {
                return true;
            } else {
                return false;
            }
        }
    }

    private function selfEmployedConsumer($curr_term, $prev_term, $gap_bet_jobs)
    {
        if ($curr_term >= 24) {
            return true;
        } else {
            if ($prev_term >= 12 && $gap_bet_jobs < 5) {
                return true;
            } else {
                return false;
            }
        }
    }
}
