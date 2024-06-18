<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\SMS\Controllers\GetTemplatesController;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('SMS');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()
        ->for(Group::factory()->create([
            'sms_from_name' => 'My Cool App',
        ]), 'group')->create([
            'owner_user_id' => $this->actor->id,
        ]);
});

describe(GetTemplatesController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.sms.templates', $this->application->guid))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.sms.templates', $this->application->guid),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('returns a list of filled templates', function () {
        getJson(
            route('api.v2.applications.sms.templates', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect(collect($response->json())->pluck('name')->toArray())->toEqual(['Lead', 'Application', 'Supporting Documents', 'Bank Statements']);
                expect($response->json('Lead.templates'))->toHaveCount(5);
                expect($response->json('Application.templates'))->toHaveCount(18);
                expect($response->json('Supporting Documents.templates'))->toHaveCount(4);
                expect($response->json('Bank Statements.templates'))->toHaveCount(4);
                expect($response->json('Lead.templates.Attempted 1.text'))->toContain('This is testing.admin from Testing Group');
            });
    });

    it('adds {{name}} to a template if we do not have a name to fill', function () {
        $url = route('api.v2.applications.sms.templates', ['application' => $this->application->guid]);

        getJson(
            $url,
            $this->authenticateAsActor()
        )->assertOk()
            ->tap(function ($response) {
                expect($response->json('Lead.templates.Attempted 1.text'))->toContain('{{NAME}}');
            });
    });

    it('prefills applicant data', function () {
        $this->application->people()->save(Person::factory()->make([
            'first_name' => 'Bob',
            'last_name' => 'Jones',
        ]));

        $peopleId = $this->application->people->first()->id;
        $url = route('api.v2.applications.sms.templates', ['application' => $this->application->guid, 'peopleId' => $peopleId]);

        getJson(
            $url,
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('Lead.templates.Attempted 1.text'))->toContain('Bob');
            });
    });
});
