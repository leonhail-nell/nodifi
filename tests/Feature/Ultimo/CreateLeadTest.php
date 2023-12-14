<?php

namespace Tests\Feature\Ultimo;

use App\Jobs\Ultimo\PushLeadToUlitmo;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Ultimo\Lead as UltimoLead;
use App\User;
use Tests\TenantedTestCase;

class CreateLeadTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @group SalesforceUltimo
     * */
    public function it_pushes_a_lead_into_salesforce()
    {
        $lead = Lead::factory()->withApplication()->create(['finance_for_business_purposes' => 'No']);

        $owner = User::factory()->create();
        $ownerGroup = Group::factory()->create();

        $salesforceGroup = Group::factory()->create(['id' => 2]);

        $lead->application->forceFill([
            'owner_user_id' => $owner->id,
            'group_id' => $ownerGroup->id,
        ])->save();

        PushLeadToUlitmo::dispatchSync($lead, $salesforceGroup);

        $this->assertNotNull($sfLead = UltimoLead::where('NodifiApplicationExternalID__c', $lead->application->guid)->first());
        $this->assertEquals($owner->id, $sfLead->NodifiIntroducer__c);
        $this->assertEquals($ownerGroup->id, $sfLead->NodifiIntroducerGroup__c);
    }
}
