<?php

namespace App\Nodifi\ValidationEngine\Validators;

class SampleValidator extends Validator
{
    protected $message = '';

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
