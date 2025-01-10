<?php

declare(strict_types=1);

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\Models\Application\ReferralHubFee;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use App\ReferralHubs\Actions\Agreement\CreateInitialReferralHubAgreements;
use App\User;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
        GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
    ]);
});

describe(CreateInitialReferralHubAgreements::class, function () {
    it('exits early when trying to create the default agreements when it already exist', function () {
        $group = Group::factory()->create();
        $group->users()->save(
            User::factory()
                ->active()
                ->referralAgreementExecutor()
                ->create([
                    'default_group_id' => $group->id,
                ])
        );

        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'LMG Asset Finance',
                'automatically_create_default_agreement' => true,
            ]);

        $terms = ReferralHubAgreementTerms::factory()
            ->available()
            ->create();

        $hub->agreements()->create([
            'group_id' => $group->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'created_by_id' => $userId = User::factory()->active()->create()->id,
            'executed_by_id' => $userId,
            'executed_at' => Date::now(),
        ]);

        expect(app(CreateInitialReferralHubAgreements::class)
            ->__invoke($group));

        expect(ReferralHubAgreement::forHubAndGroup($hub, $group)->count())->toBe(1);
    });

    it('will not run the creation if no executors exist on the group', function () {
        $group = Group::factory()->create();
        $group->users()->save(
            User::factory()
                ->active()
                ->create([
                    'default_group_id' => $group->id,
                ])
        );

        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'LMG Asset Finance',
                'automatically_create_default_agreement' => true,
            ]);

        expect(app(CreateInitialReferralHubAgreements::class)
            ->__invoke($group));

        expect(ReferralHubAgreement::forHubAndGroup($hub, $group)->count())->toBe(0);
    });

    it('will not run the creation if the executor who exist on the group does not have a default group', function () {
        $group = Group::factory()->create();
        $group->users()->save(
            User::factory()
                ->active()
                ->create()
        );

        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'LMG Asset Finance',
                'automatically_create_default_agreement' => true,
            ]);

        expect(app(CreateInitialReferralHubAgreements::class)
            ->__invoke($group));

        expect(ReferralHubAgreement::forHubAndGroup($hub, $group)->count())->toBe(0);
    });

    it('creates an agreement for a group and the default hubs', function () {
        $group = Group::factory()->withBrokerDetails()->create();
        $group->users()->save(
            User::factory()
                ->active()
                ->referralAgreementExecutor()
                ->create([
                    'default_group_id' => $group->id,
                ])
        );

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'LMG Asset Finance',
                'automatically_create_default_agreement' => true,
            ]);

        ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'Positive Salary Packaging',
                'automatically_create_default_agreement' => true,
            ]);

        ReferralHub::factory()
            ->open()
            ->createMany(5);

        expect(app(CreateInitialReferralHubAgreements::class)
            ->__invoke($group));

        expect($group->agreements()->count())->toBe(2)
            ->and($group->agreements()->first())
            ->referral_hub_agreement_terms_id->toBe($terms->id);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will only create an agreement for the matched enterprise ids if the group has one set', function () {
        $group = Group::factory()
            ->withBrokerDetails()
            ->create([
                'enterprise_id' => 'loan-market',
            ]);

        $group->users()->save(
            User::factory()
                ->active()
                ->referralAgreementExecutor()
                ->create([
                    'default_group_id' => $group->id,
                ])
        );

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'LMG Asset Finance',
                'automatically_create_default_agreement' => true,
                'enterprise_ids' => [$group->enterprise_id],
            ]);

        ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'Positive Salary Packaging',
                'automatically_create_default_agreement' => true,
            ]);

        ReferralHub::factory()
            ->open()
            ->createMany(5);

        expect(app(CreateInitialReferralHubAgreements::class)
            ->__invoke($group));

        expect($group->agreements()->count())->toBe(1)
            ->and($group->agreements()->first())
            ->referral_hub_id->toEqual($hub->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will not create an agreement for a referral hubs if it is only enterprise accessible', function () {
        $group = Group::factory()
            ->withBrokerDetails()
            ->create();

        $group->users()->save(
            User::factory()
                ->active()
                ->referralAgreementExecutor()
                ->create([
                    'default_group_id' => $group->id,
                ])
        );

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'LMG Asset Finance',
                'automatically_create_default_agreement' => true,
                'only_enterprise_accessible' => true,
                'enterprise_ids' => ['other-enterprise'],
            ]);

        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'Positive Salary Packaging',
                'automatically_create_default_agreement' => true,
            ]);

        ReferralHub::factory()
            ->open()
            ->createMany(5);

        expect(app(CreateInitialReferralHubAgreements::class)
            ->__invoke($group));

        expect($group->agreements()->count())->toBe(1)
            ->and($group->agreements()->first())
            ->referral_hub_id->toEqual($hub->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will only create an enterprise accessible agreement if one exists for that group', function () {
        $group = Group::factory()
            ->withBrokerDetails()
            ->create([
                'enterprise_id' => 'other-enterprise',
            ]);

        $group->users()->save(
            User::factory()
                ->active()
                ->referralAgreementExecutor()
                ->create([
                    'default_group_id' => $group->id,
                ])
        );

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'Random Only Enterprise',
                'only_enterprise_accessible' => true,
                'enterprise_ids' => ['other-enterprise'],
            ]);

        ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'Random Only Enterprise',
                'automatically_create_default_agreement' => true,
                'only_enterprise_accessible' => true,
                'enterprise_ids' => ['incorrect-enterprise'],
            ]);

        ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'Positive Salary Packaging',
                'automatically_create_default_agreement' => true,
            ]);

        ReferralHub::factory()
            ->open()
            ->createMany(5);

        expect(app(CreateInitialReferralHubAgreements::class)
            ->__invoke($group));

        expect($group->agreements()->count())->toBe(1)
            ->and($group->agreements()->first())
            ->referral_hub_id->toEqual($hub->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will also copy the fees to the agreement when they are created', function () {
        $group = Group::factory()->withBrokerDetails()->create();
        $group->users()->save(
            User::factory()
                ->active()
                ->referralAgreementExecutor()
                ->create([
                    'default_group_id' => $group->id,
                ])
        );

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        $lmg = ReferralHub::factory()
            ->has(ReferralHubFee::factory()->commercialAsset()->percentage()->withPercentageFees(), 'fees')
            ->open()
            ->create([
                'name' => 'LMG Asset Finance',
                'automatically_create_default_agreement' => true,
            ]);

        $positive = ReferralHub::factory()
            ->has(ReferralHubFee::factory()->businessFunding()->percentage()->withPercentageFees(), 'fees')
            ->open()
            ->create([
                'name' => 'Positive Salary Packaging',
                'automatically_create_default_agreement' => true,
            ]);

        ReferralHub::factory()
            ->open()
            ->createMany(5);

        expect(app(CreateInitialReferralHubAgreements::class)
            ->__invoke($group));

        expect($group->agreements()->count())->toBe(2)
            ->and($group->agreements()->get())
            ->first()->referral_hub_id->toEqual($lmg->id)
            ->first()->referral_hub_agreement_terms_id->toBe($terms->id)
            ->first()->fees()->first()->loan_type->toBe(ReferralHubLoanType::CommercialAsset)
            ->last()->referral_hub_id->toEqual($positive->id)
            ->last()->referral_hub_agreement_terms_id->toBe($terms->id)
            ->last()->fees()->first()->loan_type->toBe(ReferralHubLoanType::BusinessFunding);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );
});
