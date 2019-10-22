<?php

namespace App\Http\Helpers\Validators;

use App\Http\Helpers\Response\Format\JsonApi\Response;
use \Validator;

class JSONApi
{

    protected $errors;

    public function validate($request, $validations)
    {
        $validator = Validator::make($request->all(), $validations);

        if ($validator->fails()) {
            $this->errors = $this->responseFormat($validator->errors());
            return false;
        }
        return true;
    }

    private function responseFormat($errors)
    {
        $response = new Response();
        $response->setErrorFields('code', '400');
        $response->setErrorFields('title', 'Validation Error');
        $response->setErrorFields('details', json_encode($errors));

        return $response->response();
    }

    public function errors()
    {
        return $this->errors;
    }
}
