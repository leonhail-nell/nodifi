<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    public function setUp(): void {
	    
	    parent::setUp();
	    
	    \Artisan::call('config:clear'); // ensures values from phpunit.xml are used
    }
}
