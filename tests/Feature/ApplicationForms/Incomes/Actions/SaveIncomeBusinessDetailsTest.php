<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Actions\SaveIncomeBusinessDetails;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('saves the business details for self employed income', function () {
    $data = IncomeFormData::fromIncome(Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
            'business_name' => 'Super Business Co',
            'nature_of_business' => 'This is the nature of things.',
            'abn' => '11111111111',
            'self_employed_gst_registered' => YesNo::Yes->value,
            'self_employed_date_registered_gst' => '1994-06-24',
        ]));

    $traveller = (new SaveIncomeBusinessDetails())->__invoke(new IncomeFormTraveller(
        Income::factory()
            ->for(Application::factory())
            ->current()
            ->create([
                'kind_id' => Kinds\Income::selfEmployed()->value,
                'business_name' => null,
                'abn' => null,
                'self_employed_gst_registered' => null,
                'self_employed_date_registered_gst' => null,
            ]),
        $data
    ));

    expect($traveller->income)
        ->address->application->id->toBe($traveller->income->application->id)
        ->business_name->toBe('Super Business Co')
        ->nature_of_business->toBe('This is the nature of things.')
        ->abn->toBe('11111111111')
        ->self_employed_gst_registered->toBe(YesNo::Yes->value)
        ->self_employed_date_registered_gst->format('Y-m-d')->toBe('1994-06-24')
        ->address->street_number->toBe('262')
        ->address->street_name->toBe('Marion')
        ->address->street_type->toBe('Road')
        ->address->suburb->toBe('Netley')
        ->address->state->toBe('South Australia')
        ->address->postcode->toBe('5037');
});

it('updates an existing address', function () {
    $data = IncomeFormData::fromIncome(Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
            'business_name' => 'Super Business Co',
            'abn' => '11111111111',
            'self_employed_gst_registered' => YesNo::Yes->value,
            'self_employed_date_registered_gst' => '1994-06-24',
        ]));

    $traveller = (new SaveIncomeBusinessDetails())->__invoke(new IncomeFormTraveller(
        Income::factory()
            ->for(Application::factory())
            ->for($address = Address::factory()->create())
            ->current()
            ->create([
                'kind_id' => Kinds\Income::selfEmployed()->value,
                'business_name' => null,
                'abn' => null,
                'self_employed_gst_registered' => null,
                'self_employed_date_registered_gst' => null,
            ]),
        $data
    ));

    expect($traveller->income)
        ->address->id->toBe($address->id)
        ->address->application->id->toBe($traveller->income->application->id)
        ->business_name->toBe('Super Business Co')
        ->abn->toBe('11111111111')
        ->self_employed_gst_registered->toBe(YesNo::Yes->value)
        ->self_employed_date_registered_gst->format('Y-m-d')->toBe('1994-06-24')
        ->address->street_number->toBe('262')
        ->address->street_name->toBe('Marion')
        ->address->street_type->toBe('Road')
        ->address->suburb->toBe('Netley')
        ->address->state->toBe('South Australia')
        ->address->postcode->toBe('5037');
});
