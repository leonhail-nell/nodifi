<?php

declare(strict_types=1);

use App\Crm\Deals\Actions\CreateDeal;
use App\Crm\Notifications\ApplicationAssigned;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->user = User::factory()
        ->active()
        ->create();

    $this->user->groups()->attach($this->brokerGroup);
    $this->user->defaultGroup()->associate($this->brokerGroup);
    $this->user->save();

    $this->action = app(CreateDeal::class);

    actingAs($this->user);
});

it('notifies the owner if not being assigned to the creating broker', function () {
    Notification::fake();

    $otherUser = User::factory()
        ->for($this->brokerGroup, 'defaultGroup')
        ->hasAttached($this->brokerGroup)
        ->groupAppManager()
        ->create();

    $applicant = Individual::factory()
        ->ownedBy($this->user)
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $this->action->__invoke(
        assignTo: $otherUser,
        applicationType: ApplicationFormType::Individual,
        productType: ProductType::ConsumerLoan,
        applicant: $applicant,
        leadSource: null,
        leadAmount: null,
        leadPurpose: null,
        introducerGroup: null,
        introducerUser: null,
        introducerSupportUser: null,
        leadNotes: null,
    );

    Notification::assertSentTo($otherUser, ApplicationAssigned::class);
});
