<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Application\SubmitCustomerApplicationController;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Notifications\Applications\CustomerApplicationSubmitted;
use App\User;
use Illuminate\Support\Facades\Notification;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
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
        $actor = User::factory()->active()->customer()->create();
        actingAs($actor);
        $application = Application::factory()->withLoan()->create();

        postJson(
            uri: route('api.v2.applications.customer.submit-application', ['application' => $application->guid]),
        )->assertForbidden();
    });

    it('successfully submits application and sends notification', function () {
        Notification::fake();

        $actor = User::factory()->active()->customer()->create();
        actingAs($actor);
        $broker = $this->resolveActor('admin');

        $application = Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $broker->id,
                'fact_find_locked' => false,
            ]);

        $person = Person::factory()->create();
        $application->users()->attach($actor, ['person_id' => $person->id]);

        postJson(
            uri: route('api.v2.applications.customer.submit-application', ['application' => $application->guid]),
        )->assertCreated();

        expect($application->refresh()->fact_find_locked)->toBeTrue();

        Notification::assertSentTo(
            $broker,
            CustomerApplicationSubmitted::class,
        );
    });

    it('returns updated application data with locked status', function () {
        $actor = User::factory()->active()->customer()->create();
        actingAs($actor);
        $broker = $this->resolveActor('admin');

        $application = Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $broker->id,
                'fact_find_locked' => false,
            ]);

        $person = Person::factory()->create();
        $application->users()->attach($actor, ['person_id' => $person->id]);

        postJson(
            uri: route('api.v2.applications.customer.submit-application', ['application' => $application->guid]),
        )
            ->assertCreated()
            ->tap(function ($response) use ($application) {
                expect($response->json())
                    ->id->toBe($application->id)
                    ->guid->toBe($application->guid)
                    ->locked->toBeTrue();
            });
    });
});
