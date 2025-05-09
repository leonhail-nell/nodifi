<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\Document;
use App\Documents\DataTransferObjects\BestInterestDuty\Broker;
use App\Documents\DataTransferObjects\BestInterestDuty\FullTransparencyPartOne;
use App\Documents\DataTransferObjects\BestInterestDuty\SelectedProduct;
use App\Documents\DataTransferObjects\BestInterestDuty\YourBroker;

/**
 * This is an interim solution for migrating the existing BID PDF Document
 * over to our more general document generation implementation
 *
 * This exists to replace the pieces of the BID PDF that call Salesforce
 */
final readonly class BestInterestDutyDocument implements Document
{
    public function __construct(
        private string $bidFilename,
        private YourBroker $yourBroker,
        private FullTransparencyPartOne $fullTransparencyPartOne,
        private Broker $broker,
        private SelectedProduct $primaryProduct,
        private SelectedProduct $alternativeProduct,
    ) {}

    public function name(): string
    {
        return $this->bidFilename;
    }

    public function data(): array
    {
        return [
            'your_broker' => [
                'Client Name' => $this->yourBroker->clientName,
                'Broker Name' => $this->yourBroker->brokerName,
                'Broker Mobile' => $this->yourBroker->brokerMobile,
            ],
            'full_transparency_p1' => [
                'Origination Fee' => '$'.number_format($this->fullTransparencyPartOne->originationFee, 2),
                'Business Name' => $this->fullTransparencyPartOne->businessName,
            ],
            'broker' => [
                'account' => array_filter([
                    'name' => $this->broker->account->name,
                    'partner_name' => $this->broker->account->partnerName,
                    'full_address' => $this->broker->account->fullAddress,
                    'credit_auth_details' => $this->broker->account->creditAuthDetails,
                    'abn' => $this->broker->account->abn,
                ]),
                'licensee' => $this->broker->licensee ? array_filter([
                    'name' => $this->broker->licensee->name,
                    'full_address' => $this->broker->licensee->fullAddress,
                    'abn' => $this->broker->licensee->abn,
                    'email' => $this->broker->licensee->email,
                    'number' => $this->broker->licensee->number,
                ]) : [],
                'creditType' => $this->broker->creditType,
                'legal_entity_name' => $this->broker->legalEntityName,
                'branding_color' => $this->broker->brandingColour,
                'logo_url' => $this->broker->logoUrl,
                'document_name' => $this->broker->documentName,
            ],
            'selected_product' => [
                'Lender Name' => $this->primaryProduct->lenderName,
                'Lender Class' => $this->primaryProduct->lenderClass,
                'Loan Term' => $this->primaryProduct->loanTerm,
                'Estimated Interest Rate' => $this->primaryProduct->estimatedInterestRate,
                'Required Loan Amount' => $this->primaryProduct->requiredLoanAmount,
                'Estimated Repayment' => $this->primaryProduct->estimatedRepayment,
                'Monthly Repayment' => $this->primaryProduct->monthlyRepayment,
            ],
            'alternative' => [
                'Lender Name' => $this->alternativeProduct->lenderName,
                'Lender Class' => $this->alternativeProduct->lenderClass,
                'Loan Term' => $this->alternativeProduct->loanTerm,
                'Estimated Interest Rate' => $this->alternativeProduct->estimatedInterestRate,
                'Required Loan Amount' => $this->alternativeProduct->requiredLoanAmount,
                'Estimated Repayment' => $this->alternativeProduct->estimatedRepayment,
                'Monthly Repayment' => $this->alternativeProduct->monthlyRepayment,
                'Alternative Summary' => $this->alternativeProduct->alternativeSummary,
            ],
        ];
    }
}
