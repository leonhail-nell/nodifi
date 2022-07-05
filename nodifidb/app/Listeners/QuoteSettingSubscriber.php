<?php

namespace App\Listeners;

use App\Events\User\Registered;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\QuoteSetting;
use Illuminate\Support\Facades\Artisan;

class QuoteSettingSubscriber
{
    public function createDefaultTemplate($event)
    {
        // lets make sure we get the fresh config data
        // Artisan::call('config:clear');  //its not needed, it will rely on deployment process

        // lets pull the default values in config
        $defaultValues = config('quotesetting.templates');

        $user = Resources::getClass('users')::find($event->user->id);
        foreach ($defaultValues as $type => $res) {
            $quoteSetting = new QuoteSetting;
            foreach ($res as $field => $val) {
                $quoteSetting->$field = $val;
            }
            $user->quoteSettings()->save($quoteSetting);
        }
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(Registered::class, self::class.'@createDefaultTemplate');
    }
}
