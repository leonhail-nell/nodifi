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

    public function withRelationship()
    {
        return $this;
    }

    public function setData($d = null)
    {
        $this->data = $d;
        return $this;
    }

    public function response()
    {
        $response['id']   = $this->initial_data->id;
        $response['type'] = isset($this->initial_data->type) ? $this->initial_data->type : 'Uncategorized';

        if (is_countable($this->initial_data)) {
            $response['data'] = $this->formatDataMulti();
        } else {
            $response['data'] = $this->formatDataSingle();
        }

        return $response;
    }

    private function formatDataSingle()
    {
        return null;
    }

    private function formatDataMulti()
    {
        return [];
    }

}
