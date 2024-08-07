<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG\Income;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps income', function () {
    $income = new Income($this->fixture('payg-income'));

    Assert::assertArraySubset([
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
        'gross_annual_income' => 26000.00,
    ], $income->toNodifi());
});
