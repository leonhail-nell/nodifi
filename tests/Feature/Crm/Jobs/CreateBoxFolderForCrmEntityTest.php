<?php

declare(strict_types=1);

use App\Box\Requests\CreateFolder;
use App\Box\Requests\TokenRequest;
use App\Crm\Jobs\CreateBoxFolderForCrmEntity;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Blake2b;
use Lcobucci\JWT\Signer\Key\InMemory;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Queue::fake()->except([CreateBoxFolderForCrmEntity::class]);

    Config::set('boxapi.folder_id', '123456789');

    $this->app->singleton(Configuration::class, fn () => Configuration::forSymmetricSigner(
        new Blake2b(),
        InMemory::base64Encoded('MXQwTUJIMTdnTzBsRGpVcHhDVmpNcE1JSnB4VkJkMjg=')
    ));
});

it('creates a nested box folder for an individual', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create([
            'id' => '123456',
            'first_name' => 'John',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Smith',
        ]);

    $mockClient = Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        MockResponse::make(['id' => 1, 'name' => 'app']),
        MockResponse::make(['id' => 2, 'name' => $individual->owningBrokerGroup->id]),
        MockResponse::make(['id' => 3, 'name' => 'individuals']),
        MockResponse::make(['id' => 4, 'name' => '123456']),
    ]);

    CreateBoxFolderForCrmEntity::dispatch($individual);

    assertCreateFolderWithName($mockClient, 'app');
    assertCreateFolderWithName($mockClient, $individual->owningBrokerGroup->id);
    assertCreateFolderWithName($mockClient, 'individuals');
    assertCreateFolderWithName($mockClient, '123456');

    expect($individual->refresh()->box_folder_id)->toBe('4');
});

it('creates a nested box folder for an organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create([
            'id' => '123456',
            'legal_name' => 'Organisation Ltd',
        ]);

    $mockClient = Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        MockResponse::make(['id' => 1, 'name' => 'app']),
        MockResponse::make(['id' => 2, 'name' => $organisation->owningBrokerGroup->id]),
        MockResponse::make(['id' => 3, 'name' => 'organisations']),
        MockResponse::make(['id' => 4, 'name' => '123456']),
    ]);

    CreateBoxFolderForCrmEntity::dispatch($organisation);

    assertCreateFolderWithName($mockClient, 'app');
    assertCreateFolderWithName($mockClient, $organisation->owningBrokerGroup->id);
    assertCreateFolderWithName($mockClient, 'organisations');
    assertCreateFolderWithName($mockClient, '123456');

    expect($organisation->refresh()->box_folder_id)->toBe('4');
});

function assertCreateFolderWithName(MockClient $mockClient, string $name): void
{
    $mockClient->assertSent(fn (Request $request, Response $response) => $request instanceof CreateFolder
        && $request->body()->get('name') === $name
    );
}
