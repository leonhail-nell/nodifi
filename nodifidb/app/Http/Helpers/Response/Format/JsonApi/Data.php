<?php

namespace App\Http\Helpers\Response\Format\JsonApi;

Class Data
{

    // JSON:API Specific Vars
    protected $data;
    // Custom vars
    protected $initial_data;

    public function __construct($model = null)
    {
        $this->initial_data = $model;
    }

    public function response()
    {
        if (is_countable($this->initial_data)) {
            $response['data'] = $this->multiResource($this->initial_data);
        } else {
            $response['data'] = $this->singleResource($this->initial_data);
        }

        return $response;
    }

    private function singleResource($data)
    {
        if ($data) {
            return $this->format($data->toArray());
        }
        return null;
    }

    private function multiResource($data)
    {
        $dataSet = [];

        if (count($data) > 0) {
            foreach ($data as $d) {
                $dataSet[] = $this->format($d->toArray(), $d);
            }
            return $dataSet;
        }

        return [];
    }

    private function format($data, $refData = false)
    {
        $reference_data = $refData ? $refData : $this->initial_data;

        $response['id']         = $reference_data->id;
        $response['type']       = isset($reference_data->type) ? $reference_data->type : 'uncategorized';
        $response['attributes'] = $this->setAttributes($data);

        //TODO: make function for this
        $links['self'] = isset($reference_data->baseRoute) ? route($reference_data->baseRoute) . '/' . $response['id'] : null;

        $response['links'] = $links;

        return $response;
    }

    private function setAttributes($data)
    {
        $attributes = [];

        foreach ($data as $k => $d) {
            switch ($k) {
                case 'id':
                    break;
                default:
                    $attributes[$k] = $d;
                    break;
            }
        }

        return $attributes;
    }

}
