<?php

declare(strict_types=1);

use App\Actions\Applications\SubmitCustomerApplication;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Notifications\Applications\CustomerApplicationSubmitted;
use Illuminate\Support\Facades\Notification;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Applications');

describe(SubmitCustomerApplication::class, function () {
    beforeEach(function () {
        $this->action = app(SubmitCustomerApplication::class);
    });

    it('locks the application fact find', function () {
        $application = Application::factory()
            ->withLoan()
            ->owned()
            ->create([
                'fact_find_locked' => false,
            ]);

        $person = Person::factory()->create();

        $this->action->__invoke($application, $person);

        expect($application->fresh()->fact_find_locked)->toBeTrue();
    });

    it('sends notification to application owner', function () {
        Notification::fake();

        $broker = $this->resolveActor('admin');
        $application = Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $broker->id,
                'fact_find_locked' => false,
            ]);

        $person = Person::factory()->create();

        $this->action->__invoke($application, $person);

        Notification::assertSentTo(
            $broker,
            CustomerApplicationSubmitted::class,
        );
    });

    it('throws exception when application has no owner', function () {
        $application = Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => null,
                'fact_find_locked' => false,
            ]);

        $person = Person::factory()->create();

        expect(fn () => $this->action->__invoke($application, $person))
            ->toThrow(InvalidArgumentException::class, 'Application must have an owner to submit.');
    });
});
