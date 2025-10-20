<?php

declare(strict_types=1);

namespace Tests\Feature\NodifiCrm\Jobs;

use App\Enums\Crm;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\User;
use Date;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('SalesforceNodifiCrm', 'AmortisationCalculator');

describe(SyncTRODataToNodifiCrm::class, function () {
    it('will not proceed if application has no opportunity', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_token',
                'instance_url' => 'https://fake.salesforce.com',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 0,
                'done' => true,
                'records' => [],
            ]),
        ]);

        $lender = Lender::firstWhere('slug', 'anz');
        $user = User::factory()->active()->create(['id' => 1234]);

        $user->defaultGroup()->associate(Group::factory()->create(['crm' => Crm::NodifiCRM]))->save();

        $application = Application::factory()->consumerIndividual()->create([
            'id' => 25,
            'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
            'settlement_date' => Date::create('2024-02-28'),
            'approval_date' => Date::create('2024-04-19'),
            'owner_user_id' => $user,
        ]);

        $application->loan->forceFill([
            'actual_broker_commission_inc_gst' => 5673.23,
            'actual_broker_fee' => 1000,
            'actual_lender_id' => $lender->id,
            'actual_term_months' => 72,
            'actual_balloon' => 999.99,
        ])->save();

        $application->group->forceFill(['crm' => Crm::NodifiCRM])->save();

        Log::shouldReceive('info')->never();
        Log::shouldReceive('warning')->with('This application has no related Opportunity.', ['application' => '25'])->once();

        SyncTRODataToNodifiCrm::dispatch($application);
    });

    it('will not proceed if application owner doesnt use nodificrm', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_token',
                'instance_url' => 'https://fake.salesforce.com',
            ]),
        ]);

        $user = User::factory()->create(['id' => 1234]);

        $user->defaultGroup()->associate(Group::factory()->create(['crm' => Crm::MyCRM]))->save();

        $application = Application::factory()->consumerIndividual()->create([
            'id' => 25,
            'owner_user_id' => $user,
        ]);

        $application->group->forceFill(['crm' => Crm::NodifiCRM])->save();

        Log::shouldReceive('info')->never();

        SyncTRODataToNodifiCrm::dispatch($application);

        Saloon::assertNotSent(ExecuteQuery::class);
    });

    it('will not proceed if application owner is inactive', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_token',
                'instance_url' => 'https://fake.salesforce.com',
            ]),
        ]);

        $user = User::factory()->inactive()->create(['id' => 1234]);

        $user->defaultGroup()->associate(Group::factory()->create(['crm' => Crm::MyCRM]))->save();

        $application = Application::factory()->create([
            'id' => 25,
            'owner_user_id' => $user,
        ]);

        $application->group->forceFill(['crm' => Crm::NodifiCRM])->save();

        Log::shouldReceive('info')->never();

        SyncTRODataToNodifiCrm::dispatch($application);

        Saloon::assertNotSent(ExecuteQuery::class);
    });
});
