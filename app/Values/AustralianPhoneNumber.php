<?php

declare(strict_types=1);

namespace App\Values;

use App\Rules\AustralianPhone;
use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

final readonly class AustralianPhoneNumber implements Castable
{
    public function __construct(
        private string $value,
    ) {}

    public static function make(string $value): static
    {
        return new self($value);
    }

    public static function format(string $value): string
    {
        return (new self($value))->formatted();
    }

    public static function castUsing(array $arguments): CastsAttributes
    {
        /** @uses \Illuminate\Contracts\Database\Eloquent\CastsAttributes<string, \App\Values\AustralianPhoneNumber> */
        return new class() implements CastsAttributes
        {
            public function get(Model $model, string $key, mixed $value, array $attributes): ?AustralianPhoneNumber
            {
                return filled($attributes[$key])
                    ? AustralianPhoneNumber::make($attributes[$key])
                    : null;
            }

            public function set(Model $model, string $key, mixed $value, array $attributes): array
            {
                $phoneValue = $value instanceof AustralianPhoneNumber
                    ? $value->value()
                    : (string) $value;

                if (blank($phoneValue)) {
                    return [$key => null];
                }

                Validator::make(
                    ['value' => $phoneValue],
                    [
                        'value' => [
                            'required',
                            new AustralianPhone(),
                        ],
                    ]
                )->validate();

                return [$key => $phoneValue];
            }
        };
    }

    public function isValid(): bool
    {
        return Validator::make(
            ['value' => $this->value()],
            [
                'value' => [
                    'required',
                    new AustralianPhone(),
                ],
            ]
        )->passes();
    }

    public function isMobile(): bool
    {
        return Str::of($this->value)
            ->toMobileNumber(replaceCountryPrefix: true)
            ->isNotEmpty();
    }

    public function isLandline(): bool
    {
        return Str::length($this->value()) === 8 || Str::startsWith($this->value(), [
            '02',
            '03',
            '07',
            '08',
            '612',
            '613',
            '617',
            '618',
        ]);
    }

    public function isBusinessNumber(): bool
    {
        return Str::startsWith($this->value(), ['1300', '1800']) && Str::length($this->value()) === 10;
    }

    public function isMarketingNumber(): bool
    {
        return Str::startsWith($this->value(), '13') && Str::length($this->value()) === 6;
    }

    public function hasAreaCode(): bool
    {
        return
            ($this->isMobile() && Str::of($this->value)->toPhoneNumber()->startsWith('61'))
            || ($this->isLandline() && strlen($this->value()) === 10);
    }

    /**
     * Returns a value that can be used to perform operations with the phone number (e.g. send SMS).
     */
    public function value(): string
    {
        return ($this->isMobile())
            ? Str::of($this->value)->toPhoneNumber()->toMobileNumber(replaceCountryPrefix: true)->toString()
            : Str::of($this->value)->toPhoneNumber(replaceCountryPrefix: true)->toAustralianPhoneNumber()->toString();
    }

    /**
     * Formats the number as a string that can be used to display the phone number.
     */
    public function formatted(): string
    {
        if ($this->isMobile() && $this->hasAreaCode()) {
            return Str::of($this->value())
                ->replaceFirst('0', '+61')
                ->replaceMatches('/(\d{5})(\d{3})(\d{3})/', '$1 $2 $3')
                ->toString();
        }

        if ($this->isMobile() || $this->isBusinessNumber()) {
            return Str::of($this->value())
                ->replaceMatches('/(\d{4})(\d{3})(\d{3})/', '$1 $2 $3')
                ->toString();
        }

        if ($this->isLandline() && $this->hasAreaCode()) {
            return Str::of($this->value())
                ->replaceMatches('/(\d{2})(\d{4})(\d{4})/', '$1 $2 $3')
                ->toString();
        }

        if ($this->isLandline()) {
            return Str::of($this->value())
                ->replaceMatches('/(\d{4})(\d{4})/', '$1 $2')
                ->toString();
        }

        if ($this->isMarketingNumber()) {
            return Str::of($this->value())
                ->replaceMatches('/(\d{2})(\d{2})(\d{2})/', '$1 $2 $3')
                ->toString();
        }

        // Fall back to original value.
        return $this->value;
    }
}
