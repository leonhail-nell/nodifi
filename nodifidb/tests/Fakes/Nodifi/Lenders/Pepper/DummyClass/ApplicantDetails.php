<?php

namespace Tests\Fakes\Nodifi\Lenders\Pepper\DummyClass;

use App\Models\Application\Application;
use App\Nodifi\Lenders\Traits\Pepper;

class ApplicantDetails
{
    use Pepper;

    protected Application $application;

    public function __construct(Application $application)
    {
        $this->application = $application;
    }
}
