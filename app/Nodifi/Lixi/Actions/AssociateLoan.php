<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Enums\Applications\ProductType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Enums\YesNo;
use App\Models\Application\Loan as ApplicationLoan;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Lixi\Enum\ReferralType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

class AssociateLoan extends LixiAction
{
    protected ?ReferralHubLoanType $loanType;

    public function execute(): void
    {
        $this->loanType = ReferralHubLoanType::tryFromName($this->request->input('loans.loanType') ?: '');

        $loanDetails = $this->getPackage()->loanDetails();

        $this->getApplication()->loan()->save(ApplicationLoan::make()->forceFill([
            'kind_id' => $this->getLoanKind(),
            'loan_type' => $this->getLoanType()->value,
            'product_type' => $productType = ProductType::fromLixiLoanType($this->getPackage()->loanDetails()->loanType, $this->isFinanceForBusinessPurposes()),
            'lead_purpose' => $this->request->input('loans.product'),
            'finance_for_business_purposes' => (YesNo::fromBooleanValue($this->isFinanceForBusinessPurposes()) ?: YesNo::No)->value,
            'actual_required_loan_amount' => ($productType->isSecured() === false && $this->isFinanceForBusinessPurposes()) ? $loanDetails->amountRequested : null,
            'requested_balloon' => $loanDetails->balloonRepaymentAmount,
            'requested_required_loan_amount' => $this->isFinanceForBusinessPurposes() === false ? $loanDetails->amountRequested : null,
            'requested_term_months' => $loanDetails->term?->toMonths(),
        ]));
    }

    protected function isFinanceForBusinessPurposes(): bool
    {
        if ($this->getPackage()->loanDetails()->loanPurpose?->isForBusinessPurposes() ?: false) {
            return true;
        }

        if ($this->getPackage()->applicant()->isBusiness()) {
            return true;
        }

        if ($this->request->enum('referralTypeId', ReferralType::class) === ReferralType::MyCrmCoPilot) {
            return true;
        }

        return $this->loanType?->isFinanceForBusiness() ?: false;
    }

    protected function getLoanType(): LoanType
    {
        return match (true) {
            filled($this->loanType) => $this->loanType->toLoanType(),
            $this->request->filled('loans.type') => LoanType::from($this->request->input('loans.type')),
            $this->request->input('loans.application_type') === ApplicationType::commercialLending()->value => LoanType::unknown(),
            filled($loanType = $this->getPackage()->loanDetails()->loanType) => LoanType::tryFrom($loanType->toNodifi() ?: '') ?: LoanType::assetFinance(),
            default => LoanType::assetFinance(),
        };
    }

    private function getLoanKind(): string
    {
        if ($this->request->has('loans.kind')) {
            return $this->request->input('loans.kind');
        }

        if ($this->loanType?->isFinanceForBusiness() === true) {
            $applicant = $this->getPackage()->applicant();

            if ($applicant instanceof TrustApplicant) {
                return (string) Loan::trust()->value;
            }

            if ($applicant instanceof CompanyApplicant) {
                return (string) match (true) {
                    $applicant->businessStructure?->isPartnership() => Loan::partnership()->value,
                    $applicant->businessStructure?->isSoleTrader() => Loan::soleTrader()->value,
                    default => Loan::company()->value,
                };
            }

            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant $applicant */
            if ($this->isSoleTrader($applicant)) {
                return (string) Loan::soleTrader()->value;
            }
        }

        return (string) Loan::individual()->value;
    }

    private function isSoleTrader(PersonApplicant $applicant): bool
    {
        if (! $applicant->isSelfEmployed()) {
            return false;
        }

        if (is_null($employment = $applicant->primaryEmployment())) {
            return false;
        }

        if ($employment instanceof NotEmployed) {
            return false;
        }

        if (blank($employment->x_Employer)) {
            return false;
        }

        /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany|null $employer */
        $employer = $this->getRelatedEntity($employment->x_Employer);

        return $employer?->businessStructure?->isSoleTrader() ?: false;
    }
}
