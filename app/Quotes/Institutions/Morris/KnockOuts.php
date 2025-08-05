<?php

namespace App\Quotes\Institutions\Morris;

use App\Quotes\Data\Input;

class KnockOuts implements Definitions
{
    protected $product_ok = false;

    protected $loan_usage = false;

    protected $loan_amount = false;

    protected $vehicle_age;

    protected $lender_fee;

    protected $total_actual_fees;

    protected $payment_terms;

    protected $actual_term;

    protected $naf;

    protected $residual_amount;

    public function __construct(
        protected Input $input,
        protected array $product,
    ) {}

    public function proceed()
    {
        if ($this->loan_usage && $this->product_ok && $this->loan_amount) {
            return true;
        }

        return false;
    }

    public function summary()
    {
        return [
            'loan_usage' => $this->loan_usage ? 'Pass' : 'Fail',
            'product_ok' => $this->product_ok ? 'Pass' : 'Fail',
            'loan_amount' => $this->loan_amount ? 'Pass' : 'Fail',
        ];
    }

    public function assessLoanUsage()
    {
        $this->loan_usage = ($this->input['loan_product'] == 'Commercial Asset') ? true : false;
    }

    public function assessProductOk()
    {
        $this->product_ok = ($this->product[0] === 0) ? false : true;
    }

    public function assessLoanAmount()
    {
        $this->loan_amount = $this->input->amountRequired >= self::MINIMUM_LOAN_AMOUNT && $this->input->amountRequired <= self::MAXIMUM_LOAN_AMOUNT;
    }
}
