<?php

namespace App\Lender;

use App\Lender\Submission\PendingSubmission;
use App\Models\Application\Application;

class Submit
{
    public static function loan(Application $application): PendingSubmission
    {
        return new PendingSubmission($application);
    }
}
