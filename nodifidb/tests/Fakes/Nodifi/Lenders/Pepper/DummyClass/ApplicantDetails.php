<?php

namespace Tests\Fakes\Nodifi\Lenders\Pepper\DummyClass;

use App\Lenders\Integrations\Pepper\Pepper;
use App\Models\Application\Application;

class ApplicantDetails
{
    use Pepper;

    protected Application $application;

    public function __construct(Application $application)
    {
        $this->application = $application;
    }
}
