<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs\Salesforce;

use App\Jobs\Salesforce\UpdateSalesforceLeadFields;
use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Nodifi\Salesforce\SalesforceException;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    WithFaker::class,
);

it('will update salesforce fields', function () {
    $this->travelTo('2024-02-21 15:57:00');

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('sobjects')->with('Lead/l113o00000018S0XYB', [
            'method' => 'PUT',
            'body' => [
                'B2C_Flow_Name__c' => 'b2c-test-flow',
                'Current_Flow_Step__c' => 1,
                'Max_Flow_Step__c' => 7,
                'Flow_Completed__c' => 0,
                'Updated_At__c' => '2024-02-21 15:57:00',
            ],
        ])->once();
    }, 'forrest.levin');

    $flowStatus = FlowStatus::factory()
        ->for(Flow::factory(['slug' => 'b2c-test-flow']))
        ->for(
            Application::factory()->has(
                AssisterSubmission::factory(['external_reference' => 'l113o00000018S0XYB'])->active()
            )
        )
        ->create([
            'current_step' => '1',
            'highest_step' => '7',
        ]);

    UpdateSalesforceLeadFields::dispatch($flowStatus);
});

it('will error if there is no created lead', function () {
    $flowStatus = FlowStatus::factory()
        ->for(Flow::factory()->make(['slug' => 'b2c-test-flow']))
        ->for(
            Application::factory()
                ->has(AssisterSubmission::factory(['external_reference' => null])->active())
        )
        ->create();

    $this->expectException(RuntimeException::class);
    $this->expectExceptionMessageMatches('/No lead has been created for application/');

    UpdateSalesforceLeadFields::dispatch($flowStatus);
});

it('will error if lead does not exist', function () {
    $flowStatus = FlowStatus::factory()
        ->for(Flow::factory()->make(['slug' => 'b2c-test-flow']))
        ->for(
            Application::factory()->has(
                AssisterSubmission::factory(['external_reference' => 'lead-id-not-exist'])->active()
            )
        )
        ->create();

    $this->expectException(SalesforceException::class);

    UpdateSalesforceLeadFields::dispatch($flowStatus);
});
