<?php

/**
 * note:
 *
 * * Add functions here that can be accessed globally. An example of this is the laravel config() function.
 */

if (! function_exists('debug'))
{
    /**
     * Output data from request by using debug=name in the query parameter
     *
     * @param  string  $name
     * @param  mixed  $data
     * @return \HttpException|\NotFoundHttpException
     */
    function debug($name, $data)
    {
        // note: from Debug middelware
        if ($name == config('debug.code')) {
            abort(response($data, 418));
        }
    }
}