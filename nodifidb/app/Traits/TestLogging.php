<?php

namespace App\Traits;

use App\Http\Helpers\Console;

trait TestLogging
{
    protected $show = false;

    protected $description = '';
    protected $scenario = '';
    protected $debug = [];
    protected $result = false;
    protected $expected = '';
    protected $actual = '';

    protected static $scenarioCount = 1;

    public function description($data = '')
    {
        SELF::$scenarioCount = 1; // reset to 1
        Console::h1("DESCRIPTION: $data", $this->show);

        return $this->getOrSet('description', $data);
    }

    public function log()
    {
        $this->require('description');

        $this->require('scenario');
        Console::log("\n================================================================================\n", $this->show);
        Console::h2("SCENARIO " . SELF::$scenarioCount++ .": $this->scenario", $this->show);

        $this->require('result');
        Console::assertion("Result", boolval($this->result), $this->show);

        $this->require('expected');
        Console::log("Expected: {$this->expected}", $this->show);
        $this->require('actual');
        Console::log("Actual: {$this->actual}", $this->show);

        Console::log("--------------------------------------------------------------------------------\n", $this->show);

        $this->require('debug');
        Console::info("DEBUG DATA:", $this->show);
        $this->logFormattedData($this->debug);

        Console::log("================================================================================", $this->show);
    }

    /**
     * FUNCTIONS FOR EACH TEST SCENARIO -----------------------------------------------
     */

    public function scenario($data = '') {
        return $this->getOrSet('scenario', $data);
    }

    public function debug($data = []) {
        return $this->getOrSet('debug', $data);
    }

    public function expected($data = null) {
        return $this->getOrSet('expected', $data);
    }

    public function actual($data = null) {
        return $this->getOrSet('actual', $data);
    }

    public function result($passing = null) {
        // must be boolean
        if (!is_null($passing) && !is_bool($passing)) {
            Console::alert("Result value MUST be boolean (true or false). Value passed => $passing. Please check code."); die();
        }

        return $this->getOrSet('result', $passing);
    }

    // ---------------------------------------------------

    private function require($name) {
        if (!is_bool($this->$name) && empty($this->$name)) { Console::alert("$name not set. Please add the said data for test clarity. Thank you."); }
    }

    private function getOrSet($name, $data)
    {
        $value = empty($data) ? $this->_get($name) : $this->_set($name, $data);

        return $value;
    }

    private function _get($name) {
        return $this->$name;
    }

    private function _set($name, $data)
    {
        $this->$name = $data;

        return null;
    }

    private function logFormattedData($data)
    {
        foreach($data as $name => $value)
        {
            $name = str_replace('_', ' ', ucwords($name, '_'));

            if (is_array($value)) {
                Console::info($name, $this->show);
                Console::log(json_encode($value, JSON_PRETTY_PRINT), $this->show);
            } else {
                Console::log("$name: $value", $this->show);
            }

            Console::log('', $this->show);
        }
    }
}