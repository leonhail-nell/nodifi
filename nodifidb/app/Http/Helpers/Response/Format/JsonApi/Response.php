<?php

namespace App\Http\Helpers\Response\Format\JsonApi;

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
        if (isset($this->response['data']['relationships'])) {
            unset($this->response['data']['relationships']);
        }
    }

    public function response($new = false)
    {
        if ($this->errors->hasErrors()) {
            $this->response = $this->errors->response();
        } else {
            $this->response = $this->data->response();
        }

        if ($new) {
            $this->new();
        }

        return $this->response;
    }
}
