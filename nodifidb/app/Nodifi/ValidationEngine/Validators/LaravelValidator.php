<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;
use Illuminate\Support\Facades\Validator;

class LaravelValidator extends Validator implements ValidatorInterface
{
    private $message = '';

    protected $data;
    protected $resource;

    public function validate($record, $validation_rule): bool
    {
        $this->resource = $validation_rule->resource;
        $this->data = $validation_rule->data;

        $passed = true;

        $validator = Validator::make($record->toArray(),
                    $this->data['rule']);

        if ($validator->fails()) {
            return $validator->errors();
        }

        $this->message = 'Validator passed.';

        return $passed;
    }

    public function message(): string
    {
        return $this->message;
    }

}