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

    public function __construct()
    {
        $this->errors = new Errors();
    }

    public function setErrorFields($field, $val)
    {
        $this->errors->set($field, $val);
    }

    public function response()
    {
        if($this->errors->hasErrors()) {
            return $this->errors->response();
        }

        return 'sample success';
    }
}
