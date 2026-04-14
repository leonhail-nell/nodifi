<?php

declare(strict_types=1);

use App\DataImport\Actions\ProcessDataImport;
use App\DataImport\Aggregators\Finsure\FinsureMapper;
use App\DataImport\Exports\DataImportTemplateExport;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

function fixturePath(string $name): string
{
    return base_path("tests/Fixtures/DataImport/{$name}");
}

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
    $this->group = Group::factory()->newcrm()->create();
    $this->group->users()->attach($this->actor);
    $this->fixturePath = fixturePath('finsure-sample.csv');

    Excel::store(new DataImportTemplateExport(), 'data-import-template.xlsx', 'local');
});

afterEach(function () {
    Storage::disk('local')->delete(['data-import-template.xlsx', 'finsure-sample-import.xlsx']);
});

describe(FinsureMapper::class, function () {
    it('maps CSV rows to individuals with generated external references', function () {
        $individuals = FinsureMapper::fromCsv($this->fixturePath)->individuals();

        expect($individuals)->toHaveCount(3);
        expect($individuals[0]['external_reference'])->toBe('FINSURE-IND-1');
        expect($individuals[0]['first_name'])->toBe('Nicole');
        expect($individuals[0]['last_name'])->toBe('True');
        expect($individuals[0]['email'])->toBe('nicole@example.com');
        expect($individuals[0]['phone'])->toBe('0422417073');
    });

    it('maps CSV rows to applications with lender slug', function () {
        $applications = FinsureMapper::fromCsv($this->fixturePath)->applications();

        expect($applications)->toHaveCount(3);
        expect($applications[0]['external_reference'])->toBe('FINSURE-1');
        expect($applications[0]['lender'])->toBe('MoneyPlace');
        expect($applications[0]['name'])->toBeNull();
        expect($applications[0]['loan_amount'])->toBe('20990');
        expect($applications[0]['loan_term'])->toBe('84');
    });

    it('always sets status and stage to closed won', function () {
        $applications = FinsureMapper::fromCsv($this->fixturePath)->applications();

        expect($applications[0]['status'])->toBe('Closed - Won');
        expect($applications[0]['stage'])->toBe('Closed Won');
    });

    it('sets closed won even when settlement date is empty', function () {
        $applications = FinsureMapper::fromCsv(fixturePath('finsure-no-settlement.csv'))->applications();

        expect($applications[0]['status'])->toBe('Closed - Won');
        expect($applications[0]['stage'])->toBe('Closed Won');
        expect($applications[0]['settlement_date'])->toBeNull();
    });

    it('returns empty organisations for individual-only data', function () {
        expect(FinsureMapper::fromCsv($this->fixturePath)->organisations())->toBeEmpty();
    });

    it('creates purchases for asset finance deals', function () {
        $purchases = FinsureMapper::fromCsv($this->fixturePath)->purchases();

        expect($purchases)->toHaveCount(2);
        expect($purchases[0]['type'])->toBe('Motor Vehicle');
        expect($purchases[0]['purchase_price'])->toBe('20990');
    });

    it('determines loan type from client_profiles', function () {
        expect(FinsureMapper::fromCsv($this->fixturePath)->applications()[0]['loan_type'])->toBe('Asset Finance');

        $personalMapper = FinsureMapper::fromCsv(fixturePath('finsure-personal-loan.csv'));
        expect($personalMapper->applications()[0]['loan_type'])->toBe('Unsecured');
        expect($personalMapper->purchases())->toBeEmpty();
    });

    it('maps each row as an individual-to-application link with applicant role', function () {
        $links = FinsureMapper::fromCsv($this->fixturePath)->people();

        expect($links)->toHaveCount(3);
        expect($links[0]['application_external_reference'])->toBe('FINSURE-1');
        expect($links[0]['individual_external_reference'])->toBe('Nicole True (FINSURE-IND-1)');
        expect($links[0]['role'])->toBe('Applicant');
    });

    it('uses facility_amount with fallback to total_loan_value', function () {
        $applications = FinsureMapper::fromCsv(fixturePath('finsure-facility-fallback.csv'))->applications();

        expect($applications[0]['loan_amount'])->toBe('45000');
    });

    it('parses client_profiles as marketing tags on individuals', function () {
        $individuals = FinsureMapper::fromCsv($this->fixturePath)->individuals();

        expect($individuals[0]['marketing_tags'])->toBe(['ALL CLIENTS']);
        expect($individuals[1]['marketing_tags'])->toBe(['CONSUMER CAR LOAN']);
        expect($individuals[2]['marketing_tags'])->toBe(['PERSONAL LOAN']);
    });

    it('excludes balloon when type is none', function () {
        expect(FinsureMapper::fromCsv($this->fixturePath)->applications()[0]['balloon_amount'])->toBeNull();
    });

    it('includes balloon when type is dollars', function () {
        $applications = FinsureMapper::fromCsv(fixturePath('finsure-balloon.csv'))->applications();

        expect($applications[0]['balloon_amount'])->toBe('15000');
    });

    it('includes proposed_settlement_date in application data', function () {
        expect(FinsureMapper::fromCsv($this->fixturePath)->applications()[0]['settlement_date'])->toBe('2025-11-24');
    });

    it('deduplicates individuals by first_name, last_name, email, and phone', function () {
        $mapper = FinsureMapper::fromCsv(fixturePath('finsure-dedup.csv'));

        expect($mapper->individuals())->toHaveCount(2);
        expect($mapper->individuals()[0]['first_name'])->toBe('Stewart');
        expect($mapper->individuals()[1]['first_name'])->toBe('Jane');

        expect($mapper->applications())->toHaveCount(3);

        $links = $mapper->people();
        expect($links[0]['individual_external_reference'])->toBe($links[1]['individual_external_reference']);
        expect($links[0]['individual_external_reference'])->not->toBe($links[2]['individual_external_reference']);
        expect($links[0]['application_external_reference'])->not->toBe($links[1]['application_external_reference']);
    });
});

describe(ProcessDataImport::class, function () {
    it('imports individuals from the mapper', function () {
        $result = app(ProcessDataImport::class)->__invoke(
            FinsureMapper::fromCsv($this->fixturePath), $this->actor, $this->group,
        );

        expect($result->individualsCreated)->toBe(3);
        expect($result->hasErrors())->toBeFalse();

        $individual = Individual::where('external_id', 'FINSURE-IND-1')->first();
        expect($individual)->not->toBeNull();
        expect($individual->first_name)->toBe('Nicole');
        expect($individual->last_name)->toBe('True');
        expect($individual->email)->toBe('nicole@example.com');
        expect($individual->owning_user_id)->toBe($this->actor->id);
        expect($individual->owning_broker_group_id)->toBe($this->group->id);
    });

    it('syncs marketing tags on individuals from client_profiles', function () {
        app(ProcessDataImport::class)->__invoke(
            FinsureMapper::fromCsv($this->fixturePath), $this->actor, $this->group,
        );

        $individual = Individual::where('external_id', 'FINSURE-IND-1')->first();
        expect($individual->marketingTags)->toHaveCount(1);
        expect($individual->marketingTags->first()->name)->toBe('ALL CLIENTS');
        expect($individual->marketingTags->first()->owning_broker_group_id)->toBe($this->group->id);
    });

    it('creates applications with loans and resolves lenders', function () {
        $lender = Lender::firstOrCreate(['slug' => 'money-place'], ['name' => 'MoneyPlace']);

        $result = app(ProcessDataImport::class)->__invoke(
            FinsureMapper::fromCsv($this->fixturePath), $this->actor, $this->group,
        );

        expect($result->applicationsCreated)->toBe(3);

        $app = Application::where('source_external_reference', 'FINSURE-1')->first();
        expect($app)->not->toBeNull();
        expect($app->loan->actual_lender_id)->toBe($lender->id);
        expect((float) $app->loan->quoted_naf)->toBe(20990.0);
        expect($app->loan->quoted_term_months)->toBe(84);
    });

    it('links individuals to applications as applicants', function () {
        $result = app(ProcessDataImport::class)->__invoke(
            FinsureMapper::fromCsv($this->fixturePath), $this->actor, $this->group,
        );

        expect($result->peopleLinked)->toBe(3);
        expect(Application::where('source_external_reference', 'FINSURE-1')->first()->people)->toHaveCount(1);
    });

    it('creates purchases for asset finance applications', function () {
        $result = app(ProcessDataImport::class)->__invoke(
            FinsureMapper::fromCsv($this->fixturePath), $this->actor, $this->group,
        );

        expect($result->organisationsCreated)->toBe(0);
        expect($result->purchasesCreated)->toBe(2);
    });

    it('resolves referrers as introducer organisations and links to applications', function () {
        $result = app(ProcessDataImport::class)->__invoke(
            FinsureMapper::fromCsv(fixturePath('finsure-referrer.csv')), $this->actor, $this->group,
        );

        // 2 applicant individuals + 1 referrer individual
        expect($result->individualsCreated)->toBe(3);
        // 1 referrer organisation
        expect($result->organisationsCreated)->toBe(1);

        $org = Organisation::where('owning_broker_group_id', $this->group->id)
            ->where('business_name', 'Adelaide Finance Specialists')
            ->first();
        expect($org)->not->toBeNull();
        expect($org->introducer_group_id)->not->toBeNull();

        $app1 = Application::where('source_external_reference', 'FINSURE-1')->first();
        $app2 = Application::where('source_external_reference', 'FINSURE-2')->first();
        expect($app1->referred_by_id)->not->toBeNull();
        expect($app1->referred_by_id)->toBe($app2->referred_by_id);

        $referrer = User::find($app1->referred_by_id);
        expect($referrer->first_name)->toBe('Sam');
        expect($referrer->last_name)->toBe('Weaver');
    });

    it('provides a summary of the import', function () {
        $result = app(ProcessDataImport::class)->__invoke(
            FinsureMapper::fromCsv($this->fixturePath), $this->actor, $this->group,
        );

        expect($result->summary())->toContain('3 individuals');
        expect($result->summary())->toContain('3 applications');
        expect($result->summary())->toContain('3 people linked');
    });
});

describe('crm:data-import:finsure command', function () {
    it('fails when the file does not exist', function () {
        $this->artisan('crm:data-import:finsure', [
            'file' => '/nonexistent/file.csv',
            'group' => $this->group->id,
        ])->assertFailed();
    });

    it('fails when the group is not found', function () {
        $this->artisan('crm:data-import:finsure', [
            'file' => $this->fixturePath,
            'group' => 999999,
        ])->assertFailed();
    });

    it('previews without saving by default', function () {
        $this->artisan('crm:data-import:finsure', [
            'file' => $this->fixturePath,
            'group' => $this->group->id,
        ])->assertSuccessful();

        expect(Individual::where('external_id', 'FINSURE-IND-1')->exists())->toBeFalse();
        expect(Application::where('source_external_reference', 'FINSURE-1')->exists())->toBeFalse();
    });

    it('imports data when --commit is passed', function () {
        $this->artisan('crm:data-import:finsure', [
            'file' => $this->fixturePath,
            'group' => $this->group->id,
            '--commit' => true,
        ])->assertSuccessful();

        expect(Individual::where('external_id', 'FINSURE-IND-1')->exists())->toBeTrue();
        expect(Individual::where('external_id', 'FINSURE-IND-2')->exists())->toBeTrue();
        expect(Individual::where('external_id', 'FINSURE-IND-3')->exists())->toBeTrue();
        expect(Application::where('source_external_reference', 'FINSURE-1')->exists())->toBeTrue();
    });
});
