<?php

namespace App\Initialisers;

use App\Models\Application\Application;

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
