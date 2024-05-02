<?php

declare(strict_types=1);

namespace Tests\Feature\NodifiCrm;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\User;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('SalesforceNodifiCrm');

it('pushes a lead into salesforce', function () {
    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('sobjects')->with('Lead', [
            'method' => 'POST',
            'body' => [
                'BrokerGroupId__c' => '885043016017580032',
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
                'NodifiApplicationExternalID__c' => '5f16935a-62df-471c-b492-01c5d3203c28',
                'NodifiIntroducer__c' => '885043203943370752',
                'NodifiIntroducerGroup__c' => '885043016017580032',
                'NodifiIntroducerName__c' => 'Distinguished Introducer',
                'NodifiIntroducerEmail__c' => 'distinguished.introducer@lmgaf.test',
            ],
        ])->once();
    });

    $owner = User::factory()->create([
        'id' => '885043203943370752',
        'first_name' => 'Distinguished',
        'last_name' => 'Introducer',
        'email' => 'distinguished.introducer@lmgaf.test',
    ]);

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
    ]);

    $application = Application::factory()->create([
        'id' => '885042140821524480',
        'guid' => '5f16935a-62df-471c-b492-01c5d3203c28',
        'owner_user_id' => $owner->id,
    ]);

    $application->forceFill(['group_id' => $group->id])->save();

    Lead::factory()->withoutApplication()->create([
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'application_id' => $application->id,
    ]);
});

it('doesnt push a lead back to NodifiCRM if created by NodifiCRM', function () {
    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldNotHaveBeenCalled();
    });

    Lead::factory()->nodifiCrm()->create([
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
    ]);
});
