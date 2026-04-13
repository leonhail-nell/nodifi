<?php

namespace App\Providers;

use App\Rules\Abn;
use App\Rules\Acn;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Stringable;
use League\ISO3166\ISO3166;

class StringableServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Stringable::macro('ucwords', function (?string $separators = null): Stringable {
            /** @var Stringable $this */
            return new Stringable(is_null($separators) ? ucwords($this->value()) : ucwords($this->value(), $separators));
        });

        Stringable::macro('toPhoneNumber', function (bool $replaceCountryPrefix = false): Stringable {
            /** @var Stringable $this */
            return (new Stringable($this->value()))
                ->replaceMatches('/[^0-9]+/', '')
                ->whenStartsWith('610', fn (Stringable $phone) => $replaceCountryPrefix ? $phone->replaceFirst('610', '61') : $phone)
                ->whenStartsWith('61', fn (Stringable $phone) => $replaceCountryPrefix ? $phone->replaceFirst('61', '0') : $phone);
        });

        Stringable::macro('toAustralianPhoneNumber', function (bool $disallowMobile = true): Stringable {
            /** @var Stringable $this */
            $phone = (new Stringable($this->value()))->toPhoneNumber();

            return match (true) {
                $phone->length() < 6 => new Stringable(),
                $phone->startsWith('04') && $disallowMobile => new Stringable(),
                $phone->startsWith('04') && $phone->length() !== 10 => $phone->substr(0, 10),
                $phone->startsWith(['02', '03', '07', '08']) => $phone->substr(0, 10),
                $phone->startsWith(['1300', '1800']) => $phone->substr(0, 10),
                $phone->startsWith('13') => $phone->substr(0, 6),
                default => $phone,
            };
        });

        Stringable::macro('toMobileNumber', function (bool $replaceCountryPrefix = false): Stringable {
            /** @var Stringable $this */
            return (new Stringable($this->value()))
                ->toPhoneNumber()
                ->whenStartsWith('610', fn (Stringable $phone) => $replaceCountryPrefix ? $phone->replaceFirst('610', '61') : $phone)
                ->whenStartsWith('61', fn (Stringable $phone) => $replaceCountryPrefix ? $phone->replaceFirst('61', '0') : $phone)
                ->whenStartsWith('04', fn (Stringable $phone) => $phone->substr(0, 10), fn () => new Stringable())
                ->unless(
                    fn (Stringable $value) => $value->length() === 10,
                    fn () => new Stringable(),
                    fn (Stringable $value) => $value
                );
        });

        Stringable::macro('toISO3166', function (string $key = ISO3166::KEY_ALPHA3): Stringable {
            /** @var Stringable $this */
            if (blank($this->value())) {
                return new Stringable();
            }

            $data = App::make(ISO3166::class)->name($this->value());
            $value = $data[$key] ?? '';

            return new Stringable(is_string($value) ? $value : '');
        });

        // This is an alias of toISO3166
        Stringable::macro('toCountryCode', function (...$arguments): Stringable {
            /** @var Stringable $this */
            return (new Stringable($this->value()))->toISO3166(...$arguments);
        });

        Stringable::macro('toAbn', function (): Stringable {
            // An ABN contains exactly 11 digits, so remove extraneous data, then validate the ABN.
            /** @var Stringable $this */
            return (new Stringable(preg_replace('/[^0-9]+/', '', $this->value()) ?? ''))
                ->when(
                    Validator::make(['abn' => $this->value()], ['abn' => new Abn()])->fails(),
                    fn () => new Stringable()
                );
        });

        Stringable::macro('toAcn', function (): Stringable {
            /** @var Stringable $this */
            return (new Stringable(preg_replace('/[^0-9]+/', '', $this->value()) ?? ''))
                ->when(
                    Validator::make(['acn' => $this->value()], ['acn' => new Acn()])->fails(),
                    fn () => new Stringable()
                );
        });

        Stringable::macro('stripHtml', function () {
            /** @var Stringable $this */
            $withNewlines = preg_replace(
                '/(<(?:br\/|br|\/p|\/h1|\/h2|\/h3|\/h4|\/h5|\/h6)>)/',
                '${1}'.PHP_EOL,
                $this->value(),
            );

            $withoutTags = strip_tags($withNewlines ?: '');

            return new Stringable(rtrim($withoutTags ?: ''));
        });

        Stringable::macro('stripUnicode', function () {
            /** @var Stringable $this */
            return new Stringable(preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $this->value()) ?: '');
        });
    }
}
