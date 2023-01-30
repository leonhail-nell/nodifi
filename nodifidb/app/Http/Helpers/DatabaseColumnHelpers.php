<?php

namespace App\Http\Helpers;

use Illuminate\Support\Facades\Schema;

class DatabaseColumnHelpers
{
    /**
     * retrieves an array of columns of a resource provided an exclusion list.
     *
     * @param  string  $resource
     * @param  array  $exlude_arr
     * @return array
     */
    public function getTableColumns(string $resource, array $exlude_arr): array
    {
        $col_arr = [];

        foreach (Schema::getColumnListing($resource) as $data) {
            if (! in_array($data, $exlude_arr)) {
                array_push($col_arr, $data);
            }
        }

        return $col_arr;
    }
}
