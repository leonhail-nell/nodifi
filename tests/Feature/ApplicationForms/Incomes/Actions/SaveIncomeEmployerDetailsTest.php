<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Actions\SaveIncomeEmployerDetails;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('saves the employer details for current payg income', function () {
    $data = IncomeFormData::fromIncome(Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
            'employer_name' => 'Mr Boss Man',
            'abn' => '12345678912',
            'nature_of_business' => 'Work',
            'employment_contact_person' => 'Bill Boss',
            'employment_contact_phone' => '08 8888 8888',
            'contact_person_direct_mobile' => '0400 000 000',
        ]));

    $traveller = (new SaveIncomeEmployerDetails())->__invoke(new IncomeFormTraveller(
        Income::factory()
            ->for(Application::factory())
            ->current()
            ->create([
                'kind_id' => Kinds\Income::PAYGEmployment()->value,
                'employer_name' => null,
                'abn' => null,
                'nature_of_business' => null,
                'employment_contact_person' => null,
                'employment_contact_phone' => null,
                'contact_person_direct_mobile' => null,
            ]),
        $data
    ));

    expect($traveller->income)
        ->address->application->id->toBe($traveller->income->application->id)
        ->employer_name->toBe('Mr Boss Man')
        ->abn->toBe('12345678912')
        ->nature_of_business->toBe('Work')
        ->employment_contact_person->toBe('Bill Boss')
        ->employment_contact_phone->toBe('08 8888 8888')
        ->contact_person_direct_mobile->toBe('0400 000 000')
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
            'employer_name' => 'Mr Boss Man',
            'abn' => '12345678912',
            'nature_of_business' => 'Work',
            'employment_contact_person' => 'Bill Boss',
            'employment_contact_phone' => '08 8888 8888',
            'contact_person_direct_mobile' => '0400 000 000',
        ]));

    $traveller = (new SaveIncomeEmployerDetails())->__invoke(new IncomeFormTraveller(
        Income::factory()
            ->for(Application::factory())
            ->for($address = Address::factory()->create())
            ->current()
            ->create([
                'kind_id' => Kinds\Income::PAYGEmployment()->value,
                'employer_name' => null,
                'abn' => null,
                'nature_of_business' => null,
                'employment_contact_person' => null,
                'employment_contact_phone' => null,
                'contact_person_direct_mobile' => null,
            ]),
        $data
    ));

    expect($traveller->income)
        ->address->id->toBe($address->id)
        ->address->application->id->toBe($traveller->income->application->id)
        ->employer_name->toBe('Mr Boss Man')
        ->abn->toBe('12345678912')
        ->nature_of_business->toBe('Work')
        ->employment_contact_person->toBe('Bill Boss')
        ->employment_contact_phone->toBe('08 8888 8888')
        ->contact_person_direct_mobile->toBe('0400 000 000')
        ->address->street_number->toBe('262')
        ->address->street_name->toBe('Marion')
        ->address->street_type->toBe('Road')
        ->address->suburb->toBe('Netley')
        ->address->state->toBe('South Australia')
        ->address->postcode->toBe('5037');
});
