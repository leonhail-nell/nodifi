<?php

declare(strict_types=1);

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubFee;

use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use App\ReferralHubs\Http\Controllers\UpdateReferralHubSettingsController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(UpdateReferralHubSettingsController::class, function () {
    beforeEach(function () {
        $this->referralHub = ReferralHub::factory()
            ->closed()
            ->withLoanType(ReferralHubLoanType::ConsumerAsset)
            ->has(ReferralHubFee::factory([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(1_000),
                        maximumNaf: Money::make(5_000),
                        feePaid: Money::make(250)
                    ),
                ],
            ])->consumerAsset()->flatFee(), 'fees')
            ->create();
    });

    it('authenticates the endpoint', function () {
        patchJson(
            uri: route('api.v2.referral-hubs.settings.update', [
                'referralHub' => ReferralHub::factory()->create()->id,
            ]),
        )->assertUnauthorized();
    });

    it('can update the referral hub settings', function () {
        patchJson(
            uri: route('api.v2.referral-hubs.settings.update', [
                'referralHub' => $this->referralHub->id,
            ]),
            data: [
                'available' => true,
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::ConsumerAsset,
                        'feeType' => ReferralHubFeeType::FlatFee,
                        'fees' => [
                            [
                                'minimumNaf' => '900',
                                'maximumNaf' => '4000',
                                'feePaid' => '200',
                            ],
                        ],
                    ],
                ]],
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->available->toBeTrue()
                ->fees->{0}->loanType->toBe(ReferralHubLoanType::ConsumerAsset->value)
                ->fees->{0}->feeType->toBe(ReferralHubFeeType::FlatFee->value)
                ->fees->{0}->fees->{0}->minimumNaf->value->toBe('900.00')
                ->fees->{0}->fees->{0}->feePaid->value->toBe('200.00')
                ->fees->{0}->fees->{0}->maximumNaf->value->toBe('4000.00')
            );

        expect(ReferralFeeData::fromReferralHub($this->referralHub))->toHaveCount(1);
    });

    it('can create a new record if fee for loan type does not exist', function () {
        patchJson(
            uri: route('api.v2.referral-hubs.settings.update', [
                'referralHub' => $this->referralHub->id,
            ]),
            data: [
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::PersonalLoan,
                        'feeType' => ReferralHubFeeType::Percentage,
                        'fees' => [
                            [
                                'amount' => '1000',
                                'maximum' => '2500',
                            ],
                        ],
                    ],
                ]],
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->fees->{1}->loanType->toBe(ReferralHubLoanType::PersonalLoan->value)
                ->fees->{1}->feeType->toBe(ReferralHubFeeType::Percentage->value)
                ->fees->{1}->fees->{0}->amount->toBe(1000)
                ->fees->{1}->fees->{0}->maximum->value->toBe('2500.00')
            );

        expect(ReferralFeeData::fromReferralHub($this->referralHub))->toHaveCount(2);
    });

    it('will require the missing fields if fee type is percentage', function () {
        patchJson(
            uri: route('api.v2.referral-hubs.settings.update', [
                'referralHub' => $this->referralHub->id,
            ]),
            data: [
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::PersonalLoan,
                        'feeType' => ReferralHubFeeType::Percentage,
                        'fees' => [[]],
                    ],
                ]],
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )
            ->assertBadRequest()
            ->assertJsonStructure([
                'status',
                'message',
            ])
            ->assertJsonPath('message.0', 'The rates.0.fees.0.amount field is required.')
            ->assertJsonPath('fields.0', 'rates.0.fees.0.amount');
    });

    it('will require the missing fields if fee type is flat fee', function () {
        patchJson(
            uri: route('api.v2.referral-hubs.settings.update', [
                'referralHub' => $this->referralHub->id,
            ]),
            data: [
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::PersonalLoan,
                        'feeType' => ReferralHubFeeType::FlatFee,
                        'fees' => [[]],
                    ],
                ]],
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )
            ->assertBadRequest()
            ->assertJsonStructure([
                'status',
                'message',
            ])
            ->assertValidationFields(
                'rates.0.fees.0.feePaid',
                'rates.0.fees.0.minimumNaf'
            );
    });

    it('should not update the available field if not given', function () {
        $this->referralHub->update([
            'available' => true,
        ]);

        patchJson(
            uri: route('api.v2.referral-hubs.settings.update', [
                'referralHub' => $this->referralHub->id,
            ]),
            data: [
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::ConsumerAsset,
                        'feeType' => ReferralHubFeeType::FlatFee,
                        'fees' => [
                            [
                                'minimumNaf' => '900',
                                'maximumNaf' => '4000',
                                'feePaid' => '200',
                            ],
                        ],
                    ],
                ]],
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->available->toBeTrue()
            );
    });

    it('will return null if maximum rates are not given', function () {
        patchJson(
            uri: route('api.v2.referral-hubs.settings.update', [
                'referralHub' => $this->referralHub->id,
            ]),
            data: [
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::PersonalLoan,
                        'feeType' => ReferralHubFeeType::Percentage,
                        'fees' => [['amount' => '1000']],
                    ],
                    [
                        'loanType' => ReferralHubLoanType::PersonalLoan,
                        'feeType' => ReferralHubFeeType::FlatFee,
                        'fees' => [
                            [
                                'minimumNaf' => '900',
                                'feePaid' => '200',
                            ],
                        ],
                    ],
                ]],
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->fees->{1}->fees->{0}->maximum->toBeNull()
                ->fees->{2}->fees->{0}->maximumNaf->value->toBeNull()
            );

        expect(ReferralFeeData::fromReferralHub($this->referralHub))->toHaveCount(2);
    });
});
