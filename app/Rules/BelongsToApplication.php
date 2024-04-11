<?php

declare(strict_types=1);

namespace App\Rules;

use App\Models\Application\Application;
use App\Models\Application\Contracts\FamResource;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class BelongsToApplication implements ValidationRule
{
    public const NO_APPLICATION = 'The :attribute is not attached to an application.';

    public const NOT_ON_APPLICATION = 'The :attribute does not belong to the provided application.';

    public function __construct(
        private string $class,
        private ?Application $application = null,
    ) {
        throw_unless(
            is_subclass_of($class, Model::class),
            new RuntimeException("{$class} must be a subclass of Illuminate\Database\Eloquent\Model.")
        );

        throw_unless(
            is_a($class, FamResource::class, allow_string: true),
            new RuntimeException("{$class} must be a FAM resource.")
        );
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $entity = $this->class::find($value);

        match (true) {
            is_null($entity) || is_null($this->application) => null,
            is_null($entity->application) => $fail(self::NO_APPLICATION),
            $entity->application->isNot($this->application) => $fail(self::NOT_ON_APPLICATION),
            default => null
        };
    }
}
