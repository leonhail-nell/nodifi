<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Contracts\Validation\Validator;

class AssisterSubmissionException extends Exception
{
    /** @var \Illuminate\Contracts\Validation\Validator */
    public $validator;

    public function __construct(Validator $validator)
    {
        parent::__construct("Assister Submission Failed. {$validator->errors()->first()}");

        $this->validator = $validator;
    }

    public function render($request)
    {
        return response()->json([
            'message' => $this->getMessage(),
            'fields' => $this->validator->errors()->keys(),
        ], 400);
    }
}
