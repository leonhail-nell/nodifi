<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubAgreementStatus;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\Models\Application\ReferralHubFee;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use App\ReferralHubs\Http\Controllers\GetReferralHubsController;
use App\User;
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
    it('returns a each status type if an agreement exists with the correct condition', function (array $additionalAttributes, ReferralHubAgreementStatus $status) {
        $user = User::factory()
            ->active()
            ->withDefaultGroup()
            ->create();

        $open = ReferralHub::factory()
            ->open()
            ->create();

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $open->id,
                'group_id' => $user->defaultGroup->id,
                ...$additionalAttributes,
            ]);

        getJson(
            uri: route('api.v2.referral-hubs.index'),
            headers: $this->authenticateAs($user),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(1)
                ->and($response->json('data.0'))
                ->agreementStatus->toBe($status->value)
            );
    })->with([
        'Active Agreement' => [
            [],
            ReferralHubAgreementStatus::AgreementActive,
        ],
        'Pending Agreement' => [
            [
                'executed_at' => null,
                'executed_by_id' => null,
            ],
            ReferralHubAgreementStatus::AgreementPending,
        ],
        'Terminate Agreement' => [
            [
                'terminated_at' => '2023-01-01',
            ],
            ReferralHubAgreementStatus::AgreementTerminated,
        ],
    ]);

    it('returns the fees of an accepted agreement if one exists between the group and hub', function () {
        $user = User::factory()
            ->active()
            ->withDefaultGroup()
            ->create();

        $open = ReferralHub::factory()
            ->open()
            ->has(ReferralHubFee::factory([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        maximumNaf: Money::make(24_000),
                        feePaid: Money::make(220)
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(24_001),
                        maximumNaf: Money::make(49_000),
                        feePaid: Money::make(330)
                    ),
                ],
            ])->flatFee()->commercialAsset(), 'fees')
            ->has(ReferralHubFee::factory([
                'percentage_fees' => [
                    new PercentageFeeData(
                        amount: 2,
                        maximum: Money::make(1_000),
                    ),
                ],
            ])->percentage()->consumerAsset(), 'fees')
            ->create([
                'loan_types' => [
                    'Consumer Asset',
                    'Commercial Asset',
                ],
            ]);

        ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        maximumNaf: Money::make(24_000),
                        feePaid: Money::make(220)
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(24_001),
                        maximumNaf: Money::make(49_000),
                        feePaid: Money::make(330)
                    ),
                ],
            ])->flatFee()->consumerAsset(), 'fees')
            ->has(ReferralHubAgreementFee::factory([
                'percentage_fees' => [
                    new PercentageFeeData(
                        amount: 2,
                        maximum: Money::make(1_000),
                    ),
                ],
            ])->percentage()->commercialAsset(), 'fees')
            ->create([
                'referral_hub_id' => $open->id,
                'group_id' => $user->defaultGroup->id,
            ]);

        getJson(
            uri: route('api.v2.referral-hubs.index'),
            headers: $this->authenticateAs($user),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(1)
                ->and($response->json('data.0'))
                ->fees->{0}->feeType->toBe(ReferralHubFeeType::FlatFee->value)
                ->fees->{0}->loanType->toBe(ReferralHubLoanType::ConsumerAsset->value)
                ->fees->{1}->feeType->toBe(ReferralHubFeeType::Percentage->value)
                ->fees->{1}->loanType->toBe(ReferralHubLoanType::CommercialAsset->value)
            );
    });

    it('returns the fees of an pending agreement if one exists between the group and hub', function () {
        $user = User::factory()
            ->active()
            ->withDefaultGroup()
            ->create();

        $open = ReferralHub::factory()
            ->open()
            ->has(ReferralHubFee::factory([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        maximumNaf: Money::make(24_000),
                        feePaid: Money::make(220)
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(24_001),
                        maximumNaf: Money::make(49_000),
                        feePaid: Money::make(330)
                    ),
                ],
            ])->flatFee()->commercialAsset(), 'fees')
            ->has(ReferralHubFee::factory([
                'percentage_fees' => [
                    new PercentageFeeData(
                        amount: 2,
                        maximum: Money::make(1_000),
                    ),
                ],
            ])->percentage()->consumerAsset(), 'fees')
            ->create([
                'loan_types' => [
                    'Consumer Asset',
                    'Commercial Asset',
                ],
            ]);

        ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        maximumNaf: Money::make(24_000),
                        feePaid: Money::make(220)
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(24_001),
                        maximumNaf: Money::make(49_000),
                        feePaid: Money::make(330)
                    ),
                ],
            ])->flatFee()->consumerAsset(), 'fees')
            ->has(ReferralHubAgreementFee::factory([
                'percentage_fees' => [
                    new PercentageFeeData(
                        amount: 2,
                        maximum: Money::make(1_000),
                    ),
                ],
            ])->percentage()->commercialAsset(), 'fees')
            ->create([
                'executed_at' => null,
                'executed_by_id' => null,
                'referral_hub_id' => $open->id,
                'group_id' => $user->defaultGroup->id,
            ]);

        getJson(
            uri: route('api.v2.referral-hubs.index'),
            headers: $this->authenticateAs($user),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(1)
                ->and($response->json('data.0'))
                ->fees->{0}->feeType->toBe(ReferralHubFeeType::FlatFee->value)
                ->fees->{0}->loanType->toBe(ReferralHubLoanType::ConsumerAsset->value)
                ->fees->{1}->feeType->toBe(ReferralHubFeeType::Percentage->value)
                ->fees->{1}->loanType->toBe(ReferralHubLoanType::CommercialAsset->value)
            );
    });

    it('will return the hubs current fees if the only agreement between the group and hub has been terminated', function () {
        $user = User::factory()
            ->active()
            ->withDefaultGroup()
            ->create();

        $open = ReferralHub::factory()
            ->open()
            ->has(ReferralHubFee::factory([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        maximumNaf: Money::make(24_000),
                        feePaid: Money::make(220)
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(24_001),
                        maximumNaf: Money::make(49_000),
                        feePaid: Money::make(330)
                    ),
                ],
            ])->flatFee()->commercialAsset(), 'fees')
            ->has(ReferralHubFee::factory([
                'percentage_fees' => [
                    new PercentageFeeData(
                        amount: 2,
                        maximum: Money::make(1_000),
                    ),
                ],
            ])->percentage()->consumerAsset(), 'fees')
            ->create([
                'loan_types' => [
                    'Consumer Asset',
                    'Commercial Asset',
                ],
            ]);

        ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        maximumNaf: Money::make(24_000),
                        feePaid: Money::make(220)
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(24_001),
                        maximumNaf: Money::make(49_000),
                        feePaid: Money::make(330)
                    ),
                ],
            ])->flatFee()->consumerAsset(), 'fees')
            ->has(ReferralHubAgreementFee::factory([
                'percentage_fees' => [
                    new PercentageFeeData(
                        amount: 2,
                        maximum: Money::make(1_000),
                    ),
                ],
            ])->percentage()->commercialAsset(), 'fees')
            ->terminated(User::factory()->create())
            ->create([
                'referral_hub_id' => $open->id,
                'group_id' => $user->defaultGroup->id,
            ]);

        getJson(
            uri: route('api.v2.referral-hubs.index'),
            headers: $this->authenticateAs($user),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(1)
                ->and($response->json('data.0'))
                ->fees->{0}->feeType->toBe(ReferralHubFeeType::FlatFee->value)
                ->fees->{0}->loanType->toBe(ReferralHubLoanType::CommercialAsset->value)
                ->fees->{1}->feeType->toBe(ReferralHubFeeType::Percentage->value)
                ->fees->{1}->loanType->toBe(ReferralHubLoanType::ConsumerAsset->value)
            );
    });

    it('will filter the hubs with a co-pilot when the param is provided', function () {
        $user = User::factory()
            ->active()
            ->withDefaultGroup()
            ->create();

        ReferralHub::factory()
            ->open()
            ->createMany(5);

        $coPilot = ReferralHub::factory()
            ->open()
            ->supportsCoPilots()
            ->create();

        getJson(
            uri: route('api.v2.referral-hubs.index', [
                'supports_co_pilot' => 'true',
            ]),
            headers: $this->authenticateAs($user),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(1)
                ->and($response->json('data.0'))
                ->id->toBe($coPilot->id)
                ->supportsCoPilot->toBeTrue()
            );
    });

    it('will filter show all the hubs when the co-pilot param is not provided', function () {
        $user = User::factory()
            ->active()
            ->withDefaultGroup()
            ->create();

        ReferralHub::factory()
            ->open()
            ->createMany(5);

        ReferralHub::factory()
            ->open()
            ->supportsCoPilots()
            ->createMany(5);

        getJson(
            uri: route('api.v2.referral-hubs.index'),
            headers: $this->authenticateAs($user),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(10)
            );
    });
});
