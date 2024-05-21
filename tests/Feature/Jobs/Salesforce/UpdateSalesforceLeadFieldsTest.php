<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs\Salesforce;

use App\Jobs\Salesforce\UpdateSalesforceLeadFields;
use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    WithFaker::class,
);

it('will update salesforce fields', function () {
    $this->travelTo('2024-02-21 15:57:00');

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('sobjects')->with('Lead/l113o00000018S0XYB', [
            'method' => 'PATCH',
            'body' => [
                'B2C_Flow_Name__c' => 'b2c-test-flow',
                'Current_Flow_Step__c' => 1,
                'Max_Flow_Step__c' => 7,
                'Flow_Completed__c' => 0,
                'Updated_At__c' => '02/21/2024 15:57:00',
            ],
        ])->andReturn([
            'Id' => 'l113o00000018S0XYB',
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
            'completed' => '0',
            'current_step' => '1',
            'highest_step' => '7',
        ]);

    UpdateSalesforceLeadFields::dispatch($flowStatus);
});

it('does not push lead update when lead is not created', function () {
    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldNotHaveBeenCalled();
    }, 'forrest.levin');

    $flowStatus = FlowStatus::factory()
        ->for(Flow::factory(['slug' => 'b2c-test-flow']))
        ->for(
            Application::factory()->has(
                AssisterSubmission::factory(['external_reference' => null])->active()
            )
        )
        ->create([
            'completed' => '0',
            'current_step' => '1',
            'highest_step' => '7',
        ]);

    UpdateSalesforceLeadFields::dispatch($flowStatus);
});
