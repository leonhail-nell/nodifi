<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class Abn implements ValidationRule
{
    protected const WEIGHTS = [10, 1, 3, 5, 7, 9, 11, 13, 15, 17, 19];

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

        if (strlen($value) !== 11) {
            $fail(':attribute must be 11 digits.');
        }
    }

    private function passesChecksum(?string $attribute, mixed $value, Closure $fail): void
    {
        $nums = array_map('intval', str_split($value, 1));
        $nums[0] -= 1;

        if ((collect($nums)->map(fn ($num, $pos) => $num * static::WEIGHTS[$pos])->sum()) % 89 !== 0) {
            $fail(':attribute is invalid.');
        }
    }
}
