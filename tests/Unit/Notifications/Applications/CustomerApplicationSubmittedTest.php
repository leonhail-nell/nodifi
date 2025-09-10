<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Notifications\Applications\CustomerApplicationSubmitted;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Notifications');

describe(CustomerApplicationSubmitted::class, function () {
    it('creates mail message with correct subject', function () {
        $broker = $this->resolveActor('admin');
        $broker->defaultGroup()->update(['crm' => Crm::NodifiCRM->value]);

        $crmName = Crm::NodifiCRM->toLabel();

        $application = Application::factory()
            ->withLoan()
            ->create([
                'group_id' => $broker->default_group_id,
                'owner_user_id' => $broker->id,
            ]);

        $person = Person::factory()->create();

        $notification = new CustomerApplicationSubmitted($application, $person);

        expect($notification->toMail())
            ->subject->toBe("Fact Find Submitted | {$crmName}");
    });

    it('throws exception when application has no group', function () {
        $application = Application::factory()
            ->withLoan()
            ->create([
                'group_id' => null,
            ]);

        $person = Person::factory()->create();

        expect(fn () => new CustomerApplicationSubmitted($application, $person))
            ->toThrow(InvalidArgumentException::class, 'Application must have a group.');
    });

    it('throws exception when application has no owner', function () {
        $application = Application::factory()
            ->withLoan()
            ->create([
                'group_id' => 1,
                'owner_user_id' => null,
            ]);

        $person = Person::factory()->create();

        expect(fn () => new CustomerApplicationSubmitted($application, $person))
            ->toThrow(InvalidArgumentException::class, 'Application must have an owner.');
    });
});
