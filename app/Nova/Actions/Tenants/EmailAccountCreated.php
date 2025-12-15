<?php

declare(strict_types=1);

namespace App\Nova\Actions\Tenants;

use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Password;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;

class EmailAccountCreated extends Action
{
    use InteractsWithQueue, Queueable;

    public $name = 'Send Password Reset / Account Created Email';

    public function handle(ActionFields $fields, Collection $models)
    {
        foreach ($models as $model) {
            /** @var \Illuminate\Auth\Passwords\PasswordBroker $broker */
            $broker = Password::broker(config('fortify.passwords'));

            $token = $broker->createToken($model);

            $model->sendPasswordResetNotification($token);

            event(new PasswordResetLinkSent($model));
        }
    }
}
