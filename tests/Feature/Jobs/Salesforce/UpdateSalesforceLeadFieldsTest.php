<?php

namespace Tests\Feature\Jobs\Salesforce;

use App\Jobs\Salesforce\UpdateSalesforceLeadFields;
use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Models\Salesforce\Lead;
use App\Nodifi\Salesforce\SalesforceException;
use Illuminate\Foundation\Testing\WithFaker;
use RuntimeException;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class UpdateSalesforceLeadFieldsTest extends TenantedTestCase
{
    use WithFaker;

    /** @test */
    public function it_will_update_salesforce_fields()
    {
        $lead = Lead::create([
            'FirstName' => $this->faker()->firstName(),
            'LastName' => $this->faker()->lastName(),
        ]);

        $flowStatus = FlowStatus::factory()
            ->for(Flow::factory(['slug' => 'b2c-test-flow']))
            ->for(
                Application::factory()->has(
                    AssisterSubmission::factory(['external_reference' => $leadID = $lead->Id])->active()
                )
            )
            ->create([
                'current_step' => '1',
                'highest_step' => '7',
            ]);

        UpdateSalesforceLeadFields::dispatch($flowStatus);

        $lead->refresh();

        $this->assertSame('b2c-test-flow', $lead->B2C_Flow_Name__c);
        $this->assertSame('1', $lead->Current_Flow_Step__c);
        $this->assertSame('7', $lead->Max_Flow_Step__c);
        $this->assertNotEmpty($lead->Updated_At__c);

        $lead->delete();

        $this->assertEmpty(Lead::find($leadID));
    }

    /** @test */
    public function it_will_error_if_there_is_no_created_lead()
    {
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
    }

    /** @test */
    public function it_will_error_if_lead_does_not_exist()
    {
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
    }
}
