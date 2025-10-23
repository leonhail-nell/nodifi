<?php

namespace App\Rules;

use App\Nodifi\Lixi\Exceptions\PackageValidationException;
use App\Nodifi\Lixi\LixiDataTransferObjectError;
use App\Nodifi\Lixi\LixiPackage;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\ValidatorAwareRule;
use Illuminate\Validation\Validator;

class ValidLixiPackage implements ValidationRule, ValidatorAwareRule
{
    /**
     * The validator instance.
     *
     * @var \Illuminate\Validation\Validator
     */
    protected $validator;

    public function __construct(protected string $prefix = '') {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $package = LixiPackage::make($value);

            // Calling this will either return an `\App\Nodifi\Lixi\Resources\Contracts\Applicant` instance,
            // or throw an `\Illuminate\Validation\ValidationException` exception, and bail on processing.
            $package->applicant();
        } catch (LixiDataTransferObjectError $e) {
            $fail($e->getMessage());
        } catch (PackageValidationException $e) {
            $this->validator->errors()->add("{$this->prefix}{$e->key}", $e->getMessage());
        }
    }

    /**
     * Set the current validator.
     */
    public function setValidator(Validator $validator)
    {
        $this->validator = $validator;

        return $this;
    }
}
