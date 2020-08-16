<?php

namespace App\Http\Helpers\Tests;

class CommonHelpers
{
    static function randomize($data, $limit = null, $customFormatFn = null)
    {
        if (empty($data)) return [];

        $limit = is_null($limit) ? count($data) : min(count($data), $limit);
        $count = mt_rand(1, $limit);

        $randomData = [];
        while($count > 0)
        {
            $randIdx = mt_rand(0, count($data) - 1);

            if (!isset($randomData[$randIdx])) {
                $randomData[$randIdx] = $data[$randIdx];
                $count--;
            }
        }

        return is_null($customFormatFn) ? array_values($randomData) : $customFormatFn($randomData);
    }

    /*
        Sample data:
        [
            'param[field1]' => 'val1,val2',
            'param' => 'va1',
        ]
    */
    static function buildParams($data)
    {
        $parameters = [];
        foreach($data as $param => $args)
        {
            $args = self::parseArgs($args);
            $parameters[] = "$param=$args";
        }

        return implode('&', $parameters);
    }

    static function parseArgs($args)
    {
        $arrArgs = explode(',', $args);

        $formattedArgs = [];
        foreach($arrArgs as $value) {
            $formattedArgs[] = urlencode($value);
        }

        return implode(',', $formattedArgs);
    }

    static function jsonToArray($obj) {
        return json_decode(json_encode($obj), true);
    }

    static function isWindows() {
        return strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
    }

    /**
     * * NOTE: Some resources (e.g. Parts) don't have any attributes to return. They're tables that only contains relationships
     * * Get ID
    */
    static function hasAttributes($content) {
        return isset($content->data->attributes);
    }
}