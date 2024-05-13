<?php

declare(strict_types=1);

namespace App\ApplicationForms\Concerns;

use App\Models\Application\Application;
use Illuminate\Validation\ValidationException;

trait ValidatesApplicationRequests
{
    protected function ensureApplicationHasLoan(Application $application): void
    {
        throw_if(
            is_null($application->loan),
            ValidationException::withMessages([
                'application' => 'Application has no attached loan.',
            ])
        );
    }
}
