<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Rules;

use App\Nodifi\Enum\Values\State;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PepperDriversLicenceCardNumber implements ValidationRule
{
    public function __construct(
        private ?State $state,
    ) {}

    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail,
    ): void {
        if (is_null($this->state)) {
            return;
        }

        match ($this->state) {
            State::australianCapitalTerritory() => $this->check(
                value: $value,
                isAlphanumeric: true,
                min: 10,
                max: 10,
                fail: $fail
            ),
            State::northernTerritory() => $this->check(
                value: $value,
                isAlphanumeric: false,
                min: 6,
                max: 8,
                fail: $fail
            ),
            State::queensland() => $this->check(
                value: $value,
                isAlphanumeric: true,
                min: 10,
                max: 10,
                fail: $fail
            ),
            State::newSouthWales() => $this->check(
                value: $value,
                isAlphanumeric: false,
                min: 10,
                max: 10,
                fail: $fail
            ),
            State::southAustralia() => $this->check(
                value: $value,
                isAlphanumeric: true,
                min: 9,
                max: 9,
                fail: $fail
            ),
            State::tasmania() => $this->check(
                value: $value,
                isAlphanumeric: true,
                min: 9,
                max: 9,
                fail: $fail
            ),
            State::victoria() => $this->check(
                value: $value,
                isAlphanumeric: true,
                min: 8,
                max: 8,
                fail: $fail
            ),
            State::westernAustralia() => $this->check(
                value: $value,
                isAlphanumeric: true,
                min: 8,
                max: 10,
                fail: $fail
            ),
            default => null,
        };
    }

    private function check(
        string $value,
        bool $isAlphanumeric,
        int $min,
        int $max,
        Closure $fail,
    ) {
        $validCharacters = $isAlphanumeric ? ctype_alnum($value) : ctype_digit($value);

        if (! $validCharacters) {
            $fail(vsprintf('The :attribute for %s must be %s.', [
                $this->state?->value,
                $isAlphanumeric ? 'alphanumeric' : 'numeric',
            ]));
        }

        if ($min === $max && strlen($value) !== $min) {
            $fail(vsprintf('The :attribute for %s must be %s characters long.', [
                $this->state?->value,
                $min,
            ]));

            return;
        }

        if ($min > strlen($value)) {
            $fail(vsprintf('The :attribute for %s must be at least %s characters long.', [
                $this->state?->value,
                $min,
            ]));
        }

        if ($max < strlen($value)) {
            $fail(vsprintf('The :attribute for %s must be at most %s characters long.', [
                $this->state?->value,
                $max,
            ]));
        }
    }
}
