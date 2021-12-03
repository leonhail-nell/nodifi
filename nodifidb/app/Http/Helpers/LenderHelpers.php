<?php

namespace App\Http\Helpers;

use App\Http\Helpers\Tests\CommonHelpers;


class LenderHelpers
{
    const CONFIG_PATH_WINDOWS = 'resources\files\lookup\lenders';
    const CONFIG_PATH_LINUX     = 'resources/files/lookup/lenders';

    public static function aux($resource, $type)
    {
        if ($resource->isNotEmpty()) {

            foreach ($resource as $key => $aux) {

                if ($aux->type == $type) return $aux;

            }

        }
    
    }

    public static function getEnumValues($lender)
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS . '\\' . $lender . '\enum.php' : self::CONFIG_PATH_LINUX . '/' . $lender . '/enum.php';
        $enumMapList = include(base_path($path));

        return $enumMapList;
    }

}