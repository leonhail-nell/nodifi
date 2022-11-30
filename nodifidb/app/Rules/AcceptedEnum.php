<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class AcceptedEnum implements Rule
{
    /** @var class-string<\Spatie\Enum\Enum>|callable */
    protected $enum;

    /**
     * @param  class-string<\Spatie\Enum\Enum>|callable  $enum
     */
    public function __construct($enum)
    {
        $this->enum = $enum;
    }

    public function passes($attribute, $value)
    {
        if (is_callable($this->enum)) {
            return call_user_func($this->enum, $value);
        }

        return in_array($value, array_keys(call_user_func([$this->enum, 'toArray'])));
    }

    public function message()
    {
        $message = 'Invalid enum value for :attribute.';

        if (! is_callable($this->enum)) {
            $message .= " Valid options are `{$this->options()}`.";
        }

        return $message;
    }

    protected function options(): string
    {
        return implode('`, `', array_keys(call_user_func([$this->enum, 'toArray'])));
    }
}
