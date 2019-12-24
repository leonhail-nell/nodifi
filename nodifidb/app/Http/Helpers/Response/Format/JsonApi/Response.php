<?php

namespace App\Http\Helpers\Response\Format\JsonApi;

use App\Http\Helpers\JsonApi\Response\Included;

class Response
{

    protected $data;
    protected $errors;
    protected $meta;
    protected $jsonapi;
    protected $links;
    protected $included;
    //custom vars
    protected $response;

    public function __construct($model = null)
    {
        $this->errors = new Errors();
        $this->data   = new Data($model);
        $this->included = new Included();
    }

    public function init($model)
    {
        $this->data   = new Data($model);

        return $this;
    }

    public function setErrorFields($field, $val)
    {
        $this->errors->set($field, $val);
    }

    private function new()
    {
        if (isset($this->response['data']['attributes'])) {
            unset($this->response['data']['attributes']);
        }
        if (isset($this->response['data']['links'])) {
            unset($this->response['data']['links']);
        }
    }

    public function response($new = false)
    {
        if ($this->errors->hasErrors()) {
            $this->response = $this->errors->response();
        } else {
            $this->build($new);
        }

        return $this->response;
    }

    private function build($new)
    {
        $this->response['data'] = $this->data->response($new);

        /* NOTE: Added condition to only have "included response" if a single resource is requested
            otherwise we'll be returning a possibly massive response payload */
        if ($this->data->isSingleResource() && array_key_exists('relationships', $this->response['data'])) {
            $dataRelationships = $this->response['data']['relationships'];
            $this->response['included'] = $this->included->buildResources($dataRelationships)->response();
        }
    }
}
