<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use App\Calculators\StructuredPayments\AmortisationReport;
use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Enablement\Support\LoanDetails;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Omniphx\Forrest\Client;
use RuntimeException;
use Throwable;

class TROGenerator
{
    public function __construct(private Client $salesforce) {}

    public function fromApplication(Application $application): array
    {
        try {
            $hasAmortisationReport = $application->loan?->actual_term_payments > 0
                && $application->loan->product_type?->supportsStructuredPayments();

            $amortisationReport = $hasAmortisationReport
                ? new AmortisationReport($application)
                : null;
        } catch (Throwable $t) {
            Log::error(sprintf('An error has occurred creating an Amortisation Report while syncing a TROGenerator object: %s', $t->getMessage()), [
                'application' => $application->id,
            ]);

            $amortisationReport = null;
        }

        $ownerId = Cache::rememberForever("nodificrm.userId.{$application->owner_user_id}", function () use ($application) {
            $response = $this->salesforce->query("SELECT Id FROM User WHERE NodifiUserId__c = '{$application->owner_user_id}' AND IsActive = TRUE");

            return data_get($response, 'records.0.Id');
        });

        throw_if(! $ownerId, new RuntimeException("No Salesforce User found for user {$application->owner_user_id}"));

        $details = LoanDetails::fromApplication($application);

        return [
            'Actual_Early_Payout_Date__c' => $application->actual_early_payout_date?->toDateString(),
            'Actual_Payout_Amount__c' => $application->loan?->actual_payout_amount,
            'Applicant_Name__c' => $application->applicationName(),
            'Application_Type__c' => $application->applicationType(),
            'Approval_Date__c' => $application->approval_date?->format('Y-m-d'),
            'Balloon__c' => $application->loan?->actual_balloon,
            'Base_Rate__c' => $application->loan?->actual_base_rate,
            'Brokerage_inc_GST__c' => $application->loan?->actual_broker_commission_inc_gst,
            'CalculatorModel_Loan_Repayment__c' => $amortisationReport?->payment->toFloat() ?: '0.00',
            'CalculatorModel_Next_12m_Payments__c' => $amortisationReport?->nextTwelveMonthsPayments->toFloat() ?: '0.00',
            'CalculatorModel_Remaining_Loan_Balance__c' => $amortisationReport?->remainingBalance->toFloat() ?: '0.00',
            'CalculatorModel_Structured_Payments__c' => $this->structuredLoanPayments($amortisationReport),
            'Calculator_Brokerage_Dollar__c' => $details->brokerageExGst()->amount->toDecimal(),
            'Calculator_Brokerage_Percentage__c' => (string) ($details->brokerageExGst()->percentage->toFloat()),
            'Calculator_Product_Type__c' => $details->productType->toLabel(),
            'Closed_Date__c' => $application->closed_date?->format('Y-m-d'),
            'COG_Record_ID__c' => $application->source_external_reference ?: '',
            'Customer_Rate__c' => $application->loan?->actual_customer_rate,
            'Establishment_Fee__c' => $application->loan?->actual_bank_fees,
            'Establishment_Fee_Financed__c' => $application->loan?->bank_fees_financed ?: false,
            'Finance_for_Business_Purposes__c' => YesNo::tryFromNull($application->loan?->finance_for_business_purposes)?->toBoolean(),
            'Lender__c' => $application->loan?->actualLender?->name,
            'Lender_Business_Name__c' => $application->loan?->actualLender?->business_name,
            'TRO_Lender_Rebate_inc_GST__c' => $application->loan?->actual_lender_rebate,
            'Lender_Reference__c' => $application->loan?->actual_lender_reference,
            'Loan_Description__c' => Str::substr(
                $application->purchases->pluck('formatted_description')
                    ->filter(fn ($description) => filled($description))
                    ->implode(', ') ?: '', 0, 255),
            'Loan_Type__c' => $application->loan?->loan_type,
            'Monthly_Account_Fee__c' => $application->loan?->actual_account_fee,
            'Monthly_Repayment__c' => $application->loan?->actual_monthly_payments,
            'Regular_Repayment__c' => $details->regularRepayment->toFloat(),
            'Nodifi_Group_ID__c' => $application->group_id,
            'Nodifi_GUID__c' => $application->guid,
            'Nodifi_Record_ID__c' => $application->id,
            'Nodifi_User_ID__c' => $application->owner_user_id,
            'Notes__c' => $application->notes,
            'Origination_Fee__c' => $application->loan?->actual_broker_fee,
            'Origination_Fee_Financed__c' => $application->loan?->origination_fee_financed ?: false,
            'Other_Bank_Fees__c' => $application->loan?->actual_other_bank_fees,
            'Other_Bank_Fees_Financed__c' => $application->loan?->other_bank_fees_financed ?: false,
            'OwnerId' => $ownerId,
            'Payout_Expiry__c' => $application->loan?->payout_expiry,
            'Payout_Quote__c' => $application->loan?->payout_quote,
            'PPSR_Fee__c' => $application->loan?->actual_ppsr_fee,
            'PPSR_Fee_Financed__c' => $application->loan?->ppsr_fee_financed ?: false,
            'Risk_Fee__c' => $application->loan?->actual_risk_fee,
            'Risk_Fee_Financed__c' => $application->loan?->risk_fee_financed ?: false,
            'Settlement_Fate__c' => $application->settlement_date?->format('Y-m-d'),
            'Maturity_Date__c' => $application->loan?->maturity_date?->format('Y-m-d'),
            'Final_Date__c' => $application->loan?->final_date?->format('Y-m-d'),
            'Stage__c' => $application->stage?->value,
            'Status__c' => $application->status?->value,
            'Submitted_Date__c' => $application->target == 'lender'
                ? $application->submitted_to_lender_date?->format('Y-m-d')
                : $application->submitted_to_assister_date?->format('Y-m-d'),
            'Term__c' => $application->loan?->actual_term_months,
            'Term_Payments__c' => $application->loan?->actual_term_payments,
            'Total_Amount_Financed_ex_Brokerage__c' => $application->loan?->actual_total_amount_financed,
            'Updated_at__c' => $application->updated_at?->toIso8601String(),
            'Frequency__c' => $application->loan?->actual_payment_frequency,
            'Deposit_Sum__c' => $application->purchase_deposit->toFloat(),
            'Purchase_Price_Sum__c' => $application->purchase_price->toFloat(),
            'Trade_In_Sum__c' => $application->purchase_trade_in_amount->toFloat(),
            'Trade_Payout_Sum__c' => $application->purchase_payout_amount->toFloat(),
            'Payment_Terms__c' => $application->loan?->actual_payment_terms,
            'Sale_Type__c' => SaleType::tryFromNull($application->loan?->sale_type)?->label,
        ];
    }

    private function structuredLoanPayments(?AmortisationReport $amortisationReport): string
    {
        return $amortisationReport?->scheduledPayments->map(
            fn (AdditionalPayment $payment) => vsprintf('Payment %d (%s) - %s', [
                $payment->period,
                $payment->date->format('d/m/Y'),
                $payment->amount->toDollars(),
            ])
        )->implode(PHP_EOL) ?: '';
    }
}
