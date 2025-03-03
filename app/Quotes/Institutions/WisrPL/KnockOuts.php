<?php

namespace App\Quotes\Institutions\WisrPL;

class KnockOuts
{
    protected $term = false;

    protected $loan_usage = false;

    protected $min_loan_size = false;

    protected $max_loan_size = false;

    protected $credit_score = false;

    protected $employment = false;

    protected $credit_score_2 = false;

    public function proceed()
    {
        if ($this->loan_usage && $this->min_loan_size && $this->max_loan_size && $this->credit_score && $this->employment && $this->credit_score_2) {
            return true;
        }

        return false;
    }

    public function summary()
    {
        return [
            'loan_usage' => $this->loan_usage ? 'Pass' : 'Fail',
            'min_loan_size' => $this->min_loan_size ? 'Pass' : 'Fail',
            'max_loan_size' => $this->max_loan_size ? 'Pass' : 'Fail',
            'credit_score' => $this->credit_score ? 'Pass' : 'Fail',
            'employment' => $this->employment ? 'Pass' : 'Fail',
            'credit_score_2' => $this->credit_score_2 ? 'Pass' : 'Fail',
        ];
    }

    public function assessLoanUsage($loan_product)
    {
        $this->loan_usage = ($loan_product == 'Consumer Unsecured') ? true : false;
    }

    public function assessMinLoanSize($naf)
    {
        $this->min_loan_size = ($naf < 5000) ? false : true;
    }

    public function assessMaxLoanSize($naf, $carded_naf_fee)
    {
        $this->max_loan_size = ((float) $naf <= (float) $carded_naf_fee);
    }

    public function assessCreditScore($credit_score_range)
    {
        if ($credit_score_range == 0) {
            $this->credit_score = true;
        } elseif ($credit_score_range < 500) {
            $this->credit_score = false;
        } else {
            $this->credit_score = true;
        }
    }

    public function assessEmployment($term_current_employment, $term_previous_employment)
    {
        if (empty($term_current_employment)) {
            $this->employment = true;
        } else {
            $employment_term = $this->getEmploymentTerm($term_current_employment, $term_previous_employment);

            $this->employment = ($employment_term > 5) ? true : false;
        }
    }

    public function getEmploymentTerm($term_current_employment, $term_previous_employment)
    {
        if ($term_current_employment < 6) {
            return $term_current_employment + $term_previous_employment;
        } else {
            return $term_current_employment;
        }
    }

    public function assessCreditScore2($row)
    {
        $this->credit_score_2 = ! $row ?: true;
    }
}
