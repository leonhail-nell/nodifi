<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\JointIncomeDeclaration;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('maps the values from a person', function () {
    $person = Person::factory()
        ->has(Income::factory()->current()->state([
            'kind_id' => Kinds\Income::centrelink(),
            'benefit_amount' => 12_000,
            'income_period' => Values\Frequency::annual(),
            'commission_monthly_net' => 0,
            'bonus_monthly_net' => 0,
            'overtime_pay_monthly_net' => 0,
            'work_allowance_net_monthly' => 0,
        ]))
        ->has(Income::factory()->secondary()->state([
            'kind_id' => Kinds\Income::centrelink(),
            'benefit_amount' => 500,
            'income_period' => Values\Frequency::monthly(),
            'commission_monthly_net' => 0,
            'bonus_monthly_net' => 0,
            'overtime_pay_monthly_net' => 0,
            'work_allowance_net_monthly' => 0,
        ]))
        ->create([
            'email' => 'foo@bar.com',
            'first_name' => 'Foo',
            'middle_name' => 'Baz',
            'last_name' => 'Bar',
            'mobile_phone' => '0400 000 000',
        ]);

    expect(JointIncomeDeclaration::fromModel($person)->toArray())
        ->partnerFirstName->toBe('Foo')
        ->partnerMiddleName->toBe('Baz')
        ->partnerLastName->toBe('Bar')
        ->partnerMobileNumber->toBe('0400000000')
        ->partnerIncome->toBe(1500.0)
        ->partnerIncomeFrequency->toBe(Frequency::monthly()->value);
});

it('excludes previous incomes', function () {
    $person = Person::factory()
        ->has(Income::factory()->previous()->state([
            'kind_id' => Kinds\Income::centrelink(),
            'benefit_amount' => 12_000,
            'income_period' => Values\Frequency::annual(),
            'commission_monthly_net' => 0,
            'bonus_monthly_net' => 0,
            'overtime_pay_monthly_net' => 0,
            'work_allowance_net_monthly' => 0,
        ]))
        ->has(Income::factory()->previous()->state([
            'kind_id' => Kinds\Income::centrelink(),
            'benefit_amount' => 500,
            'income_period' => Values\Frequency::monthly(),
            'commission_monthly_net' => 0,
            'bonus_monthly_net' => 0,
            'overtime_pay_monthly_net' => 0,
            'work_allowance_net_monthly' => 0,
        ]))
        ->create([
            'email' => 'foo@bar.com',
            'first_name' => 'Foo',
            'middle_name' => 'Baz',
            'last_name' => 'Bar',
            'mobile_phone' => '0400 000 000',
        ]);

    expect(JointIncomeDeclaration::fromModel($person)->toArray())
        ->partnerFirstName->toBe('Foo')
        ->partnerMiddleName->toBe('Baz')
        ->partnerLastName->toBe('Bar')
        ->partnerMobileNumber->toBe('0400000000')
        ->partnerIncome->toBe(0.0)
        ->partnerIncomeFrequency->toBe(Frequency::monthly()->value);
});
