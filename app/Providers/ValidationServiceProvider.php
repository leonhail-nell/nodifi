<?php

namespace App\Providers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class ValidationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        /*
         * ABN Validation based on the ABN format, which follows a mod-89 checksum.
         *
         * @see https://abr.business.gov.au/Help/AbnFormat
         */
        Validator::extend('abn', function ($attribute, $value, $parameters, $validator) {
            $abn = preg_replace('/[^0-9]+/', '', $value);
            $abn = array_map(fn ($digit) => (int) $digit, str_split($abn));

            if (count($abn) !== 11) {
                return false;
            }

            $abn[0] -= 1;

            $weights = [10, 1, 3, 5, 7, 9, 11, 13, 15, 17, 19];

            $checksum = array_reduce(array_keys($abn), function ($carry, $key) use ($abn, $weights) {
                $carry += $abn[$key] * $weights[$key];

                return $carry;
            }, 0);

            return ($checksum % 89) === 0;
        });

        /*
         * ABN Validation based on the ABN format, which follows a mod-10 checksum.
         *
         * @see https://asic.gov.au/for-business/registering-a-company/steps-to-register-a-company/australian-company-numbers/australian-company-number-digit-check/
         */
        Validator::extend('acn', function ($attribute, $value, $parameters, $validator) {
            $acn = preg_replace('/[^0-9]+/', '', $value);
            $acn = array_map(fn ($digit) => (int) $digit, str_split($acn));

            if (count($acn) !== 9) {
                return false;
            }

            $check = array_pop($acn);
            $weights = [8, 7, 6, 5, 4, 3, 2, 1];

            $checksum = array_reduce(array_keys($acn), function ($carry, $digit) use ($acn, $weights) {
                $carry += $acn[$digit] * $weights[$digit];

                return $carry;
            }, 0);

            $complement = (10 - ($checksum % 10));

            if ($complement === 10) {
                $complement = 0;
            }

            return $complement === $check;
        });
    }
}
