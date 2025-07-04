<?php

declare(strict_types=1);

use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Form;
use App\NodifiCRM\Data\AttributionData;
use App\NodifiCRM\Jobs\PushAttributionToNodifiCRM;
use Illuminate\Support\Facades\Log;
use Mockery\MockInterface;
use Tests\Concerns\MocksForrest;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksForrest::class, MocksSnowflakes::class)
    ->group('SalesforceNodifiCrm');

beforeEach(function () {
    test()->travelTo('2024-06-26 12:50:00');
    config(['bits.epoch' => test()->now()]);
    $this->withoutDefer();
    $this->withWorker(1)->withSequence(1)->mockSnowflakes();
    Log::spy();
});

it('successfully pushes attribution data to NodifiCRM and filters null values', function () {
    $lead = Lead::factory()->create([
        'form' => Form::afxTickFlick()->value,
        'utm_source' => 'google',
        'utm_campaign' => 'summer-sale',
        'nodifi_crm_reference' => 'test-lead-123',
        'created_at' => '2024-06-26 12:50:00',
    ]);

    $this->mockForrest(function (MockInterface $mock) use ($lead) {
        $mock->shouldReceive('sobjects')->with('Inbound_Attribution_Event__c', [
            'method' => 'POST',
            'body' => [
                'Event_Date__c' => '2024-06-26T12:50:00+00:00',
                'Field_Inputs_Raw_JSON__c' => json_encode($lead->toArray()),
                'Form_Name__c' => 'AFX Tick Flick',
                'Introducer_Account__c' => 'intro-account-456',
                'Introducer_Contact__c' => 'intro-contact-789',
                'Lead__c' => 'test-lead-123',
                'Lead_Source__c' => 'Referral - Asset Finance Exchange',
                'UTM_Campaign__c' => 'summer-sale',
                'UTM_Source__c' => 'google',
            ],
        ])->once()->andReturn([
            'success' => true,
            'id' => 'attribution-event-123',
        ]);
    });

    $attributionData = AttributionData::fromLeadAndIntroducer(
        lead: $lead,
        introducerAccount: 'intro-account-456',
        introducerContact: 'intro-contact-789',
    );

    PushAttributionToNodifiCRM::dispatchSync($attributionData);
});

it('logs error response when attribution push fails', function () {
    $lead = Lead::factory()->create([
        'form' => Form::introducerPortalTickFlick()->value,
        'utm_source' => 'google',
        'utm_campaign' => 'summer-sale',
        'nodifi_crm_reference' => 'test-lead-123',
        'created_at' => '2024-06-26 12:50:00',
    ]);

    Log::shouldReceive('info')->with('Attribution not pushed to NodifiCRM', [
        'response' => [
            'success' => false,
            'errors' => ['Invalid lead reference'],
        ],
        'data' => [
            'Event_Date__c' => '2024-06-26T12:50:00+00:00',
            'Field_Inputs_Raw_JSON__c' => json_encode($lead->toArray()),
            'Form_Name__c' => 'Introducer Portal Tick Flick',
            'Introducer_Account__c' => 'intro-account-456',
            'Introducer_Contact__c' => 'intro-contact-789',
            'Lead__c' => 'test-lead-123',
            'Lead_Source__c' => 'Referral - Private Introducer',
            'UTM_Campaign__c' => 'summer-sale',
            'UTM_Source__c' => 'google',
        ],
    ])->once();

    $this->mockForrest(function (MockInterface $mock) use ($lead) {
        $mock->shouldReceive('sobjects')->with('Inbound_Attribution_Event__c', [
            'method' => 'POST',
            'body' => [
                'Event_Date__c' => '2024-06-26T12:50:00+00:00',
                'Field_Inputs_Raw_JSON__c' => json_encode($lead->toArray()),
                'Form_Name__c' => 'Introducer Portal Tick Flick',
                'Introducer_Account__c' => 'intro-account-456',
                'Introducer_Contact__c' => 'intro-contact-789',
                'Lead__c' => 'test-lead-123',
                'Lead_Source__c' => 'Referral - Private Introducer',
                'UTM_Campaign__c' => 'summer-sale',
                'UTM_Source__c' => 'google',
            ],
        ])->once()->andReturn([
            'success' => false,
            'errors' => ['Invalid lead reference'],
        ]);
    });

    $attributionData = AttributionData::fromLeadAndIntroducer(
        lead: $lead,
        introducerAccount: 'intro-account-456',
        introducerContact: 'intro-contact-789',
    );

    PushAttributionToNodifiCRM::dispatchSync($attributionData);
});
