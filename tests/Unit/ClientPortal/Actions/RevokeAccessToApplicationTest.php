<?php

declare(strict_types=1);

use App\ClientPortal\Actions\RevokeAccessToApplication;
use App\Models\Application\Application;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(RevokeAccessToApplication::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->consumerIndividualNbs()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);

        $this->person = $this->application->people()->forceCreate([
            'kind_id' => '1',
            'first_name' => 'Test',
            'last_name' => 'Person',
            'email' => 'person@example.com',
        ]);

        $this->user = User::factory()->customer()->active()->create([
            'email' => $this->person->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        $this->application->users()->attach($this->user, ['person_id' => $this->person->id]);

        $this->action = app(RevokeAccessToApplication::class);
    });

    it('successfully revokes access for a person who has access to the application', function () {
        $this->action->__invoke($this->person, $this->application);

        expect($this->application->refresh()
            ->users()
            ->firstWhere('person_id', $this->person->id)
        )->toBeNull();
    });

    it('throws exception when person does not have access to the application', function () {
        $anotherPerson = $this->application->people()->forceCreate([
            'kind_id' => '1',
            'first_name' => 'Another',
            'last_name' => 'Person',
            'email' => 'another@example.com',
        ]);

        $this->action->__invoke($anotherPerson, $this->application);
    })->throws(RuntimeException::class, 'User for this person does not exist against the application');

    it('successfully revokes access and preserves other users on the application', function () {
        $anotherPerson = $this->application->people()->forceCreate([
            'kind_id' => '1',
            'first_name' => 'Another',
            'last_name' => 'Person',
            'email' => 'another@example.com',
        ]);

        $anotherUser = User::factory()->customer()->active()->create([
            'email' => $anotherPerson->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        $this->application->users()
            ->attach($anotherUser, [
                'person_id' => $anotherPerson->id,
            ]);

        expect($this->application->users()->count())
            ->toBe(2);

        $this->action->__invoke($this->person, $this->application);

        expect($this->application->users()->count())
            ->toBe(1)
            ->and($this->application->users()->where('person_id', $this->person->id)->exists())
            ->toBeFalse();

        expect($anotherUser->fresh())->not()->toBeNull();
    });
});
