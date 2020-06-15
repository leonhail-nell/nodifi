<?php

namespace App\Helpers;

class Console
{
    /*
	*
	* Colour coded console log functions. use in Seeders, unit tests etc (anything that outputs to the console)
	*   
    */
    
    public static function assertion($string, $result) {
	    
	    if ($result) {
		    Console::success("$string: Passed");
	    } else {
		    Console::alert("$string: Failed");
	    }
    }
    
    public static function log($string) {
	    
	    Console::color($string, "\033[0m"); // white
    }
    public static function info($string) {
	    
	    Console::color($string, "\033[34m"); // blue
    }
    public static function alert($string) {
	    
	    Console::color($string, "\033[31m"); // red
    }
    public static function success($string) {
	    
	    Console::color($string, "\033[32m"); // green
    }
    public static function warning($string) {
	    
	    Console::color($string, "\033[33m"); // yellow
    }
    public static function color($string, $colour) {
	    
        $whiteReset = "\033[0m";
        
       	fwrite(STDERR, print_r($colour.$string.$whiteReset."\n", TRUE));
    }
}