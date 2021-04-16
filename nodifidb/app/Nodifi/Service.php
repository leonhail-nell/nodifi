<?php

namespace App\Nodifi;

use Exception;

abstract class Service
{
    // * Data is set in NodifiServices middleware
    static $requestQueries;

    private const PARAM_PREFIX = 'run-';

    protected $data;
    protected $isQueryService;
    protected $paramName = null;

    public function __construct($data, $isQueryService = true)
    {
        $this->data = $data;
        $this->isQueryService = $isQueryService;
    }

    private function isQueryAndParamNotFound()
    {
        return $this->isQueryService && !array_key_exists($this->paramName(), self::$requestQueries);
    }

    protected function paramName()
    {
        // ! Set $paramName in your service class
        if ( !isset($this->paramName) ) throw new Exception("Parameter Name not set in your Service Class.");

        // return self::PARAM_PREFIX . $this->paramName; // - use this in API refactoring
        return $this->paramName;
    }

    protected function paramValue()
    {
        return self::$requestQueries[$this->paramName()] ?? null;
    }

    public function run()
    {
        if ( $this->isQueryAndParamNotFound() ) return;

        $this->runService();
    }

	abstract protected function runService();
}