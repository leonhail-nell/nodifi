<?php

namespace App;

use Omniphx\Forrest\Exceptions\MissingResourceException;
use Omniphx\Forrest\Exceptions\MissingTokenException;
use Omniphx\Forrest\Exceptions\MissingVersionException;
use Omniphx\Forrest\Providers\Laravel\Facades\Forrest;
use Session;

class SObjects extends \Lester\EloquentSalesForce\SObjects
{
    public function __call($name, $arguments)
    {
        static::authenticate();

        try {
            return Forrest::$name(...$arguments);
        } catch (MissingTokenException $ex) {
            $this->log('MissingTokenException, trying again...', $ex->getTrace(), 'error');
            static::authenticate();

            return Forrest::$name(...$arguments);
        } catch (MissingResourceException $ex) {
            $this->log('MissingResourceException, trying again...', $ex->getTrace(), 'error');
            static::authenticate();
            Forrest::resources();

            return Forrest::$name(...$arguments);
        } catch (MissingVersionException $ex) {
            $this->log('MissingVersionException, trying again...', $ex->getTrace(), 'error');
            static::authenticate();
            Forrest::versions();

            return Forrest::$name(...$arguments);
        }
    }

    public function authenticate()
    {
        return $this->saleforceAttempt(function () {
            $storage = ucwords(config('eloquent_sf.forrest.storage.type'));

            if (! $storage::has(config('eloquent_sf.forrest.storage.path').'token')) {
                if (config('eloquent_sf.forrest.authentication') == 'WebServer') {
                    return Forrest::authenticate();
                } else {
                    $this->saleforceAttempt(function () {
                        Forrest::authenticate();
                    });
                }
            }

            $tokens = (object) app('forrest')->getToken();

            Session::put('eloquent_sf_instance_url', $tokens->instance_url);

            return $tokens;
        });
    }
}
