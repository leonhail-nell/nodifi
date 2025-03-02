<?php

declare(strict_types=1);

use App\Console\Commands\EquifaxBillingReport;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\Mail\EquifaxBillingReportMailable;
use App\Mail\SendMail;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Money\Money;
use App\User;
use Illuminate\Mail\Attachment;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Date::setTestNow('2025-02-18');

    Storage::fake();
    Mail::fake();

    config([
        'mail.to.equifax_reporting.billing_to' => ['lmg@test.com'],
        'mail.to.equifax_reporting.billing_cc' => ['lmgcc@test.com'],
    ]);

    $this->user = User::factory()->create([
        'username' => 'garett',
        'first_name' => 'Garett',
        'last_name' => 'Pouros',
        'email' => 'garett.pouros@nodifi.test',
    ]);
});

it('generates equifax csv billing report with default dates', function () {
    EquifaxReport::factory()->createMany([
        [
            'user_id' => $this->user->id,
            'status' => Status::Complete,
            'report_type' => ReportType::Apply,
            'created_at' => '2024-12-30 02:00:00',
        ],
        [
            'id' => '1016497963009171459',
            'user_id' => $this->user->id,
            'created_at' => '2025-01-02 08:00:00',
            'status' => Status::Complete,
            'equifax_id' => '7200-3028-0039',
            'report_type' => ReportType::Apply,
            'price' => Money::make(20),
        ],
        [
            'user_id' => $this->user->id,
            'created_at' => '2024-02-01 11:00:00',
            'status' => Status::Complete,
            'report_type' => ReportType::Apply,
            'created_at' => '2025-02-01 08:00:00',
        ],
    ]);

    $this->artisan('tenants:run "report:equifax-billing-report" --tenants='.tenant()->id);

    $fixture = <<<'EOF'
        credit_check_id,family_id,client_name,username,broker_name,equifax_id,report_type,nodifi_tenant,price,date
        1016497963009171459,,"Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011",garett,"Garett Pouros - garett.pouros@nodifi.test",7200-3028-0039,Apply,"Nodifi Testing Tenant",2000,"2025-01-02 08:00:00"

        EOF;

    Mail::assertSent(EquifaxBillingReportMailable::class, function (EquifaxBillingReportMailable $mail) use ($fixture) {
        return $mail->hasSubject('Equifax Billing Report for January 2025')
            && $mail->hasTo('lmg@test.com')
            && $mail->hasCc('lmgcc@test.com')
            && $mail->hasAttachment(
                Attachment::fromData(fn () => str_replace(["\r"], '', $fixture), 'equifax_lmgaf_20250101_to_20250131.csv')
                    ->withMime('text/csv')
            );
    });
});

it('sends an email with empty document', function () {
    $this->artisan('tenants:run "report:equifax-billing-report" --argument start="2024-02-13" --argument end="2024-02-13" --tenants='.tenant()->id);

    expect(EquifaxReport::all())->toBeEmpty();

    $fixture = <<<'EOF'
        credit_check_id,family_id,client_name,username,broker_name,equifax_id,report_type,nodifi_tenant,price,date

        EOF;

    Mail::assertSent(EquifaxBillingReportMailable::class, function (EquifaxBillingReportMailable $mail) use ($fixture) {
        return $mail->hasSubject('Equifax Billing Report for February 2024')
        && $mail->hasTo('lmg@test.com')
        && $mail->hasCc('lmgcc@test.com')
        && $mail->hasAttachment(
            Attachment::fromData(fn () => str_replace(["\r"], '', $fixture), 'equifax_lmgaf_20240213_to_20240213.csv')
                ->withMime('text/csv')
        );
    });
});

it('runs the report with the given dates', function () {
    EquifaxReport::factory()->create([
        'id' => '1016497963009171459',
        'user_id' => $this->user->id,
        'created_at' => Date::now()->subDays(5),
        'status' => Status::Complete,
        'equifax_id' => '7200-3028-0039',
        'report_type' => ReportType::Apply,
        'price' => Money::make(20),
    ]);

    $fixture = <<<'EOF'
        credit_check_id,family_id,client_name,username,broker_name,equifax_id,report_type,nodifi_tenant,price,date
        1016497963009171459,,"Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011",garett,"Garett Pouros - garett.pouros@nodifi.test",7200-3028-0039,Apply,"Nodifi Testing Tenant",2000,"2025-02-13 00:00:00"

        EOF;

    $this->artisan('tenants:run "report:equifax-billing-report" --argument start=2025-02-13  --argument end=2025-02-13 --tenants='.tenant()->id);

    Mail::assertSent(EquifaxBillingReportMailable::class, function (EquifaxBillingReportMailable $mail) use ($fixture) {
        return $mail->hasSubject('Equifax Billing Report for February 2025')
        && $mail->hasTo('lmg@test.com')
        && $mail->hasCc('lmgcc@test.com')
        && $mail->hasAttachment(
            Attachment::fromData(fn () => str_replace(["\r"], '', $fixture), 'equifax_lmgaf_20250213_to_20250213.csv')
                ->withMime('text/csv')
        );
    });
});

it('will not send an email if empty recipients', function () {
    config([
        'mail.to.equifax_reporting.billing_to' => [''],
        'mail.to.equifax_reporting.billing_cc' => [''],
    ]);

    $this->artisan('tenants:run "report:equifax-billing-report" --tenants='.tenant()->id);

    Mail::assertNotSent(EquifaxBillingReportMailable::class);
});

it('will still send an email if the cc recipients are not defined', function () {
    config([
        'mail.to.equifax_reporting.billing_cc' => [''],
    ]);

    $this->artisan('tenants:run "report:equifax-billing-report" --tenants='.tenant()->id);

    Mail::assertSent(EquifaxBillingReportMailable::class);
});

it('should exclude score seeker from the report', function () {
    EquifaxReport::factory()->createMany([
        [
            'id' => '1016497963009171459',
            'user_id' => $this->user->id,
            'created_at' => Date::now()->subDays(5),
            'status' => Status::Complete,
            'equifax_id' => '7200-3028-0039',
            'report_type' => ReportType::Apply,
            'price' => Money::make(20),
        ],
        [
            'id' => '1016497963009171460',
            'user_id' => $this->user->id,
            'created_at' => Date::now()->subDays(5),
            'status' => Status::Complete,
            'equifax_id' => '9100-3028-0038',
            'report_type' => ReportType::ScoreSeeker,
            'price' => Money::make(20),
        ],
    ]);

    $fixture = <<<'EOF'
        credit_check_id,family_id,client_name,username,broker_name,equifax_id,report_type,nodifi_tenant,price,date
        1016497963009171459,,"Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011",garett,"Garett Pouros - garett.pouros@nodifi.test",7200-3028-0039,Apply,"Nodifi Testing Tenant",2000,"2025-02-13 00:00:00"

        EOF;

    $this->artisan('tenants:run "report:equifax-billing-report" --argument start=2025-02-13  --argument end=2025-02-13 --tenants='.tenant()->id);

    Mail::assertSent(EquifaxBillingReportMailable::class, function (EquifaxBillingReportMailable $mail) use ($fixture) {
        return $mail->hasSubject('Equifax Billing Report for February 2025')
            && $mail->hasTo('lmg@test.com')
            && $mail->hasCc('lmgcc@test.com')
            && $mail->hasAttachment(
                Attachment::fromData(fn () => str_replace(["\r"], '', $fixture), 'equifax_lmgaf_20250213_to_20250213.csv')
                    ->withMime('text/csv')
            );
    });
});

it('sorts record by created date in descending order', function () {
    EquifaxReport::factory()->createMany([
        [
            'id' => '1016497963009171459',
            'user_id' => $this->user->id,
            'created_at' => Date::now()->subDays(5),
            'status' => Status::Complete,
            'equifax_id' => '7200-3028-0039',
            'report_type' => ReportType::Apply,
            'price' => Money::make(20),
        ],
        [
            'id' => '1016497963009171460',
            'user_id' => $this->user->id,
            'created_at' => Date::now()->subDays(3),
            'status' => Status::Complete,
            'equifax_id' => '9100-3028-0038',
            'report_type' => ReportType::CompanyFileCurrent,
            'price' => Money::make(20),
        ],
    ]);

    $fixture = <<<'EOF'
        credit_check_id,family_id,client_name,username,broker_name,equifax_id,report_type,nodifi_tenant,price,date
        1016497963009171460,,"Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011",garett,"Garett Pouros - garett.pouros@nodifi.test",9100-3028-0038,"Company File Current","Nodifi Testing Tenant",2000,"2025-02-15 00:00:00"
        1016497963009171459,,"Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011",garett,"Garett Pouros - garett.pouros@nodifi.test",7200-3028-0039,Apply,"Nodifi Testing Tenant",2000,"2025-02-13 00:00:00"

        EOF;

    $this->artisan('tenants:run "report:equifax-billing-report" --argument start=2025-02-01  --argument end=2025-02-15 --tenants='.tenant()->id);

    Mail::assertSent(EquifaxBillingReportMailable::class, function (EquifaxBillingReportMailable $mail) use ($fixture) {
        return $mail->hasSubject('Equifax Billing Report for February 2025')
        && $mail->hasTo('lmg@test.com')
        && $mail->hasCc('lmgcc@test.com')
        && $mail->hasAttachment(
            Attachment::fromData(fn () => str_replace(["\r"], '', $fixture), 'equifax_lmgaf_20250201_to_20250215.csv')
                ->withMime('text/csv')
        );
    });
});

it('runs the report with start date before the current month', function () {
    EquifaxReport::factory()->createMany([
        [
            'id' => '1016497963009171459',
            'user_id' => $this->user->id,
            'created_at' => '2025-01-18 00:00:00',
            'status' => Status::Complete,
            'equifax_id' => '7200-3028-0039',
            'report_type' => ReportType::Apply,
            'price' => Money::make(20),
        ],
        [
            'user_id' => $this->user->id,
            'created_at' => '2024-12-30 11:00:00',
            'status' => Status::Complete,
            'equifax_id' => '7200-3028-0040',
            'report_type' => ReportType::Apply,
            'price' => Money::make(20),
        ],
        [
            'user_id' => $this->user->id,
            'created_at' => '2025-02-01 11:00:00',
            'status' => Status::Complete,
            'equifax_id' => '8200-3028-0040',
            'report_type' => ReportType::Apply,
            'price' => Money::make(20),
        ],
    ]);

    $fixture = <<<'EOF'
        credit_check_id,family_id,client_name,username,broker_name,equifax_id,report_type,nodifi_tenant,price,date
        1016497963009171459,,"Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011",garett,"Garett Pouros - garett.pouros@nodifi.test",7200-3028-0039,Apply,"Nodifi Testing Tenant",2000,"2025-01-18 00:00:00"

        EOF;

    $this
        ->artisan('tenants:run "report:equifax-billing-report" --argument start=2025-01-18 --tenants='.tenant()->id);

    Mail::assertSent(EquifaxBillingReportMailable::class, function (EquifaxBillingReportMailable $mail) use ($fixture) {
        return $mail->hasSubject('Equifax Billing Report for January 2025')
        && $mail->hasTo('lmg@test.com')
        && $mail->hasCc('lmgcc@test.com')
        && $mail->hasAttachment(
            Attachment::fromData(fn () => str_replace(["\r"], '', $fixture), 'equifax_lmgaf_20250118_to_20250131.csv')
                ->withMime('text/csv')
        );
    });
});

it('will not allow user to enter a date after the current month ', function () {
    $this->artisan('tenants:run "report:equifax-billing-report" --argument start=2025-01-01 --argument end=2025-03-10 --tenants='.tenant()->id);

    Mail::assertNotSent(SendMail::class);
})->throws(
    ValidationException::class,
    'The end field must be a date before or equal to today.',
);

it('exclude records created by developer', function () {
    $developerUser = User::factory()->create([
        'username' => 'developer',
        'email' => 'developer@nodifi.test',
    ]);

    EquifaxReport::factory()->createMany([
        [
            'id' => '1016497963009171459',
            'user_id' => $this->user->id,
            'created_at' => Date::now()->subDays(20),
            'status' => Status::Complete,
            'equifax_id' => '7200-3028-0039',
            'report_type' => ReportType::Apply,
            'price' => Money::make(20),
        ],
        [
            'id' => '1016497963009171460',
            'user_id' => $developerUser->id,
            'created_at' => Date::now()->subDays(3),
            'status' => Status::Complete,
            'equifax_id' => '9100-3028-0038',
            'report_type' => ReportType::CompanyFileCurrent,
            'price' => Money::make(20),
        ],
    ]);

    $fixture = <<<'EOF'
        credit_check_id,family_id,client_name,username,broker_name,equifax_id,report_type,nodifi_tenant,price,date
        1016497963009171459,,"Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011",garett,"Garett Pouros - garett.pouros@nodifi.test",7200-3028-0039,Apply,"Nodifi Testing Tenant",2000,"2025-01-29 00:00:00"

        EOF;

    $this->artisan('tenants:run "report:equifax-billing-report" --tenants='.tenant()->id);

    Mail::assertSent(EquifaxBillingReportMailable::class, function (EquifaxBillingReportMailable $mail) use ($fixture) {
        return $mail->hasSubject('Equifax Billing Report for January 2025')
        && $mail->hasTo('lmg@test.com')
        && $mail->hasCc('lmgcc@test.com')
        && $mail->hasAttachment(
            Attachment::fromData(fn () => str_replace(["\r"], '', $fixture), 'equifax_lmgaf_20250101_to_20250131.csv')
                ->withMime('text/csv')
        );
    });
});

it('will send an email if class throws an error', function () {
    $this->mock(EquifaxBillingReport::class)
        ->shouldReceive('report')
        ->andReturn(InvalidArgumentException::class);

    $this->artisan('tenants:run "report:equifax-billing-report" --tenants='.tenant()->id);

    Mail::assertSent(EquifaxBillingReportMailable::class, function (EquifaxBillingReportMailable $mail) {
        return $mail->hasSubject('Equifax Billing Report for January 2025')
            && $mail->hasTo('lmg@test.com')
            && $mail->hasCc('lmgcc@test.com')
            && ! $mail->hasAttachment('equifax_lmgaf_20250101_to_20250131.csv');
    });
});

it('will send a correct email content', function () {
    Date::setTestNow('2025-03-01');

    $fixture = <<<'EOF'
        credit_check_id,family_id,client_name,username,broker_name,equifax_id,report_type,nodifi_tenant,price,date
        1016497963009171458,,"Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011",garett,"Garett Pouros - garett.pouros@nodifi.test",7200-3028-0039,Apply,"Nodifi Testing Tenant",2000,"2025-02-28 09:00:00"

        EOF;

    EquifaxReport::factory()->create([
        'id' => '1016497963009171458',
        'user_id' => $this->user->id,
        'created_at' => '2025-02-28 09:00:00',
        'status' => Status::Complete,
        'equifax_id' => '7200-3028-0039',
        'report_type' => ReportType::Apply,
        'price' => Money::make(20),
    ]);

    $this->artisan('tenants:run "report:equifax-billing-report" --tenants='.tenant()->id);

    Mail::assertSent(EquifaxBillingReportMailable::class, function (EquifaxBillingReportMailable $mail) use ($fixture) {
        return $mail->hasSubject('Equifax Billing Report for February 2025')
            && $mail->hasTo('lmg@test.com')
            && $mail->hasCc('lmgcc@test.com')
            && $mail->assertSeeInHtml('Please find attached a copy of the Equifax Billing Report for February 2025.')
            && $mail->hasAttachment(
                Attachment::fromData(fn () => str_replace(["\r"], '', $fixture), 'equifax_lmgaf_20250201_to_20250228.csv')
                    ->withMime('text/csv')
            );
    });
});
