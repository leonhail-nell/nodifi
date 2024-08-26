<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Http\Controllers\GetReferralHubsController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetReferralHubsController::class, function () {
    beforeEach(function () {
        $this->actor = $this->resolveActor('user');

        $this->actor->defaultGroup->update([
            'enterprise_id' => 'loanmarket',
        ]);
    });

    it('authenticates the endpoint', function () {
        getJson(route('api.v2.referral-hubs.index'))->assertUnauthorized();
    });

    it('returns open referral hubs by default', function () {
        ReferralHub::factory()
            ->open()
            ->withEnterpriseIds('loanmarket')
            ->createMany(3);

        ReferralHub::factory()
            ->closed()
            ->withEnterpriseIds('loanmarket')
            ->create();

        getJson(
            uri: route('api.v2.referral-hubs.index'),
            headers: $this->authenticateAs($this->actor),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toHaveCount(3)
            );
    });

    it('can filter by loan type', function () {
        ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::CommercialAsset)
            ->withEnterpriseIds('loanmarket')
            ->createMany(3);

        ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::ConsumerAsset)
            ->withEnterpriseIds('loanmarket')
            ->create();

        getJson(
            uri: route('api.v2.referral-hubs.index', ['loan_type' => ReferralHubLoanType::ConsumerAsset]),
            headers: $this->authenticateAs($this->actor),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toHaveCount(1));
    });

    it('can filter by state', function () {
        ReferralHub::factory()
            ->open()
            ->withEnterpriseIds('loanmarket')
            ->createMany(3);

        ReferralHub::factory()
            ->open()
            ->withEnterpriseIds('loanmarket')
            ->create([
                'states' => [AuState::SA],
            ]);

        getJson(
            uri: route('api.v2.referral-hubs.index', [
                'state' => AuState::SA,
            ]),
            headers: $this->authenticateAs($this->actor),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toHaveCount(1));
    });

    it('will return whether the referral hub supports co-pilot applications', function () {
        $this->travelTo('2023-01-02');

        ReferralHub::factory()
            ->open()
            ->withEnterpriseIds('loanmarket')
            ->create([
                'name' => 'Aardvark Co-Pilot',
                'supports_co_pilot' => true,
            ]);

        $this->travelTo('2023-01-01');

        ReferralHub::factory()
            ->open()
            ->withEnterpriseIds('loanmarket')
            ->create([
                'name' => 'Zebra Non Co-Pilot',
                'supports_co_pilot' => false,
            ]);

        getJson(
            uri: route('api.v2.referral-hubs.index'),
            headers: $this->authenticateAs($this->actor),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(2)
                ->and($response->json('data.0'))
                ->supportsCoPilot->toBeTrue()
                ->and($response->json('data.1'))
                ->supportsCoPilot->toBeFalse()
            );
    });

    it('will filter referral hubs in the same strategic partner group as me', function () {
        ReferralHub::factory()
            ->open()
            ->withEnterpriseIds('loanmarket')
            ->createMany(3);

        ReferralHub::factory()
            ->open()
            ->withEnterpriseIds('othermarket')
            ->create();

        $this->resolveActor('user')->defaultGroup->update([
            'enterprise_id' => 'othermarket',
        ]);

        getJson(
            uri: route('api.v2.referral-hubs.index'),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toHaveCount(1));
    });

    it('can filter by referral hubs name', function () {
        ReferralHub::factory(['name' => 'LMG Hub'])
            ->open()
            ->withEnterpriseIds('loanmarket')
            ->create();

        getJson(
            uri: route('api.v2.referral-hubs.index', [
                'name' => 'LMG',
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toHaveCount(1)
                ->{0}->name->toBe('LMG Hub'));
    });

    it('can filter referral hubs by an array of loan types', function () {
        ReferralHub::factory([
            'loan_types' => [
                ReferralHubLoanType::CommercialAsset,
                ReferralHubLoanType::ConsumerAsset,
            ],
        ])
            ->open()
            ->withEnterpriseIds('loanmarket')
            ->createMany(3);

        ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::ConsumerAsset)
            ->withEnterpriseIds('loanmarket')
            ->create();

        getJson(
            uri: route('api.v2.referral-hubs.index', [
                'loan_types' => [
                    ReferralHubLoanType::CommercialAsset->value,
                    ReferralHubLoanType::ConsumerAsset->value,
                ],
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toHaveCount(3));
    });

    it('can filter referral hubs both an array of loan types and one given loan type', function () {
        ReferralHub::factory([
            'loan_types' => [
                ReferralHubLoanType::CommercialAsset,
                ReferralHubLoanType::ConsumerAsset,
                ReferralHubLoanType::PersonalLoan,
            ],
        ])
            ->open()
            ->withEnterpriseIds('loanmarket')
            ->createMany(3);

        ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::ConsumerAsset)
            ->withEnterpriseIds('loanmarket')
            ->create();

        getJson(
            uri: route('api.v2.referral-hubs.index', [
                'loan_types' => [
                    ReferralHubLoanType::ConsumerAsset->value,
                ],
                'loan_type' => ReferralHubLoanType::CommercialAsset->value,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toHaveCount(3));
    });
});
