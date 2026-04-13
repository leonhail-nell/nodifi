<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Data\Quotes\ResultData;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeLeisure;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ConvertToApplication
{
    public function __construct(private Request $request) {}

    /**
     * @throws HttpException With a bad request HTTP status when the selected lender is not available in the quote.
     */
    public function __invoke(
        QuoteSetting $quoteSetting,
        string $selectedLenderName,
    ): Application {
        $quoteResult = $this->getLenderResultFromQuote($quoteSetting, $selectedLenderName);

        $application = Application::forceCreate([
            'owner_user_id' => $quoteSetting->owner?->id,
            'group_id' => $quoteSetting->owner->defaultGroup?->id,
        ]);

        $application->loan()->forceCreate([
            'kind_id' => $this->mapLoanKind($quoteSetting),
            'loan_type' => Values\LoanType::assetFinance(),
            'lead_purpose' => $this->mapLeadPurpose($quoteSetting)->value,
            'finance_for_business_purposes' => $this->mapFinanceForBusinessPurposes($quoteSetting)->value,
            'lead_loan_amount' => $quoteSetting->amount_required,
            'requested_required_loan_amount' => $quoteSetting->amount_required,
            'requested_term_months' => $quoteSetting->term_requested,
            'sale_type' => $quoteSetting->vendor_type,
            'quoted_lender_selected' => $quoteResult->name,
            'quoted_term_months' => $quoteResult->termInMonths,
            'quoted_monthly_payments' => $quoteResult->monthlyPayment->toDecimal(),
            'quoted_naf' => $quoteResult->amountFinanced->toDecimal(),
            'quoted_balloon' => $quoteResult->balloon->toDecimal(),
            'quoted_base_rate' => $quoteResult->interestRate,
            'quoted_customer_rate' => $quoteResult->customerRate,
            'quoted_bank_fees' => $quoteResult->bankSetupFee->toDecimal(),
            'quoted_broker_fee' => $quoteResult->originationFee->toDecimal(),
        ]);

        $occupancy = $application->occupancies()->forceCreate([
            'residential_situation' => $quoteSetting->residential_status,
            'start_date' => $quoteSetting->term_current_residential,
        ]);

        $income = $application->incomes()->forceCreate([
            'kind_id' => Kinds\Income::fromEmploymentJobStatus(
                Values\EmploymentJobStatus::tryFrom($quoteSetting->employment_type)
            ),
            'income_situation' => Values\IncomeSituation::current(),
            'employment_job_status' => $quoteSetting->employment_type,
            'start_date' => $quoteSetting->term_current_employment,
        ]);

        $person = Person::forceCreate([
            'kind_id' => Kinds\Person::individual()->value,
            'comprehensive_credit_score' => $quoteSetting->credit_score_range,
            'credit_status' => $quoteSetting->credit_history,
            'previous_bankrupt' => $quoteSetting->previous_bankrupt,
            'date_of_birth' => $quoteSetting->date_of_birth,
        ]);

        $person->incomes()->save($income);
        $person->occupancies()->save($occupancy);

        if ($this->shouldAddRequestUserToApplication($quoteSetting)) {
            $application->users()->save($this->request->authenticatedUser());
        }

        AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        return tap($application)->save();
    }

    private function mapFinanceForBusinessPurposes(QuoteSetting $quoteSetting): YesNo
    {
        return YesNo::fromBooleanValue(
            $this->isForBusinessPurposes($quoteSetting)
        ) ?: YesNo::No;
    }

    private function mapLoanKind(QuoteSetting $quoteSetting): Kinds\Loan
    {
        return $this->isForBusinessPurposes($quoteSetting)
            ? Kinds\Loan::company()
            : Kinds\Loan::individual();
    }

    private function mapLeadPurpose(QuoteSetting $quoteSetting): Values\LeadPurpose
    {
        if (AssetType::tryFrom($quoteSetting->asset_type) === AssetType::MotorVehicle) {
            return Values\LeadPurpose::carLoan();
        }

        return match (AssetTypeLeisure::tryFrom($quoteSetting->sub_asset_type)) {
            AssetTypeLeisure::CamperTrailer,
            AssetTypeLeisure::MotorHome,
            AssetTypeLeisure::Caravan => Values\LeadPurpose::caravanLoan(),
            AssetTypeLeisure::Jetski,
            AssetTypeLeisure::BoatMoored,
            AssetTypeLeisure::BoatTrailered => Values\LeadPurpose::boatLoan(),
            AssetTypeLeisure::TrailBikeUnregistered,
            AssetTypeLeisure::MotorbikeRoadRegistered => Values\LeadPurpose::bikeLoan(),
            default => Values\LeadPurpose::other(),
        };
    }

    private function isForBusinessPurposes(QuoteSetting $quoteSetting): bool
    {
        return Values\LoanProduct::tryFrom($quoteSetting->loan_product)
            ?->equals(Values\LoanProduct::commercialAsset()) ?: false;
    }

    private function getLenderResultFromQuote(QuoteSetting $quoteSetting, string $selectedLenderName): ResultData
    {
        return tap(
            ResultData::fromQuoteSetting($quoteSetting)
                ->toCollection()
                ->firstWhere('name', $selectedLenderName),
            fn ($result) => abort_if(
                is_null($result),
                Response::HTTP_BAD_REQUEST,
                'Invalid lender name.'
            )
        );
    }

    private function shouldAddRequestUserToApplication(QuoteSetting $quoteSetting): bool
    {
        return filled($this->request->user())
            && $quoteSetting->owner->isNot($this->request->user())
            && $this->request->user()->attachToUsersOnApplicationCreated();
    }
}
