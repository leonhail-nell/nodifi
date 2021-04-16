<?php

namespace App\Nodifi;

use Exception;

abstract class Service
{
    // * Data is set in NodifiServices middleware
    static $requestQueries;

    private const PREFIX = 'run-';

    protected $serviceName = null;
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function commandName()
    {
        // ! Set $serviceName in your service class
        if ( !isset($this->serviceName) ) throw new Exception("Service Name not set.");

        // return self::PREFIX . $this->serviceName; // - use this in API refactoring
        return $this->serviceName;
    }

    public function run()
    {
        if ( !array_key_exists($this->commandName(), self::$requestQueries) ) return;

        $this->runService(self::$requestQueries[$this->commandName()]);
    }

	abstract protected function runService($queryParamValue);
}