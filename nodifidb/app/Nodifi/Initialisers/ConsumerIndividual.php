<?php

namespace App\Nodifi\Initialisers;

use App\Models\Application\Application;
use App\Nodifi\Initialisers\ApplicationInitialiser;

class ConsumerIndividual extends ApplicationInitialiser
{
    public function handle(): Application
    {
        parent::handle();

        // Ensure that we load the created relationships to avoid requerying later
        $this->application->load('loan', 'people', 'sub', 'calculation', 'occupancies.address');

        return $this->application;
    }
}
