<?php

declare(strict_types=1);

namespace Tests\Feature\NodifiCrm\Jobs;

use App\NodifiCRM\Jobs\DeactivateUser;
use App\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Mockery;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\UpdateRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('SalesforceNodifiCrm');

describe(DeactivateUser::class, function () {
    it('forgets the cache of salesforce owner id', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::fixture('salesforce/user/auth'),
            UpdateRecord::class => MockResponse::make([
                'success' => true,
                'id' => 'abc123DEf',
            ]),
        ]);

        $user = User::factory()->inactive()->create(['id' => '1234']);

        Cache::forever('nodificrm.userId.1234', '1234');

        Log::shouldReceive('info')
            ->with('Deactivating user in NodifiCRM: 1234')
            ->once();

        Log::shouldReceive('info')
            ->with('Successfully deactivated user in NodifiCRM', Mockery::type('array'))
            ->once();

        Log::shouldReceive('error')->withAnyArgs()->never();

        DeactivateUser::dispatch($user);
        expect(Cache::get('nodificrm.userId.1234'))->toBeNull();
    });
});
