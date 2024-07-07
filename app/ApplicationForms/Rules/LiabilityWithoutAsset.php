<?php

declare(strict_types=1);

namespace App\ApplicationForms\Rules;

use App\Models\Application\Liability;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use RuntimeException;

final class LiabilityWithoutAsset implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        throw_unless(
            $value instanceof Liability,
            new RuntimeException('Validated attribute must be a liability.')
        );

        $financialObject = FinancialObject::from($value);

        if ($financialObject->asset) {
            $fail('The liability must not have an attached asset.');
        }

        if ($financialObject->income) {
            $fail('The liability must not have an attached income.');
        }
    }
}
