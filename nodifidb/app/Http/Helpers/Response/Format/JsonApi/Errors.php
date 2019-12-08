<?php

namespace App\Http\Helpers\Response\Format\JsonApi;

use App\Http\Helpers\ClassHelpers;

class Errors
{

    protected $id;
    protected $links;
    protected $status;
    protected $code;
    protected $title;
    protected $details;
    protected $source;
    protected $meta;
    // Custom fields outside to JSON:API specific error variables
    protected $file;
    protected $line;

    public function response()
    {
        $response = [];

        $class   = new ClassHelpers();
        $props = $class->getProperties(Errors::class);

        foreach($props as $p) {
            if($this->{$p->name}) {
                $response['errors'][$p->name] = $this->{$p->name};
            }
        }

        return $response;
    }

    public function set($id, $val)
    {
        $this->$id = $val;
    }

    public function hasErrors()
    {
       return count($this->response()) > 0;
    }
}
