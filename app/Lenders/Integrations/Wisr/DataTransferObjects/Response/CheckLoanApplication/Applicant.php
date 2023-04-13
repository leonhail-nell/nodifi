<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckLoanApplication;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckLoanApplication\Applicants\RequiredDocument;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class Applicant extends FlexibleDataTransferObject
{
    public ?RequiredDocument $requiredDocuments;

    public ?string $firstName;

    public ?string $middleName;

    public ?string $lastName;

    public ?string $email;
}
