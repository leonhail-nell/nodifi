<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications;

use App\Nodifi\Support\Specifications\Concerns\FailsIfErrorsArePresent;
use App\Nodifi\Support\Specifications\Concerns\LogicalConjunction;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Validator as ValidationValidator;

abstract class ValidatorSpecification implements Contracts\Specification
{
    use FailsIfErrorsArePresent;
    use LogicalConjunction;

    private const string REQUIRED_RULE_NAME = 'Required';

    abstract protected function rules(): array;

    abstract protected function data(): array;

    public function run(): array
    {
        $validator = $this->withValidator(Validator::make(
            $this->data(),
            $this->rules(),
            $this->messages(),
            $this->attributes(),
        ));

        return collect($validator->errors()->toArray())
            ->map(fn ($errors, $field) => collect($errors)
                ->map(fn (string $error, int $i) => $this->transform(
                    message: new SpecificationMessage(
                        specification: static::class,
                        name: $this->attributes()[$field] ?? $field,
                        message: $error,
                        isMissing: (array_keys($validator->failed()[$field] ?? [])[$i] ?? '') === self::REQUIRED_RULE_NAME,
                    ),
                    field: $field,
                    errorName: (string) (array_keys($validator->failed()[$field] ?? [])[$i] ?? ''),
                    errorMessage: $error,
                ))
                ->values()
                ->all()
            )
            ->flatten()
            ->values()
            ->all();
    }

    protected function messages(): array
    {
        return [];
    }

    protected function attributes(): array
    {
        return [];
    }

    protected function transform(
        SpecificationMessage $message,
        string $field,
        string $errorName,
        string $errorMessage,
    ): SpecificationMessage {
        return $message;
    }

    protected function withValidator(
        ValidationValidator $validator,
    ): ValidationValidator {
        return $validator;
    }
}
