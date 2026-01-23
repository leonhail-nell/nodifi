<?php

declare(strict_types=1);

namespace App\Nova\Actions\Tenants;

use App\Enums\ClientApi\Scope;
use App\ExternalApi\Enums\ExternalApiScopes;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Passport\Passport;
use Outl1ne\MultiselectField\Multiselect;

class GenerateAPIToken extends Action
{
    use InteractsWithQueue, Queueable;

    public $name = 'Generate API Token';

    /**
     * Perform the action on the given models.
     *
     * @return mixed
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $user = $models->first();

        if (! empty($fields->expires_at)) {
            Passport::personalAccessTokensExpireIn(Carbon::parse($fields->expires_at));
        }

        $token = $user->createToken($fields->name ?? '', json_decode($fields->scopes ?? [], true));

        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->event('token.created')
            ->withProperties([
                'name' => $token->token->name ?? '',
                'id' => $token->token->id ?? '',
            ])
            ->log('Personal Access Token created via Nova');

        return Action::modal('modal-response', [
            'title' => 'Generate API Token',
            'html' => view('nova.api-token', ['token' => $token?->accessToken])->render(),
            'size' => '7xl',
        ]);
    }

    /**
     * Get the fields available on the action.
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        $externalScopes = collect(ExternalApiScopes::cases())
            ->mapWithKeys(fn (ExternalApiScopes $scope) => [
                $scope->value => $scope->description(),
            ]);

        return [
            Text::make('Name')
                ->rules('required'),

            Multiselect::make('Scopes')
                ->rules('required')
                ->options(collect(Scope::cases())
                    ->mapWithKeys(fn (Scope $scope) => [
                        $scope->value => $scope->description(),
                    ])
                    ->merge($externalScopes)
                    ->toArray()
                ),

            Date::make('Expires At'),
        ];
    }
}
