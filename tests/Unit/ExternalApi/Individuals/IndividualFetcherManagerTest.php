<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\ExternalApi\Individuals\Fetchers\NewCRMIndividualFetcher;
use App\ExternalApi\Individuals\Fetchers\NodifiCRMIndividualFetcher;
use App\ExternalApi\Individuals\IndividualFetcherManager;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TestCase;

uses(TestCase::class);

it('resolves the correct fetcher for each CRM driver', function (Crm $crm, string $expectedClass) {
    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
    ]);

    expect(
        app(IndividualFetcherManager::class)->driver($crm->value)
    )->toBeInstanceOf($expectedClass);
})->with([
    'NewCRM' => [Crm::NewCRM, NewCRMIndividualFetcher::class],
    'NodifiCRM' => [Crm::NodifiCRM, NodifiCRMIndividualFetcher::class],
]);

it('uses NewCRM as the default driver', function () {
    expect(
        app(IndividualFetcherManager::class)->getDefaultDriver(),
    )->toBe(Crm::NewCRM->value);
});

it('throws an exception for unsupported CRM drivers', function () {
    app(IndividualFetcherManager::class)->driver(Crm::PSP->value);
})->throws(InvalidArgumentException::class);
