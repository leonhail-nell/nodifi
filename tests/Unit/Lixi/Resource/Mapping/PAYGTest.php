<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps payg employment', function () {
    $payg = new PAYG($this->fixture('payg-employment'));

    Assert::assertArraySubset([
        'employment_job_status' => 'Full-Time',
        'income_situation' => 'Current',
        'job_title' => 'Head of Sweeping',
        'end_date' => null,
        'start_date' => '2013-05-04',
        'kind_id' => '12-28',
        'additional_notes' => 'PAYG Employment',
        'bonus_monthly_net' => 208.00,
        'commission_monthly_net' => 416.00,
        'income_period' => 'Weekly',
        'net_income' => 57000.00,
        'net_monthly_amount' => 2166.00,
        'net_standard_pay' => 500.00,
        'overtime_pay_monthly_net' => 2166.00,
        'work_allowance_net_monthly' => 166.00,
    ], $payg->toNodifi());
});
