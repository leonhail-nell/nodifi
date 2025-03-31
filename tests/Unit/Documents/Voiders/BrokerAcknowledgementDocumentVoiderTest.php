<?php

declare(strict_types=1);

namespace Feature\Documents\Voiders;

namespace Tests\Feature\Documents;

use App\Documents\Voiders\BrokerAcknowledgementDocumentVoider;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(BrokerAcknowledgementDocumentVoider::class, function () {
    it('should not void when there is no current broker acknowledgement', function () {
        $application = createApplicationWithBrokerAcknowledgement('Void');

        expect(BrokerAcknowledgementDocumentVoider::forApplication($application)->reasons())->toBeEmpty();
    });

    it('should not void if the observed fields do not differ', function () {
        $application = createApplicationWithBrokerAcknowledgement();

        $person = $application->people->first();
        $person->updateQuietly([
            'marital_status' => 'Widow',
        ]);

        expect(BrokerAcknowledgementDocumentVoider::forApplication($application)->reasons())
            ->toHaveCount(0);
    });

    it('should have a void reason when the selected lender changed', function () {
        $application = createApplicationWithBrokerAcknowledgement();

        $application->loan->updateQuietly([
            'actual_lender_id' => 1,
        ]);

        expect(BrokerAcknowledgementDocumentVoider::forApplication($application)->reasons())
            ->toHaveCount(1)
            ->first()->__toString()->toBe('The `Lender` field is now `Other` but `Plenti` on the document.');
    });

    it('should have a void reason when the business name changed', function () {
        $application = createApplicationWithBrokerAcknowledgement();

        $business = $application->businesses->first();
        $oldBusinessName = $business->business_legal_name;

        $business->updateQuietly([
            'business_legal_name' => 'Terra',
        ]);

        expect(BrokerAcknowledgementDocumentVoider::forApplication($application)->reasons())
            ->toHaveCount(1)
            ->first()->__toString()->toBe('The `Business Name` field is now `Terra` but `'.$oldBusinessName.'` on the document.');
    });

    it('should have a void reasons when the recipient\'s details changed', function () {
        $application = createApplicationWithBrokerAcknowledgement();

        $person = $application->people->first();
        $oldName = $person->first_name;
        $person->updateQuietly([
            'first_name' => 'JamesX',
            'last_name' => 'SmithX',
            'mobile_phone' => '0412345678',
            'email' => 'terra@testmail.com',
        ]);

        expect(BrokerAcknowledgementDocumentVoider::forApplication($application)->reasons())
            ->toHaveCount(4)
            ->first()->__toString()->toBe('The `First name` field is now `JamesX` but `'.$oldName.'` on the document.');
    });
});

function createApplicationWithBrokerAcknowledgement(?string $status = null): Application
{
    $application = Application::factory()->commercialEntity()->create();
    $application->loan->update([
        'actual_lender_id' => 11,
    ]);
    $person = $application->people->first();
    $business = $application->businesses->first();

    $person->brokerAcknowledgements()->create([
        'application_id' => $application->id,
        'first_name' => $person->first_name,
        'last_name' => $person->last_name,
        'email' => $person->email,
        'phone' => $person->mobile_phone,
        'status' => $status ?? 'Current',
        'lender' => 'Plenti',
        'business_name' => $business->business_legal_name,
    ]);

    return $application;
}
