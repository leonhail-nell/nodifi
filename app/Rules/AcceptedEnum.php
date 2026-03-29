<?php

namespace App\Rules;

use BadMethodCallException;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Spatie\Enum\Enum;

class AcceptedEnum implements ValidationRule
{
    /** @var class-string<\Spatie\Enum\Enum>|callable */
    protected $enum;

    protected ?string $value;

    /**
     * @param  class-string<\Spatie\Enum\Enum>|callable  $enum
     */
    public function __construct($enum)
    {
        $this->enum = $enum;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $this->value = $value;

        if ($this->isConfigEnum()) {
            if (! $this->validateConfigEnum()) {
                $fail($this->message());
            }

            return;
        }

        if (! $this->validateEnum()) {
            $fail($this->message());
        }
    }

    protected function message()
    {
        $message = 'Invalid enum value for :attribute.';

        if (! is_callable($this->enum)) {
            $message .= " Valid options are `{$this->options()}`.";
        }

        return $message;
    }

    protected function options(): string
    {
        if ($this->isConfigEnum()) {
            $options = config($this->configKey());
        } else {
            $options = array_keys(call_user_func([$this->enum, 'toArray']));
        }

        return implode('`, `', $options);
    }

    private function isConfigEnum(): bool
    {
        if (is_callable($this->enum)) {
            return false;
        }

        return Str::startsWith($this->enum ?: '', 'config:');
    }

    private function validateConfigEnum(): bool
    {
        $key = $this->configKey();

        if (blank($values = config($key))) {
            throw new InvalidArgumentException("Configuration key `{$key}` does not exist.");
        }

        return in_array($this->value, $values);
    }

    private function configKey(): string
    {
        return Str::after($this->enum, 'config:');
    }

    /**
     * @throws \InvalidArgumentException
     */
    private function validateEnum(): bool
    {
        if (blank($this->enum)) {
            throw new InvalidArgumentException('No enum class passed.');
        }

        if (is_callable($this->enum)) {
            return call_user_func($this->enum, $this->value);
        }

        if (! class_exists($this->enum)) {
            throw new InvalidArgumentException("Enum `{$this->enum}` does not exist.");
        }

        if (! is_subclass_of($this->enum, Enum::class)) {
            throw new InvalidArgumentException(
                sprintf('Enum `%s` must extend `%s`', $this->enum, Enum::class)
            );
        }

        if (is_null($this->value)) {
            return false;
        }

        try {
            call_user_func_array([$this->enum, 'from'], [$this->value]);

            return true;
        } catch (BadMethodCallException $e) {
            return false;
        }
    }
}
