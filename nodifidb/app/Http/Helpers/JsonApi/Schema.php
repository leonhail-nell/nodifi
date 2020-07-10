<?php

namespace App\Http\Helpers\JsonApi;

use Carbon\Carbon;

class Schema
{
    public function configFields($config, $resource)
    {
        $fields = [];

        foreach ($config as $k => $v) {
            $fields[$k] = $this->getCustomFieldFormat($resource->$k, $v['type']);
        }

        return $fields;
    }

    private function getCustomFieldFormat($value, $type) {

        switch ($type) {
            case 'date':
            case 'datetime':
            case 'timestamp':
                $value = $value ? $this->dateFieldFormat($type, $value) : null;
                break;
            case 'json':
                $value = $value ? json_decode($value) : null;
            break;
        }

        return $value;
    }

    private function dateFieldFormat($type, $value)
    {
        $time = ($type == 'date') ? '' : ' H:i:s';
        return Carbon::parse($value)->format('Y-m-d' . $time);
    }
}
