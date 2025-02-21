<?php

declare(strict_types=1);

use App\Console\Commands\GenerateLevinAgreements;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\Models\Application\ReferralHubAgreementTerms;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use App\User;
use Illuminate\Support\Facades\DB;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Saloon;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(
    TenantedTestCase::class,
)->group('Levin', 'ReferralHubAgreements');

describe(GenerateLevinAgreements::class, function () {
    beforeEach(function (): void {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
        ]);

        ReferralHubAgreementTerms::factory()->create([
            'referral_hub_id' => null,
        ]);
    });

    afterEach(function (): void {
        DB::statement('DROP TABLE IF EXISTS tmp_afx_fees_levin');
        ReferralHub::all()->each->delete();
    });

    it('will fail if no tenant provided with the command call', function (): void {
        withoutExceptionHandling();

        $this->artisan('generate-levin-agreements');
    })->throws(RuntimeException::class, 'Not enough arguments (missing: "tenant").');

    it('will fail the if invalid tenant provided', function (): void {
        withoutExceptionHandling();

        $this->artisan('generate-levin-agreements invalid');
    })->throws(Error::class, 'Call to a member function run() on null');

    it('will fail the command if it cannot find the tmp_database in the tenant', function (): void {
        withoutExceptionHandling();

        $key = tenant()->getTenantKey();
        $this->artisan('generate-levin-agreements '.$key);
    })->throws(RuntimeException::class, 'No Levin export data found in tenant database.');

    it('will fail the command if referral hub can not be found.', function (): void {
        withoutExceptionHandling();
        createTmpTable();

        $key = tenant()->getTenantKey();
        $this->artisan('generate-levin-agreements '.$key);
    })->throws(RuntimeException::class, 'Referral hub not found.');

    it('will fail the command if referral hub has no group app manager.', function (): void {
        withoutExceptionHandling();
        createTmpTable();

        ReferralHub::factory()
            ->supportsCoPilots()
            ->create([
                'trigger_assister_submission' => true,
            ]);

        $key = tenant()->getTenantKey();
        $this->artisan('generate-levin-agreements '.$key);
    })->throws(RuntimeException::class, 'Hub requires at least one group app manager.');

    it('can be scoped to just one group.', function (): void {
        createTmpTable();

        DB::table('tmp_afx_fees_levin')->insert([
            [
                'group_id' => ($group = Group::factory()
                    ->withBrokerDetails()
                    ->withReferralAgreementExecutor()
                    ->create([
                        'name' => 'Solo Group',
                    ]))
                    ->id,
                'name' => 'Solo Group',
                'tnf_split' => '25',
                'copilot_split' => '50',
            ],
        ]);

        $hub = ReferralHub::factory()
            ->supportsCoPilots()
            ->create([
                'trigger_assister_submission' => true,
                'loan_types' => [
                    ReferralHubLoanType::CommercialAssetCopilot,
                    ReferralHubLoanType::CommercialAsset,
                ],
            ]);

        User::factory()
            ->hasAttached($hub->group)
            ->groupAppManager()
            ->create([
                'default_group_id' => $hub->group->id,
            ]);

        $key = tenant()->getTenantKey();
        $this->artisan(sprintf('generate-levin-agreements %s --groupId=%s', $key, $group->id));

        expect(ReferralHubAgreement::forHubAndGroup($hub, $group)->count())
            ->toBe(1);

        expect(ReferralHubAgreement::where('referral_hub_id', $hub->id)->first()->fees)
            ->toHaveCount(2)
            ->first()->loan_type->toBe(ReferralHubLoanType::CommercialAssetCopilot)
            ->first()->percentage_fees->toArray()->toBe([
                [
                    'amount' => 50.0,
                    'maximum' => null,
                ],
            ])
            ->last()->loan_type->toBe(ReferralHubLoanType::CommercialAsset)
            ->last()->percentage_fees->toArray()->toBe([
                [
                    'amount' => 25.0,
                    'maximum' => null,
                ],
            ]);
    });

    it('will run through the command successfully.', function (): void {
        createTmpTable();

        $hub = ReferralHub::factory()
            ->supportsCoPilots()
            ->create([
                'trigger_assister_submission' => true,
            ]);

        User::factory()
            ->hasAttached($hub->group)
            ->groupAppManager()
            ->create([
                'default_group_id' => $hub->group->id,
            ]);

        $key = tenant()->getTenantKey();
        $this->artisan('generate-levin-agreements '.$key);

        expect(ReferralHubAgreement::where('referral_hub_id', $hub->id)->count())
            ->toBe(2);
    });

    it('will not create multiple records if same groups looped through.', function (): void {
        createTmpTable();

        $hub = ReferralHub::factory()
            ->supportsCoPilots()
            ->create([
                'trigger_assister_submission' => true,
            ]);

        User::factory()
            ->hasAttached($hub->group)
            ->groupAppManager()
            ->create([
                'default_group_id' => $hub->group->id,
            ]);

        $key = tenant()->getTenantKey();
        $this->artisan('generate-levin-agreements '.$key);

        $this->artisan('generate-levin-agreements '.$key);

        expect(ReferralHubAgreement::where('referral_hub_id', $hub->id)->count())
            ->toBe(2);
    });

    it('will terminate an existing agreement if not matching the new implementation.', function (): void {
        createTmpTable();

        DB::table('tmp_afx_fees_levin')->insert([
            [
                'group_id' => ($group = Group::factory()
                    ->withBrokerDetails()
                    ->withReferralAgreementExecutor()
                    ->create())
                    ->id,
                'name' => 'Super Group',
                'tnf_split' => '10',
                'copilot_split' => '10',
            ],
        ]);

        $hub = ReferralHub::factory()
            ->supportsCoPilots()
            ->create([
                'trigger_assister_submission' => true,
            ]);

        User::factory()
            ->hasAttached($hub->group)
            ->groupAppManager()
            ->create([
                'default_group_id' => $hub->group->id,
            ]);

        $existingAgreement = ReferralHubAgreement::factory()
            ->has(
                ReferralHubAgreementFee::factory()->commercialAsset()->flatFee(),
                'fees'
            )
            ->create([
                'referral_hub_id' => $hub->id,
                'group_id' => $group->id,
            ]);

        $key = tenant()->getTenantKey();
        $this->artisan('generate-levin-agreements '.$key);

        expect(ReferralHubAgreement::forHubAndGroup($hub, $group)->count())
            ->toBe(2);

        expect($existingAgreement->fresh()->isTerminated())->toBeTrue();
    });
});

function createTmpTable(): void
{
    DB::statement('
        CREATE TABLE tmp_afx_fees_levin (
            group_id TEXT,
            name TEXT,
            tnf_split TEXT,
            copilot_split TEXT
        )
    ');

    DB::table('tmp_afx_fees_levin')->insert([
        [
            'group_id' => Group::factory()
                ->withBrokerDetails()
                ->withReferralAgreementExecutor()
                ->create([
                    'name' => 'Example Group',
                ])
                ->id,
            'name' => 'Example Group',
            'tnf_split' => '10',
            'copilot_split' => '10',
        ],
        [
            'group_id' => 'invalid',
            'name' => Group::factory()
                ->withBrokerDetails()
                ->withReferralAgreementExecutor()
                ->create()
                ->name,
            'tnf_split' => '20',
            'copilot_split' => '20',
        ],
    ]);
}
