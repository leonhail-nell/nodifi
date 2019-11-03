<?php

namespace App\Http\Helpers\Validators;

use App\Http\Helpers\Response\Format\JsonApi\Response;
use \Validator;

class JSONApi
{

    protected $errors;

    public function validate($request, $controller, $validations)
    {
        $attributes = isset($request->data['attributes']) ? $request->data['attributes'] : [];

        switch ($request->method()) {
            case 'GET':
                if(count($attributes) > 0) {
                    if ( ! $this->isValidJsonApiRequestFormat($request->all())) {
                        $this->errors = $this->responseFailJsonApiFormat();
                        return false;
                    }
                }
                break;
            case 'POST':
            case 'PUT':
            case 'Delete':
                if ( ! $this->isValidJsonApiRequestFormat($request->all())) {
                    $this->errors = $this->responseFailJsonApiFormat();
                    return false;
                }
            break;
        }

        if(isset($controller->$validations)) {
            $validator = Validator::make($attributes, $controller->$validations);

            if ($validator->fails()) {
                $this->errors = $this->responseValidationFails($validator->errors());
                return false;
            }
        }

        return true;
    }

    private function isValidJsonApiRequestFormat($inputs)
    {
        if (isset($inputs['data'])) {
            if (isset($inputs['data']['type'])) {
                return true;
            }
        }
        return false;
    }

    private function responseFailJsonApiFormat()
    {
        $response = new Response();
        $response->setErrorFields('code', '400');
        $response->setErrorFields('title', 'Bad Request');
        $response->setErrorFields('details', 'Request payload must be wrapped by `data` key and have at least `type` member');

        return $response->response();
    }


    private function responseValidationFails($errors)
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
