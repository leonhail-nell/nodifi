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

    public function setErrorFields($field, $val)
    {
        $this->errors->set($field, $val);
    }

    public function new()
    {
        $response['id']   = $this->response['id'];
        $response['tyoe'] = $this->response['type'];

        return $this->response($response);
    }

    public function response($alteredResponse = null)
    {
        if ($this->errors->hasErrors()) {
            $this->response = $this->errors->response();
        } else {
            $this->response = $this->data->response();
        }

        return $this->response;
    }
}
