<?php

declare(strict_types=1);

namespace App\Lenders\Credentials\Concerns;

use __PHP_Incomplete_Class;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Integrations\Morris\Credentials\Secured as MorrisSecured;
use App\Lenders\Integrations\NowFinance\Credentials\Unsecured as NowFinanceUnsecured;
use App\Lenders\Integrations\Pepper\Credentials\Consumer\Secured as PepperSecured;
use App\Lenders\Integrations\Plenti\Credentials\Secured as PlentiSecured;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SocietyOne\Credentials\Unsecured as SocietyOneUnsecured;
use App\Lenders\Integrations\Wisr\Credentials\Secured as WisrSecured;
use App\Lenders\Integrations\Wisr\Credentials\Unsecured as WisrUnsecured;
use App\Nodifi\Encryption\Encrypter;
use Illuminate\Encryption\Encrypter as IlluminateEncrypter;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use RuntimeException;

trait SecuresCredentials
{
    protected static ?IlluminateEncrypter $encrypter = null;

    /**
     * This method is used to set the encrypter instance that is used
     * when locking credentials after cycling their encryption key.
     */
    public static function encryptWith(?IlluminateEncrypter $encrypter): void
    {
        static::$encrypter = $encrypter;
    }

    public function lock(): string
    {
        return with(static::$encrypter ?: App::make(Encrypter::class), function (IlluminateEncrypter $encrypter): string {
            return $encrypter->encrypt(serialize($this));
        });
    }

    /**
     * @throws \RuntimeException
     */
    public static function unlock(string $credentials)
    {
        try {
            $credentials = @unserialize(App::make(Encrypter::class)->decrypt($credentials));
        } catch (CredentialsException) {
            $credentials = @unserialize(App::make(Encrypter::class)->decrypt($credentials), ['allowed_classes' => false]);
        }

        /**
         * As part of the lender structure refactor, credentials that were already stored
         * in the database can no longer be resolved to credential objects. We need to
         * remap these credentials on to the new objects to preserve functionality.
         *
         * Additionally, we have dropped fields from the current Pepper objects
         * these need to have the additional fields thrown away but as they
         * exist in the serialized object, they fail to unserialize so we
         * force them to be an incomplete class and go through
         * the solution we have for legacy credentials
         *
         * @link https://github.com/positivegroup/nodifi-data/pull/251
         */
        if ($credentials::class === __PHP_Incomplete_Class::class) {
            $credentials = (array) $credentials;

            $old = $credentials['__PHP_Incomplete_Class_Name'];
            $credentials = collect($credentials['credentials'])
                ->mapWithKeys(fn ($value, $key) => [Str::of($key)->replace('_', '-')->__toString() => $value])
                ->all();

            $credentials = match ($old) {
                'App\Lenders\Integrations\Pepper\Credentials\Secured' => PepperSecured::make($credentials),
                'App\Lenders\SocietyOne\Credentials\Unsecured' => SocietyOneUnsecured::make($credentials),
                'App\Lenders\Wisr\Credentials\Secured' => WisrSecured::make($credentials),
                'App\Lenders\Wisr\Credentials\Unsecured' => WisrUnsecured::make($credentials),
                'App\Nodifi\Lenders\Credentials\Morris\Asset' => MorrisSecured::make($credentials),
                'App\Nodifi\Lenders\Credentials\Pepper\Asset' => PepperSecured::make($credentials),
                'App\Nodifi\Lenders\Credentials\Plenti\Asset' => PlentiSecured::make($credentials),
                'App\Nodifi\Lenders\Credentials\Plenti\Personal' => PlentiUnsecured::make($credentials),
                'App\Nodifi\Lenders\Credentials\SocietyOne\Personal' => SocietyOneUnsecured::make($credentials),
                'App\Nodifi\Lenders\Credentials\NowFinance\Personal' => NowFinanceUnsecured::make($credentials),
                default => throw new RuntimeException("Unable to map incomplete credentials class `{$old}`."),
            };
        }

        return $credentials;
    }
}
