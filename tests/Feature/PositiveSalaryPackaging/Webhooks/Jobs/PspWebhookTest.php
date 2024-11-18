<?php

declare(strict_types=1);

namespace Tests\Feature\Leads;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\PositiveSalaryPackaging\Webhooks\Jobs\PspWebhook;
use App\User;
use Spatie\WebhookClient\Models\WebhookCall;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(PspWebhook::class, function () {
    it('processes a valid psp webhook', function (callable $status, callable $stage) {
        config()->set('webhook-client.configs.3.signing_secret', 'thisisasecret');

        $owner = User::factory()->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'email' => 'distinguished.introducer@ultimo.finance',
        ]);

        $group = Group::factory()->mycrm()->create([
            'id' => '885043016017580032',
        ]);

        $application = Application::factory()
            ->create([
                'id' => '885042140821524480',
                'owner_user_id' => $owner->id,
                'group_id' => $group->id,
            ]);

        Lead::factory()->withoutApplication()->create([
            'finance_for_business_purposes' => 'No',
            'person_1_email' => 'lorenza.ruecker@example.net',
            'person_1_first_name' => 'Lorenza',
            'person_1_last_name' => 'Ruecker',
            'person_1_mobile' => '0400000000',
            'purchase_1_purchase_price' => 32000,
            'application_id' => $application->id,
        ]);

        $data = [
            'applicationGuid' => $application->guid,
            'status' => $status(),
            'stage' => $stage(),
        ];
        $secret = hash_hmac('sha256', '', 'thisisasecret');

        $this
            ->post(route('webhook-client-applications.psp'), $data, ['Signature' => $secret])
            ->assertSuccessful();

        expect(WebhookCall::count())
            ->toEqual(1)

            ->and($application->refresh())
            ->status->toEqual($status())
            ->stage->toEqual($stage());
    })->with([
        'Closed Won' => [
            'status' => fn () => ApplicationStatus::closedWon(),
            'stage' => fn () => ApplicationStage::closedWon(),
        ],
        'Closed Lost' => [
            'status' => fn () => ApplicationStatus::closedLost(),
            'stage' => fn () => ApplicationStage::closedLost(),
        ],
        'Approved' => [
            'status' => fn () => ApplicationStatus::approved(),
            'stage' => fn () => ApplicationStage::approvedWithConditions(),
        ],
        'Review' => [
            'status' => fn () => ApplicationStatus::review(),
            'stage' => fn () => ApplicationStage::appDocsReceivedNotChecked(),
        ],
        'Draft' => [
            'status' => fn () => ApplicationStatus::draft(),
            'stage' => fn () => ApplicationStage::active(),
        ],
    ]);

    it('does not store an invalid webhook job', function () {
        config()->set('webhook-client.configs.3.signing_secret', 'thisisasecret');

        $owner = User::factory()->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'email' => 'distinguished.introducer@ultimo.finance',
        ]);

        $group = Group::factory()->mycrm()->create([
            'id' => '885043016017580032',
        ]);

        $application = Application::factory()
            ->create([
                'id' => '885042140821524480',
                'owner_user_id' => $owner->id,
                'group_id' => $group->id,
            ]);

        Lead::factory()->withoutApplication()->create([
            'finance_for_business_purposes' => 'No',
            'person_1_email' => 'lorenza.ruecker@example.net',
            'person_1_first_name' => 'Lorenza',
            'person_1_last_name' => 'Ruecker',
            'person_1_mobile' => '0400000000',
            'purchase_1_purchase_price' => 32000,
            'application_id' => $application->id,
        ]);

        $data = [
            'applicationGuid' => $application->guid,
            'status' => 'Wrong Thing',
            'stage' => 'Invalid Stage',
        ];
        $secret = hash_hmac('sha256', '', 'thisisasecret');

        $this
            ->post(route('webhook-client-applications.psp'), $data, ['Signature' => $secret])
            ->assertBadRequest()
            ->assertValidationFields('status', 'stage');

        expect(WebhookCall::count())->toEqual(0);
    });

    it('also does not store an invalid webhook job with invalid application guid', function () {
        config()->set('webhook-client.configs.3.signing_secret', 'thisisasecret');
        $data = [
            'applicationGuid' => 'invalid-guid',
            'status' => ApplicationStatus::draft(),
            'stage' => ApplicationStage::active(),
        ];
        $secret = hash_hmac('sha256', '', 'thisisasecret');

        $this
            ->post(route('webhook-client-applications.psp'), $data, ['Signature' => $secret])
            ->assertBadRequest()
            ->assertValidationFields('applicationGuid');

        expect(WebhookCall::count())->toEqual(0);
    });
});
