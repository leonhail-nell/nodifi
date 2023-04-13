<?php

declare(strict_types=1);

namespace App\Lenders\Requests;

use App\Lenders\Credentials\Credentials;
use App\Models\Application\Application;

abstract class SubmitApplicationRequest extends LenderRequest
{
    protected Credentials $credentials;

    public function __construct(Application $application)
    {
        $this->credentials = Credentials::forApplication($application);

        parent::__construct($application);
    }
}
