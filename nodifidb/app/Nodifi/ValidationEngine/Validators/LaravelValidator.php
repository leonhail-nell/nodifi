<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Models\Application\Field;
use App\Nodifi\ValidationEngine\ValidatorInterface;
use App\Nodifi\ValidationEngine\Validators\Validator as BaseValidator;
use Illuminate\Support\Facades\Validator;

class LaravelValidator extends BaseValidator implements ValidatorInterface
{
    protected $message = '';

    protected $data;
    protected $resource;

    public function validate($record, $validation_rule): bool
    {
        $this->resource = $validation_rule->resource;
        $this->data = $validation_rule->data;

        $passed = true;

        // get field specified in the validation rule
        $field = Field::find($validation_rule->field_id);

        $validator = Validator::make($record->toArray(), [ $field->name => $this->data ]);

        if ($validator->fails()) {
            $passed = false;
        }

        $this->message = $passed ? 'Validator passed.' : $validator->errors()->first($field->name);

        return $passed;
    }

    public function message(): string
    {
        return $this->message;
    }

}