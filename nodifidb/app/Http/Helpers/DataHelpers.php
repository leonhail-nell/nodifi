<?php

namespace App\Http\Helpers;

class DataHelpers
{
    public static function maxString($maxLength, $string)
    {
        return mb_strimwidth($string, 0, $maxLength, "...");
    }

    public static function sanitize_keys(array $array)
    {
        $keys = array();

        foreach ($array as $key => $value) {

            $key = (strpos($key, ' ') !== false) ? strtolower($key) : $key;

            $newKey = str_replace(' ', '', ucwords($key));
            $newKey = (!ctype_upper($newKey)) ? strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $newKey)) : $newKey;
            $newKey = str_replace('_', '-', strtolower($newKey));

            $keys[$newKey] = $value;

            if (is_array($value)) {
                $keys[$newKey] = self::sanitize_keys($value);
            }
        }

        return $keys;
    }

}
