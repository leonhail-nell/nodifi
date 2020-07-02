<?php

namespace App\Http\Helpers\JsonApi;

use Illuminate\Support\Facades\Schema;

class Adapter
{
   static function filterFields($resource, $query, $filters)
   {
        // specific whitelisted fields
        $fields = config("jsonapi-v1-adapters.$resource.filter-fields");

        // allow all fields
        if (is_null($fields) || empty($fields)) {
            $resource = config("models.tenants.$resource");
            $fields = Schema::getColumnListing((new $resource)->getTable());
        }

        foreach ($fields as $field) {
            if ($filter = $filters->get($field)) {
                $values = explode(',', $filter);

                foreach ($values as $value) {
                    if (count($values) > 1) {
                        $query->orWhere($field, '=', $value);
                    } else {
                        $query->where($field, $value);
                    }
                }
            }
        }
    }
}
