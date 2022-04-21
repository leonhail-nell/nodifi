<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\JsonApi\RequestResource;
use App\Models\Application\ValidationRule;
use App\Nodifi\ValidationEngine\ValidatorInterface;

abstract class Validator implements ValidatorInterface
{
    protected $message = '';
    protected $passed = true;
    protected $kinds;

    public function __construct($kinds = null)
    {
        $this->kinds = $kinds ?: collect();
    }

    public function message(): string
    {
        return $this->message;
    }

    abstract public function validate($resource, $rule): bool;

    public function validateRequest(RequestResource $resource, ValidationRule $rule): void
    {
    }

    public function passed(): bool
    {
        return $this->passed;
    }

    // helper to make (and standardise) the fail/pass message

    protected function makeMessage($passed, $failMessage, $passMessage = 'Validation passed.')
    {
        $limit = 255; // this is the database field limit for validations.message. The insert will break if not limited.

        return $passed ? $passMessage : DataHelpers::maxString($limit, ucfirst($failMessage));
    }

    // helper for message construction (used by extended classes also)

    protected function descMinMax()
    {
        if ($this->min == 0 && $this->max == 0) {
            $message = '0';
        } else {
            $min = $this->min ? "at least {$this->min}" : '';
            $and = ($this->min && $this->max) ? ' and ' : '';
            $max = $this->max ? "no more than {$this->max}" : '';

            $message = $min.$and.$max;
        }

        return $message;
    }
}
