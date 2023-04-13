<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckLoanApplication\Applicants;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class RequiredDocument extends FlexibleDataTransferObject
{
    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\LoanDocument[] */
    public array $requiredForApprove;

    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\LoanDocument[] */
    public array $requiredForSettle;

    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\LoanDocument[] */
    public array $requiredForReadyToSettle;
}
