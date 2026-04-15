<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * @link https://asic.gov.au/for-business/registering-a-company/steps-to-register-a-company/australian-company-numbers/australian-company-number-digit-check/#:~:text=The%20Australian%20Company%20Number%20(ACN,block%20separated%20by%20a%20blank.
 */
class Acn implements ValidationRule
{
    protected const WEIGHTS = [8, 7, 6, 5, 4, 3, 2, 1, 0];

    /**
     * Run the validation rule.
     *
     * @param  Closure(string): PotentiallyTranslatedString  $fail
     */
    public function validate(?string $attribute, mixed $value, Closure $fail): void
    {
        if (is_null($value)) {
            return;
        }

        $value = preg_replace('/[^0-9]+/', '', $value);

        if (strlen($value) !== 9) {
            $fail(':attribute must be 9 digits.');
        }
    }

    private function passesChecksum(?string $attribute, mixed $value, Closure $fail): void
    {
        $nums = array_map('intval', str_split($value, 1));

        $remainder = collect($nums)->map(fn ($num, $pos) => $num * static::WEIGHTS[$pos])->sum() % 10;
        $complement = 10 - $remainder;

        if ($complement === 10) {
            $complement = 0;
        }

        if ($nums[8] !== $complement) {
            $fail(':attribute is invalid.');
        }
    }
}
