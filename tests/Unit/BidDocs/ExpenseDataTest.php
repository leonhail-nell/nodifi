<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Expense;
use App\Models\Application\Group;
use App\Models\Application\LivingExpense;
use App\Traits\BidPDF;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, BidPDF::class);

beforeEach(function () {
    $group = Group::factory()->create([
        'name' => 'Some Broker Group',
        'address' => '123 Fake Street, Adelaide SA 5000',
        'abn' => '12345678910',
    ]);

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => User::factory()->create([
            'email' => 'some-credit-rep@nodifi.test',
            'phone' => '0404000000',
            'first_name' => 'Some',
            'last_name' => 'Credit Rep',
            'mycrm_id' => '123456',
            'default_group_id' => $group->id,
        ]),
        'group_id' => $group->id,
    ]);

    $application->expenses->first->isLivingExpenses()->livingExpenses()->saveMany([
        LivingExpense::factory()->groceriesFoodAndAlcohol()->make(),
        LivingExpense::factory()->motorVehicleMaintenance()->make(),
        LivingExpense::factory()->electricity()->make(),
        LivingExpense::factory()->recreationAndEntertainment()->make(),
        LivingExpense::factory()->phoneAndInternet()->make(),
        LivingExpense::factory()->earlyChildhoodEducation()->make(),
        LivingExpense::factory()->familyMaintenance()->make(),
        LivingExpense::factory()->homeAndContentsInsurance()->make(),
        LivingExpense::factory()->publicSchooling()->make(),
        LivingExpense::factory()->otherGeneralLiving()->make(),
    ]);

    $bid = Bid::factory()->create();

    $bid->bidLenders()->createMany([
        BidLender::factory()->make()->toArray(),
        BidLender::factory()->alternative()->make()->toArray(),
    ]);

    $application->bid()->save($bid);

    $this->application = $application->refresh();
});

it('correctly gets the living expenses', function () {
    expect($this->getLivingExpenses($this->application))
        ->expenses->toContainOnlyInstancesOf(LivingExpense::class)
        ->total->toFloat()->toBe(1_000.00);
});

it('correctly gets all expenses', function () {
    $this->application->expenses()->save(
        Expense::factory()->mortgageOwner()->make()
    );

    expect($this->getAllExpenses($this->application->refresh()))
        ->expenses->toContainOnlyInstancesOf(Expense::class)
        ->total->toFloat()->toBe(9666.67)
        ->total_living_expenses->toFloat()->toBe(1_000.00);
});
