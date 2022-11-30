<?php

namespace Tests\Concerns;

use Illuminate\Contracts\Console\Kernel;
use Money\PHPUnit\Comparator;
use SebastianBergmann\Comparator\Factory;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        Factory::getInstance()->register(new Comparator);

        return $app;
    }
}
