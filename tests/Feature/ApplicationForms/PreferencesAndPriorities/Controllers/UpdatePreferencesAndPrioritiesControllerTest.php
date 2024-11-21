<?php

declare(strict_types=1);

use App\ApplicationForms\PreferencesAndPriorities\Data\Responses\PreferencesAndPrioritiesData;
use App\Enums\ConsumerAsset\CustomerPriority;
use App\Enums\LoanTerm;
use App\Enums\Settlement;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);
});

it('updates preferences and priority data for bid when none previously exist', function () {
    $this->application->owner->userSetting->update([
        'bid' => 1,
    ]);

    patchJson(
        uri: route('api.v2.applications.forms.preferences-and-priorities.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'preferences' => [
                'preferredLoanAmount' => '123456.12',
                'preferredBalloon' => '123.45',
                'personalLoanReason' => PersonalLoanReason::taxDebt()->value,
                'preferredTerm' => LoanTerm::TERM_24_MONTHS->value,
                'preferredSettlement' => Settlement::Days7->value,
                'preferredPayment' => '1500.12',
                'preferredFrequency' => Frequency::weekly()->value,
                'additionalPayments' => true,
                'preferredLender' => 'Happy Lender',
                'lenderReason' => 'It was a bright cold day in April, and the clocks were striking thirteen.',
            ],
            'priorities' => [
                'customerPriorities' => [
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ],
                'otherCustomerPriorities' => 'Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.',
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBe('123456.12')
                ->preferences->preferredBalloon->value->toBe('123.45')
                ->preferences->personalLoanReason->toBe(PersonalLoanReason::taxDebt()->value)
                ->preferences->preferredTerm->toBe(LoanTerm::TERM_24_MONTHS->value)
                ->preferences->preferredSettlement->toBe(Settlement::Days7->value)
                ->preferences->preferredPayment->value->toBe('1500.12')
                ->preferences->preferredFrequency->toBe(Frequency::weekly()->value)
                ->preferences->additionalPayments->toBeTrue()
                ->preferences->preferredLender->toBe('Happy Lender')
                ->preferences->lenderReason->toBe('It was a bright cold day in April, and the clocks were striking thirteen.')
                ->priorities->customerPriorities->toBe([
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ])
                ->priorities->otherCustomerPriorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
        });

    expect(Loan::first()->only([
        'requested_required_loan_amount',
        'requested_balloon',
        'personal_loan_reason',
        'requested_term_months',
        'budgeted_payment_amount',
        'requested_payment_frequency',
    ]))
        ->requested_required_loan_amount->toBe(123456.12)
        ->requested_balloon->toBe(123.45)
        ->personal_loan_reason->toBe(PersonalLoanReason::taxDebt()->value)
        ->requested_term_months->toBe(LoanTerm::TERM_24_MONTHS->value)
        ->budgeted_payment_amount->toBe(1500.12)
        ->requested_payment_frequency->toBe(Frequency::weekly()->value);

    expect(Bid::first()->only([
        'client_additional_payments',
        'client_settlement',
        'client_lender_preference',
        'why_this_lender',
        'customer_priorities',
        'other_priorities',
    ]))
        ->client_additional_payments->toBe(YesNo::Yes->value)
        ->client_settlement->toBe(Settlement::Days7->value)
        ->client_lender_preference->toBe('Happy Lender')
        ->why_this_lender->toBe('It was a bright cold day in April, and the clocks were striking thirteen.')
        ->customer_priorities->toArray()->toBe([
            CustomerPriority::LowestRepayments,
            CustomerPriority::FastSettlement,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::LowEarlyPayoutFees,
        ])
        ->other_priorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
});

it('updates preferences and priority data for cpd when none previously exist', function () {
    patchJson(
        uri: route('api.v2.applications.forms.preferences-and-priorities.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'preferences' => [
                'preferredLoanAmount' => '123456.12',
                'preferredBalloon' => '123.45',
                'personalLoanReason' => PersonalLoanReason::taxDebt()->value,
                'preferredTerm' => LoanTerm::TERM_24_MONTHS->value,
                'preferredSettlement' => Settlement::Days7->value,
                'preferredPayment' => '1500.12',
                'preferredFrequency' => Frequency::weekly()->value,
                'additionalPayments' => true,
                'preferredLender' => 'Happy Lender',
                'lenderReason' => 'It was a bright cold day in April, and the clocks were striking thirteen.',
            ],
            'priorities' => [
                'customerPriorities' => [
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ],
                'otherCustomerPriorities' => 'Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.',
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBe('123456.12')
                ->preferences->preferredBalloon->value->toBe('123.45')
                ->preferences->personalLoanReason->toBe(PersonalLoanReason::taxDebt()->value)
                ->preferences->preferredTerm->toBe(LoanTerm::TERM_24_MONTHS->value)
                ->preferences->preferredSettlement->toBe(Settlement::Days7->value)
                ->preferences->preferredPayment->value->toBe('1500.12')
                ->preferences->preferredFrequency->toBe(Frequency::weekly()->value)
                ->preferences->additionalPayments->toBeTrue()
                ->preferences->preferredLender->toBe('Happy Lender')
                ->preferences->lenderReason->toBe('It was a bright cold day in April, and the clocks were striking thirteen.')
                ->priorities->customerPriorities->toBe([
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ])
                ->priorities->otherCustomerPriorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
        });

    expect(Loan::first()->only([
        'requested_required_loan_amount',
        'requested_balloon',
        'personal_loan_reason',
        'requested_term_months',
        'budgeted_payment_amount',
        'requested_payment_frequency',
    ]))
        ->requested_required_loan_amount->toBe(123456.12)
        ->requested_balloon->toBe(123.45)
        ->personal_loan_reason->toBe(PersonalLoanReason::taxDebt()->value)
        ->requested_term_months->toBe(LoanTerm::TERM_24_MONTHS->value)
        ->budgeted_payment_amount->toBe(1500.12)
        ->requested_payment_frequency->toBe(Frequency::weekly()->value);

    expect(CreditProposalDisclosure::first()->only([
        'client_additional_payments',
        'client_settlement',
        'client_lender_preference',
        'why_this_lender',
        'customer_priorities',
        'other_priorities',
    ]))
        ->client_additional_payments->toBe(YesNo::Yes->value)
        ->client_settlement->toBe(Settlement::Days7->value)
        ->client_lender_preference->toBe('Happy Lender')
        ->why_this_lender->toBe('It was a bright cold day in April, and the clocks were striking thirteen.')
        ->customer_priorities->toArray()->toBe([
            CustomerPriority::LowestRepayments,
            CustomerPriority::FastSettlement,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::LowEarlyPayoutFees,
        ])
        ->other_priorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
});

it('updates existing preferences and priority data for bid', function () {
    $this->application->owner->userSetting->update([
        'bid' => 1,
    ]);

    $this->application->loan()->create();

    $this->application->bid()->create();

    $this->application->loan()->update([
        'requested_required_loan_amount' => 1.11,
        'requested_balloon' => 2.22,
        'personal_loan_reason' => PersonalLoanReason::repairs()->value,
        'requested_term_months' => LoanTerm::TERM_60_MONTHS->value,
        'budgeted_payment_amount' => 3.33,
        'requested_payment_frequency' => Frequency::fortnightly()->value,
    ]);

    $this->application->bid->update([
        'client_settlement' => Settlement::Days14->value,
        'client_additional_payments' => YesNo::No->value,
        'client_lender_preference' => 'Foo bar blah blah',
        'why_this_lender' => 'Extra text',
        'customer_priorities' => collect([
            CustomerPriority::LoanFlexibility,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LowestRepayments,
        ]),
        'other_priorities' => 'Lorem ipsum',
    ]);

    patchJson(
        uri: route('api.v2.applications.forms.preferences-and-priorities.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'preferences' => [
                'preferredLoanAmount' => '123456.12',
                'preferredBalloon' => '123.45',
                'personalLoanReason' => PersonalLoanReason::taxDebt()->value,
                'preferredTerm' => LoanTerm::TERM_24_MONTHS->value,
                'preferredSettlement' => Settlement::Days7->value,
                'preferredPayment' => '1500.12',
                'preferredFrequency' => Frequency::weekly()->value,
                'additionalPayments' => true,
                'preferredLender' => 'Happy Lender',
                'lenderReason' => 'It was a bright cold day in April, and the clocks were striking thirteen.',
            ],
            'priorities' => [
                'customerPriorities' => [
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ],
                'otherCustomerPriorities' => 'Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.',
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBe('123456.12')
                ->preferences->preferredBalloon->value->toBe('123.45')
                ->preferences->personalLoanReason->toBe(PersonalLoanReason::taxDebt()->value)
                ->preferences->preferredTerm->toBe(LoanTerm::TERM_24_MONTHS->value)
                ->preferences->preferredSettlement->toBe(Settlement::Days7->value)
                ->preferences->preferredPayment->value->toBe('1500.12')
                ->preferences->preferredFrequency->toBe(Frequency::weekly()->value)
                ->preferences->additionalPayments->toBeTrue()
                ->preferences->preferredLender->toBe('Happy Lender')
                ->preferences->lenderReason->toBe('It was a bright cold day in April, and the clocks were striking thirteen.')
                ->priorities->customerPriorities->toBe([
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ])
                ->priorities->otherCustomerPriorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
        });

    expect(Loan::first()->only([
        'requested_required_loan_amount',
        'requested_balloon',
        'personal_loan_reason',
        'requested_term_months',
        'budgeted_payment_amount',
        'requested_payment_frequency',
    ]))
        ->requested_required_loan_amount->toBe(123456.12)
        ->requested_balloon->toBe(123.45)
        ->personal_loan_reason->toBe(PersonalLoanReason::taxDebt()->value)
        ->requested_term_months->toBe(LoanTerm::TERM_24_MONTHS->value)
        ->budgeted_payment_amount->toBe(1500.12)
        ->requested_payment_frequency->toBe(Frequency::weekly()->value);

    expect(Bid::first()->only([
        'client_additional_payments',
        'client_settlement',
        'client_lender_preference',
        'why_this_lender',
        'customer_priorities',
        'other_priorities',
    ]))
        ->client_additional_payments->toBe(YesNo::Yes->value)
        ->client_settlement->toBe(Settlement::Days7->value)
        ->client_lender_preference->toBe('Happy Lender')
        ->why_this_lender->toBe('It was a bright cold day in April, and the clocks were striking thirteen.')
        ->customer_priorities->toArray()->toBe([
            CustomerPriority::LowestRepayments,
            CustomerPriority::FastSettlement,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::LowEarlyPayoutFees,
        ])
        ->other_priorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
});

it('updates existing preferences and priority data for cpd', function () {
    $this->application->loan()->create();

    $this->application->creditProposalDisclosure()->create();

    $this->application->loan()->update([
        'requested_required_loan_amount' => 1.11,
        'requested_balloon' => 2.22,
        'personal_loan_reason' => PersonalLoanReason::repairs()->value,
        'requested_term_months' => LoanTerm::TERM_60_MONTHS->value,
        'budgeted_payment_amount' => 3.33,
        'requested_payment_frequency' => Frequency::fortnightly()->value,
    ]);

    $this->application->creditProposalDisclosure->update([
        'client_settlement' => Settlement::Days14->value,
        'client_additional_payments' => YesNo::No->value,
        'client_lender_preference' => 'Foo bar blah blah',
        'why_this_lender' => 'Extra text',
        'customer_priorities' => collect([
            CustomerPriority::LoanFlexibility,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LowestRepayments,
        ]),
        'other_priorities' => 'Lorem ipsum',
    ]);

    patchJson(
        uri: route('api.v2.applications.forms.preferences-and-priorities.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'preferences' => [
                'preferredLoanAmount' => '123456.12',
                'preferredBalloon' => '123.45',
                'personalLoanReason' => PersonalLoanReason::taxDebt()->value,
                'preferredTerm' => LoanTerm::TERM_24_MONTHS->value,
                'preferredSettlement' => Settlement::Days7->value,
                'preferredPayment' => '1500.12',
                'preferredFrequency' => Frequency::weekly()->value,
                'additionalPayments' => true,
                'preferredLender' => 'Happy Lender',
                'lenderReason' => 'It was a bright cold day in April, and the clocks were striking thirteen.',
            ],
            'priorities' => [
                'customerPriorities' => [
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ],
                'otherCustomerPriorities' => 'Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.',
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBe('123456.12')
                ->preferences->preferredBalloon->value->toBe('123.45')
                ->preferences->personalLoanReason->toBe(PersonalLoanReason::taxDebt()->value)
                ->preferences->preferredTerm->toBe(LoanTerm::TERM_24_MONTHS->value)
                ->preferences->preferredSettlement->toBe(Settlement::Days7->value)
                ->preferences->preferredPayment->value->toBe('1500.12')
                ->preferences->preferredFrequency->toBe(Frequency::weekly()->value)
                ->preferences->additionalPayments->toBeTrue()
                ->preferences->preferredLender->toBe('Happy Lender')
                ->preferences->lenderReason->toBe('It was a bright cold day in April, and the clocks were striking thirteen.')
                ->priorities->customerPriorities->toBe([
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ])
                ->priorities->otherCustomerPriorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
        });

    expect(Loan::first()->only([
        'requested_required_loan_amount',
        'requested_balloon',
        'personal_loan_reason',
        'requested_term_months',
        'budgeted_payment_amount',
        'requested_payment_frequency',
    ]))
        ->requested_required_loan_amount->toBe(123456.12)
        ->requested_balloon->toBe(123.45)
        ->personal_loan_reason->toBe(PersonalLoanReason::taxDebt()->value)
        ->requested_term_months->toBe(LoanTerm::TERM_24_MONTHS->value)
        ->budgeted_payment_amount->toBe(1500.12)
        ->requested_payment_frequency->toBe(Frequency::weekly()->value);

    expect(CreditProposalDisclosure::first()->only([
        'client_additional_payments',
        'client_settlement',
        'client_lender_preference',
        'why_this_lender',
        'customer_priorities',
        'other_priorities',
    ]))
        ->client_additional_payments->toBe(YesNo::Yes->value)
        ->client_settlement->toBe(Settlement::Days7->value)
        ->client_lender_preference->toBe('Happy Lender')
        ->why_this_lender->toBe('It was a bright cold day in April, and the clocks were striking thirteen.')
        ->customer_priorities->toArray()->toBe([
            CustomerPriority::LowestRepayments,
            CustomerPriority::FastSettlement,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::LowEarlyPayoutFees,
        ])
        ->other_priorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
});

it('partially updates values for bid', function () {
    $this->application->owner->userSetting->update([
        'bid' => 1,
    ]);

    $this->application->loan()->create();

    $this->application->bid()->create();

    $this->application->loan()->update([
        'requested_required_loan_amount' => 1.11,
        'requested_balloon' => 2.22,
        'personal_loan_reason' => PersonalLoanReason::repairs()->value,
        'requested_term_months' => LoanTerm::TERM_60_MONTHS->value,
        'budgeted_payment_amount' => 3.33,
        'requested_payment_frequency' => Frequency::fortnightly()->value,
    ]);

    $this->application->bid->update([
        'client_settlement' => Settlement::Days14->value,
        'client_additional_payments' => YesNo::No->value,
        'client_lender_preference' => 'Foo bar blah blah',
        'why_this_lender' => 'Extra text',
        'customer_priorities' => collect([
            CustomerPriority::LoanFlexibility,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LowestRepayments,
        ]),
        'other_priorities' => 'Lorem ipsum',
    ]);

    patchJson(
        uri: route('api.v2.applications.forms.preferences-and-priorities.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'priorities' => [
                'customerPriorities' => [
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ],
                'otherCustomerPriorities' => 'Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.',
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBe('1.11')
                ->preferences->preferredBalloon->value->toBe('2.22')
                ->preferences->personalLoanReason->toBe(PersonalLoanReason::repairs()->value)
                ->preferences->preferredSettlement->toBe(Settlement::Days14->value)
                ->preferences->preferredPayment->value->toBe('3.33')
                ->preferences->preferredFrequency->toBe(Frequency::fortnightly()->value)
                ->preferences->additionalPayments->toBeFalse()
                ->preferences->preferredLender->toBe('Foo bar blah blah')
                ->preferences->lenderReason->toBe('Extra text')
                ->priorities->customerPriorities->toBe([
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ])
                ->priorities->otherCustomerPriorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
        });

    expect(Loan::first()->only([
        'requested_required_loan_amount',
        'requested_balloon',
        'personal_loan_reason',
        'requested_term_months',
        'budgeted_payment_amount',
        'requested_payment_frequency',
    ]))
        ->requested_required_loan_amount->toBe(1.11)
        ->requested_balloon->toBe(2.22)
        ->personal_loan_reason->toBe(PersonalLoanReason::repairs()->value)
        ->budgeted_payment_amount->toBe(3.33)
        ->requested_payment_frequency->toBe(Frequency::fortnightly()->value);

    expect(Bid::first()->only([
        'client_additional_payments',
        'client_settlement',
        'client_lender_preference',
        'why_this_lender',
        'customer_priorities',
        'other_priorities',
    ]))
        ->client_additional_payments->toBe(YesNo::No->value)
        ->client_settlement->toBe(Settlement::Days14->value)
        ->client_lender_preference->toBe('Foo bar blah blah')
        ->why_this_lender->toBe('Extra text')
        ->customer_priorities->toArray()->toBe([
            CustomerPriority::LowestRepayments,
            CustomerPriority::FastSettlement,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::LowEarlyPayoutFees,
        ])
        ->other_priorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
});

it('partially updates values for cpd', function () {
    $this->application->loan()->create();

    $this->application->creditProposalDisclosure()->create();

    $this->application->loan()->update([
        'requested_required_loan_amount' => 1.11,
        'requested_balloon' => 2.22,
        'personal_loan_reason' => PersonalLoanReason::repairs()->value,
        'requested_term_months' => LoanTerm::TERM_60_MONTHS->value,
        'budgeted_payment_amount' => 3.33,
        'requested_payment_frequency' => Frequency::fortnightly()->value,
    ]);

    $this->application->creditProposalDisclosure->update([
        'client_settlement' => Settlement::Days14->value,
        'client_additional_payments' => YesNo::No->value,
        'client_lender_preference' => 'Foo bar blah blah',
        'why_this_lender' => 'Extra text',
        'customer_priorities' => collect([
            CustomerPriority::LoanFlexibility,
            CustomerPriority::FastSettlement,
            CustomerPriority::LowEarlyPayoutFees,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LowestRepayments,
        ]),
        'other_priorities' => 'Lorem ipsum',
    ]);

    patchJson(
        uri: route('api.v2.applications.forms.preferences-and-priorities.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'priorities' => [
                'customerPriorities' => [
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ],
                'otherCustomerPriorities' => 'Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.',
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBe('1.11')
                ->preferences->preferredBalloon->value->toBe('2.22')
                ->preferences->personalLoanReason->toBe(PersonalLoanReason::repairs()->value)
                ->preferences->preferredSettlement->toBe(Settlement::Days14->value)
                ->preferences->preferredPayment->value->toBe('3.33')
                ->preferences->preferredFrequency->toBe(Frequency::fortnightly()->value)
                ->preferences->additionalPayments->toBeFalse()
                ->preferences->preferredLender->toBe('Foo bar blah blah')
                ->preferences->lenderReason->toBe('Extra text')
                ->priorities->customerPriorities->toBe([
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ])
                ->priorities->otherCustomerPriorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
        });

    expect(Loan::first()->only([
        'requested_required_loan_amount',
        'requested_balloon',
        'personal_loan_reason',
        'requested_term_months',
        'budgeted_payment_amount',
        'requested_payment_frequency',
    ]))
        ->requested_required_loan_amount->toBe(1.11)
        ->requested_balloon->toBe(2.22)
        ->personal_loan_reason->toBe(PersonalLoanReason::repairs()->value)
        ->budgeted_payment_amount->toBe(3.33)
        ->requested_payment_frequency->toBe(Frequency::fortnightly()->value);

    expect(CreditProposalDisclosure::first()->only([
        'client_additional_payments',
        'client_settlement',
        'client_lender_preference',
        'why_this_lender',
        'customer_priorities',
        'other_priorities',
    ]))
        ->client_additional_payments->toBe(YesNo::No->value)
        ->client_settlement->toBe(Settlement::Days14->value)
        ->client_lender_preference->toBe('Foo bar blah blah')
        ->why_this_lender->toBe('Extra text')
        ->customer_priorities->toArray()->toBe([
            CustomerPriority::LowestRepayments,
            CustomerPriority::FastSettlement,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::LowEarlyPayoutFees,
        ])
        ->other_priorities->toBe('Left Munich at 8:35 p.m., on 1st May, arriving at Vienna early next morning; should have arrived at 6:46, but train was an hour late.');
});

it('sets everything to null for bid', function () {
    $this->application->owner->userSetting->update([
        'bid' => 1,
    ]);

    patchJson(
        uri: route('api.v2.applications.forms.preferences-and-priorities.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'preferences' => [
                'preferredLoanAmount' => null,
                'preferredBalloon' => null,
                'personalLoanReason' => null,
                'preferredSettlement' => null,
                'preferredPayment' => null,
                'preferredFrequency' => null,
                'additionalPayments' => null,
                'preferredLender' => null,
                'lenderReason' => null,
            ],
            'priorities' => [
                'customerPriorities' => null,
                'otherCustomerPriorities' => null,
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBeNull()
                ->preferences->preferredBalloon->value->toBeNull()
                ->preferences->personalLoanReason->toBeNull()
                ->preferences->preferredSettlement->toBeNull()
                ->preferences->preferredPayment->value->toBeNull()
                ->preferences->preferredFrequency->toBeNull()
                ->preferences->additionalPayments->toBeNull()
                ->preferences->preferredLender->toBe('')
                ->preferences->lenderReason->toBe('')
                ->priorities->customerPriorities->toBe([])
                ->priorities->otherCustomerPriorities->toBe('');
        });

    expect(Loan::first()->only([
        'requested_required_loan_amount',
        'requested_balloon',
        'personal_loan_reason',
        'requested_term_months',
        'budgeted_payment_amount',
        'requested_payment_frequency',
    ]))
        ->requested_required_loan_amount->toBeNull()
        ->requested_balloon->toBeNull()
        ->personal_loan_reason->toBeNull()
        ->budgeted_payment_amount->toBeNull()
        ->requested_payment_frequency->toBeNull();

    expect(Bid::first()->only([
        'client_additional_payments',
        'client_settlement',
        'client_lender_preference',
        'why_this_lender',
        'customer_priorities',
        'other_priorities',
    ]))
        ->client_additional_payments->toBeNull()
        ->client_settlement->toBeNull()
        ->client_lender_preference->toBe('')
        ->why_this_lender->toBe('')
        ->customer_priorities->toArray()->toBe([])
        ->other_priorities->toBe('');
});

it('sets everything to null for cpd', function () {
    patchJson(
        uri: route('api.v2.applications.forms.preferences-and-priorities.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'preferences' => [
                'preferredLoanAmount' => null,
                'preferredBalloon' => null,
                'personalLoanReason' => null,
                'preferredSettlement' => null,
                'preferredPayment' => null,
                'preferredFrequency' => null,
                'additionalPayments' => null,
                'preferredLender' => null,
                'lenderReason' => null,
            ],
            'priorities' => [
                'customerPriorities' => null,
                'otherCustomerPriorities' => null,
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBeNull()
                ->preferences->preferredBalloon->value->toBeNull()
                ->preferences->personalLoanReason->toBeNull()
                ->preferences->preferredSettlement->toBeNull()
                ->preferences->preferredPayment->value->toBeNull()
                ->preferences->preferredFrequency->toBeNull()
                ->preferences->additionalPayments->toBeNull()
                ->preferences->preferredLender->toBe('')
                ->preferences->lenderReason->toBe('')
                ->priorities->customerPriorities->toBe([])
                ->priorities->otherCustomerPriorities->toBe('');
        });

    expect(Loan::first()->only([
        'requested_required_loan_amount',
        'requested_balloon',
        'personal_loan_reason',
        'requested_term_months',
        'budgeted_payment_amount',
        'requested_payment_frequency',
    ]))
        ->requested_required_loan_amount->toBeNull()
        ->requested_balloon->toBeNull()
        ->personal_loan_reason->toBeNull()
        ->budgeted_payment_amount->toBeNull()
        ->requested_payment_frequency->toBeNull();

    expect(CreditProposalDisclosure::first()->only([
        'client_additional_payments',
        'client_settlement',
        'client_lender_preference',
        'why_this_lender',
        'customer_priorities',
        'other_priorities',
    ]))
        ->client_additional_payments->toBeNull()
        ->client_settlement->toBeNull()
        ->client_lender_preference->toBe('')
        ->why_this_lender->toBe('')
        ->customer_priorities->toArray()->toBe([])
        ->other_priorities->toBe('');
});

it('validates the fields for bid', function () {
    patchJson(
        uri: route('api.v2.applications.forms.preferences-and-priorities.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'preferences' => [
                'preferredLoanAmount' => 'foo',
                'preferredBalloon' => 'bar',
                'personalLoanReason' => 'baz',
                'preferredSettlement' => 'lorem',
                'preferredPayment' => 'ipsum',
                'preferredFrequency' => Frequency::halfYearly()->value,
                'additionalPayments' => 'one hundred',
                'preferredLender' => 'kjasdhflakjshdflkaqshdfljhasldkjfhaslkjdhfalkjdsfhalskjdfhalskjhdfklajshdflkashdf;ahfohfjkldshjalksjdhfalkshjdflkasjhdflkjahsdflkjhaslkdfhlkasjhdflhdsflakjlsdfhjglksjdhfglksdhfglskdjhfglksdhfglksdjhgfksdljfglsdkjfghlsdkfjhglsdkjfhglsdkjhfglskjdfgasdfasdffds',
                'lenderReason' => '',
            ],
            'priorities' => [
                'customerPriorities' => [
                    'not an enum',
                ],
                'otherCustomerPriorities' => '',
            ],
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'preferences.preferredLoanAmount',
            'preferences.preferredBalloon',
            'preferences.personalLoanReason',
            'preferences.preferredSettlement',
            'preferences.preferredPayment',
            'preferences.preferredFrequency',
            'preferences.additionalPayments',
            'preferences.preferredLender',
            'priorities.customerPriorities.0',
        );
});

it('explodes when a loan is not on the application', function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    patchJson(
        uri: route('api.v2.applications.forms.preferences-and-priorities.update', [
            'application' => $this->application->guid,
        ]),
        data: []
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'application'
        );
});

it('preferredTerm should accept string', function () {
    patchJson(
        uri: route('api.v2.applications.forms.preferences-and-priorities.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'preferences' => [
                'preferredTerm' => (string) LoanTerm::TERM_24_MONTHS->value,
            ],
        ]
    )
        ->assertOk();
});
