<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\ClientApi\Scope;
use App\Enums\RequestHeader;
use App\Http\Controllers\Api\Integrations\CreateLixiApplicationController;
use App\Http\Requests\Api\Integrations\ClientGroupFormRequest;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Form;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class
)->group(
    'Lixi',
    'ApiIntegrations'
);

describe(CreateLixiApplicationController::class, function () {
    it('uses the correct form request')
        ->expect(CreateLixiApplicationController::class)
        ->toUseFormRequest('__invoke', ClientGroupFormRequest::class);

    it('disallows unauthenticated access', function () {
        postJson(route('client.integrations.lixi.applications.create'))->assertUnauthorized();
    });

    it('disallows unauthorised clients', function () {
        Passport::actingAsClient(client: test()->createClient(), scopes: []);

        postJson(route('client.integrations.lixi.applications.create'))->assertForbidden();
    });

    it('allows access to accessible groups and their users', function () {
        Storage::fake();

        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::LoanOptionsIntegration->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'loan.options@nodifi.test',
        ]);

        postJson(
            uri: route('client.integrations.lixi.applications.create'),
            data: [
                'data' => $this->fixture('lixi/package/loan-options-minimal-package'),
            ],
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
                RequestHeader::RequestId->value => '1CMjP3WQ8fQ8t2pHBRGMvn',
            ])->assertCreated();

        Storage::assertExists('lixi-request-1CMjP3WQ8fQ8t2pHBRGMvn');
    });

    it('requires a valid lixi package', function (array $data) {
        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::LoanOptionsIntegration->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create();

        postJson(
            uri: route('client.integrations.lixi.applications.create'),
            data: ['data' => $data],
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ],
        )->assertJsonValidationErrors('data');
    })->with([
        'empty body' => [
            [],
        ],
        'empty package' => [
            ['Package' => []],
        ],
        'empty content' => [
            ['Package' => ['Content' => []]],
        ],
    ]);

    it('creates an application for a minimum set of lixi data', function () {
        Storage::fake();

        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::LoanOptionsIntegration->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'loan.options@nodifi.test',
        ]);

        $application = postJson(
            uri: route('client.integrations.lixi.applications.create'),
            data: [
                'data' => $this->fixture('lixi/package/loan-options-minimal-package'),
            ],
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
                RequestHeader::RequestId->value => '1CMjP7nqwGXnyNbPzsg3cy',
            ],
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('message', 'Application successfully created')
                ->whereType('id', 'string')
            )
            ->json('id');

        $application = Application::query()
            ->with('people', 'expenses', 'liabilities', 'assets', 'lead')
            ->firstWhere('guid', $application);

        expect($application)
            ->group_id->toBe($group->id)
            ->owner_user_id->toBe($user->id)
            ->people->toHaveCount(1)
            ->expenses->toHaveCount(2)
            ->liabilities->toHaveCount(1)
            ->assets->toHaveCount(1)
            ->lead->not->toBeNull()
            ->lead->form->toEqual(Form::loanOptions());

        Storage::assertExists('lixi-request-1CMjP7nqwGXnyNbPzsg3cy');
    });

    it('handles self employed application', function () {
        Queue::fake([
            CreateFoldersForApplication::class,
            SyncTRODataToNodifiCrm::class,
        ]);

        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::LoanOptionsIntegration->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'loan.options@nodifi.test',
        ]);

        $application = postJson(
            uri: route('client.integrations.lixi.applications.create'),
            data: [
                'data' => $this->fixture('lixi/package/loan-options-pkg-19ede6c8-49e6-4312-a7ba-3058fe3b2394'),
            ],
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ],
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('message', 'Application successfully created')
                ->whereType('id', 'string')
            )
            ->json('id');

        $application = Application::query()
            ->with('people.incomes', 'expenses', 'liabilities', 'assets', 'lead')
            ->firstWhere('guid', $application);

        expect($application)
            ->group_id->toBe($group->id)
            ->owner_user_id->toBe($user->id)
            ->people->toHaveCount(1)
            ->expenses->toHaveCount(4)
            ->liabilities->toHaveCount(3)
            ->assets->toHaveCount(4)
            ->lead->not->toBeNull()
            ->lead->form->toEqual(Form::loanOptions())
            ->and($application->people->first()->currentIncome())
            ->business_name->toBe('TEST')
            ->contact_person_direct_mobile->toBe('0451111111');
    });

    it('handles introducer correctly', function () {
        Storage::fake();

        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::LoanOptionsIntegration->value,
        ]);

        $group = Group::factory()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($group)->create([
            'email' => 'loan.options@nodifi.test',
        ]);

        $introducer = User::factory()->active()->withDefaultGroup([
            'name' => 'John Deere Limited',
            'abn' => '21008671725',
        ])->create([
            'first_name' => 'John',
            'last_name' => 'Deere',
            'email' => 'john.deere@loanoptions.test',
            'phone' => '1800533373', // 1800JDEERE
        ]);

        $fixture = $this->fixture('lixi/package/loan-options-minimal-package');
        Arr::set($fixture, 'Package.Content.Application.SalesChannel.Introducer.@ContactName', $introducer->name);
        Arr::set($fixture, 'Package.Content.Application.SalesChannel.Introducer.@IntroducerID', $introducer->id);

        postJson(
            uri: route('client.integrations.lixi.applications.create'),
            data: [
                'data' => $fixture,
            ],
            headers: [
                RequestHeader::NodifiGroupId->value => $group->id,
                RequestHeader::NodifiUserId->value => $user->id,
                RequestHeader::RequestId->value => '1CMjP3WQ8fQ8t2pHBRGMvn',
            ])->assertCreated();

        assertDatabaseHas(Lead::class, [
            'introducer_first_name' => 'John',
            'introducer_last_name' => 'Deere',
            'introducer_email' => 'john.deere@loanoptions.test',
            'introducer_phone' => '1800533373',
            'introducer_business_name' => 'John Deere Limited',
            'introducer_business_abn' => '21008671725',
        ]);
    });
});
