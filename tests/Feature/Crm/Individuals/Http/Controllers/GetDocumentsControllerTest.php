<?php

declare(strict_types=1);

use App\Box\Requests\DownscopeTokenRequest;
use App\Box\Requests\TokenRequest;
use App\Crm\Jobs\CreateBoxFolderForCrmEntity;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use Illuminate\Testing\Fluent\AssertableJson;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Blake2b;
use Lcobucci\JWT\Signer\Key\InMemory;
use Saloon\Http\Faking\MockResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    actingAs($this->broker);

    $this->app->singleton(Configuration::class, fn () => Configuration::forSymmetricSigner(
        new Blake2b(),
        InMemory::base64Encoded('MXQwTUJIMTdnTzBsRGpVcHhDVmpNcE1JSnB4VkJkMjg=')
    ));
});

it('returns nothing when the box folder has not yet been set up', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Smith',
        ]);

    actingAs($this->broker);

    getJson(
        uri: route('api.v2.individuals.documents', [
            'application' => $application->guid,
            'individual' => $individual->id,
        ])
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('folderId', null)
            ->where('token', null)
        );

    Queue::assertPushed(CreateBoxFolderForCrmEntity::class);
});

it('returns a scoped token to the folder', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->box('123456')
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Smith',
        ]);

    actingAs($this->broker);

    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        DownscopeTokenRequest::class => MockResponse::fixture('it_downscopes_a_token'),
    ]);

    getJson(
        uri: route('api.v2.individuals.documents', [
            'application' => $application->guid,
            'individual' => $individual->id,
        ])
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('folderId', '123456')
            ->has('token')
        );
});
