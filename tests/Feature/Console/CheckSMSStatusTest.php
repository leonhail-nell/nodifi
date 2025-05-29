<?php

declare(strict_types=1);

use App\Console\Commands\CheckSMSStatus;
use App\Models\Application\Application;
use App\Models\Application\SmsMessage;
use App\SMS\Enums\SmsStatus;
use App\SMS\SaloonRequests\SMSStatusRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CheckSMSStatus::class, function () {
    beforeEach(function () {
        $this->tenantKey = tenant()->getTenantKey();
    });

    it('logs info and does nothing if there are no SMS messages in a sending state', function () {
        $this->artisan('sms:check-status '.$this->tenantKey)
            ->expectsOutput('No pending SMS messages found.')
            ->assertExitCode(0);
    });

    it('checks SMS status for multiple messages on an application', function () {
        Saloon::fake([
            SMSStatusRequest::class => MockResponse::fixture('sms/successful_multiple_sms_status'),
        ]);

        SmsMessage::factory()
            ->for($application = Application::factory()->create())
            ->createMany([
                [
                    'status' => SmsStatus::Sending->value,
                    'external_id' => '021d4910-658a-4d5c-b253-f8ee5c78e252',
                ],
                [
                    'status' => SmsStatus::Sending->value,
                    'external_id' => '021d4910-658a-4d5c-b253-f8ee5c78e253',
                ],
                [
                    'status' => SmsStatus::Sending->value,
                    'external_id' => '021d4910-658a-4d5c-b253-f8ee5c78e254',
                ],
            ]);

        $this->artisan(sprintf('sms:check-status %s %s', $this->tenantKey, $application->id))
            ->expectsOutput('Checking SMS status for specific application: '.$application->id)
            ->assertExitCode(0);

        expect($application->smsMessages)
            ->toHaveCount(3)
            ->get(0)->status->toBe(SmsStatus::Delivered)
            ->get(0)->delivered_on->not->toBeNull()
            ->get(1)->status->toBe(SmsStatus::Delivered)
            ->get(1)->delivered_on->not->toBeNull()
            ->get(2)->status->toBe(SmsStatus::Delivered)
            ->get(2)->delivered_on->not->toBeNull();
    });

    it('updates status for all pending SMS messages regardless of application when no application passed in', function () {
        Saloon::fake([
            SMSStatusRequest::class => MockResponse::fixture('sms/successful_multiple_sms_status'),
        ]);

        SmsMessage::factory()
            ->for(Application::factory()->create())
            ->create([
                'status' => SmsStatus::Sending->value,
                'external_id' => '021d4910-658a-4d5c-b253-f8ee5c78e252',
            ]);

        SmsMessage::factory()
            ->for(Application::factory()->create())
            ->create([
                'status' => SmsStatus::Sending->value,
                'external_id' => '021d4910-658a-4d5c-b253-f8ee5c78e253',
            ]);

        SmsMessage::factory()
            ->for(Application::factory()->create())
            ->create([
                'status' => SmsStatus::Sending->value,
                'external_id' => '021d4910-658a-4d5c-b253-f8ee5c78e254',
            ]);

        $this->artisan('sms:check-status '.$this->tenantKey)
            ->assertExitCode(0);

        expect(SmsMessage::all())
            ->toHaveCount(3)
            ->get(0)->status->toBe(SmsStatus::Delivered)
            ->get(0)->delivered_on->not->toBeNull()
            ->get(1)->status->toBe(SmsStatus::Delivered)
            ->get(1)->delivered_on->not->toBeNull()
            ->get(2)->status->toBe(SmsStatus::Delivered)
            ->get(2)->delivered_on->not->toBeNull();
    });

    it('leaves the status as sending if status returned as still pending from the API', function () {
        Saloon::fake([
            SMSStatusRequest::class => MockResponse::fixture('sms/sending_sms_status'),
        ]);

        SmsMessage::factory()
            ->for(Application::factory()->create())
            ->create([
                'status' => SmsStatus::Sending->value,
                'external_id' => '021d4910-658a-4d5c-b253-f8ee5c78e252',
            ]);

        $this->artisan('sms:check-status '.$this->tenantKey)
            ->assertExitCode(0);

        expect(SmsMessage::all())
            ->get(0)->status->toBe(SmsStatus::Sending)
            ->get(0)->delivered_on->toBeNull();
    });

    it('updates status for a failed status on the message if the API returns a failed status', function () {
        Saloon::fake([
            SMSStatusRequest::class => MockResponse::fixture('sms/failed_sms_status'),
        ]);

        SmsMessage::factory()
            ->for(Application::factory()->create())
            ->create([
                'status' => SmsStatus::Sending->value,
                'external_id' => '021d4910-658a-4d5c-b253-f8ee5c78e252',
            ]);

        $this->artisan('sms:check-status '.$this->tenantKey)
            ->assertExitCode(0);

        expect(SmsMessage::all())
            ->get(0)->status->toBe(SmsStatus::FailedToSend)
            ->get(0)->delivered_on->toBeNull();
    });
});
