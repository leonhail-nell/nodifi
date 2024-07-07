<?php

declare(strict_types=1);

namespace App\ApplicationForms\Rules;

use App\Models\Application\Asset;
use App\Models\Application\Liability;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use RuntimeException;

final class HasKinds implements ValidationRule
{
    /**
     * @param  array<\App\Nodifi\Enum\Kind>  $kinds
     */
    public function __construct(
        private $kinds = [],
    ) {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        throw_unless(
            $value instanceof Liability || $value instanceof Asset,
            new RuntimeException('Validated attribute must be a liability or asset.')
        );

        if (! $value->hasKind(...$this->kinds)) {
            $fail(sprintf(
                'The entity must be one of the following kinds: `%s`.',
                implode('`, `', $this->kinds)
            ));
        }
    }
}
