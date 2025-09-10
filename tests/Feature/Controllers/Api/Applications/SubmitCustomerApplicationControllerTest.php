<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Application\SubmitCustomerApplicationController;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Notifications\Applications\CustomerApplicationSubmitted;
use Illuminate\Support\Facades\Notification;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(SubmitCustomerApplicationController::class, function () {
    it('requires authentication', function () {
        $application = Application::factory()->withLoan()->create();

        postJson(
            uri: route('api.v2.applications.customer.submit-application', ['application' => $application->guid]),
        )->assertUnauthorized();
    });

    it('throws forbidden if user is not linked to application', function () {
        $this->actor = $this->resolveActor('user');
        $application = Application::factory()->withLoan()->create();

        postJson(
            uri: route('api.v2.applications.customer.submit-application', ['application' => $application->guid]),
            headers: $this->authenticateAsActor(),
        )->assertForbidden();
    });

    it('successfully submits application and sends notification', function () {
        Notification::fake();

        $this->actor = $this->resolveActor('user');
        $broker = $this->resolveActor('admin');

        $application = Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $broker->id,
                'fact_find_locked' => false,
            ]);

        $person = Person::factory()->create();
        $application->users()->attach($this->actor, ['person_id' => $person->id]);

        postJson(
            uri: route('api.v2.applications.customer.submit-application', ['application' => $application->guid]),
            headers: $this->authenticateAsActor(),
        )->assertCreated();

        expect($application->refresh()->fact_find_locked)->toBeTrue();

        Notification::assertSentTo(
            $broker,
            CustomerApplicationSubmitted::class,
        );
    });

    it('returns updated application data with locked status', function () {
        $this->actor = $this->resolveActor('user');
        $broker = $this->resolveActor('admin');

        $application = Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $broker->id,
                'fact_find_locked' => false,
            ]);

        $person = Person::factory()->create();
        $application->users()->attach($this->actor, ['person_id' => $person->id]);

        postJson(
            uri: route('api.v2.applications.customer.submit-application', ['application' => $application->guid]),
            headers: $this->authenticateAsActor(),
        )
            ->assertCreated()
            ->tap(function ($response) use ($application) {
                expect($response->json())
                    ->id->toBe($application->id)
                    ->guid->toBe($application->guid)
                    ->factFindLocked->toBeTrue()
                    ->applicants->toBeArray()
                    ->bankStatementRequests->toBeArray();
            });
    });
});
