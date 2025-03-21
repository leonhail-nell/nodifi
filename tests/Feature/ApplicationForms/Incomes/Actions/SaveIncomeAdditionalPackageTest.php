<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Actions\SaveIncomeAdditionalPackage;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('saves the additional package data for current payg income', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'overtime_pay_monthly_net' => 111.11,
        'bonus_monthly_net' => 222.22,
        'commission_monthly_net' => 333.33,
        'work_allowance_net_monthly' => 444.44,
    ]));

    $traveller = (new SaveIncomeAdditionalPackage())->__invoke(new IncomeFormTraveller(
        Income::factory()->current()->create([
            'kind_id' => Kinds\Income::PAYGEmployment()->value,
            'overtime_pay_monthly_net' => null,
            'bonus_monthly_net' => null,
            'commission_monthly_net' => null,
            'work_allowance_net_monthly' => null,
        ]),
        $data
    ));

    expect($traveller->income)
        ->overtime_pay_monthly_net->toBe(111.11)
        ->bonus_monthly_net->toBe(222.22)
        ->commission_monthly_net->toBe(333.33)
        ->work_allowance_net_monthly->toBe(444.44);
});

it('resets the additional package data for current payg income if situation changes to previous', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'overtime_pay_monthly_net' => 111.11,
        'bonus_monthly_net' => 222.22,
        'commission_monthly_net' => 333.33,
        'work_allowance_net_monthly' => 444.44,
    ]));

    $traveller = (new SaveIncomeAdditionalPackage())->__invoke(new IncomeFormTraveller(
        Income::factory()->previous()->create([
            'kind_id' => Kinds\Income::PAYGEmployment()->value,
            'overtime_pay_monthly_net' => 111.11,
            'bonus_monthly_net' => 222.22,
            'commission_monthly_net' => 333.33,
            'work_allowance_net_monthly' => 444.44,
        ]),
        $data
    ));

    expect($traveller->income)
        ->overtime_pay_monthly_net->toBeNull()
        ->bonus_monthly_net->toBeNull()
        ->commission_monthly_net->toBeNull()
        ->work_allowance_net_monthly->toBeNull();
});
