<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Response;

use App\Concerns\CastsFromSaloon;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class SubmitLoanApplication extends FlexibleDataTransferObject
{
    use CastsFromSaloon;

    public ?int $loanId;

    public ?string $brokerReferenceLoanId;

    public ?string $broker;

    public ?string $submissionStatus;

    public ?array $errors;

    public ?string $note;

    public ?array $additionalDetails;

    public ?string $createdAt;
}
