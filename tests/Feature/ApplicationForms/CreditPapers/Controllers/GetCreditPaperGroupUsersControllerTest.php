<?php

declare(strict_types=1);

use App\ApplicationForms\CreditPapers\Controllers\GetCreditPaperGroupUsersController;
use App\Models\Application\Application;
use App\User;
use App\Values\AustralianPhoneNumber;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    Passport::actingAs($this->actor);

    $this->seed(CommercialLendingSeeder::class);

    $this->application = Application::first();

    $this->application->owner()->associate($this->resolveActor('user'))->save();

    $this->paper = $this->application->creditPapers->first();
});

describe(GetCreditPaperGroupUsersController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.credit-papers.group-users', [
                'application' => $this->application->guid,
                'creditPaper' => $this->paper->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('returns the group users for a credit paper', function () {
        $this->application->group->users()->saveMany(
            $users = [User::factory()->active()->create([
                'first_name' => 'bobby',
                'last_name' => 'tables',
                'username' => '\'); drop table users;',
            ])]
        );

        getJson(
            uri: route('api.v2.applications.forms.credit-papers.group-users', [
                'application' => $this->application->guid,
                'creditPaper' => $this->paper->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) use ($users) {
                expect($response)
                    ->and($response->json())
                    ->each(fn ($user, $index) => expect($user->value)->toMatchArray([
                        'id' => $users[$index]->id,
                        'name' => $users[$index]->name,
                        'phone' => AustralianPhoneNumber::make($users[$index]->phone)->formatted(),
                        'email' => $users[$index]->email,
                    ]));
            });
    });

    it('returns the group users for a credit paper sorted alphabetically', function () {
        $this->application->group->users()->saveMany(
            $users = [
                User::factory()->active()->create([
                    'first_name' => 'bobby',
                    'last_name' => 'jones',
                    'username' => 'bobby.jones',
                ]),
                User::factory()->active()->create([
                    'first_name' => 'ahmed',
                    'last_name' => 'mohamed',
                    'username' => 'ahmed.mohamed',
                ]),
                User::factory()->active()->create([
                    'first_name' => 'zabbo',
                    'last_name' => 'zab',
                    'username' => 'zabbo.zab',
                ]),
                User::factory()->active()->create([
                    'first_name' => '',
                    'last_name' => '',
                    'username' => 'cristo.crab',
                ]),
            ]
        );

        getJson(
            uri: route('api.v2.applications.forms.credit-papers.group-users', [
                'application' => $this->application->guid,
                'creditPaper' => $this->paper->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) use ($users) {
                expect($response->json())->sequence(
                    fn ($user) => $user->name === $users[1]->name,
                    fn ($user) => $user->name === $users[0]->name,
                    fn ($user) => $user->name === $users[3]->name,
                    fn ($user) => $user->name === $users[2]->name,
                );
            });
    });
});
