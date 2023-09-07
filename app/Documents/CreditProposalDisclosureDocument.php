<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\Broker;
use App\Documents\DataTransferObjects\Lender;
use App\Documents\DataTransferObjects\Loan;
use App\Documents\DataTransferObjects\Referrer;
use App\Documents\Document\Document;
use App\Documents\Enums\Template;
use App\Models\Application as Models;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use App\Nodifi\Money\Money;

class CreditProposalDisclosureDocument extends Document
{
    protected Template $template = Template::CreditProposalDisclosureDocument;

    /**
     * @param  Applicant[]  $applicants
     */
    public function __construct(
        public Broker $broker,
        public array $applicants,
        public Lender $lender,
        public Loan $loan,
        public Referrer $referrer
    ) {
    }

    protected function map(): array
    {
        return [
            'broker_name' => $this->broker->name,
            'broker_abn' => $this->broker->abn,
            'broker_acl' => $this->broker->acl,
            'broker_acn' => $this->broker->acn,
            'broker_crn' => $this->broker->crn,
            'broker_trust' => $this->broker->trust,
            'broker_address' => $this->broker->address,
            'broker_phone' => $this->broker->phone,
            'broker_email' => $this->broker->email,
            'broker_aggregator_abn' => $this->broker->aggregator->abn,
            'broker_aggregator_acl' => $this->broker->aggregator->acl,
            'broker_aggregator_name' => $this->broker->aggregator->name,
            'broker_business_entity_name' => $this->broker->name,
            'broker_credit_representative_number' => $this->broker->crn,
            'broker_trading_name' => $this->broker->tradingName ?? $this->broker->name,
            'broker_trust_name' => $this->broker->trust,
            'applicant_1_fullname' => data_get($this->applicants, '0.name'),
            'applicant_2_fullname' => data_get($this->applicants, '1.name', 'Not Applicable'),
            'comission_plan_fee' => $this->referrer->comissionPlanFee,
            'origination_fee_charged' => $this->loan->originationFee,
            'lender' => $this->lender->name,
            'amount_financed' => Money::make($this->loan->amountFinanced)->toDollars(),
            'loan_term' => $this->loan->term.' Months',
            'establishment_fee' => Money::make($this->loan->establishmentFee)->toDollars(),
            'risk_fee' => Money::make($this->loan->riskFee)->toDollars(),
            'ppsr_fee' => Money::make($this->loan->ppsrFee)->toDollars(),
            'total_fees' => Money::make($this->loan->totalFees())->toDollars(),
            'credit_after_fees' => Money::make($this->loan->creditAfterFees())->toDollars(),
            'referral_partner_name' => $this->referrer->name,
            'total_comission_payable' => $this->loan->totalComission,
        ];
    }

    /**
     * @param  \App\Documents\DataTransferObjects\Applicant[]  $applicants
     */
    public static function forAssister(Models\Application $application, array $applicants): self
    {
        return new static(
            broker: Broker::forAssister(),
            applicants: $applicants,
            lender: new Lender($application->creditProposalDisclosure->lender->name),
            loan: Loan::fromLoan($application->loan),
            referrer: Referrer::fromCreditProposalDisclosure($application->creditProposalDisclosure)
        );
    }

    /**
     * @param  \App\Documents\DataTransferObjects\Applicant[]  $applicants
     */
    public static function forDirect(
        Models\Application $application,
        Partner $partner,
        array $applicants,
        Relationship $relationship,
    ): self {
        return new static(
            broker: Broker::fromPartner($partner, $relationship),
            applicants: $applicants,
            lender: new Lender($application->creditProposalDisclosure->lender->name ?: ''),
            loan: Loan::fromLoan($application->loan),
            referrer: Referrer::fromCreditProposalDisclosure($application->creditProposalDisclosure)
        );
    }
}
