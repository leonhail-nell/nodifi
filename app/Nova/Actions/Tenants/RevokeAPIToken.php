<?php

declare(strict_types=1);

namespace App\Nova\Actions\Tenants;

use App\Models\Passport\Token;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use RuntimeException;

class RevokeAPIToken extends Action
{
    use InteractsWithQueue, Queueable;

    public $name = 'Revoke API Token';

    /**
     * Perform the action on the given models.
     *
     * @return mixed
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $models->each(function (Token $token) {
            $token->revoke();

            activity()
                ->performedOn($token->user ?: throw new RuntimeException())
                ->causedBy(auth()->user())
                ->event('token.revoked')
                ->withProperties([
                    'name' => $token->name ?? '',
                    'id' => $token->id ?? '',
                ])
                ->log('Personal Access Token revoked via Nova');
        });

        return Action::message('Selected token revoked successfully!');
    }
}
