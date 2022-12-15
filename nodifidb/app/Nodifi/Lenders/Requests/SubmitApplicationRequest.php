<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Requests;

use App\Models\Application\Application;
use App\Nodifi\Lenders\Credentials\Credentials;

abstract class SubmitApplicationRequest extends LenderRequest
{
    protected Credentials $credentials;

    public function __construct(Application $application)
    {
        $this->credentials = Credentials::forApplication($application);

        parent::__construct($application);
    }
}
