<?php

namespace App\Http\Helpers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CommonHelpers
{
    public static function randomize($data, $limit = null, $customFormatFn = null, $min = 1)
    {
        if (count($data) === 0) {
            return [];
        }

        $limit = is_null($limit) ? count($data) : min(count($data), $limit);

        if ($min > $limit) {
            Console::alert("Min - {$min} cannot be greater than limit - {$limit} (CommonHelpers::randomize())");

            exit();
        }

        $count = mt_rand($min, $limit);

        $randomData = [];

        while ($count > 0) {
            $randIdx = mt_rand(0, count($data) - 1);

            if (! isset($randomData[$randIdx])) {
                $randomData[$randIdx] = $data[$randIdx];
                $count--;
            }
        }

        return is_null($customFormatFn) ? array_values($randomData) : $customFormatFn($randomData);
    }

    public static function oneRandomValue($data)
    {
        $randomData = self::randomize($data, 1);

        return array_pop($randomData);
    }

    /*
        Sample data:
        [
            'param[field1]' => 'val1,val2',
            'param' => 'va1',
        ]
    */
    public static function buildParams($data)
    {
        $parameters = [];

        foreach ($data as $param => $args) {
            $args = self::parseArgs($args);
            $parameters[] = "{$param}={$args}";
        }

        return implode('&', $parameters);
    }

    public static function parseArgs($args)
    {
        $arrArgs = explode(',', $args);

        $formattedArgs = [];

        foreach ($arrArgs as $value) {
            $formattedArgs[] = urlencode($value);
        }

        return implode(',', $formattedArgs);
    }

    public static function jsonToArray($obj)
    {
        return json_decode(json_encode($obj), true);
    }

    public static function isWindows()
    {
        return strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
    }

    public static function dasherizeArr($array, $replace = 'keys')
    {
        return self::arr_str_replace('_', '-', $array, $replace);
    }

    public static function arr_str_replace($str, $withStr, $inArr, $replace = 'keys')
    {
        $formattedAttr = [];

        foreach ($inArr as $key => $value) {
            if ($replace == 'keys') {
                $key = str_replace($str, $withStr, $key);
            } elseif ($replace == 'values') {
                $value = str_replace($str, $withStr, $value);
            } else {
                dd('Argument incorrect. Must only use [keys, values]');
            }

            $formattedAttr[$key] = $value;
        }

        return $formattedAttr;
    }

    /*
        desc: If you want to format the api response data and exclude properties you dont want to print.
        $response : API response
        $keys : keys you want to print
    */

    public static function formatAPIResponse($response, $keys = [])
    {
        $dataResponse = [];
        $content = json_decode($response->content());
        $data = $content->data;

        foreach ($data as $key => $value) {
            if (! isset($value->attributes)) {
                continue;
            }

            $attributes = (array) $value->attributes;
            $dataResponse[] = array_merge(['id' => $value->id], $attributes);
        }

        if (! empty($keys)) {
            $array_keys = array_values($keys);

            if (! in_array('id', $array_keys)) {
                array_push($array_keys, 'id');
            }

            foreach ($dataResponse as $key => $val) {
                foreach ($val as $k => $value) {
                    if (! in_array($k, $array_keys)) {
                        unset($dataResponse[$key][$k]);
                    }
                }
            }
        }

        return $dataResponse;
    }

    public static function printableArr($arr)
    {
        return json_encode($arr, JSON_PRETTY_PRINT);
    }

    /**
     * * NOTE: Some resources (e.g. Parts) don't have any attributes to return. They're tables that only contains relationships
     * * Get ID.
     */
    public static function hasAttributes($content)
    {
        return isset($content->data->attributes);
    }

    public static function truncateTable($name, $staticIdSeeder = false)
    {
        if (! $staticIdSeeder && config('app.env') === 'production') {
            Console::alert('Cannot truncate in production!!');

            exit();
        }

        // Truncate validation tables.
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        /** @var class-string<Model> */
        $modelClass = config("models.tenants.{$name}.class");

        DB::table((new $modelClass())->getTable())->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public static function limitStrLen($str, $startIdx = 0, $length = 200)
    {
        return mb_strimwidth($str, $startIdx, $length, '...');
    }

    public static function buildFilePath($path)
    {
        return implode(DIRECTORY_SEPARATOR, $path);
    }
}
