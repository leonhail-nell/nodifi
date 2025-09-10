<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Notifications\Applications\CustomerApplicationSubmitted;
use InvalidArgumentException;

final readonly class SubmitCustomerApplication
{
    public function __invoke(Application $application, Person $submittingApplicant): Application
    {
        throw_unless(
            filled($broker = $application->owner),
            new InvalidArgumentException('Application must have an owner to submit.')
        );

        $application->update([
            'fact_find_locked' => true,
        ]);

        $broker->notify(new CustomerApplicationSubmitted($application, $submittingApplicant));

        return $application->refresh();
    }
}
