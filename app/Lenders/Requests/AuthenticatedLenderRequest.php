<?php

declare(strict_types=1);

namespace App\Lenders\Requests;

use App\Lenders\Credentials\Credentials;
use App\Models\Application\LenderSubmission;

abstract class AuthenticatedLenderRequest extends LenderRequest
{
    protected Credentials $credentials;

    public function __construct(
        LenderSubmission $submission,
        ?Credentials $credentials = null,
    ) {
        $this->credentials = $credentials ?: Credentials::forApplication($submission->application);

        parent::__construct($submission);
    }
}
