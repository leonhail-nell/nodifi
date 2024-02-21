<?php

declare(strict_types=1);

namespace Tests\Feature\Ultimo;

use App\Jobs\Ultimo\PushLeadToUltimo;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\User;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('SalesforceUltimo');

it('pushes a lead into salesforce', function () {
    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('sobjects')->with('Lead', [
            'method' => 'POST',
            'body' => [
                'BrokerGroupId__c' => '2',
                'ApplicationType__c' => 'Consumer - Individual',
                'LoanType__c' => 'Asset Finance',
                'Email' => 'lorenza.ruecker@example.net',
                'FinanceForBusinessUse__c' => 'No',
                'IndividualEmail__c' => 'lorenza.ruecker@example.net',
                'FirstName' => 'Lorenza',
                'LastName' => 'Ruecker',
                'MobilePhone' => '0400000000',
                'IndividualFirstName__c' => 'Lorenza',
                'IndividualLastName__c' => 'Ruecker',
                'IndividualMobilePhone__c' => '0400000000',
                'LeadType__c' => 'Individual',
                'LoanAmount__c' => null,
                'NodifiApplicationExternalID__c' => '5f16935a-62df-471c-b492-01c5d3203c28',
                'NodifiIntroducer__c' => '885043203943370752',
                'NodifiIntroducerGroup__c' => '885043016017580032',
                'NodifiIntroducerName__c' => 'Distinguished Introducer',
                'NodifiIntroducerEmail__c' => 'distinguished.introducer@lmgaf.test',
            ],
        ])->once();
    });

    $lead = Lead::factory()->withApplication()->create([
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
    ]);

    $owner = User::factory()->create([
        'id' => '885043203943370752',
        'first_name' => 'Distinguished',
        'last_name' => 'Introducer',
        'email' => 'distinguished.introducer@lmgaf.test',
    ]);
    $ownerGroup = Group::factory()->ultimoCrm()->create([
        'id' => '885043016017580032',
    ]);

    $salesforceGroup = Group::factory()->create(['id' => 2]);

    $lead->application->forceFill([
        'id' => '885042140821524480',
        'guid' => '5f16935a-62df-471c-b492-01c5d3203c28',
        'owner_user_id' => $owner->id,
        'group_id' => $ownerGroup->id,
    ])->save();

    PushLeadToUltimo::dispatchSync($lead, $salesforceGroup);
});
