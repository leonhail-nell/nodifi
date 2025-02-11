<?php

namespace App\Http\Helpers;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Stringable;

class DataHelpers
{
    public static function maxString($maxLength, $string)
    {
        return mb_strimwidth($string, 0, $maxLength, '...');
    }

    public static function sanitizeKeys(array $array, string $case = 'kebab')
    {
        $keys = [];

        foreach ($array as $key => $value) {
            switch ($case) {
                case 'camel':
                    $key = Str::camel($key);

                    break;

                default: // Kebab Case
                    if (is_string($key)) {
                        $key = (strpos($key, ' ') !== false || strpos($key, '_') !== false) ? strtolower($key) : $key;

                        $newKey = str_replace('_', ' ', $key);
                        $newKey = str_replace(' ', '', ucwords($newKey));
                        $newKey = self::fromCamelCase($newKey);

                        $key = $newKey;
                    }

                    break;
            }

            $keys[$key] = $value;

            if (is_array($value)) {
                $keys[$key] = self::sanitizeKeys($value, $case);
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

    public static function arrayValuesToCase(array $input, string $case)
    {
        $output = [];

        foreach ($input as $key => $value) {
            switch ($case) {
                case 'kebab':
                    $output[$key] = self::toKebabCase($value);

                    break;

                case 'snake':
                    $output[$key] = self::toSnakeCase($value);

                    break;

                case 'title':
                    $output[$key] = self::toTitleCase($value);

                    break;
            }
        }

        return $output;
    }

    public static function arrayKeysToCase(array $input, string $case)
    {
        $output = [];

        foreach ($input as $key => $value) {
            switch ($case) {
                case 'kebab':
                    $output[self::toKebabCase($key)] = $value;

                    break;

                case 'snake':
                    $output[self::toSnakeCase($key)] = $value;

                    break;

                case 'title':
                    $output[self::toTitleCase($key)] = $value;

                    break;
            }
        }

        return $output;
    }

    public static function toKebabCase(string $string)
    {
        $string = strtolower(preg_replace('%([A-Z])([a-z])%', '-\1\2', $string));

        // Clean up multiple dashes or whitespaces
        $string = preg_replace("/[\s-]+/", ' ', $string);

        // Convert whitespaces and underscore to dash
        $string = preg_replace("/[\s_]/", '-', $string);

        return $string;
    }

    public static function toSnakeCase(string $string)
    {
        $string = strtolower(preg_replace('%([A-Z])([a-z])%', '-\1\2', $string));

        // Clean up multiple underscores or whitespaces
        $string = preg_replace("/[\s_]+/", ' ', $string);

        // Convert whitespaces and dash to underscore
        $string = preg_replace("/[\s-]/", '_', $string);

        return $string;
    }

    public static function toTitleCase(string $string)
    {
        $string = self::toKebabCase($string);
        $string = str_replace('-', ' ', $string);
        $string = ucwords($string);

        return $string;
    }

    public static function sanitiseConfirmPasswordPayload($payload)
    {
        $dataArray = [];

        foreach ($payload['data']['attributes'] as $key => $data) {
            if ($key == 'password-confirmation') {
                $key = str_replace('-', '_', $key);
            }

            $dataArray['data']['attributes'][$key] = $data;
        }

        return $dataArray;
    }

    public static function sanitizePicklistValues(string $string)
    {
        $string = str_replace(' - ', '_', $string);
        $string = str_replace('-', ' ', $string);
        $string = str_replace('_', ' - ', $string);

        return $string;
    }

    public static function readableRandomString($length = 6)
    {
        $string = '';
        $vowels = ['a', 'e', 'i', 'o', 'u'];
        $consonants = [
            'b', 'c', 'd', 'f', 'g', 'h', 'j', 'k', 'l', 'm',
            'n', 'p', 'r', 's', 't', 'v', 'w', 'x', 'y', 'z',
        ];

        $max = $length / 2;

        for ($i = 1; $i <= $max; $i++) {
            $string .= $consonants[rand(0, 19)];
            $string .= $vowels[rand(0, 4)];
        }

        return $string;
    }

    public static function removeEmptyItemsFromArray($array)
    {
        if (! is_array($array)) {
            return $array;
        }

        return array_filter($array, function ($value) {
            if (is_null($value)) {
                return false;
            }

            if ($value instanceof Stringable) {
                return trim($value->__toString()) !== '';
            }

            if (is_string($value)) {
                return trim($value) !== '';
            }

            return true;
        });
    }

    public static function removeItemByKeyFromArray($keys, $arr)
    {
        $array = array_map(
            function (array $elem) use ($keys) {
                if (! is_array($keys)) {
                    unset($elem[$keys]);

                    return $elem;
                } else {
                    return array_diff_key($elem, array_flip($keys));
                }
            },
            $arr
        );

        return $array;
    }

    public static function removeNullValues($array)
    {
        foreach ($array as $key => $value) {
            $new_array[] = array_filter($value);
        }

        return $new_array ?? [];
    }

    public static function parseDateFormat($date, $format = 'Y-m-d H:i:s')
    {
        $date = Date::parse(strtotime($date))->format($format);

        return $date;
    }

    public static function sanitizeNames($data, $fields = ['FirstName', 'LastName'])
    {
        if (is_array($data)) {
            foreach ($data as $field => $value) {
                if (in_array($field, $fields)) {
                    $data[$field] = str_replace("'", '`', $value);
                }
            }
        } else {
            return str_replace("'", '`', $data);
        }

        return $data;
    }

    /**
     * flattenToEndNodeArrays.
     *
     * Originally created for use in the ApiDocsController
     * Takes a multi-dimensional array (of up to 3 levels deep) e.g...
     *
     * 'a' => [
     *    'b' => [
     *       'c' => [
     *          'd' => [
     *               'dog',
     *               'cat',
     *               'mouse'
     *          ],
     *          'e' => [
     *               'eagle',
     *               'falcon',
     *               'hawk'
     *          ],
     *       ]
     *    ],
     *    'f' => [
     *       'g' => [
     *            'cow',
     *            'pig',
     *            'sheep'
     *       ]
     *    ]
     * ]
     *
     * ... and flattens it to it's lowest depths, using the $glue param to build the array keys e.g. using '.' as the glue ...
     *
     *
     * 'a' => [
     *    'b.c.d' => [
     *         'dog',
     *         'cat',
     *         'mouse'
     *    ],
     *    'b.c.e' => [
     *         'eagle',
     *         'falcon',
     *         'hawk'
     *    ],
     *    'f.g' => [
     *      'cow',
     *      'pig',
     *      'sheep'
     *    ]
     * ]
     */
    public static function flattenToEndNodeArrays($array, $glue)
    {
        $return = [];

        foreach ($array as $key => $value) {
            $returnKey = $key;

            if (self::arrayIsAssociative($array[$key])) {
                foreach ($array[$key] as $key2 => $value2) {
                    if (self::arrayIsAssociative($array[$key][$key2])) {
                        foreach ($array[$key][$key2] as $key3 => $value3) {
                            $return[$key.$glue.$key2.$glue.$key3] = $array[$key][$key2][$key3];
                        }
                    } else {
                        $return[$key.$glue.$key2] = $array[$key][$key2];
                    }
                }
            } else {
                $return[$key] = $array[$key];
            }
        }

        return $return;
    }

    public static function arrayIsAssociative(array $arr)
    {
        if ($arr === []) {
            return false;
        }

        return array_keys($arr) !== range(0, count($arr) - 1);
    }

    public static function changeEnvironmentVariable($key, $value)
    {
        $path = base_path('.env');

        if (is_bool(env($key))) {
            $old = env($key) ? 'true' : 'false';
        } elseif (env($key) === null) {
            $old = 'null';
        } else {
            $old = env($key);
        }

        if (file_exists($path)) {
            file_put_contents($path, str_replace(
                "{$key}=".$old, "{$key}=".$value, file_get_contents($path)
            ));
        }
    }

    public static function setZeroIfNull($value)
    {
        return $value ?? 0;
    }

    public static function getTheNearestNumber(array $groupOfNumbers, $actualNumber): int
    {
        return (int) Arr::last($groupOfNumbers, fn ($number) => $number <= $actualNumber) ?? Arr::last($groupOfNumbers);
    }

    public static function makePrettyException($e)
    {
        return $e->getCode().' "'.$e->getMessage().'" on line '.data_get($e->getTrace(), '0.line').' of file '.data_get($e->getTrace(), '0.file');
    }
}
