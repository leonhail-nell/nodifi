<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;

class SampleValidator extends Validator implements ValidatorInterface
{
    private $message = '';

    public function validate($record, $validation_rule): bool
    {
        $messages = ["Hey, I'm passing.", "Nooo, I'm failing."];

        $idx = mt_rand(0, 1);
        $this->message = $messages[$idx];

        return $idx === 0;
    }

    public function message(): string
    {
        return $this->message;
    }
}
