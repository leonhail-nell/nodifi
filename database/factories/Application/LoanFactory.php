<?php

namespace Database\Factories\Application;

use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LeadPurpose;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'lead_purpose' => (string) LeadPurpose::carLoan(),
            'loan_type' => (string) LoanType::assetFinance(),
            'requested_required_loan_amount' => $this->faker->randomFloat(2, 30000, 35000),
            'client_ideal_repayment' => $this->faker->randomFloat(),
            'requested_payment_frequency' => (string) Frequency::weekly(),
            'quoted_lender_selected' => $this->faker->word(),
            'quoted_term_months' => $this->faker->randomElement(config('values.preferred_loan_terms')),
            'requested_term_months' => $this->faker->randomElement(config('values.preferred_loan_terms')),
            'quoted_monthly_payments' => $this->faker->randomFloat(),
            'quoted_payment_terms' => $this->faker->randomElement(config('values.payment_terms')),
            'requested_payment_terms' => $this->faker->randomElement(config('values.payment_terms')),
            'quoted_naf' => $this->faker->randomFloat(),
            'quoted_balloon' => $this->faker->randomFloat(),
            'requested_balloon' => $this->faker->randomFloat(),
            'quoted_base_rate' => $this->faker->randomFloat(),
            'quoted_customer_rate' => $this->faker->randomFloat(),
            'quoted_broker_commission_inc_gst' => $this->faker->randomFloat(),
            'quoted_bank_fees' => $this->faker->randomFloat(),
            'quoted_broker_fee' => $this->faker->randomFloat(),
            'quoted_account_fee' => $this->faker->randomFloat(),
            'submission_comments' => $this->faker->sentence(),
            'sale_type' => $this->faker->randomElement(config('values.sale_types')),
            'sum_purchase_price' => $this->faker->randomFloat(),
            'bank_bsb_number' => $this->faker->word(),
            'bank_account_name' => $this->faker->word(),
            'bank_account_number' => $this->faker->word(),
            'personal_loan_reason' => $this->faker->randomElement(config('values.personal_loan_reasons')),
            'requested_broker_fee' => $this->faker->randomFloat(),
            'requested_writing_rate' => $this->faker->randomFloat(2, 0, 99),
            'customer_discount_rate' => $this->faker->randomFloat(2, 0, 99),
            'quoted_results' => $this->faker->text(),
            'budgeted_payment_amount' => $this->faker->randomFloat(),
            'finance_for_business_purposes' => $this->faker->randomElement(config('values.boolean')),
            'actual_payment_frequency' => $this->faker->randomElement(config('values.limited_frequencies')),
            'actual_payment_terms' => $this->faker->randomElement(config('values.payment_terms')),
            'actual_term_months' => $this->faker->randomElement(config('values.preferred_loan_terms')),
            'selected_lender_quote_algorithm_slug' => 'nod-asset-angle',
            'actual_lender_reference' => $this->faker->word(),
            'other_lender_name' => $this->faker->word(),
            'actual_partner_split' => $this->faker->randomFloat(),
            'actual_total_amount_financed' => $this->faker->randomFloat(),
            'lender_pepper_risk_tier' => $this->faker->randomElement(config('values.lenders.pepper.risk_tier')),
            'origination_fee_financed' => true,
            'risk_fee_financed' => true,
            'ppsr_fee_financed' => true,
            'other_bank_fees_financed' => true,
            'bank_fees_financed' => true,
            'balloon_method' => FinancialMethod::Dollar->value,
            'brokerage_method' => FinancialMethod::Dollar->value,
            'brokerage_gst_method' => GstMethod::IncGst->value,
            'regular_repayment' => new Money($this->faker->randomFloat(2, 0, 3000)),
            'is_regular_repayment_adjusted' => $this->faker->boolean(),
            'is_effective_rate_adjusted' => $this->faker->boolean(),
        ];
    }

    public function commercial()
    {
        return $this->state(fn () => [
            'finance_for_business_purposes' => YesNo::Yes->value,
        ]);
    }

    public function consumer()
    {
        return $this->state(fn () => [
            'finance_for_business_purposes' => YesNo::No->value,
        ]);
    }

    public function secured()
    {
        return $this->state(fn () => [
            'loan_type' => (string) LoanType::assetFinance(),
        ]);
    }

    public function unsecured()
    {
        return $this->state(fn () => [
            'loan_type' => (string) LoanType::unsecured(),
        ]);
    }

    public function trust()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Loan::trust(),
        ]);
    }

    public function company()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Loan::company(),
        ]);
    }

    public function consumerIndividual()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Loan::individual(),
            'requested_required_loan_amount' => 32000,
            'loan_type' => (string) LoanType::assetFinance(),
            'requested_payment_frequency' => (string) Frequency::monthly(),
            'quoted_lender_selected' => 'nod-asset-angle',
            'quoted_term_months' => 36,
            'quoted_monthly_payments' => 191800.41,
            'quoted_broker_commission_inc_gst' => 500,
            'quoted_broker_fee' => 452.2,
            'requested_term_months' => 36,
            'quoted_payment_terms' => (string) PaymentTerm::inArrears(),
            'quoted_balloon' => 100,
            'submission_comments' => 'Factory consumer application',
            'sale_type' => (string) SaleType::dealer(),
            'bank_bsb_number' => 123456,
            'bank_account_name' => 'FactoryBank',
            'bank_account_number' => 7890123,
            'budgeted_payment_amount' => 29000,
            'finance_for_business_purposes' => 'No',
            'actual_monthly_payments' => 29000,
            'personal_loan_reason' => (string) PersonalLoanReason::motorOrLeisureVehicle(),
            'actual_required_loan_amount' => 35000,
            'actual_payment_frequency' => (string) Frequency::monthly(),
            'actual_term_months' => 60,
            'actual_balloon' => 2000,
            'actual_payment_terms' => (string) PaymentTerm::inArrears(),
            'actual_base_rate' => 6.53,
            'actual_customer_rate' => 9.359999999999999,
            'actual_broker_commission_inc_gst' => 1654,
            'actual_bank_fees' => 123,
            'actual_broker_fee' => 990,
            'actual_lender_reference' => 'Sample Reference',
            'other_lender_name' => 'Sample PGATest',
            'actual_partner_split' => 39000,
            'actual_total_amount_financed' => 39000,
            'requested_balloon' => 5000,
            'lender_pepper_risk_tier' => 'A',
            'actual_writing_rate' => 5.99,
        ]);
    }

    public function consumerJoint()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Loan::individual(),
            'requested_required_loan_amount' => 32000,
            'loan_type' => (string) LoanType::assetFinance(),
            'requested_payment_frequency' => (string) Frequency::monthly(),
            'quoted_lender_selected' => 'nod-asset-angle',
            'quoted_term_months' => 36,
            'quoted_monthly_payments' => 191800.41,
            'quoted_broker_commission_inc_gst' => 500,
            'quoted_broker_fee' => 452.2,
            'requested_term_months' => 36,
            'quoted_payment_terms' => (string) PaymentTerm::inArrears(),
            'quoted_balloon' => 100,
            'submission_comments' => 'Factory consumer joint application',
            'sale_type' => (string) SaleType::dealer(),
            'actual_monthly_payments' => 29000,
            'finance_for_business_purposes' => 'No',
            'personal_loan_reason' => (string) PersonalLoanReason::motorOrLeisureVehicle(),
            'budgeted_payment_amount' => 100,
            'actual_required_loan_amount' => 35000,
            'actual_payment_frequency' => (string) Frequency::monthly(),
            'actual_term_months' => 60,
            'actual_payment_terms' => (string) PaymentTerm::inArrears(),
            'actual_balloon' => 2000,
            'actual_base_rate' => 6.53,
            'actual_customer_rate' => 9.359999999999999,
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
        ]);
    }

    public function consumerCompany()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Loan::company(),
            'requested_required_loan_amount' => 32000,
            'loan_type' => (string) LoanType::assetFinance(),
            'requested_payment_frequency' => (string) Frequency::monthly(),
            'quoted_lender_selected' => 'nod-asset-angle',
            'quoted_term_months' => 36,
            'quoted_monthly_payments' => 191800.41,
            'quoted_broker_commission_inc_gst' => 500,
            'quoted_broker_fee' => 452.2,
            'requested_term_months' => 36,
            'quoted_payment_terms' => (string) PaymentTerm::inArrears(),
            'quoted_balloon' => 100,
            'submission_comments' => 'Factory consumer joint application',
            'sale_type' => (string) SaleType::dealer(),
            'actual_monthly_payments' => 29000,
            'finance_for_business_purposes' => 'No',
            'personal_loan_reason' => (string) PersonalLoanReason::motorOrLeisureVehicle(),
            'budgeted_payment_amount' => 100,
            'actual_required_loan_amount' => 35000,
            'actual_payment_frequency' => (string) Frequency::monthly(),
            'actual_term_months' => 60,
            'actual_payment_terms' => (string) PaymentTerm::inArrears(),
            'actual_balloon' => 2000,
            'actual_base_rate' => 6.53,
            'actual_customer_rate' => 9.359999999999999,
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
        ]);
    }

    public function commercialEntity()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Loan::company(),
            'requested_required_loan_amount' => 32000,
            'loan_type' => (string) LoanType::assetFinance(),
            'requested_payment_frequency' => (string) Frequency::monthly(),
            'quoted_lender_selected' => 'nod-asset-angle',
            'quoted_term_months' => 36,
            'quoted_monthly_payments' => 191800.41,
            'quoted_broker_commission_inc_gst' => 500,
            'quoted_broker_fee' => 452.2,
            'requested_term_months' => 36,
            'quoted_payment_terms' => (string) PaymentTerm::inArrears(),
            'quoted_balloon' => 100,
            'submission_comments' => 'Factory commercial entity application',
            'sale_type' => (string) SaleType::dealer(),
            'bank_bsb_number' => 234567,
            'bank_account_name' => 'Commercial Bank',
            'bank_account_number' => 9012345,
            'finance_for_business_purposes' => 'Yes',
            'actual_monthly_payments' => 29000,
            'personal_loan_reason' => (string) PersonalLoanReason::motorOrLeisureVehicle(),
            'budgeted_payment_amount' => 100,
            'actual_required_loan_amount' => 35000,
            'actual_payment_frequency' => (string) Frequency::monthly(),
            'actual_term_months' => 60,
            'actual_payment_terms' => (string) PaymentTerm::inArrears(),
            'actual_balloon' => 2000,
            'actual_base_rate' => 6.53,
            'actual_customer_rate' => 9.359999999999999,
            'actual_broker_commission_inc_gst' => 1654,
            'actual_bank_fees' => 123,
            'actual_broker_fee' => 990,
            'actual_lender_reference' => 'Sample Reference',
            'other_lender_name' => 'Sample PGATest',
            'actual_partner_split' => 39000,
            'actual_total_amount_financed' => 39000,
            'actual_lender_quote_algorithm_slug' => 'nod-asset-angle',
            'lender_pepper_risk_tier' => 'A',
            'actual_writing_rate' => 9.39,
            'regular_repayment' => 900.00,
        ]);
    }

    public function commercialSoleTrader()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Loan::soleTrader(),
            'requested_required_loan_amount' => 32000,
            'loan_type' => (string) LoanType::assetFinance(),
            'requested_payment_frequency' => (string) Frequency::monthly(),
            'quoted_lender_selected' => 'nod-asset-angle',
            'quoted_term_months' => 36,
            'quoted_monthly_payments' => 191800.41,
            'quoted_broker_commission_inc_gst' => 500,
            'quoted_broker_fee' => 452.2,
            'requested_term_months' => 36,
            'quoted_payment_terms' => (string) PaymentTerm::inArrears(),
            'quoted_balloon' => 100,
            'submission_comments' => 'Factory commercial-sole-trade application',
            'sale_type' => (string) SaleType::dealer(),
            'finance_for_business_purposes' => 'Yes',
            'actual_monthly_payments' => 29000,
            'personal_loan_reason' => (string) PersonalLoanReason::motorOrLeisureVehicle(),
            'budgeted_payment_amount' => 100,
            'actual_required_loan_amount' => 35000,
            'actual_payment_frequency' => (string) Frequency::monthly(),
            'actual_term_months' => 60,
            'actual_payment_terms' => (string) PaymentTerm::inArrears(),
            'actual_balloon' => 2000,
            'actual_base_rate' => 6.53,
            'actual_customer_rate' => 9.359999999999999,
            'actual_broker_commission_inc_gst' => 1654,
            'actual_bank_fees' => 123,
            'actual_broker_fee' => 990,
            'actual_lender_reference' => 'Sample Reference',
            'other_lender_name' => 'Sample PGATest',
            'actual_partner_split' => 39000,
            'actual_total_amount_financed' => 39000,
            'actual_lender_quote_algorithm_slug' => 'nod-asset-angle',
            'lender_pepper_risk_tier' => 'A',
        ]);
    }

    public function commercialPartnership()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Loan::partnership(),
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
            'actual_payment_frequency' => (string) Frequency::monthly(),
            'actual_term_months' => 60,
            'actual_payment_terms' => (string) PaymentTerm::inArrears(),
            'actual_balloon' => 2000,
            'actual_base_rate' => 6.53,
            'actual_customer_rate' => 9.359999999999999,
            'actual_broker_commission_inc_gst' => 1654,
            'actual_bank_fees' => 123,
            'actual_broker_fee' => 990,
            'actual_lender_reference' => 'Sample Reference',
            'other_lender_name' => 'Sample PGATest',
            'actual_partner_split' => 39000,
            'actual_total_amount_financed' => 39000,
            'actual_lender_quote_algorithm_slug' => 'nod-asset-angle',
        ]);
    }

    public function commercialIndividualTrust()
    {
        return $this->state(fn () => [
            'kind_id' => Kinds\Loan::trust()->value,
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
        ])->afterCreating(function (Loan $loan) {
            /** @var \App\Models\Application\Business */
            $business = $loan->application->businesses()->save(
                Business::factory()->primaryCompanyBusiness()->create()
            );

            $business->parentParts()->where('kind_id', Kinds\Part::applicant())->update([
                'application_id' => $loan->application->id,
                'parent_partable_id' => $loan->id,
                'parent_partable_type' => 'loans',
            ]);

            /** @var \App\Models\Application\Part */
            $part = $business->childParts()->save(
                Part::factory()->trustee()->create([
                    'application_id' => $loan->application->id,
                ])
            );

            $part->child()->associate(
                Person::factory()->individualTrustee()->create([
                    'application_id' => $loan->application->id,
                ])
            )->save();
        });
    }

    public function commercialTrust()
    {
        return $this->state(fn () => [
            'kind_id' => (string) Kinds\Loan::trust(),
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
            'actual_payment_frequency' => (string) Frequency::monthly(),
            'actual_term_months' => 60,
            'actual_payment_terms' => (string) PaymentTerm::inArrears(),
            'actual_balloon' => 2000,
            'actual_base_rate' => 6.53,
            'actual_customer_rate' => 9.359999999999999,
            'actual_broker_commission_inc_gst' => 1654,
            'actual_bank_fees' => 123,
            'actual_broker_fee' => 990,
            'actual_lender_reference' => 'Sample Reference',
            'other_lender_name' => 'Sample PGATest',
            'actual_partner_split' => 39000,
            'actual_total_amount_financed' => 39000,
            'actual_lender_quote_algorithm_slug' => 'nod-asset-angle',
        ])->afterCreating(function (Loan $loan) {
            /** @var \App\Models\Application\Business */
            $business = $loan->application->businesses()->save(
                Business::factory()->primaryCompanyBusiness()->create()
            );

            $business->parentParts()->where('kind_id', Kinds\Part::applicant())->update([
                'application_id' => $loan->application->id,
                'parent_partable_id' => $loan->id,
                'parent_partable_type' => 'loans',
            ]);

            /** @var \App\Models\Application\Part */
            $part = $business->childParts()->save(
                Part::factory()->trustee()->create([
                    'application_id' => $loan->application->id,
                ])
            );

            $part->child()->associate(
                Business::factory()->companyTrustee()->create([
                    'application_id' => $loan->application->id,
                ])
            )->save();
        });
    }

    public function commercialChattelMortgage()
    {
        return $this->state(fn () => [
            'kind_id' => Kinds\Loan::individual()->value,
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
        ]);
    }

    public function capital()
    {
        return $this->state(fn () => [
            'actual_lender_id' => Lender::where('slug', LenderSlug::Capital->value)->value('id'),
        ]);
    }

    public function westpac()
    {
        return $this->state(fn () => [
            'actual_lender_id' => Lender::where('slug', LenderSlug::Westpac->value)->value('id'),
        ]);
    }

    public function withApplication(?Application $application = null)
    {
        return $this->state(fn () => [
            'application_id' => $application ?: Application::factory()->withPurchases(),
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Loan $loan) {
            foreach (array_keys($loan->getAttributes()) as $attribute) {
                if (! in_array($attribute, [
                    'origination_fee_financed',
                    'risk_fee_financed',
                    'ppsr_fee_financed',
                    'bank_fees_financed',
                    'other_bank_fees_financed',
                    'balloon_method',
                    'brokerage_method',
                    'brokerage_gst_method',
                    'regular_repayment',
                    'is_regular_repayment_adjusted',
                    'is_effective_rate_adjusted',
                ],
                    true)
                ) {
                    $loan->setAttribute($attribute, null);
                }
            }
        });
    }

    public function noFinancedFees(): self
    {
        return $this->state([
            'risk_fee_financed' => false,
            'ppsr_fee_financed' => false,
            'bank_fees_financed' => false,
            'other_bank_fees_financed' => false,
        ]);
    }

    public function pepper()
    {
        return $this->state([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper)->value('id'),
        ]);
    }

    public function otherLender()
    {
        return $this->state([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Other)->value('id'),
            'other_lender_name' => 'Bank of High Charity',
        ]);
    }
}
