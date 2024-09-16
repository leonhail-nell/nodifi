<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Http\Controllers\SalesforceDataController;
use App\Nodifi\Facades\SalesforceFacade;
use App\User;
use Config;
use Mockery;
use stdClass;
use Str;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(SalesforceDataController::class, function () {
    it('can lookup levin relationship via legacy method', function () {
        User::factory()->create([
            'username' => 'APPS.123456',
        ]);

        SalesforceFacade::shouldReceive('query')
            ->with(Mockery::on(fn (string $queryString) => hasCondition($queryString, 'Name', 'rel-123456')))
            ->once()
            ->andReturn(new stdClass());

        SalesforceDataController::fetchBrokerContactById('APPS.123456');
    });

    it('can lookup levin relationship for a mycrm user', function () {
        Config::set('features.provision_users_via_nodifi.enabled', true);

        User::factory()->create([
            'username' => 'APPS.123456',
            'mycrm_id' => '123456',
        ]);

        SalesforceFacade::shouldReceive('query')
            ->with(Mockery::on(fn (string $queryString) => hasCondition($queryString, 'Partner_Contact_Reference_Number1__c', '123456')))
            ->once()
            ->andReturn(new stdClass());

        SalesforceDataController::fetchBrokerContactById('APPS.123456');
    });

    it('can lookup levin relationship for a nodifi direct partner', function () {
        Config::set('features.provision_users_via_nodifi.enabled', true);

        User::factory()->create([
            'id' => '8765432187654321654',
            'username' => 'APPS.123456',
        ]);

        SalesforceFacade::shouldReceive('query')
            ->with(Mockery::on(fn (string $queryString) => hasCondition($queryString, 'Partner_Contact_Reference_Number1__c', '8765432187654321654')))
            ->once()
            ->andReturn(new stdClass());

        SalesforceDataController::fetchBrokerContactById('APPS.123456');
    });
});

function hasCondition(string $queryString, string $field, string $value)
{
    return Str::of($queryString)->endsWith("{$field}='{$value}'");
}
