<?php

namespace App\Nodifi\Initialisers;

use App\Models\Application\Application;
use Illuminate\Support\Arr;

class ConsumerIndividual extends ApplicationInitialiser
{
    public function handle(): Application
    {
        parent::handle();

        // Ensure that we load the created relationships to avoid requerying later
        $this->application->load('group', 'loan', 'people', 'assisterSubmissions', 'calculation', 'occupancies.address');

        return $this->application;
    }

    protected function associateApplicants(): void
    {
        if (! empty($this->applicants)) {
            $this->application->people()->primaryApplicant()->update(Arr::first($this->applicants));

            // Add the remaining applicants as associated people
            collect($this->applicants)->slice(1)->each(function ($applicant) {
                $this->application->people()->create($applicant);
            });
        }
    }
}
