<?php

namespace App\Http\Helpers;

use Illuminate\Support\Facades\Schema;

class DatabaseColumnHelpers {
    
    /**
     * retrieves an array of columns of a resource provided an exclusion list
     *
     * @param String $resource
     * @param Array $exlude_arr
     * @return Array
     */
    public function getTableColumns(String $resource, Array $exlude_arr) : Array {
        
        $col_arr = [];
        
        foreach ( Schema::getColumnListing($resource) as $data ) {
            if (!in_array($data, $exlude_arr)) {
                array_push($col_arr, $data);
            }
        }
        
        return $col_arr;
        
    }
    
}