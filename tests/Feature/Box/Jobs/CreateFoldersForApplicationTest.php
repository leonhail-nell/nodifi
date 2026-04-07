<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Box\Requests\CreateFolder;
use App\Box\Requests\TokenRequest;
use App\Models\Application\Application;
use App\Models\Application\Group;
use Illuminate\Support\Facades\Queue;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Blake2b;
use Lcobucci\JWT\Signer\Key\InMemory;
use Saloon\Exceptions\Request\ClientException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Box');

beforeEach(function () {
    Queue::fake()->except([CreateFoldersForApplication::class]);

    $this->app->singleton(Configuration::class, fn () => Configuration::forSymmetricSigner(
        new Blake2b(),
        InMemory::base64Encoded('MXQwTUJIMTdnTzBsRGpVcHhDVmpNcE1JSnB4VkJkMjg=')
    ));
});

it('throws and does not create folder when the folder name is temporarily reserved', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        CreateFolder::class => MockResponse::fixture('box_folder_conflict_error_name_temporarily_reserved'),
    ]);

    $application = Application::factory()
        ->targetAssister()
        ->consumerIndividual()
        ->createQuietly();

    $application->box()->delete();

    expect(fn () => CreateFoldersForApplication::dispatchSync($application))
        ->toThrow(ClientException::class)
        ->and($application->refresh()->box)->toBeNull();
});

it('throws the correct error when the request fails', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        CreateFolder::class => MockResponse::fixture('box-response-error'),
    ]);

    $application = Application::factory()
        ->for(Group::factory([
            'id' => '123456',
        ]))
        ->targetAssister()
        ->consumerIndividual()
        ->createQuietly();

    $application->box()->delete();

    expect(fn () => CreateFoldersForApplication::dispatchSync($application))
        ->toThrow(ClientException::class);
});

it('does not create additional folders once a request has failed', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        MockResponse::fixture('box_folder_conflict_error_item_in_use'),
        MockResponse::fixture('box_folder_conflict_error_name_temporarily_reserved'),
        MockResponse::fixture('create_box_folder_partner'),
        MockResponse::fixture('create_box_folder_client'),
    ]);

    $application = Application::factory()
        ->targetAssister()
        ->consumerIndividual()
        ->createQuietly();

    $application->box()->delete();

    expect(fn () => CreateFoldersForApplication::dispatchSync($application))
        ->toThrow(ClientException::class)
        ->and($application->refresh()->box)->toBeNull();

    Saloon::assertSentCount(3);
});

it('creates folders when the folders already exist', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        MockResponse::fixture('box_folder_conflict_error_item_in_use'),
        MockResponse::fixture('box_folder_conflict_error_item_in_use'),
        MockResponse::fixture('create_box_folder_partner'),
        MockResponse::fixture('create_box_folder_group'),
        MockResponse::fixture('create_box_folder_client'),
    ]);

    $application = Application::factory()
        ->for(Group::factory([
            'id' => 1046613183657508864,
        ]))
        ->targetAssister()
        ->consumerIndividual()
        ->createQuietly();

    $application->box()->delete();

    CreateFoldersForApplication::dispatchSync($application);

    expect($application->refresh()->box)
        ->folder->toBe(320763195990)
        ->b2c_folder->toBe(320762329378);
});
