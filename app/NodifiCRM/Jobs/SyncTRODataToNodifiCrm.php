<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Calculators\StructuredPayments\AmortisationReport;
use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Enums\YesNo;
use App\Models\Application\Application;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use Omniphx\Forrest\Exceptions\SalesforceException;
use RuntimeException;
use Throwable;

class SyncTRODataToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public Application $application) {}

    public function handle(Client $salesforce): void
    {
        if (! $this->application->group->usesNodifiCrm()) {
            return;
        }

        if (is_null($this->application->loan)) {
            Log::warning('This application has no loan attached, it may be a Draft application and so may be an unexpanded.', [
                'application' => $this->application->id,
            ]);

            return;
        }

        try {
            try {
                $reportingId = data_get($salesforce->sobjects("TRO_Nodifi_Loan_and_Application__c/Source_Application_ID__c/{$this->application->id}"), 'Id');
            } catch (SalesforceException $salesforceException) {
                $salesforceException->getCode() === Response::HTTP_NOT_FOUND
                    ? $reportingId = null
                    : throw $salesforceException;
            }

            $ownerId = data_get($salesforce->query(sprintf("SELECT Id FROM User WHERE NodifiUserId__c = '%s'", $this->application->owner_user_id)), 'records.0.Id');
            throw_if(! $ownerId, new RuntimeException("No Salesforce User found for user {$this->application->owner_user_id}"));

            if (! $reportingId) {
                Log::info("TRO object for {$this->application->id} not found. Creating new");

                $salesforce->sobjects('TRO_Nodifi_Loan_and_Application__c', [
                    'method' => 'POST',
                    'body' => $this->gatherTroData($ownerId),
                ]);
            } else {
                $salesforce->sobjects("TRO_Nodifi_Loan_and_Application__c/{$reportingId}", [
                    'method' => 'PATCH',
                    'body' => $this->gatherTroData($ownerId),
                ]);
            }
        } catch (Exception $e) {
            Log::error("Failed to create/update TRO object for Application {$this->application->id}: {$e->getMessage()}", $this->gatherTroData($ownerId ?? ''));

            throw $e;
        }
    }

    protected function structuredLoanPayments(?AmortisationReport $amortisationReport): ?string
    {
        return $amortisationReport?->scheduledPayments->map(
            fn (AdditionalPayment $payment) => vsprintf('Payment %d (%s) - %s', [
                $payment->period,
                $payment->date->format('d/m/Y'),
                $payment->amount->toDollars(),
            ])
        )->implode(PHP_EOL) ?: '';
    }

    protected function gatherTroData(string $ownerId): array
    {
        $amortisationCalculator = $this->application->calculators->first->isAmortisationCalculator();

        try {
            $amortisationReport = filled($amortisationCalculator)
                ? new AmortisationReport($amortisationCalculator)
                : null;
        } catch (Throwable $t) {
            Log::error(sprintf('An error has occurred creating an Amortisation Report while syncing a TRO object: %s', $t->getMessage()), [
                'application' => $this->application->id,
            ]);

            $amortisationReport = null;
        }

        return [
            'Actual_Early_Payout_Date__c' => $this->application->actual_early_payout_date?->toDateString(),
            'Actual_Payout_Amount__c' => $this->application->loan?->actual_payout_amount,
            'Applicant_Name__c' => $this->application->applicationName(),
            'Application_Type__c' => $this->application->applicationType(),
            'Approval_Date__c' => $this->application->approval_date?->format('Y-m-d'),
            'Balloon__c' => $this->application->loan?->actual_balloon,
            'Base_Rate__c' => $this->application->loan?->actual_base_rate,
            'Brokerage_inc_GST__c' => $this->application->loan?->actual_broker_commission_inc_gst,
            'CalculatorModel_Loan_Repayment__c' => $amortisationReport?->payment->toFloat() ?: '0.00',
            'CalculatorModel_Next_12m_Payments__c' => $amortisationReport?->nextTwelveMonthsPayments->toFloat() ?: '0.00',
            'CalculatorModel_Remaining_Loan_Balance__c' => $amortisationReport?->remainingBalance->toFloat() ?: '0.00',
            'CalculatorModel_Structured_Payments__c' => self::structuredLoanPayments($amortisationReport),
            'Closed_Date__c' => $this->application->closed_date?->format('Y-m-d'),
            'COG_Record_ID__c' => $this->application->source_external_reference ?: '',
            'Customer_Rate__c' => $this->application->loan?->actual_customer_rate,
            'Establishment_Fee__c' => $this->application->loan?->actual_bank_fees,
            'Establishment_Fee_Financed__c' => $this->application->loan?->bank_fees_financed ?: false,
            'Finance_for_Business_Purposes__c' => YesNo::tryFromNull($this->application->loan?->finance_for_business_purposes)?->toBoolean(),
            'Lender__c' => $this->application->loan?->actualLender?->name,
            'Lender_Business_Name__c' => $this->application->loan?->actualLender?->business_name,
            'TRO_Lender_Rebate_inc_GST__c' => $this->application->loan?->actual_lender_rebate,
            'Lender_Reference__c' => $this->application->loan?->actual_lender_reference,
            'Loan_Description__c' => $this->application->purchases->pluck('formatted_description')->filter(fn ($description) => filled($description))->implode(', ') ?: '',
            'Loan_Type__c' => $this->application->loan?->loan_type,
            'Monthly_Account_Fee__c' => $this->application->loan?->actual_account_fee,
            'Monthly_Repayment__c' => $this->application->loan?->actual_monthly_payments,
            'Nodifi_Group_ID__c' => $this->application->group_id,
            'Nodifi_GUID__c' => $this->application->guid,
            'Nodifi_Record_ID__c' => $this->application->id,
            'Nodifi_User_ID__c' => $this->application->owner_user_id,
            'Notes__c' => $this->application->notes,
            'Origination_Fee__c' => $this->application->loan?->actual_broker_fee,
            'Origination_Fee_Financed__c' => $this->application->loan?->origination_fee_financed ?: false,
            'Other_Bank_Fees__c' => $this->application->loan?->actual_other_bank_fees,
            'Other_Bank_Fees_Financed__c' => $this->application->loan?->other_bank_fees_financed ?: false,
            'OwnerId' => $ownerId,
            'Payout_Expiry__c' => $this->application->loan?->payout_expiry,
            'Payout_Quote__c' => $this->application->loan?->payout_quote,
            'PPSR_Fee__c' => $this->application->loan?->actual_ppsr_fee,
            'PPSR_Fee_Financed__c' => $this->application->loan?->ppsr_fee_financed ?: false,
            'Risk_Fee__c' => $this->application->loan?->actual_risk_fee,
            'Risk_Fee_Financed__c' => $this->application->loan?->risk_fee_financed ?: false,
            'Settlement_Fate__c' => $this->application->settlement_date?->format('Y-m-d'),
            'Source_Application_ID__c' => $this->application->id,
            'Stage__c' => $this->application->stage?->value,
            'Status__c' => $this->application->status?->value,
            'Submitted_Date__c' => $this->application->target == 'lender'
                ? $this->application->submitted_to_lender_date->format('Y-m-d')
                : $this->application->submitted_to_assister_date?->format('Y-m-d'),
            'Term__c' => $this->application->loan?->actual_term_months,
            'Total_Amount_Financed_ex_Brokerage__c' => $this->application->loan?->actual_total_amount_financed,
            'Updated_at__c' => $this->application->updated_at->format('Y-m-d'),
            'Frequency__c' => $this->application->loan?->actual_payment_frequency,
            'Deposit_Sum__c' => (float) $this->application->purchases->sum->cash_deposit,
            'Purchase_Price_Sum__c' => (float) $this->application->purchases->sum->purchase_price,
            'Trade_In_Sum__c' => (float) $this->application->purchases->sum->trade_in_amount,
            'Trade_Payout_Sum__c' => (float) $this->application->purchases->sum->payout_amount,
            'Payment_Terms__c' => $this->application->loan?->actual_payment_terms,
        ];
    }
}
