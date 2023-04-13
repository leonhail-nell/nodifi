<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Response;

use App\Concerns\CastsFromSaloon;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckLoanApplication\SettlementDetail;
use App\Lenders\Integrations\Wisr\Enum\LoanApplicationStatus;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class CheckLoanApplicationStatus extends FlexibleDataTransferObject
{
    use CastsFromSaloon;

    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckLoanApplication\Applicant[] */
    public array $applicants;

    public ?string $description;

    public ?int $loanId;

    public SettlementDetail $settlementDetails;

    public bool $suggestJointLoan;

    public bool $equifaxHardEnquiryPerformed;

    public bool $illionHardEnquiryPerformed;

    public LoanApplicationStatus $status;

    public string $wisrApplicationId;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'status' => LoanApplicationStatus::from($parameters['status']),
        ]));
    }
}
