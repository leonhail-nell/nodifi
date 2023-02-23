<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LeadPurpose;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use Faker\Generator as Faker;

$factory->define(Loan::class, fn (Faker $faker) => [
    'lead_purpose' => LeadPurpose::carLoan()->value,
    'loan_type' => LoanType::assetFinance()->value,
    'requested_required_loan_amount' => $faker->randomFloat(2, 30000, 35000),
    'client_ideal_repayment' => $faker->randomFloat(),
    'requested_payment_frequency' => Frequency::weekly()->value,
    'quoted_lender_selected' => $faker->word(),
    'quoted_term_months' => $faker->randomElement(config('values.preferred_loan_terms')),
    'requested_term_months' => $faker->randomElement(config('values.preferred_loan_terms')),
    'quoted_monthly_payments' => $faker->randomFloat(),
    'quoted_payment_terms' => $faker->randomElement(config('values.payment_terms')),
    'requested_payment_terms' => $faker->randomElement(config('values.payment_terms')),
    'quoted_naf' => $faker->randomFloat(),
    'quoted_balloon' => $faker->randomFloat(),
    'requested_balloon' => $faker->randomFloat(),
    'quoted_base_rate' => $faker->randomFloat(),
    'quoted_customer_rate' => $faker->randomFloat(),
    'quoted_broker_commission_inc_gst' => $faker->randomFloat(),
    'quoted_bank_fees' => $faker->randomFloat(),
    'quoted_broker_fee' => $faker->randomFloat(),
    'quoted_account_fee' => $faker->randomFloat(),
    'submission_comments' => $faker->sentence(),
    'sale_type' => $faker->randomElement(config('values.sale_types')),
    'sum_purchase_price' => $faker->randomFloat(),
    'bank_bsb_number' => $faker->word(),
    'bank_account_name' => $faker->word(),
    'bank_account_number' => $faker->word(),
    'personal_loan_reason' => $faker->randomElement(config('values.person_loan_reasons')),
    'requested_broker_fee' => $faker->randomFloat(),
    'requested_writing_rate' => $faker->randomFloat(2, 0, 99),
    'customer_discount_rate' => $faker->randomFloat(2, 0, 99),
    'quoted_results' => $faker->text(),
    'budgeted_payment_amount' => $faker->randomFloat(),
    'finance_for_business_purposes' => $faker->randomElement(config('values.boolean')),
    'actual_payment_frequency' => $faker->randomElement(config('values.limited_frequencies')),
    'actual_payment_terms' => $faker->randomElement(config('values.payment_terms')),
    'selected_lender_quote_algorithm_slug' => 'nod-asset-angle',
    'actual_lender_reference' => $faker->word(),
    'other_lender_name' => $faker->word(),
    'actual_partner_split' => $faker->randomFloat(),
    'actual_total_amount_financed' => $faker->randomFloat(),
    'lender_pepper_risk_tier' => $faker->randomElement(config('values.pepper_consumer.applicant_nccp.risk_tier')),
    'actual_lender' => 'angle',
]);

$factory->state(Loan::class, 'consumer-individual', fn () => [
    'kind_id' => LoanKind::individual()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => LoanType::assetFinance()->value,
    'requested_payment_frequency' => Frequency::monthly()->value,
    'quoted_lender_selected' => 'nod-asset-angle',
    'quoted_term_months' => 36,
    'quoted_monthly_payments' => 191800.41,
    'quoted_broker_commission_inc_gst' => 500,
    'quoted_broker_fee' => 452.20,
    'requested_term_months' => 36,
    'quoted_payment_terms' => PaymentTerm::inArrears()->value,
    'quoted_balloon' => 100,
    'submission_comments' => 'Factory consumer application',
    'sale_type' => SaleType::dealer()->value,
    'bank_bsb_number' => 123456,
    'bank_account_name' => 'FactoryBank',
    'bank_account_number' => 7890123,
    'budgeted_payment_amount' => 29000,
    'finance_for_business_purposes' => 'No',
    'actual_monthly_payments' => 29000,
    'personal_loan_reason' => PersonalLoanReason::motorOrLeisureVehicle()->value,
    'budgeted_payment_amount' => 100,
    'actual_required_loan_amount' => 35000,
    'actual_payment_frequency' => Frequency::monthly()->value,
    'actual_term_months' => 60,
    'actual_balloon' => 2000,
    'actual_payment_terms' => PaymentTerm::inArrears()->value,
    'actual_base_rate' => 6.53,
    'actual_customer_rate' => 9.36,
    'actual_broker_commission_inc_gst' => 1654,
    'actual_bank_fees' => 123,
    'actual_broker_fee' => 990,
    'actual_lender_reference' => 'Sample Reference',
    'other_lender_name' => 'Sample PGATest',
    'actual_partner_split' => 39000,
    'actual_total_amount_financed' => 39000,
    'requested_balloon' => 5000,
    'lender_pepper_risk_tier' => 'A',
    'actual_lender' => 'angle',
]);

$factory->state(Loan::class, 'consumer-joint', fn () => [
    'kind_id' => LoanKind::individual()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => LoanType::assetFinance()->value,
    'requested_payment_frequency' => Frequency::monthly()->value,
    'quoted_lender_selected' => 'nod-asset-angle',
    'quoted_term_months' => 36,
    'quoted_monthly_payments' => 191800.41,
    'quoted_broker_commission_inc_gst' => 500,
    'quoted_broker_fee' => 452.20,
    'requested_term_months' => 36,
    'quoted_payment_terms' => PaymentTerm::inArrears()->value,
    'quoted_balloon' => 100,
    'submission_comments' => 'Factory consumer joint application',
    'sale_type' => SaleType::dealer()->value,
    'actual_monthly_payments' => 29000,
    'finance_for_business_purposes' => 'No',
    'personal_loan_reason' => PersonalLoanReason::motorOrLeisureVehicle()->value,
    'budgeted_payment_amount' => 100,
    'actual_required_loan_amount' => 35000,
    'actual_payment_frequency' => Frequency::monthly()->value,
    'actual_term_months' => 60,
    'actual_payment_terms' => PaymentTerm::inArrears()->value,
    'actual_balloon' => 2000,
    'actual_base_rate' => 6.53,
    'actual_customer_rate' => 9.36,
    'actual_broker_commission_inc_gst' => 1654,
    'actual_bank_fees' => 123,
    'actual_broker_fee' => 990,
    'actual_lender_reference' => 'Sample Reference',
    'other_lender_name' => 'Sample PGATest',
    'actual_partner_split' => 39000,
    'actual_total_amount_financed' => 39000,
    'actual_lender_quote_algorithm_slug' => 'nod-asset-angle',
    'requested_balloon' => 5000,
    'requested_broker_fee' => 990,
    'customer_discount_rate' => 13,
    'lender_pepper_risk_tier' => 'A',
    'actual_lender' => 'angle',
]);

$factory->state(Loan::class, 'commercial-entity', fn () => [
    'kind_id' => LoanKind::company()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => LoanType::assetFinance()->value,
    'requested_payment_frequency' => Frequency::monthly()->value,
    'quoted_lender_selected' => 'nod-asset-angle',
    'quoted_term_months' => 36,
    'quoted_monthly_payments' => 191800.41,
    'quoted_broker_commission_inc_gst' => 500,
    'quoted_broker_fee' => 452.20,
    'requested_term_months' => 36,
    'quoted_payment_terms' => PaymentTerm::inArrears()->value,
    'quoted_balloon' => 100,
    'submission_comments' => 'Factory commercial entity application',
    'sale_type' => SaleType::dealer()->value,
    'finance_for_business_purposes' => 'Yes',
    'actual_monthly_payments' => 29000,
    'personal_loan_reason' => PersonalLoanReason::motorOrLeisureVehicle()->value,
    'budgeted_payment_amount' => 100,
    'actual_required_loan_amount' => 35000,
    'actual_payment_frequency' => Frequency::monthly()->value,
    'actual_term_months' => 60,
    'actual_payment_terms' => PaymentTerm::inArrears()->value,
    'actual_balloon' => 2000,
    'actual_base_rate' => 6.53,
    'actual_customer_rate' => 9.36,
    'actual_broker_commission_inc_gst' => 1654,
    'actual_bank_fees' => 123,
    'actual_broker_fee' => 990,
    'actual_lender_reference' => 'Sample Reference',
    'other_lender_name' => 'Sample PGATest',
    'actual_partner_split' => 39000,
    'actual_total_amount_financed' => 39000,
    'actual_lender_quote_algorithm_slug' => 'nod-asset-angle',
    'lender_pepper_risk_tier' => 'A',
    'actual_lender' => 'angle',
]);

$factory->state(Loan::class, 'commercial-sole-trader', fn () => [
    'kind_id' => LoanKind::soleTrader()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => LoanType::assetFinance()->value,
    'requested_payment_frequency' => Frequency::monthly()->value,
    'quoted_lender_selected' => 'nod-asset-angle',
    'quoted_term_months' => 36,
    'quoted_monthly_payments' => 191800.41,
    'quoted_broker_commission_inc_gst' => 500,
    'quoted_broker_fee' => 452.20,
    'requested_term_months' => 36,
    'quoted_payment_terms' => PaymentTerm::inArrears()->value,
    'quoted_balloon' => 100,
    'submission_comments' => 'Factory commercial-sole-trade application',
    'sale_type' => SaleType::dealer()->value,
    'finance_for_business_purposes' => 'Yes',
    'actual_monthly_payments' => 29000,
    'personal_loan_reason' => PersonalLoanReason::motorOrLeisureVehicle()->value,
    'budgeted_payment_amount' => 100,
    'actual_required_loan_amount' => 35000,
    'actual_payment_frequency' => Frequency::monthly()->value,
    'actual_term_months' => 60,
    'actual_payment_terms' => PaymentTerm::inArrears()->value,
    'actual_balloon' => 2000,
    'actual_base_rate' => 6.53,
    'actual_customer_rate' => 9.36,
    'actual_broker_commission_inc_gst' => 1654,
    'actual_bank_fees' => 123,
    'actual_broker_fee' => 990,
    'actual_lender_reference' => 'Sample Reference',
    'other_lender_name' => 'Sample PGATest',
    'actual_partner_split' => 39000,
    'actual_total_amount_financed' => 39000,
    'actual_lender_quote_algorithm_slug' => 'nod-asset-angle',
    'lender_pepper_risk_tier' => 'A',
    'actual_lender' => 'angle',
]);

$factory->state(Loan::class, 'commercial-partnership', fn () => [
    'kind_id' => LoanKind::partnership()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => 'Asset Finance',
    'requested_payment_frequency' => 'Monthly',
    'quoted_lender_selected' => 'First Mac',
    'quoted_term_months' => 36,
    'requested_term_months' => 36,
    'quoted_payment_terms' => 'In Arrears',
    'quoted_balloon' => 1,
    'submission_comments' => 'Factory commercial partnership application',
    'sale_type' => 'Dealer',
    'finance_for_business_purposes' => 'Yes',
    'budgeted_payment_amount' => 100,
    'actual_required_loan_amount' => 35000,
    'actual_payment_frequency' => Frequency::monthly()->value,
    'actual_term_months' => 60,
    'actual_payment_terms' => PaymentTerm::inArrears()->value,
    'actual_balloon' => 2000,
    'actual_base_rate' => 6.53,
    'actual_customer_rate' => 9.36,
    'actual_broker_commission_inc_gst' => 1654,
    'actual_bank_fees' => 123,
    'actual_broker_fee' => 990,
    'actual_lender_reference' => 'Sample Reference',
    'other_lender_name' => 'Sample PGATest',
    'actual_partner_split' => 39000,
    'actual_total_amount_financed' => 39000,
    'actual_lender_quote_algorithm_slug' => 'nod-asset-angle',
    'actual_lender' => 'angle',
]);

$factory->state(Loan::class, 'commercial-individual-trust', fn () => [
    'kind_id' => LoanKind::trust()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => 'Asset Finance',
    'requested_payment_frequency' => 'Monthly',
    'quoted_lender_selected' => 'First Mac',
    'quoted_term_months' => 36,
    'requested_term_months' => 36,
    'quoted_payment_terms' => 'In Arrears',
    'quoted_balloon' => 1,
    'submission_comments' => 'Factory commercial trust application',
    'sale_type' => 'Dealer',
    'finance_for_business_purposes' => 'Yes',
    'budgeted_payment_amount' => 100,
    'actual_required_loan_amount' => 35000,
    'actual_payment_frequency' => Frequency::monthly()->value,
    'actual_term_months' => 60,
    'actual_payment_terms' => PaymentTerm::inArrears()->value,
    'actual_balloon' => 2000,
    'actual_base_rate' => 6.53,
    'actual_customer_rate' => 9.36,
    'actual_broker_commission_inc_gst' => 1654,
    'actual_bank_fees' => 123,
    'actual_broker_fee' => 990,
    'actual_lender_reference' => 'Sample Reference',
    'other_lender_name' => 'Sample PGATest',
    'actual_partner_split' => 39000,
    'actual_total_amount_financed' => 39000,
    'actual_lender_quote_algorithm_slug' => 'nod-asset-angle',
    'actual_lender' => 'angle',
])->afterCreatingState(Loan::class, 'commercial-individual-trust', function (Loan $loan) {
    /** @var \App\Models\Application\Business */
    $business = $loan->application->businesses()->save(
        factory(Business::class)->state('primary-company-business')->create()
    );

    $business->parentParts()->where('kind_id', PartKind::applicant())->update([
        'application_id' => $loan->application->id,
        'parent_partable_id' => $loan->id,
        'parent_partable_type' => 'loans',
    ]);

    /** @var \App\Models\Application\Part */
    $part = $business->childParts()->save(
        factory(Part::class)->state('trustee')->create([
            'application_id' => $loan->application->id,
        ])
    );

    $part->child()->associate(
        factory(Person::class)->state('individual-trustee')->create([
            'application_id' => $loan->application->id,
        ])
    )->save();
});

$factory->state(Loan::class, 'commercial-trust', fn () => [
    'kind_id' => LoanKind::trust()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => 'Asset Finance',
    'requested_payment_frequency' => 'Monthly',
    'quoted_lender_selected' => 'First Mac',
    'quoted_term_months' => 36,
    'requested_term_months' => 36,
    'quoted_payment_terms' => 'In Arrears',
    'quoted_balloon' => 1,
    'submission_comments' => 'Factory commercial trust application',
    'sale_type' => 'Dealer',
    'finance_for_business_purposes' => 'Yes',
    'budgeted_payment_amount' => 100,
    'actual_required_loan_amount' => 35000,
    'actual_payment_frequency' => Frequency::monthly()->value,
    'actual_term_months' => 60,
    'actual_payment_terms' => PaymentTerm::inArrears()->value,
    'actual_balloon' => 2000,
    'actual_base_rate' => 6.53,
    'actual_customer_rate' => 9.36,
    'actual_broker_commission_inc_gst' => 1654,
    'actual_bank_fees' => 123,
    'actual_broker_fee' => 990,
    'actual_lender_reference' => 'Sample Reference',
    'other_lender_name' => 'Sample PGATest',
    'actual_partner_split' => 39000,
    'actual_total_amount_financed' => 39000,
    'actual_lender_quote_algorithm_slug' => 'nod-asset-angle',
    'actual_lender' => 'angle',
])->afterCreatingState(Loan::class, 'commercial-trust', function (Loan $loan) {
    /** @var \App\Models\Application\Business */
    $business = $loan->application->businesses()->save(
        factory(Business::class)->state('primary-company-business')->create()
    );

    $business->parentParts()->where('kind_id', PartKind::applicant())->update([
        'application_id' => $loan->application->id,
        'parent_partable_id' => $loan->id,
        'parent_partable_type' => 'loans',
    ]);

    $part = $business->childParts()->save(
        factory(Part::class)->state('trustee')->create([
            'application_id' => $loan->application->id,
        ])
    );

    $part->child()->associate(
        factory(Business::class)->state('company-trustee')->create([
            'application_id' => $loan->application->id,
        ])
    )->save();
});

$factory->state(Loan::class, 'commercial-chattel-mortgage', fn () => [
    'kind_id' => LoanKind::individual()->value,
    'requested_required_loan_amount' => 32000,
    'loan_type' => LoanType::assetFinance()->value,
    'requested_payment_frequency' => Frequency::monthly()->value,
    'quoted_lender_selected' => 'nod-asset-angle',
    'quoted_term_months' => 36,
    'quoted_monthly_payments' => 191800.41,
    'quoted_broker_commission_inc_gst' => 500,
    'quoted_broker_fee' => 452.20,
    'requested_term_months' => 36,
    'quoted_payment_terms' => PaymentTerm::inArrears()->value,
    'quoted_balloon' => 100,
    'submission_comments' => 'Factory consumer application',
    'sale_type' => SaleType::dealer()->value,
    'bank_bsb_number' => 123456,
    'bank_account_name' => 'FactoryBank',
    'bank_account_number' => 7890123,
    'budgeted_payment_amount' => 29000,
    'finance_for_business_purposes' => 'Yes',
    'actual_monthly_payments' => 29000,
    'personal_loan_reason' => PersonalLoanReason::motorOrLeisureVehicle()->value,
    'budgeted_payment_amount' => 100,
    'actual_required_loan_amount' => 35000,
    'actual_payment_frequency' => Frequency::monthly()->value,
    'actual_term_months' => 60,
    'actual_balloon' => 2000,
    'actual_payment_terms' => PaymentTerm::inArrears()->value,
    'actual_base_rate' => 6.53,
    'actual_customer_rate' => 9.36,
    'actual_broker_commission_inc_gst' => 1654,
    'actual_bank_fees' => 123,
    'actual_broker_fee' => 990,
    'actual_lender_reference' => 'Sample Reference',
    'other_lender_name' => 'Sample PGATest',
    'actual_partner_split' => 39000,
    'actual_total_amount_financed' => 39000,
    'requested_balloon' => 5000,
    'lender_pepper_risk_tier' => 'A',
    'actual_lender' => 'angle',
]);

$factory->state(Loan::class, 'with-application', fn () => [
    'application_id' => factory(Application::class),
]);

$factory
    ->state(Loan::class, 'null', fn () => [])
    ->afterMakingState(Loan::class, 'null', function (Loan $loan) {
        foreach (array_keys($loan->getAttributes()) as $attribute) {
            $loan->setAttribute($attribute, null);
        }
    });
