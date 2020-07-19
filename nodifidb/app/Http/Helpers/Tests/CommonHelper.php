<?php

namespace App\Http\Helpers\Tests;

class CommonHelper
{
    static function randomize($data)
    {
        if (empty($data)) return [];

        $randomCount = rand(1, count($data));

        $randomData = [];
        while($randomCount > 0)
        {
            $randIdx = rand(0, count($data) - 1);

            if (isset($randomData[$randIdx])) { continue; }

            $randomData[$randIdx] = $data[$randIdx];
            $randomCount--;
        }

        return array_values($randomData);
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
}