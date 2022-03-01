<?php

namespace App\Http\Helpers;

class Console
{
    /*
     *
     * Colour coded console log functions. use in Seeders, unit tests etc (anything that outputs to the console)
     *
     * $alwaysOutput : set to false if you ONLY want to output when the --debug flag is included in the console command. Is true by default
     */

    public static function assertion($string, $result, $alwaysOutput = true)
    {
        if ($result) {
            Console::success("$string: Passed", $alwaysOutput);
        } else {
            Console::alert("$string: Failed", $alwaysOutput);
        }
    }

    public static function log($string, $alwaysOutput = true)
    {
        Console::color($string, "\033[0m", $alwaysOutput); // white
    }

    public static function info($string, $alwaysOutput = true)
    {
        Console::color($string, "\033[34m", $alwaysOutput); // blue
    }

    public static function alert($string, $alwaysOutput = true)
    {
        Console::color($string, "\033[31m", $alwaysOutput); // red
    }

    public static function success($string, $alwaysOutput = true)
    {
        Console::color($string, "\033[32m", $alwaysOutput); // green
    }

    public static function warning($string, $alwaysOutput = true)
    {
        Console::color($string, "\033[33m", $alwaysOutput); // yellow
    }

    public static function dump($data, $alwaysOutput = true)
    {
        if ($alwaysOutput || in_array('--debug', $_SERVER['argv'], true)) {
            dump($data);
        }
    }

    public static function color($string, $colour, $alwaysOutput = true)
    {
        if (Console::runningInConsole()) {
            if ($alwaysOutput || in_array('--debug', $_SERVER['argv'], true)) {
                $whiteReset = "\033[0m";

                fwrite(STDERR, print_r($colour.$string.$whiteReset."\n", true));
            }
        }
    }

    public static function h1($string, $alwaysOutput = true)
    {
        Console::log('--------------------------------------------------------------------------------', $alwaysOutput);
        Console::info($string, $alwaysOutput);
        Console::log('--------------------------------------------------------------------------------', $alwaysOutput);
    }

    public static function h2($string, $alwaysOutput = true)
    {
        Console::log('--------------------------------------------------------------------------------', $alwaysOutput);
        Console::info($string, $alwaysOutput);
        Console::log('--------------------------------------------------------------------------------', $alwaysOutput);
    }

    /*
     *
     * runningInConsole
     *
     * This is to check if the process running was executed via console.
     * E.g. If not, then it may have been initiited via the browser.
     *
     */
    public static function runningInConsole()
    {
        return strpos(php_sapi_name(), 'cli') !== false;
    }

    /**
     * Console log functions.
     *
     * @return void
     */
    public static function logTitle($name, $debug = false)
    {
        self::h1('Testing: '.$name.'Validator', $debug);
    }

    public static function logScenario($name, $debug = false)
    {
        self::h2($name, $debug);
    }

    public static function logRule($resource, $rule, $debug = false)
    {
        self::info("Rule Resource: $resource", $debug);
        self::info('Rule data:', $debug);
        self::log(json_encode($rule->toArray()['data'], JSON_PRETTY_PRINT), $debug);
    }

    public static function logResult($record, $result, $expectedResult, $debug = false)
    {
        // make sure value is visible for log

        if (! $result) {
            $result = '0 (Fail)';
        } else {
            $result = '1 (Pass)';
        }

        if (! $expectedResult) {
            $expectedResult = '0 (Fail)';
        } else {
            $expectedResult = '1 (Pass)';
        }

        self::info('Validatable:', $debug);
        self::log(json_encode($record, JSON_PRETTY_PRINT), $debug);
        self::info("Validator Result: $result", $debug);
        self::info("Expected Result: $expectedResult", $debug);
        self::assertion('Unit Test Result', ($result == $expectedResult), $debug);
    }

    public static function logValidationsPassedResult($result, $expectedResult, $debug = false)
    {
        if (! $result) {
            $result = '0 (Fail)';
        } else {
            $result = '1 (Pass)';
        }

        if (! $expectedResult) {
            $expectedResult = '0 (Fail)';
        } else {
            $expectedResult = '1 (Pass)';
        }

        self::info('validations.passed', $debug);
        self::info(" - Expected Result: $expectedResult", $debug);
        self::info(" - Validator Result: $result", $debug);
        self::assertion(' - Unit Test Result: ', ($result == $expectedResult), $debug);
    }

    public static function logValidationsMessageResult($resultMessage, $expectedMessage, $debug = false)
    {
        self::info('validations.message', $debug);
        self::info(" - Expected Result: $expectedMessage", $debug);
        self::info(" - Validator Result: $resultMessage", $debug);
        self::assertion(' - Unit Test Result: ', ($resultMessage === $expectedMessage), $debug);
    }
}
