<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Loan;
use App\Nodifi\Enum\Kinds\Loan as LoanEnum;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Loan::class, function (Faker $faker) {
    return [
        'lead_purpose'                     => 'Car Loan',
        'loan_type'                        => 'Asset Finance',
        'requested_required_loan_amount'   => $faker->randomFloat(2, 30000, 35000),
        'client_ideal_repayment'           => $faker->randomFloat(),
        'requested_payment_frequency'      => 'Weekly',
        'quoted_lender_selected'           => $faker->word,
        'quoted_term_months'               => $faker->randomElement(config('values.preferred_loan_terms')),
        'requested_term_months'            => $faker->randomElement(config('values.preferred_loan_terms')),
        'quoted_monthly_payments'          => $faker->randomFloat(),
        'quoted_payment_terms'             => $faker->randomElement(config('values.payment_terms')),
        'requested_payment_terms'          => $faker->randomElement(config('values.payment_terms')),
        'quoted_naf'                       => $faker->randomFloat(),
        'quoted_balloon'                   => $faker->randomFloat(),
        'requested_balloon'                => $faker->randomFloat(),
        'quoted_base_rate'                 => $faker->randomFloat(),
        'quoted_customer_rate'             => $faker->randomFloat(),
        'quoted_broker_commission_inc_gst' => $faker->randomFloat(),
        'quoted_bank_fees'                 => $faker->randomFloat(),
        'quoted_broker_fee'                => $faker->randomFloat(),
        'quoted_account_fee'               => $faker->randomFloat(),
        'submission_comments'              => $faker->sentence(),
        'sale_type'                        => $faker->randomElement(config('values.sale_types')),
        'sum_purchase_price'               => $faker->randomFloat(),
        'bank_bsb_number'                  => $faker->word,
        'bank_account_name'                => $faker->word,
        'bank_account_number'              => $faker->word,
        'personal_loan_reason'             => $faker->randomElement(config('values.person_loan_reasons')),
        'requested_broker_fee'             => $faker->randomFloat(),
        'requested_writing_rate'           => $faker->randomFloat(2, 0, 99),
        'customer_discount_rate'           => $faker->randomFloat(2, 0, 99),
        'quoted_results'                   => $faker->text,
        'budgeted_payment_amount'          => $faker->randomFloat(),
        'finance_for_business_purposes'    => $faker->randomElement(config('values.boolean')),
        'actual_payment_frequency'         => $faker->randomElement(config('values.limited_frequencies')),
        'actual_payment_terms'             => $faker->randomElement(config('values.payment_terms')),
        'selected_lender_quote_algorithm_slug'    => 'nod-asset-angle',
    ];
});

$factory->state(Loan::class, 'consumer-individual', fn () => [
    'kind_id' => LoanEnum::individual()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => 'Asset Finance',
    'requested_payment_frequency' => 'Monthly',
    'quoted_lender_selected' => 'First Mac',
    'quoted_term_months' => 36,
    'requested_term_months' => 36,
    'quoted_payment_terms' => 'In Arrears',
    'quoted_balloon' => 1,
    'submission_comments' => 'Factory consumer application',
    'sale_type' => 'Dealer',
    'bank_bsb_number' => 123456,
    'bank_account_name' => 'FactoryBank',
    'bank_account_number' => 7890123,
    'budgeted_payment_amount' => 29000,
    'finance_for_business_purposes' => 'No',
    'actual_monthly_payments' => 29000,
    'personal_loan_reason' => 'Motor or Leisure Vehicle',
    'budgeted_payment_amount' => 100,
    'actual_required_loan_amount' => 35000,
    'actual_payment_frequency' => 'Monthly',
    'actual_term_months' => 60,
    'actual_payment_terms' => 'In Arrears',
    'actual_balloon' => 2000,
    'actual_base_rate' => 6.53,
    'actual_customer_rate' => 9.36,
    'actual_broker_commission_inc_gst' => 1654,
    'actual_bank_fees' => 123,
    'actual_broker_fee' => 990,    
]);

$factory->state(Loan::class, 'consumer-joint', fn () => [
    'kind_id' => LoanEnum::individual()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => 'Asset Finance',
    'requested_payment_frequency' => 'Monthly',
    'quoted_lender_selected' => 'First Mac',
    'quoted_term_months' => 36,
    'requested_term_months' => 36,
    'quoted_payment_terms' => 'In Arrears',
    'quoted_balloon' => 1,
    'submission_comments' => 'Factory consumer joint application',
    'sale_type' => 'Dealer',
    'actual_monthly_payments' => 29000,
    'finance_for_business_purposes' => 'No',
    'personal_loan_reason' => 'Motor or Leisure Vehicle',
    'budgeted_payment_amount' => 100,
    'actual_required_loan_amount' => 35000,
    'actual_payment_frequency' => 'Monthly',
    'actual_term_months' => 60,
    'actual_payment_terms' => 'In Arrears',
    'actual_balloon' => 2000,
    'actual_base_rate' => 6.53,
    'actual_customer_rate' => 9.36,
    'actual_broker_commission_inc_gst' => 1654,
    'actual_bank_fees' => 123,
    'actual_broker_fee' => 990,
]);

$factory->state(Loan::class, 'commercial-entity', fn () => [
    'kind_id' => LoanEnum::individual()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => 'Asset Finance',
    'requested_payment_frequency' => 'Monthly',
    'quoted_lender_selected' => 'First Mac',
    'quoted_term_months' => 36,
    'requested_term_months' => 36,
    'quoted_payment_terms' => 'In Arrears',
    'quoted_balloon' => 1,
    'submission_comments' => 'Factory commercial entity application',
    'sale_type' => 'Dealer',
    'finance_for_business_purposes' => 'Yes',
]);

$factory->state(Loan::class, 'consumer-joint', fn () => [
    'kind_id' => LoanEnum::individual()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => 'Asset Finance',
    'requested_payment_frequency' => 'Monthly',
    'quoted_lender_selected' => 'First Mac',
    'quoted_term_months' => 36,
    'requested_term_months' => 36,
    'quoted_payment_terms' => 'In Arrears',
    'quoted_balloon' => 1,
    'submission_comments' => 'Factory consumer joint application',
    'sale_type' => 'Dealer',
    'actual_monthly_payments' => 29000,
    'finance_for_business_purposes' => 'No',
    'personal_loan_reason' => 'Motor or Leisure Vehicle',
]);

$factory->state(Loan::class, 'commercial-entity', fn () => [
    'kind_id' => LoanEnum::individual()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => 'Asset Finance',
    'requested_payment_frequency' => 'Monthly',
    'quoted_lender_selected' => 'First Mac',
    'quoted_term_months' => 36,
    'requested_term_months' => 36,
    'quoted_payment_terms' => 'In Arrears',
    'quoted_balloon' => 1,
    'submission_comments' => 'Factory commercial entity application',
    'sale_type' => 'Dealer',
    'finance_for_business_purposes' => 'Yes',
]);

$factory->state(Loan::class, 'with-application', fn () => [
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory
    ->state(Loan::class, 'null', [])
    ->afterMakingState(Loan::class, 'null', function (Loan $loan) {
        foreach (array_keys($loan->getAttributes()) as $attribute) {
            $loan->setAttribute($attribute, null);
        }
    });
