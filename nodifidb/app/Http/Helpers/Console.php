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

    public static function assertion($string, $result, $alwaysOutput=true) {

	    if ($result) {
		    Console::success("$string: Passed", $alwaysOutput);
	    } else {
		    Console::alert("$string: Failed", $alwaysOutput);
	    }
    }

    public static function log($string, $alwaysOutput=true) {

	    Console::color($string, "\033[0m", $alwaysOutput); // white
    }
    public static function info($string, $alwaysOutput=true) {

	    Console::color($string, "\033[34m", $alwaysOutput); // blue
    }
    public static function alert($string, $alwaysOutput=true) {

	    Console::color($string, "\033[31m", $alwaysOutput); // red
    }
    public static function success($string, $alwaysOutput=true) {

	    Console::color($string, "\033[32m", $alwaysOutput); // green
    }
    public static function warning($string, $alwaysOutput=true) {

	    Console::color($string, "\033[33m", $alwaysOutput); // yellow
	}
	public static function dump($data, $alwaysOutput=true) {
		if ($alwaysOutput || in_array('--debug', $_SERVER['argv'], true)) {
			dump($data);
		}
	}
    public static function color($string, $colour, $alwaysOutput=true) {
		
		if (Console::runningInConsole()) {

			if ($alwaysOutput || in_array('--debug', $_SERVER['argv'], true)) {
	
		        $whiteReset = "\033[0m";
	
		       	fwrite(STDERR, print_r($colour.$string.$whiteReset."\n", TRUE));
			}
		
		}

    }
    public static function h1($string, $alwaysOutput=true) {
	    
		Console::log("--------------------------------------------------------------------------------", $alwaysOutput);
		Console::info($string, $alwaysOutput);
		Console::log("--------------------------------------------------------------------------------", $alwaysOutput);
	    
    }
    public static function h2($string, $alwaysOutput=true) {
	    
		Console::log("--------------------------------------------------------------------------------", $alwaysOutput);
		Console::log($string, $alwaysOutput);
		Console::log("--------------------------------------------------------------------------------", $alwaysOutput);
	    
    }
    
    /*
    *
    * runningInConsole
    *
    * This is to check if the process running was executed via console. 
    * E.g. If not, then it may have been initiited via the browser.
    *
    */
    public static function runningInConsole() {
	    return strpos(php_sapi_name(), 'cli') !== false;
    }
}