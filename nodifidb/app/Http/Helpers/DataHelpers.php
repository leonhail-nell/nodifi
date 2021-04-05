<?php

namespace App\Http\Helpers;

class DataHelpers
{
    public static function maxString($maxLength, $string)
    {
        return mb_strimwidth($string, 0, $maxLength, "...");
    }

    public static function sanitizeKeys(array $array)
    {
        $keys = array();

        foreach ($array as $key => $value) {
            
            if(is_string($key)){
                
                $key = (strpos($key, ' ') !== false || strpos($key, '_') !== false) ? strtolower($key) : $key;
            
                $newKey = str_replace('_', ' ', $key);
                $newKey = str_replace(' ', '', ucwords($newKey));
                $newKey = self::fromCamelCase($newKey);
                
                $key = $newKey;
                
            }
            
            $keys[$key] = $value;

            if (is_array($value)) {
                $keys[$key] = self::sanitizeKeys($value);
            }
        }

        return $keys;
    }
    
    public static function fromCamelCase(string $string)
    {
        preg_match_all('!([A-Z][A-Z0-9]*(?=$|[A-Z][a-z0-9])|[A-Za-z][a-z0-9]+)!', $string, $matches);
        $str = $matches[0];
        
        foreach ($str as &$match) {
          $match = $match == strtoupper($match) ? strtolower($match) : lcfirst($match);
        }
        
        return implode('-', $str);
    }
    
    public static function arrayValuesToCase(array $input, string $case) {
	    
	    $output = [];
	    
	    foreach($input as $key => $value) {
	    
		    switch ($case) {
			    
			    case "kebab":
			    	$output[$key] = self::toKebabCase($value);
			    	break;
			    case "snake":
			    	$output[$key] = self::toSnakeCase($value);
			    	break;
			    case "title":
			    	$output[$key] = self::toTitleCase($value);
			    	break;
		    }
	    }
	    
	    return $output;
	    
    }
    
    public static function arrayKeysToCase(array $input, string $case) {
	    
	    $output = [];
	    
	    foreach($input as $key => $value) {
	    
		    switch ($case) {
			    
			    case "kebab":
			    	$output[self::toKebabCase($key)] = $value;
			    	break;
			    case "snake":
			    	$output[self::toSnakeCase($key)] = $value;
			    	break;
			    case "title":
			    	$output[self::toTitleCase($key)] = $value;
			    	break;
		    }
	    }
	    
	    return $output;
	    
    }
    
    public static function toKebabCase(string $string)
    {
	    $string = strtolower(preg_replace('%([A-Z])([a-z])%', '-\1\2', $string));
	    
	    //Clean up multiple dashes or whitespaces
	    $string = preg_replace("/[\s-]+/", " ", $string);
	    
	    //Convert whitespaces and underscore to dash
	    $string = preg_replace("/[\s_]/", "-", $string);
	    
	    return $string;
    }
    
    public static function toSnakeCase(string $string)
    {
	    $string = strtolower(preg_replace('%([A-Z])([a-z])%', '-\1\2', $string));
	    
	    //Clean up multiple underscores or whitespaces
	    $string = preg_replace("/[\s_]+/", " ", $string);
	    
	    //Convert whitespaces and dash to underscore
	    $string = preg_replace("/[\s-]/", "_", $string);
	    
	    return $string;
    }
    
    public static function toTitleCase(string $string)
    {
	    $string = self::toKebabCase($string);
	    $string = str_replace("-", " ", $string);
		$string = ucwords($string);
	    
	    return $string;
    }
    
    public static function sanitiseConfirmPasswordPayload($payload)
    {
        $dataArray = array();
        
        foreach($payload['data']['attributes'] as $key => $data){
            if($key == "password-confirmation")
                $key = str_replace("-","_",$key);
            
            $dataArray['data']['attributes'][$key] = $data;
        }
        
        return $dataArray;
    } 
    
    public static function sanitizePicklistValues(string $string)
    {
        $string = str_replace(" - ", "_", $string);
        $string = str_replace("-", " ", $string);
        $string = str_replace("_", " - ", $string);
        
        return $string;
    }
    
}
